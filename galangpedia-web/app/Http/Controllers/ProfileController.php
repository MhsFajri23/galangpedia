<?php

namespace App\Http\Controllers;

use App\Models\BuildVote;
use App\Models\FavoriteHero;
use App\Models\Hero;
use App\Models\Item;
use App\Models\User;
use App\Models\UserBuild;
use App\Models\UserProfile;
use App\Models\WinrateLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /** Kartu profil pemain lain (publik). Pemilik boleh melihat kartunya sendiri walau belum tampil di leaderboard. */
    public function show(Request $request, User $user)
    {
        $profile = UserProfile::where('user_id', $user->id)->first();
        $isOwner = $request->user() && (int) $request->user()->id === (int) $user->id;

        abort_unless($isOwner || ($profile && $profile->is_public && $profile->featured_hero_id), 404);

        return view('profile.show', $this->cardData($user, $profile) + ['isOwner' => $isOwner]);
    }

    /** Halaman pengaturan kartu profil milik sendiri. */
    public function edit(Request $request)
    {
        $user    = $request->user();
        $profile = UserProfile::where('user_id', $user->id)->first();

        $favorites = Hero::whereIn('id', FavoriteHero::where('user_id', $user->id)->pluck('hero_id'))
            ->orderBy('name')
            ->get(['id', 'name', 'role', 'image_url']);

        $buildHeroIds = UserBuild::where('user_id', $user->id)->pluck('hero_id')->map(fn ($v) => (int) $v)->all();

        // catatan win rate terbaru per hero (untuk keterangan di daftar pilihan)
        $latestByHero = WinrateLog::where('user_id', $user->id)->orderBy('id')->get()
            ->groupBy('hero_id')->map(fn ($g) => $g->last());

        return view('profile.edit', $this->cardData($user, $profile) + [
            'favorites'    => $favorites,
            'buildHeroIds' => $buildHeroIds,
            'latestByHero' => $latestByHero,
        ]);
    }

    public function update(Request $request)
    {
        $uid = $request->user()->id;

        $data = $request->validate([
            'featured_hero_id' => ['nullable', 'integer', Rule::exists('favorite_heroes', 'hero_id')->where('user_id', $uid)],
            'tagline'          => ['nullable', 'string', 'max:60'],
        ], [
            'featured_hero_id.exists' => 'Hero harus dipilih dari daftar hero favoritmu.',
        ]);

        UserProfile::updateOrCreate(
            ['user_id' => $uid],
            [
                'featured_hero_id' => $data['featured_hero_id'] ?? null,
                'tagline'          => filled($data['tagline'] ?? null) ? trim($data['tagline']) : null,
                'is_public'        => $request->boolean('is_public'),
            ]
        );

        return redirect()->route('players.show', $uid)->with('status', 'Kartu profil diperbarui.');
    }

    /** Kumpulkan semua data yang dipakai kartu profil (partial profile/_card). */
    private function cardData(User $user, ?UserProfile $profile): array
    {
        $hero    = $profile && $profile->featured_hero_id ? Hero::find($profile->featured_hero_id) : null;
        $build   = null;
        $itemMap = collect();
        $logs    = collect();

        if ($hero) {
            $build = UserBuild::where('user_id', $user->id)->where('hero_id', $hero->id)->withCount('votes')->first();
            if ($build) {
                $itemMap = Item::whereIn('id', $build->items ?? [])->get()->keyBy('id');
            }
            $logs = WinrateLog::where('user_id', $user->id)->where('hero_id', $hero->id)
                ->orderBy('created_at')->orderBy('id')->get();
        }

        return [
            'owner'      => $user,
            'profile'    => $profile,
            'hero'       => $hero,
            'build'      => $build,
            'itemMap'    => $itemMap,
            'logs'       => $logs,
            'latest'     => $logs->last(),
            'favCount'   => FavoriteHero::where('user_id', $user->id)->count(),
            'totalVotes' => BuildVote::whereIn('build_id', UserBuild::where('user_id', $user->id)->pluck('id'))->count(),
        ];
    }
}
