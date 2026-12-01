<?php

namespace App\Services\Ai;

use App\Models\AiAssistantConversation;
use App\Models\AiAssistantMessage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeepSeekService
{
    public function isConfigured(): bool
    {
        return filled(config('services.deepseek.api_key'));
    }

    public function generateReply(AiAssistantConversation $conversation): ?string
    {
        $apiKey = (string) config('services.deepseek.api_key', '');
        if ($apiKey === '') {
            return null;
        }

        $baseUrl = rtrim((string) config('services.deepseek.base_url', 'https://api.deepseek.com'), '/');
        $model = (string) config('services.deepseek.model', 'deepseek-chat');

        $history = $conversation->messages()
            ->latest('id')
            ->limit(12)
            ->get()
            ->reverse()
            ->values();

        $messages = [[
            'role' => 'system',
            'content' => 'Kamu adalah Alice, asisten informasi kesehatan Helavio berbahasa Indonesia yang ramah, ringkas, dan jelas. Berikan panduan awal yang aman, sarankan konsultasi dokter atau IGD bila ada tanda bahaya, dan ingatkan bahwa informasi ini bukan pengganti diagnosis dokter. Jika pengguna melampirkan gambar tanpa deskripsi teks, jelaskan dengan jujur bahwa kamu belum dapat membaca isi gambar secara langsung dan minta pengguna menuliskan nama obat, dosis, atau angka hasil labnya.',
        ]];

        /** @var AiAssistantMessage $msg */
        foreach ($history as $msg) {
            $role = $msg->role === 'assistant' ? 'assistant' : 'user';
            $text = trim((string) ($msg->content ?? ''));
            $imageCount = is_array($msg->images) ? count($msg->images) : 0;

            if ($imageCount > 0) {
                $note = "[Pengguna melampirkan {$imageCount} foto]";
                $text = $text !== '' ? "{$text}\n\n{$note}" : $note;
            }

            if ($text !== '') {
                $messages[] = [
                    'role' => $role,
                    'content' => $text,
                ];
            }
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(25)
                ->post("{$baseUrl}/chat/completions", [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.4,
                    'max_tokens' => 900,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('DeepSeek connection error: '.$exception->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning('DeepSeek API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $content = trim((string) data_get($response->json(), 'choices.0.message.content', ''));

        return $content !== '' ? $content : null;
    }
}
