<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    /**
     * Leaderboard pemain: tiap baris = hero utama yang dipilih pemain,
     * lengkap dengan win rate terbarunya dan build yang ia susun untuk hero itu.
     */
    public function index(Request $request)
    {
        $sort   = in_array($request->query('sort'), ['winrate', 'matches', 'votes'], true) ? $request->query('sort') : 'winrate';
        $heroId = $request->integer('hero') ?: null;
        $min    = (int) $request->query('min', 0);
        if (! in_array($min, [0, 20, 50, 100], true)) {
            $min = 0;
        }

        // catatan win rate TERBARU untuk setiap pasangan (user, hero)
        $latest = DB::table('winrate_logs')
            ->select('user_id', 'hero_id', 'matches', 'wins', 'win_rate')
            ->whereIn('id', function ($q) {
                $q->from('winrate_logs')->selectRaw('MAX(id)')->groupBy('user_id', 'hero_id');
            });

        $query = DB::table('user_profiles as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('heroes as h', 'h.id', '=', 'p.featured_hero_id')
            ->leftJoin('user_builds as b', function ($j) {
                $j->on('b.user_id', '=', 'p.user_id')->on('b.hero_id', '=', 'p.featured_hero_id');
            })
            ->leftJoinSub($latest, 'w', function ($j) {
                $j->on('w.user_id', '=', 'p.user_id')->on('w.hero_id', '=', 'p.featured_hero_id');
            })
            ->where('p.is_public', 1)
            ->when($heroId, fn ($q) => $q->where('p.featured_hero_id', $heroId))
            ->when($min > 0, fn ($q) => $q->where('w.matches', '>=', $min))
            ->select(
                'p.user_id', 'u.username', 'p.tagline',
                'h.id as hero_id', 'h.name as hero_name', 'h.role as hero_role', 'h.image_url as hero_img',
                'b.title as build_title', 'b.items as build_items',
                'w.matches', 'w.wins', 'w.win_rate',
                DB::raw('(SELECT COUNT(*) FROM build_votes v WHERE v.build_id = b.id) AS votes')
            );

        if ($sort === 'matches') {
            $query->orderByRaw('w.matches IS NULL')->orderByDesc('w.matches')->orderByDesc('w.win_rate');
        } elseif ($sort === 'votes') {
            $query->orderByDesc('votes')->orderByDesc('w.win_rate');
        } else {
            $query->orderByRaw('w.win_rate IS NULL')->orderByDesc('w.win_rate')->orderByDesc('w.matches');
        }

        $rows = $query->orderBy('p.id')->paginate(15)->withQueryString();

        // ikon item untuk semua build di halaman ini
        $ids = $rows->getCollection()
            ->flatMap(fn ($r) => json_decode($r->build_items ?? '[]', true) ?: [])
            ->unique()->values()->all();
        $itemMap = Item::whereIn('id', $ids)->get()->keyBy('id');

        $heroOptions = DB::table('user_profiles as p')
            ->join('heroes as h', 'h.id', '=', 'p.featured_hero_id')
            ->where('p.is_public', 1)
            ->distinct()
            ->orderBy('h.name')
            ->get(['h.id', 'h.name']);

        return view('leaderboard.index', [
            'rows'        => $rows,
            'itemMap'     => $itemMap,
            'sort'        => $sort,
            'heroId'      => $heroId,
            'min'         => $min,
            'heroOptions' => $heroOptions,
        ]);
    }
}
