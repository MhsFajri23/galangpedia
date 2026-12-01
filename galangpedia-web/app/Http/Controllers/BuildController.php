<?php

namespace App\Http\Controllers;

use App\Models\BuildVote;
use App\Models\Hero;
use App\Models\Item;
use App\Models\UserBuild;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuildController extends Controller
{
    /** Leaderboard build: diurutkan dari jumlah vote terbanyak. Bisa dilihat tanpa login. */
    public function index(Request $request)
    {
        $heroId = $request->integer('hero') ?: null;
        $uid    = $request->user()?->getAuthIdentifier();

        $builds = UserBuild::query()
            ->with(['user:id,username', 'hero:id,name,role,image_url'])
            ->withCount('votes')
            ->when($heroId, fn ($q) => $q->where('hero_id', $heroId))
            ->orderByDesc('votes_count')
            ->orderByDesc('updated_at')
            ->paginate(10)
            ->withQueryString();

        $pageBuilds = $builds->getCollection();

        $itemIds = $pageBuilds->pluck('items')->flatten()->unique()->values()->all();
        $itemMap = Item::whereIn('id', $itemIds)->get()->keyBy('id');

        $votedIds = $uid
            ? BuildVote::where('user_id', $uid)->whereIn('build_id', $pageBuilds->pluck('id'))->pluck('build_id')->all()
            : [];

        // build milik user ini, dipakai untuk mengisi form otomatis saat hero dipilih
        $myBuilds = $uid
            ? UserBuild::where('user_id', $uid)->get()->mapWithKeys(fn ($b) => [
                $b->hero_id => ['title' => $b->title, 'items' => $b->items ?? [], 'note' => $b->note],
            ])
            : collect();

        return view('builds.index', [
            'builds'   => $builds,
            'itemMap'  => $itemMap,
            'votedIds' => $votedIds,
            'heroId'   => $heroId,
            'heroes'   => Hero::orderBy('name')->get(['id', 'name', 'role', 'image_url']),
            'items'    => Item::orderBy('category')->orderBy('name')->get(['id', 'name', 'category', 'price', 'image_url']),
            'myBuilds' => $myBuilds,
        ]);
    }

    /** Simpan build favorit. Satu user = satu build per hero (kirim lagi untuk memperbarui). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'hero_id' => ['required', 'integer', 'exists:heroes,id'],
            'title'   => ['required', 'string', 'max:80'],
            'items'   => ['required', 'array', 'min:1', 'max:6'],
            'items.*' => ['integer', 'distinct', 'exists:items,id'],
            'note'    => ['nullable', 'string', 'max:500'],
        ], [
            'items.required' => 'Pilih minimal 1 item untuk build-mu.',
            'items.min'      => 'Pilih minimal 1 item untuk build-mu.',
        ]);

        UserBuild::updateOrCreate(
            ['user_id' => $request->user()->getAuthIdentifier(), 'hero_id' => $data['hero_id']],
            [
                'title' => trim($data['title']),
                'items' => array_map('intval', array_values($data['items'])),
                'note'  => filled($data['note'] ?? null) ? trim($data['note']) : null,
            ]
        );

        return redirect()
            ->route('builds.index', ['hero' => $data['hero_id']])
            ->with('status', 'Build-mu sudah tampil di leaderboard.');
    }

    /** Vote / batal vote. Tidak boleh vote build sendiri. */
    public function vote(Request $request, UserBuild $build)
    {
        $uid = $request->user()->getAuthIdentifier();

        if ((int) $build->user_id === (int) $uid) {
            return response()->json(['message' => 'Kamu tidak bisa vote build-mu sendiri.'], 422);
        }

        $exists = BuildVote::where('build_id', $build->id)->where('user_id', $uid)->exists();

        if ($exists) {
            BuildVote::where('build_id', $build->id)->where('user_id', $uid)->delete();
        } else {
            BuildVote::create(['build_id' => $build->id, 'user_id' => $uid, 'created_at' => now()]);
        }

        return response()->json([
            'voted' => ! $exists,
            'votes' => BuildVote::where('build_id', $build->id)->count(),
        ]);
    }

    /** Pemilik build atau admin boleh menghapus. */
    public function destroy(Request $request, UserBuild $build)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || (int) $build->user_id === (int) $user->getAuthIdentifier(), 403);

        DB::transaction(function () use ($build) {
            BuildVote::where('build_id', $build->id)->delete();
            $build->delete();
        });

        return back()->with('status', 'Build dihapus.');
    }
}
