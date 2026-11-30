<?php
// app/Http/Controllers/DraftController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class DraftController extends Controller
{
    private function api()
    {
        return Http::baseUrl(config('services.draft.url'))->timeout(5)->acceptJson();
    }

    public function index()
    {
        return view('draft');
    }

    public function heroes()
    {
        return Cache::remember('draft.heroes.v2', 3600, fn () => $this->api()->get('/heroes')->json());
    }

    public function items()
    {
        $res = $this->api()->get('/items');

        return response()->json($res->json(), $res->status());
    }

    public function builds(Request $request)
    {
        $res = $this->api()->get('/builds', ['hero' => (string) $request->query('hero', '')]);

        return response()->json($res->json(), $res->status());
    }

    public function encyclopedia()
    {
        $res = $this->api()->get('/encyclopedia/heroes');

        return response()->json($res->json(), $res->status());
    }

    public function encyclopediaHero(int $id)
    {
        $res = $this->api()->get('/encyclopedia/heroes/' . $id);

        return response()->json($res->json(), $res->status());
    }

    public function analyze(Request $request)
    {
        $data = $request->validate([
            'first_pick' => 'required|boolean',
            'picks'      => 'array|max:10',
            'picks.*'    => 'string|distinct',
        ]);
        $data['picks'] = $data['picks'] ?? [];

        $res = $this->api()->post('/analyze', $data);

        return response()->json($res->json(), $res->status());
    }
}
