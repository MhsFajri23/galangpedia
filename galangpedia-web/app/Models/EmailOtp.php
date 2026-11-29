<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailOtp extends Model
{
    protected $table = 'email_otps';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload'    => 'array',
            'expires_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}
