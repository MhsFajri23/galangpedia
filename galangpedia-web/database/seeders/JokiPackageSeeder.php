<?php

namespace Database\Seeders;

use App\Models\JokiPackage;
use Illuminate\Database\Seeder;

/** Paket joki awal. Idempoten: aman dijalankan berulang (php artisan db:seed --class=JokiPackageSeeder). */
class JokiPackageSeeder extends Seeder
{
    public function run(): void
    {
        // [rank, bintang, bonus, harga, harga coret]
        $rows = [
            ['Epic',     10, 2,  50000,  72000],
            ['Legend',   10, 2,  60000,  84000],
            ['Mythic',   10, 2, 100000, 132000],
            ['Epic',     20, 5, 103000, 150000],
            ['Honor',    10, 2, 120000, 156000],
            ['Legend',   20, 5, 123000, 175000],
            ['Glory',    10, 2, 170000, 216000],
            ['Mythic',   20, 5, 205000, 275000],
            ['Immortal', 10, 2, 220000, 276000],
        ];

        foreach ($rows as $i => [$rank, $stars, $bonus, $price, $old]) {
            JokiPackage::updateOrCreate(
                ['name' => "Paket {$stars} Star {$rank} + Bonus {$bonus} Star {$rank}"],
                [
                    'rank_group'     => $rank,
                    'stars'          => $stars,
                    'bonus_stars'    => $bonus,
                    'price'          => $price,
                    'original_price' => $old,
                    'is_active'      => true,
                    'sort_order'     => $i + 1,
                ]
            );
        }
    }
}
