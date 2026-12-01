<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WinrateLog extends Model
{
    protected $table = 'winrate_logs';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'matches'    => 'integer',
            'wins'       => 'integer',
            'win_rate'   => 'float',
            'created_at' => 'datetime',
        ];
    }
}
