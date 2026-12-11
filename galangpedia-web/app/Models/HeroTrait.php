<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Atribut hero untuk mesin simulasi draft (skala 0-3). Kunci utamanya hero_id. */
class HeroTrait extends Model
{
    protected $table = 'hero_traits';
    protected $primaryKey = 'hero_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];
}
