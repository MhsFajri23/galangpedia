<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\JokiOrder;
use App\Models\JokiPackage;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class JokiController extends Controller
{
    private const MAX_PENDING = 3;

    public function __construct(private MidtransService $midtrans)
    {
    }

    /** Katalog paket + form pesanan. Publik; mengirim pesanan wajib login ke website. */
    public function index(): View
    {
        // setelah login (termasuk OTP) pembeli kembali ke halaman ini
        if (auth()->guest()) {
            session()->put('url.intended', route('joki.index'));
        }

        return view('joki.index', [
            'packages' => JokiPackage::where('is_active', true)->orderBy('sort_order')->get(),
            'ranks'    => JokiPackage::where('is_active', true)->orderBy('sort_order')->pluck('rank_group')->unique()->values(),
            'heroes'   => Hero::orderBy('name')->pluck('name'),
            'loginVia' => JokiOrder::LOGIN_VIA,
            'midtransReady' => $this->midtrans->isConfigured(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'joki_package_id'  => ['required', Rule::exists('joki_packages', 'id')->where('is_active', 1)],
            'login_via'        => ['required', Rule::in(JokiOrder::LOGIN_VIA)],
            'game_identity'    => ['required', 'string', 'max:60'],
            'account_login'    => ['required', 'string', 'max:120'],
            'account_password' => ['required', 'string', 'max:100'],
            'heroes'           => ['required', 'array', 'min:3', 'max:10'],
            'heroes.*'         => ['required', 'string', 'distinct:ignore_case', Rule::exists('heroes', 'name')],
            'note'             => ['nullable', 'string', 'max:500'],
            'whatsapp'         => ['required', 'regex:/^(\+?62|0)8[0-9]{8,12}$/'],
        ], [
            'joki_package_id.required' => 'Pilih salah satu paket joki.',
            'joki_package_id.exists'   => 'Paket tidak tersedia.',
            'login_via.required'       => 'Pilih metode login akun game.',
            'heroes.required'          => 'Pilih minimal 3 hero.',
            'heroes.min'               => 'Pilih minimal 3 hero.',
            'heroes.*.exists'          => 'Hero ":input" tidak ditemukan.',
            'heroes.*.distinct'        => 'Hero tidak boleh dobel.',
            'whatsapp.regex'           => 'Nomor WhatsApp tidak valid (contoh: 081234567890).',
        ]);

        if (! $this->midtrans->isConfigured()) {
            return back()->withInput($request->except('account_password'))
                ->with('error', 'Pembayaran belum aktif: MIDTRANS_SERVER_KEY / MIDTRANS_CLIENT_KEY belum diisi di .env.');
        }

        $pending = JokiOrder::where('user_id', $user->id)->where('status', JokiOrder::PENDING)->count();
        if ($pending >= self::MAX_PENDING) {
            return back()->withInput($request->except('account_password'))
                ->with('error', 'Kamu masih punya ' . $pending . ' pesanan yang belum dibayar. Selesaikan atau batalkan dulu.');
        }

        $package = JokiPackage::findOrFail($data['joki_package_id']);

        $order = DB::transaction(function () use ($user, $package, $data) {
            $order = JokiOrder::create([
                'order_code'      => JokiOrder::generateCode(),
                'user_id'         => $user->id,
                'joki_package_id' => $package->id,
                'package_name'    => $package->name,
                'amount'          => $package->price,
                'login_via'       => $data['login_via'],
                'game_identity'   => trim($data['game_identity']),
                'hero_requests'   => array_values($data['heroes']),
                'note'            => $data['note'] ?? null,
                'whatsapp'        => $this->normalizePhone($data['whatsapp']),
                'status'          => JokiOrder::PENDING,
                'progress'        => 0,
            ]);

            $order->account()->create([
                'account_login'    => $data['account_login'],
                'account_password' => $data['account_password'],
            ]);

            $order->addLog(JokiOrder::PENDING, 'Pesanan dibuat. Menunggu pembayaran.');

            return $order;
        });

        // Snap token dibuat di halaman pesanan (tombol Bayar), supaya kegagalan Midtrans tidak menghilangkan pesanan.
        return redirect()->route('joki.show', $order)->with('autopay', true);
    }

    public function myOrders(Request $request): View
    {
        $orders = JokiOrder::where('user_id', $request->user()->id)->latest('id')->get();
        $orders->each->syncExpiry();

        return view('joki.orders', ['orders' => $orders]);
    }

    public function show(Request $request, JokiOrder $order): View
    {
        $this->own($request, $order);

        $order->syncExpiry();
        $this->pullStatusFromMidtrans($order);
        $order->refresh()->load(['logs', 'payments' => fn ($q) => $q->latest('id')]);

        return view('joki.show', [
            'order'    => $order,
            'midtrans' => $this->midtrans,
        ]);
    }

    /** Mengembalikan Snap token (memakai ulang yang masih aktif, kalau tidak buat percobaan baru). */
    public function pay(Request $request, JokiOrder $order): JsonResponse
    {
        $this->own($request, $order);
        $order->syncExpiry();

        if (! $order->fresh()->isPending()) {
            return response()->json(['message' => 'Pesanan ini sudah tidak bisa dibayar.'], 422);
        }

        $payment = $order->payments()->latest('id')->first();

        try {
            if (! $payment || ! $payment->isPending() || blank($payment->snap_token)) {
                $payment = $this->midtrans->createPayment($order);
            }
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }

        return response()->json(['token' => $payment->snap_token]);
    }

    /** Dipanggil setelah popup Snap ditutup: cek status langsung ke Midtrans (tidak butuh webhook). */
    public function sync(Request $request, JokiOrder $order): JsonResponse
    {
        $this->own($request, $order);
        $this->pullStatusFromMidtrans($order, true);
        $order->refresh();

        return response()->json(['status' => $order->status, 'label' => $order->statusLabel()]);
    }

    public function cancel(Request $request, JokiOrder $order): RedirectResponse
    {
        $this->own($request, $order);
        $order->syncExpiry();
        $this->pullStatusFromMidtrans($order, true);
        $order->refresh();

        if (! $order->isPending()) {
            return back()->with('error', 'Pesanan ini sudah tidak bisa dibatalkan.');
        }

        $payment = $order->payments()->latest('id')->first();
        if ($payment && $payment->transaction_id) {
            $this->midtrans->cancel($payment->midtrans_order_id);
        }
        $order->payments()->where('transaction_status', 'pending')->update(['transaction_status' => 'cancel']);
        $order->moveTo(JokiOrder::CANCELLED, 'Pesanan dibatalkan oleh pembeli.');

        return redirect()->route('joki.orders')->with('status', 'Pesanan ' . $order->order_code . ' dibatalkan.');
    }

    /** Webhook dari server Midtrans (Settings > Payment > Notification URL). */
    public function notification(Request $request): JsonResponse
    {
        $n = $request->json()->all() ?: $request->all();

        if (! $this->midtrans->validSignature($n)) {
            Log::warning('Midtrans notifikasi: signature salah', ['order_id' => $n['order_id'] ?? null]);

            return response()->json(['message' => 'invalid signature'], 403);
        }

        $this->midtrans->apply($n);

        return response()->json(['message' => 'ok']);
    }

    // ------------------------------------------------------------------

    private function own(Request $request, JokiOrder $order): void
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);
    }

    /** Sinkronkan percobaan bayar terakhir (jika pesanan masih pending). */
    private function pullStatusFromMidtrans(JokiOrder $order, bool $force = false): void
    {
        if (! $order->isPending() || ! $this->midtrans->isConfigured()) {
            return;
        }

        $payment = $order->payments()->latest('id')->first();
        if (! $payment) {
            return;
        }

        try {
            $data = $this->midtrans->fetchStatus($payment->midtrans_order_id);
            if ($data) {
                $this->midtrans->apply($data);
            }
        } catch (Throwable $e) {
            Log::info('Sinkron status Midtrans gagal: ' . $e->getMessage());
        }
    }

    /** 08123 / +62812 -> 62812... */
    private function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);

        return str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
    }
}
