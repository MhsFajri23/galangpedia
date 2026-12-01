<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JokiPayment extends Model
{
    protected $table = 'joki_payments';

    protected $fillable = [
        'joki_order_id', 'midtrans_order_id', 'snap_token', 'gross_amount', 'payment_type',
        'transaction_id', 'transaction_status', 'fraud_status', 'paid_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(JokiOrder::class, 'joki_order_id');
    }

    public function isPending(): bool
    {
        return $this->transaction_status === 'pending'
            && (! $this->expires_at || $this->expires_at->isFuture());
    }

    public function isPaid(): bool
    {
        return in_array($this->transaction_status, ['settlement', 'capture'], true);
    }
}
