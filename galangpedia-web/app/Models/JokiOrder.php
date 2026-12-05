<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class JokiOrder extends Model
{
    public const PENDING    = 'pending';
    public const PAID       = 'paid';
    public const PROCESSING = 'processing';
    public const COMPLETED  = 'completed';
    public const CANCELLED  = 'cancelled';
    public const EXPIRED    = 'expired';

    public const STATUS_LABELS = [
        self::PENDING    => 'Menunggu pembayaran',
        self::PAID       => 'Sudah dibayar',
        self::PROCESSING => 'Sedang dikerjakan',
        self::COMPLETED  => 'Selesai',
        self::CANCELLED  => 'Dibatalkan',
        self::EXPIRED    => 'Kedaluwarsa',
    ];

    public const LOGIN_VIA = ['Moonton', 'Facebook', 'Google', 'VK', 'Apple'];

    protected $table = 'joki_orders';

    protected $fillable = [
        'order_code', 'user_id', 'joki_package_id', 'package_name', 'amount', 'login_via', 'game_identity',
        'hero_requests', 'note', 'whatsapp', 'status', 'progress', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['hero_requests' => 'array', 'completed_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(JokiPackage::class, 'joki_package_id');
    }

    public function account(): HasOne
    {
        return $this->hasOne(JokiOrderAccount::class, 'joki_order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(JokiPayment::class, 'joki_order_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(JokiOrderLog::class, 'joki_order_id')->orderByDesc('id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(JokiPayment::class, 'joki_order_id')->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(JokiReview::class, 'joki_order_id');
    }

    public static function generateCode(): string
    {
        do {
            $code = 'JK' . strtoupper(Str::random(8));
        } while (static::where('order_code', $code)->exists());

        return $code;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function isPaid(): bool
    {
        return in_array($this->status, [self::PAID, self::PROCESSING, self::COMPLETED], true);
    }

    public function addLog(string $status, string $message): void
    {
        JokiOrderLog::create([
            'joki_order_id' => $this->id,
            'status'        => $status,
            'message'       => $message,
            'created_at'    => now(),
        ]);
    }

    /** Ubah status + catat ke timeline. */
    public function moveTo(string $status, string $message): void
    {
        $this->status = $status;

        if ($status === self::COMPLETED) {
            $this->progress = 100;
            $this->completed_at = now();
        }

        $this->save();
        $this->addLog($status, $message);

        if (in_array($status, [self::COMPLETED, self::CANCELLED, self::EXPIRED], true)) {
            $this->purgeCredentials();
        }
    }

    /** Hapus login akun game dari database begitu tidak dibutuhkan lagi. */
    public function purgeCredentials(): void
    {
        JokiOrderAccount::where('joki_order_id', $this->id)->delete();
    }

    /** Pesanan pending yang pembayarannya sudah lewat batas waktu -> expired. */
    public function syncExpiry(): void
    {
        if (! $this->isPending()) {
            return;
        }

        $pay = $this->latestPayment;

        if ($pay && $pay->expires_at && $pay->expires_at->isPast() && ! $pay->isPaid()) {
            $pay->update(['transaction_status' => 'expire']);
            $this->moveTo(self::EXPIRED, 'Batas waktu pembayaran habis.');
        }
    }
}
