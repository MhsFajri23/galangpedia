<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JokiOrderAccount extends Model
{
    protected $table = 'joki_order_accounts';

    protected $fillable = ['joki_order_id', 'account_login', 'account_password'];

    protected $hidden = ['account_login', 'account_password'];

    /** Tersimpan sebagai ciphertext (APP_KEY). Jangan ganti APP_KEY setelah ada order. */
    protected function casts(): array
    {
        return [
            'account_login'    => 'encrypted',
            'account_password' => 'encrypted',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(JokiOrder::class, 'joki_order_id');
    }
}
