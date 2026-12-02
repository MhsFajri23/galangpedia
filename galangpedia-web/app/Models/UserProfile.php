<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $table = 'user_profiles';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }
}
