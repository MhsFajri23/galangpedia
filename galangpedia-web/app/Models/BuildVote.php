<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuildVote extends Model
{
    protected $table = 'build_votes';
    public $timestamps = false;
    protected $guarded = [];
}
