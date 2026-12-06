<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'messages'           => 'required|array|min:1|max:20',
            'messages.*.role'    => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:1000',
        ]);

        try {
            $res = Http::baseUrl(config('services.draft.url'))
                ->timeout(30)->acceptJson()
                ->post('/chat', $data);
        } catch (ConnectionException $e) {
            return response()->json(['detail' => 'Service chatbot belum menyala'], 503);
        }

        return response()->json($res->json(), $res->status());
    }
}