<?php
// app/Http/Controllers/DraftController.php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class DraftController extends Controller
{
    public const HERO_CACHE_KEY = 'draft.heroes.v3';

    private function api()
    {
        return Http::baseUrl(config('services.draft.url'))->timeout(5)->acceptJson();
    }

    private function unreachable(): JsonResponse
    {
        return response()->json([
            'detail' => 'Service simulasi draft (Python) belum aktif atau tidak dapat dihubungi.',
        ], 503);
    }

    private function forward($res): JsonResponse
    {
        return response()->json(
            $res->json() ?? ['detail' => 'Service draft mengembalikan respons tidak valid.'],
            $res->status()
        );
    }

    public function index()
    {
        return view('draft');
    }

    public function heroes()
    {
        $cached = Cache::get(self::HERO_CACHE_KEY);
        if (is_array($cached) && count($cached) > 0) {
            return response()->json($cached);
        }

        try {
            $res = $this->api()->get('/heroes');
        } catch (ConnectionException) {
            return $this->unreachable();
        }

        $heroes = $res->json();
        if ($res->successful() && is_array($heroes) && count($heroes) > 0 && $res->header('X-Draft-Source') === 'database') {
            Cache::put(self::HERO_CACHE_KEY, $heroes, 3600);
        }

        return $this->forward($res);
    }

    public function items()
    {
        try {
            return $this->forward($this->api()->get('/items'));
        } catch (ConnectionException) {
            return $this->unreachable();
        }
    }

    public function builds(Request $request)
    {
        try {
            return $this->forward($this->api()->get('/builds', ['hero' => (string) $request->query('hero', '')]));
        } catch (ConnectionException) {
            return $this->unreachable();
        }
    }

    public function encyclopedia()
    {
        try {
            return $this->forward($this->api()->get('/encyclopedia/heroes'));
        } catch (ConnectionException) {
            return $this->unreachable();
        }
    }

    public function encyclopediaHero(int $id)
    {
        try {
            return $this->forward($this->api()->get('/encyclopedia/heroes/' . $id));
        } catch (ConnectionException) {
            return $this->unreachable();
        }
    }

    public function analyze(Request $request)
    {
        $data = $request->validate([
            'first_pick' => 'required|boolean',
            'picks'      => 'array|max:10',
            'picks.*'    => 'string|distinct',
        ]);
        $data['picks'] = $data['picks'] ?? [];

        try {
            return $this->forward($this->api()->post('/analyze', $data));
        } catch (ConnectionException) {
            return $this->unreachable();
        }
    }
}
