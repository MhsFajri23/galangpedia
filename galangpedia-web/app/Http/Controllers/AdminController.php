<?php

namespace App\Http\Controllers;

use App\Models\BuildVote;
use App\Models\EmailOtp;
use App\Models\FavoriteHero;
use App\Models\Hero;
use App\Models\Item;
use App\Models\User;
use App\Models\UserBuild;
use App\Models\WinrateLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\Models\UserProfile;

class AdminController extends Controller
{
    public const ROLES = ['admin', 'editor', 'user'];

    public function dashboard()
    {
        $stats = [
            'users'     => User::count(),
            'admins'    => User::where('role', 'admin')->count(),
            'new_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'heroes'    => Hero::count(),
            'items'     => Item::count(),
            'builds'    => UserBuild::count(),
            'votes'     => BuildVote::count(),
            'favorites' => FavoriteHero::count(),
            'winrates'  => WinrateLog::count(),
        ];

        $topHeroes = DB::table('favorite_heroes as f')
            ->join('heroes as h', 'h.id', '=', 'f.hero_id')
            ->select('h.id', 'h.name', 'h.image_url', DB::raw('COUNT(*) as total'))
            ->groupBy('h.id', 'h.name', 'h.image_url')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topBuilds = UserBuild::with(['user:id,username', 'hero:id,name'])
            ->withCount('votes')
            ->orderByDesc('votes_count')
            ->limit(5)
            ->get();

        $users = User::orderByDesc('id')->paginate(10, ['*'], 'users')->withQueryString();

        $builds = UserBuild::with(['user:id,username', 'hero:id,name'])
            ->withCount('votes')
            ->orderByDesc('id')
            ->paginate(8, ['*'], 'builds')
            ->withQueryString();

        return view('admin.dashboard', [
            'stats'     => $stats,
            'topHeroes' => $topHeroes,
            'topBuilds' => $topBuilds,
            'users'     => $users,
            'builds'    => $builds,
            'roles'     => self::ROLES,
        ]);
    }

    public function updateRole(Request $request, int $user)
    {
        $target = User::findOrFail($user);
        $data   = $request->validate(['role' => ['required', Rule::in(self::ROLES)]]);

        if ((int) $target->id === (int) $request->user()->id) {
            return back()->withErrors(['role' => 'Kamu tidak bisa mengubah role akunmu sendiri.']);
        }

        $target->role = $data['role'];
        $target->save();

        return back()->with('status', "Role {$target->username} diubah menjadi {$data['role']}.");
    }

    public function destroyUser(Request $request, int $user)
    {
        $target = User::findOrFail($user);

        if ((int) $target->id === (int) $request->user()->id) {
            return back()->withErrors(['role' => 'Kamu tidak bisa menghapus akunmu sendiri.']);
        }

        DB::transaction(function () use ($target) {
            $buildIds = UserBuild::where('user_id', $target->id)->pluck('id');

            BuildVote::whereIn('build_id', $buildIds)->delete();   // vote untuk build miliknya
            BuildVote::where('user_id', $target->id)->delete();    // vote yang dia berikan
            UserBuild::where('user_id', $target->id)->delete();
            FavoriteHero::where('user_id', $target->id)->delete();
            UserProfile::where('user_id', $target->id)->delete();
            WinrateLog::where('user_id', $target->id)->delete();
            EmailOtp::where('email', $target->email)->delete();

            // tabel lama milik seed (komentar hero) bisa punya foreign key ke users
            if (Schema::hasTable('hero_comments')) {
                DB::table('hero_comments')->where('user_id', $target->id)->delete();
            }
            $target->delete();
        });

        return back()->with('status', "Akun {$target->username} dihapus.");
    }
}
