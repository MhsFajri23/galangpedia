<?php

namespace App\Http\Controllers;

use App\Models\FavoriteHero;

class DaftarHeroController extends Controller
{
    /** Halaman Daftar Hero (tab All / Lane / Role + detail). Data hero diambil lewat JS dari /draft/encyclopedia. */
    public function index()
    {
        $favIds = auth()->check()
            ? FavoriteHero::where('user_id', auth()->id())->pluck('hero_id')->map(fn ($v) => (int) $v)->all()
            : [];

        return view('daftar-hero', ['favIds' => $favIds]);
    }
}
