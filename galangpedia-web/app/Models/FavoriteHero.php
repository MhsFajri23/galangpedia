<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteHero extends Model
{
    protected $table = 'favorite_heroes';
    public $timestamps = false;
    protected $guarded = [];
}
