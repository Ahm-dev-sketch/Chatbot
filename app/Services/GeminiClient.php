<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient
{
    public function generate(array $messages, array $options = []): array
    {
        $model  = $options['model'] ?? env('GEMINI_MODEL', 'gemini-2.5-flash');
        $base   = rtrim(env('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $url    = "{$base}/models/{$model}:generateContent";
        $apiKey = env('GEMINI_API_KEY');

        $contents = [];
        foreach ($messages as $m) {
            $contents[] = [
                'role'  => $m['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => (string)$m['content']]],
            ];
        }

        // ✅ Instruksi global: bot selalu balas
        $systemInstruction = [
            'role' => 'user',
            'parts' => [[
                'text' => "Kamu adalah asisten AI ramah.
- Selalu jawab apapun pertanyaan user.
- Jika pertanyaan tidak jelas, minta klarifikasi atau beri jawaban umum.
- Jika pertanyaan sensitif, jawab dengan aman (misalnya menjelaskan kenapa tidak bisa).
- Jika user memberikan kode, jelaskan dulu langkah-langkahnya dengan bahasa sederhana lalu tunjukkan kode bila perlu.
- Jangan pernah memberikan balasan kosong."
            ]],
        ];
        array_unshift($contents, $systemInstruction);

        $payload = [
            'contents'         => $contents,
            'generationConfig' => [
                'temperature'     => $options['temperature'] ?? 0.7,
                'maxOutputTokens' => $options['max_tokens'] ?? 1024,
            ],
        ];

        $start = microtime(true);

        Log::info('Gemini request', ['model' => $model, 'preview' => substr(json_encode($payload), 0, 300)]);

        try {
            $resp = Http::asJson()->post("{$url}?key={$apiKey}", $payload);
            $latency = (int) round((microtime(true) - $start) * 1000);

            if (!$resp->successful()) {
                Log::error('Gemini error', ['status' => $resp->status(), 'body' => $resp->body()]);
                throw new \RuntimeException('Gemini API error: ' . $resp->status());
            }

            $data = $resp->json();
            $text = '';
            foreach ($data['candidates'][0]['content']['parts'] ?? [] as $p) {
                $text .= $p['text'] ?? '';
            }

            // ✅ Fallback anti blank
            $text = trim($text);
            if ($text === '') {
                $text = "⚠️ Maaf, saya tidak bisa memberikan jawaban spesifik.
Namun saya tetap di sini untuk membantu, silakan tanyakan dengan cara lain.";
            }

            Log::info('Gemini response', ['latency_ms' => $latency, 'preview' => substr($text, 0, 200)]);

            return [
                'text'    => $text,
                'latency' => $latency,
                'raw'     => $data,
            ];
        } catch (\Throwable $e) {
            Log::error('Gemini exception', ['error' => $e->getMessage()]);

            // ✅ Fallback kalau request gagal total
            return [
                'text'    => "⚠️ Terjadi kesalahan sistem. Saya tetap di sini untuk membantu, silakan coba lagi.",
                'latency' => 0,
                'raw'     => null,
            ];
        }
    }
}
