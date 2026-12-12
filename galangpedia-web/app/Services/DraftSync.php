<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Setelah admin mengubah hero / item, data di dua tempat harus disegarkan:
 *  1. cache daftar hero di Laravel (DraftController::heroes menyimpannya 1 jam)
 *  2. data yang dimuat service Python (simulasi draft) lewat endpoint POST /reload
 */
class DraftSync
{
    /** Mengembalikan null bila sukses, atau pesan peringatan bila service Python tidak terjangkau. */
    public function refresh(): ?string
    {
        Cache::forget('draft.heroes.v2');
        Cache::forget(\App\Http\Controllers\DraftController::HERO_CACHE_KEY);

        try {
            $res = Http::baseUrl(config('services.draft.url'))->timeout(5)->acceptJson()->post('/reload');

            return $res->successful() ? null : 'Service draft membalas HTTP ' . $res->status() . '.';
        } catch (\Throwable $e) {
            return 'Service draft (Python) tidak bisa dihubungi. Data tersimpan, tetapi simulasi draft baru memakai '
                . 'data terbaru setelah service dinyalakan ulang atau tombol "Segarkan data draft" ditekan.';
        }
    }
}
