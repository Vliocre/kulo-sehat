<?php

namespace App\Services\Ai;

use App\Models\AiAssistantConversation;
use App\Models\AiAssistantMessage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
        $textModel = (string) config('services.deepseek.model', 'deepseek-chat');
        $visionModel = (string) config('services.deepseek.vision_model', 'deepseek-flash');

        $history = $conversation->messages()
            ->reorder('id', 'desc')
            ->limit(12)
            ->get()
            ->reverse()
            ->values();

        if ($history->isEmpty()) {
            return null;
        }

        $lastIndex = $history->count() - 1;
        $hasVisionImages = false;

        $messages = [[
            'role' => 'system',
            'content' => 'Kamu adalah Alice, asisten informasi kesehatan Helavio berbahasa Indonesia yang ramah, ringkas, dan praktis. Langsung jawab pertanyaan atau keluhan terbaru pengguna tanpa mengulang sapaan perkenalan panjang. Jika pengguna melampirkan foto (misalnya keluhan kulit, luka, ruam, kemasan obat, atau hasil lab), amati gambar tersebut dengan cermat lalu jelaskan: (1) apa yang tampak secara umum pada gambar, (2) beberapa kemungkinan penyebab yang umum secara hati-hati tanpa memvonis diagnosis pasti, (3) langkah perawatan awal yang aman di rumah, dan (4) tanda bahaya kapan harus segera periksa ke dokter atau IGD. Akhiri secara singkat bahwa ini informasi awal dan bukan pengganti pemeriksaan dokter. Hindari penggunaan em dash.',
        ]];

        /** @var AiAssistantMessage $msg */
        foreach ($history as $idx => $msg) {
            $role = $msg->role === 'assistant' ? 'assistant' : 'user';
            $text = trim((string) ($msg->content ?? ''));
            $imagePaths = is_array($msg->images) ? array_values(array_filter($msg->images)) : [];

            if ($idx === $lastIndex && $role === 'user' && $imagePaths !== []) {
                $imageParts = $this->encodeImagesForVision($imagePaths);
                if ($imageParts !== []) {
                    $hasVisionImages = true;
                    $promptText = $text !== ''
                        ? $text
                        : 'Tolong amati dan bantu jelaskan foto kesehatan/obat/hasil lab yang saya kirim ini.';
                    $messages[] = [
                        'role' => 'user',
                        'content' => array_merge(
                            [['type' => 'text', 'text' => $promptText]],
                            $imageParts
                        ),
                    ];
                    continue;
                }
            }

            if ($imagePaths !== []) {
                $count = count($imagePaths);
                $note = "[Pengguna melampirkan {$count} foto sebelumnya]";
                $text = $text !== '' ? "{$text}\n\n{$note}" : $note;
            }

            if ($text !== '') {
                $messages[] = [
                    'role' => $role,
                    'content' => $text,
                ];
            }
        }

        $payload = [
            'model' => $hasVisionImages ? $visionModel : $textModel,
            'messages' => $messages,
            'temperature' => 0.4,
            'max_tokens' => 950,
        ];

        if ($hasVisionImages) {
            $payload['thinking'] = ['type' => 'disabled'];
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout($hasVisionImages ? 45 : 25)
                ->post("{$baseUrl}/chat/completions", $payload);
        } catch (ConnectionException $exception) {
            Log::warning('DeepSeek connection error: '.$exception->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning('DeepSeek API error', [
                'model' => $payload['model'],
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $content = trim((string) data_get($response->json(), 'choices.0.message.content', ''));

        return $content !== '' ? $content : null;
    }

    /**
     * @param  list<string>  $paths
     * @return list<array<string, mixed>>
     */
    private function encodeImagesForVision(array $paths): array
    {
        $parts = [];
        $disk = Storage::disk('local');

        foreach (array_slice($paths, 0, 4) as $path) {
            if (! $disk->exists($path)) {
                continue;
            }

            $bytes = $disk->get($path);
            if ($bytes === null || $bytes === '') {
                continue;
            }

            $detectedMime = null;
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo !== false) {
                    $mimeCheck = finfo_buffer($finfo, $bytes);
                    finfo_close($finfo);
                    if (is_string($mimeCheck) && str_starts_with($mimeCheck, 'image/')) {
                        $detectedMime = $mimeCheck;
                    }
                }
            }

            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $mime = $detectedMime ?? match ($ext) {
                'png' => 'image/png',
                'webp' => 'image/webp',
                'gif' => 'image/gif',
                default => 'image/jpeg',
            };

            $parts[] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => 'data:'.$mime.';base64,'.base64_encode($bytes),
                    'detail' => 'high',
                ],
            ];
        }

        return $parts;
    }
}
