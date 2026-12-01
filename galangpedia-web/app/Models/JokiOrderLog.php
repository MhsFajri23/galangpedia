<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JokiOrderLog extends Model
{
    protected $table = 'joki_order_logs';

    public $timestamps = false;

    protected $fillable = ['joki_order_id', 'status', 'message', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
