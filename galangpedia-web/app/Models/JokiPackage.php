<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JokiPackage extends Model
{
    protected $table = 'joki_packages';

    protected $fillable = [
        'name', 'rank_group', 'stars', 'bonus_stars', 'price', 'original_price', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** Persentase diskon, mis. 72000 -> 50000 = 31 */
    public function discountPercent(): int
    {
        if ($this->original_price <= 0) {
            return 0;
        }

        return (int) round((1 - $this->price / $this->original_price) * 100);
    }
}
