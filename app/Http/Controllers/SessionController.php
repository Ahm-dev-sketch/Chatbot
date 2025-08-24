<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SessionController extends Controller
{
    public function reset(Request $request)
    {
        $session = ChatSession::create([
            'id'      => Str::uuid()->toString(),
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message'    => 'Percakapan baru dibuat',
            'session_id' => $session->id,
        ]);
    }

    public function destroy(Request $request, ChatSession $session)
    {
        if ($session->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $session->delete();
        return response()->json(['message' => 'Percakapan dihapus']);
    }

    public function index(Request $request)
    {
        $sessions = ChatSession::where('user_id', $request->user()->id)
            ->latest()
            ->get(['id', 'title', 'created_at']);

        return response()->json($sessions);
    }

    public function show(Request $request, ChatSession $session)
    {
        if ($session->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'id'       => $session->id,
            'title'    => $session->title,
            'messages' => $session->messages()
                ->orderBy('id')
                ->get(['role', 'content', 'created_at']),
        ]);
    }
}
