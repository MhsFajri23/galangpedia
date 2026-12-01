<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserBuild extends Model
{
    protected $table = 'user_builds';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['items' => 'array'];   // daftar id item (maks. 6)
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hero(): BelongsTo
    {
        return $this->belongsTo(Hero::class, 'hero_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(BuildVote::class, 'build_id');
    }
}
