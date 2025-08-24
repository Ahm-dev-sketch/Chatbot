<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Services\GeminiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function send(Request $request, GeminiClient $gemini)
    {
        $data = $request->validate([
            'message'    => 'required|string',
            'session_id' => 'nullable|uuid',
        ]);

        // cari session lama / buat baru
        $session = $data['session_id']
            ? ChatSession::where('id', $data['session_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail()
            : ChatSession::create([
                'id'      => Str::uuid()->toString(),
                'user_id' => $request->user()->id,
                'title'   => null,
                'model'   => env('GEMINI_MODEL', 'gemini-1.5-flash'),
            ]);

        // simpan pesan user
        ChatMessage::create([
            'chat_session_id' => $session->id,
            'role'            => 'user',
            'content'         => $data['message'],
        ]);

        // ambil history (40 pesan terakhir)
        $history = $session->messages()
            ->orderBy('id')
            ->take(40)
            ->get(['role', 'content'])
            ->map(fn($m) => $m->toArray())
            ->all();

        // panggil Gemini
        $result = $gemini->generate($history);

        // simpan jawaban
        $assistantMsg = ChatMessage::create([
            'chat_session_id' => $session->id,
            'role'            => 'assistant',
            'content'         => $result['text'],
            'latency_ms'      => $result['latency'],
            'meta'            => ['provider' => 'gemini'],
        ]);

        // isi title otomatis kalau belum ada
        if (!$session->title) {
            $first = $session->messages()->where('role', 'user')->orderBy('id')->first();
            if ($first) {
                $session->title = Str::limit(preg_replace('/\s+/', ' ', $first->content), 50, '…');
                $session->save();
            }
        }

        return response()->json([
            'session_id' => $session->id,
            'message'    => [
                'id'      => $assistantMsg->id,
                'role'    => 'assistant',
                'content' => $assistantMsg->content,
            ],
        ]);
    }
}
