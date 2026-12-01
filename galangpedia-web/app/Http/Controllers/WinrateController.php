<?php

namespace App\Http\Controllers;

use App\Models\FavoriteHero;
use App\Models\Hero;
use App\Models\WinrateLog;
use Illuminate\Http\Request;

class WinrateController extends Controller
{
    public function index(Request $request)
    {
        $uid    = $request->user()->getAuthIdentifier();
        $heroes = Hero::orderBy('name')->get(['id', 'name', 'role', 'image_url']);

        // hero awal: ?hero=ID -> hero favorit pertama -> hero pertama
        $selected = $request->integer('hero');
        if (! $selected || ! $heroes->contains('id', $selected)) {
            $fav      = FavoriteHero::where('user_id', $uid)->orderBy('created_at')->value('hero_id');
            $selected = $fav ?: optional($heroes->first())->id;
        }

        $favIds = FavoriteHero::where('user_id', $uid)->pluck('hero_id')->map(fn ($v) => (int) $v)->all();

        return view('winrate.index', [
            'heroes'   => $heroes,
            'selected' => (int) $selected,
            'favIds'   => $favIds,
        ]);
    }

    /** Riwayat catatan win rate satu hero (untuk grafik & tabel), urut dari terlama. */
    public function history(Request $request, int $hero)
    {
        $rows = WinrateLog::where('user_id', $request->user()->getAuthIdentifier())
            ->where('hero_id', $hero)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(fn (WinrateLog $l) => [
                'id'       => $l->id,
                'matches'  => $l->matches,
                'wins'     => $l->wins,
                'win_rate' => round($l->win_rate, 2),
                'label'    => $l->created_at->format('d M H:i'),
                'at'       => $l->created_at->format('d M Y, H:i'),
            ]);

        return response()->json($rows);
    }

    /** Setiap kali disimpan = satu catatan baru (tidak menimpa yang lama). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'hero_id'  => ['required', 'integer', 'exists:heroes,id'],
            'matches'  => ['required', 'integer', 'min:1', 'max:100000'],
            'win_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'matches.min' => 'Total match minimal 1.',
        ]);

        $matches = (int) $data['matches'];
        $rate    = round((float) $data['win_rate'], 2);
        $wins    = (int) round($matches * $rate / 100);

        $log = WinrateLog::create([
            'user_id'    => $request->user()->getAuthIdentifier(),
            'hero_id'    => (int) $data['hero_id'],
            'matches'    => $matches,
            'wins'       => $wins,
            'win_rate'   => $rate,
            'created_at' => now(),
        ]);

        return response()->json(['id' => $log->id, 'wins' => $wins], 201);
    }

    public function destroy(Request $request, int $log)
    {
        WinrateLog::where('id', $log)
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->delete();

        return response()->json(['ok' => true]);
    }
}
