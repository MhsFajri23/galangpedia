<?php

namespace App\Services;

use App\Models\JokiOrder;
use App\Models\JokiPayment;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Integrasi Midtrans Snap tanpa paket tambahan (langsung ke REST API).
 * Default memakai SANDBOX, jadi semua pembayaran hanya simulasi.
 */
class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key')) && filled(config('services.midtrans.client_key'));
    }

    public function clientKey(): ?string
    {
        return config('services.midtrans.client_key');
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production');
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private function http(string $base): PendingRequest
    {
        return Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->baseUrl($base);
    }

    private function snapBase(): string
    {
        return $this->isProduction() ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
    }

    private function apiBase(): string
    {
        return $this->isProduction() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    /**
     * Buat percobaan pembayaran baru (order_id Midtrans harus unik) dan minta Snap token.
     */
    public function createPayment(JokiOrder $order): JokiPayment
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di .env.');
        }

        $attempt  = $order->payments()->count() + 1;
        $minutes  = max(10, (int) config('services.midtrans.expiry_minutes', 60));
        $user     = $order->user;

        $payment = JokiPayment::create([
            'joki_order_id'     => $order->id,
            'midtrans_order_id' => $order->order_code . '-' . $attempt,
            'gross_amount'      => $order->amount,
            'transaction_status' => 'pending',
            'expires_at'        => now()->addMinutes($minutes),
        ]);

        $payload = [
            'transaction_details' => [
                'order_id'     => $payment->midtrans_order_id,
                'gross_amount' => (int) $order->amount,
            ],
            'item_details' => [[
                'id'       => 'PKG-' . $order->joki_package_id,
                'price'    => (int) $order->amount,
                'quantity' => 1,
                'name'     => mb_substr($order->package_name, 0, 50),
            ]],
            'customer_details' => [
                'first_name' => mb_substr((string) $user->username, 0, 50),
                'email'      => $user->email,
                'phone'      => $order->whatsapp,
            ],
            'expiry' => ['unit' => 'minutes', 'duration' => $minutes],
        ];

        $res = $this->http($this->snapBase())->post('/snap/v1/transactions', $payload);

        if (! $res->successful() || blank($res->json('token'))) {
            $payment->delete();
            Log::warning('Midtrans snap gagal', ['status' => $res->status(), 'body' => $res->body()]);

            $detail = $res->json('error_messages.0')
                ?? $res->json('status_message')
                ?? $res->json('message')
                ?? 'balasan kosong dari Midtrans';
            throw new RuntimeException('Gagal membuat pembayaran (HTTP ' . $res->status() . '): ' . $detail);
        }

        $payment->update(['snap_token' => $res->json('token')]);

        return $payment;
    }

    /** Ambil status terbaru dari Midtrans (dipakai setelah popup Snap ditutup, tanpa perlu webhook). */
    public function fetchStatus(string $midtransOrderId): ?array
    {
        $res = $this->http($this->apiBase())->get('/v2/' . rawurlencode($midtransOrderId) . '/status');

        // 404 = transaksi belum dibuat di Midtrans (user belum memilih metode bayar)
        if (! $res->successful()) {
            return null;
        }

        $data = $res->json();

        return is_array($data) && isset($data['status_code']) && (string) $data['status_code'] !== '404' ? $data : null;
    }

    /** Batalkan transaksi yang masih pending di Midtrans (best effort). */
    public function cancel(string $midtransOrderId): void
    {
        try {
            $this->http($this->apiBase())->post('/v2/' . rawurlencode($midtransOrderId) . '/cancel');
        } catch (\Throwable $e) {
            Log::info('Midtrans cancel dilewati: ' . $e->getMessage());
        }
    }

    /** signature_key = sha512(order_id + status_code + gross_amount + server_key) */
    public function validSignature(array $n): bool
{
    // Signature Secret Key (Midtrans, sejak 28 Okt 2026); jika kosong, pakai Server Key
    $secret = config('services.midtrans.signature_key') ?: config('services.midtrans.server_key');

    $expected = hash('sha512',
        ($n['order_id'] ?? '') . ($n['status_code'] ?? '') . ($n['gross_amount'] ?? '') . $secret
    );

    return isset($n['signature_key']) && hash_equals($expected, (string) $n['signature_key']);
}

    /**
     * Terapkan data status Midtrans (webhook ATAU hasil fetchStatus) ke database.
     * Idempoten: aman dipanggil berulang.
     */
    public function apply(array $n): ?JokiPayment
    {
        $payment = JokiPayment::where('midtrans_order_id', $n['order_id'] ?? '')->first();

        if (! $payment) {
            return null;
        }

        return DB::transaction(function () use ($payment, $n) {
            $payment = JokiPayment::whereKey($payment->id)->lockForUpdate()->first();
            $order   = JokiOrder::whereKey($payment->joki_order_id)->lockForUpdate()->first();

            // jumlah harus cocok dengan pesanan
            if ((int) round((float) ($n['gross_amount'] ?? 0)) !== (int) $order->amount) {
                Log::warning('Midtrans gross_amount tidak cocok', ['order' => $order->order_code, 'n' => $n]);

                return $payment;
            }

            $status = $n['transaction_status'] ?? 'pending';
            $fraud  = $n['fraud_status'] ?? null;

            $payment->fill([
                'payment_type'       => $n['payment_type'] ?? $payment->payment_type,
                'transaction_id'     => $n['transaction_id'] ?? $payment->transaction_id,
                'transaction_status' => $status,
                'fraud_status'       => $fraud,
            ]);

            $paid = $status === 'settlement' || ($status === 'capture' && $fraud !== 'challenge' && $fraud !== 'deny');

            if ($paid && ! $payment->paid_at) {
                $payment->paid_at = now();
            }

            $payment->save();

            if ($paid && $order->isPending()) {
                $order->moveTo(JokiOrder::PAID, 'Pembayaran diterima (' . ($payment->payment_type ?: 'Midtrans') . '). Joki segera diproses.');
            } elseif ($status === 'expire' && $order->isPending()) {
                $order->moveTo(JokiOrder::EXPIRED, 'Batas waktu pembayaran habis.');
            } elseif (in_array($status, ['cancel', 'deny', 'failure'], true) && $order->isPending()) {
                // order tetap pending: user boleh mencoba bayar lagi dengan percobaan baru
                $order->addLog(JokiOrder::PENDING, 'Pembayaran ' . $status . '. Silakan coba bayar lagi.');
            }

            return $payment;
        });
    }
}
