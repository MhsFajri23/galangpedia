<?php

namespace App\Http\Controllers;

use App\Models\FavoriteHero;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UserProfile;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->getAuthIdentifier();

        $heroes = Hero::orderBy('name')->get(['id', 'name', 'role', 'lane', 'image_url']);
        $favIds = FavoriteHero::where('user_id', $uid)->pluck('hero_id')->map(fn ($v) => (int) $v)->all();

        // 5 hero yang paling banyak difavoritkan semua pengguna
        $popular = DB::table('favorite_heroes as f')
            ->join('heroes as h', 'h.id', '=', 'f.hero_id')
            ->select('h.id', 'h.name', 'h.role', 'h.image_url', DB::raw('COUNT(*) as total'))
            ->groupBy('h.id', 'h.name', 'h.role', 'h.image_url')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('favorites.index', [
            'heroes'  => $heroes,
            'favIds'  => $favIds,
            'popular' => $popular,
            'roles'   => $heroes->pluck('role')->unique()->sort()->values(),
        ]);
    }

    /** Tambah / hapus favorit (dipanggil lewat fetch dari tombol bintang). */
    public function toggle(Request $request, int $hero)
    {
        abort_unless(Hero::whereKey($hero)->exists(), 404);

        $uid = $request->user()->getAuthIdentifier();
        $row = FavoriteHero::where('user_id', $uid)->where('hero_id', $hero)->first();

        if ($row) {
            FavoriteHero::where('user_id', $uid)->where('hero_id', $hero)->delete();
            UserProfile::where('user_id', $uid)->where('featured_hero_id', $hero)->update(['featured_hero_id' => null]);
            $on = false;
        } else {
            FavoriteHero::create(['user_id' => $uid, 'hero_id' => $hero, 'created_at' => now()]);
            $on = true;
        }

        return response()->json([
            'favorited' => $on,
            'total'     => FavoriteHero::where('user_id', $uid)->count(),
        ]);
    }
}
