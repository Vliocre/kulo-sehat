<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiAssistantConversation;
use App\Models\AiAssistantMessage;
use App\Services\Ai\DeepSeekService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiAssistantController extends Controller
{
    private const NOTICE_UNCONFIGURED = 'Pesan dan gambar tersimpan serta sinkron dengan website. Integrasi model AI belum dikonfigurasi di server, jadi analisis otomatis belum dapat diberikan.';

    public function show(Request $request, DeepSeekService $deepSeek): JsonResponse
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['pengguna', 'dokter'], true), 403);

        $conversation = AiAssistantConversation::with('messages')
            ->where('user_id', $user->id)
            ->first();

        $messages = $conversation
            ? $conversation->messages->map(fn (AiAssistantMessage $msg) => $this->serializeMessage($msg))->values()
            : collect();

        $aiAvailable = $deepSeek->isConfigured();

        return response()->json([
            'success' => true,
            'data' => [
                'ai_available' => $aiAvailable,
                'notice' => $aiAvailable ? null : self::NOTICE_UNCONFIGURED,
                'messages' => $messages,
            ],
        ]);
    }

    public function storeMessage(Request $request, DeepSeekService $deepSeek): JsonResponse
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['pengguna', 'dokter'], true), 403);

        $data = $request->validate([
            'content' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ]);

        $uploads = $request->file('images', []);
        if (! is_array($uploads)) {
            $uploads = [$uploads];
        }
        if ($request->hasFile('image')) {
            $uploads[] = $request->file('image');
        }
        $uploads = array_values(array_filter($uploads));

        $content = trim((string) ($data['content'] ?? ''));

        if ($content === '' && $uploads === []) {
            throw ValidationException::withMessages([
                'content' => 'Tulis pesan atau lampirkan setidaknya satu gambar.',
            ]);
        }

        $conversation = AiAssistantConversation::firstOrCreate(['user_id' => $user->id]);
        $paths = [];

        try {
            foreach ($uploads as $upload) {
                $path = $upload->store('ai-assistant/'.$user->id, 'local');
                if (! $path) {
                    throw new \RuntimeException('Gambar gagal disimpan.');
                }
                $paths[] = $path;
            }

            $message = $conversation->messages()->create([
                'role' => 'user',
                'content' => $content,
                'images' => $paths,
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($paths);
            throw $exception;
        }

        $aiAvailable = $deepSeek->isConfigured();
        $assistantMessage = null;
        $notice = self::NOTICE_UNCONFIGURED;

        if ($aiAvailable) {
            $replyText = $deepSeek->generateReply($conversation);
            if ($replyText !== null) {
                $assistantMessage = $conversation->messages()->create([
                    'role' => 'assistant',
                    'content' => $replyText,
                    'images' => [],
                ]);
                $notice = '';
            } else {
                $notice = 'Pesan tersimpan, namun Alice AI sedang tidak merespons. Silakan coba lagi sebentar.';
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => $this->serializeMessage($message),
                'reply' => $assistantMessage ? $this->serializeMessage($assistantMessage) : null,
                'ai_available' => $aiAvailable,
                'notice' => $notice,
            ],
        ], 201);
    }

    public function reset(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['pengguna', 'dokter'], true), 403);

        $paths = DB::transaction(function () use ($user) {
            $conversation = AiAssistantConversation::with('messages')
                ->where('user_id', $user->id)
                ->first();

            if (! $conversation) {
                return [];
            }

            $allPaths = $conversation->messages
                ->flatMap(static fn (AiAssistantMessage $m) => is_array($m->images) ? $m->images : [])
                ->filter()
                ->values()
                ->all();

            $conversation->messages()->delete();

            return $allPaths;
        });

        if ($paths !== []) {
            Storage::disk('local')->delete($paths);
        }

        return response()->json([
            'success' => true,
            'message' => 'Riwayat percakapan Alice AI berhasil direset.',
        ]);
    }

    public function image(Request $request, AiAssistantMessage $message, int $image): StreamedResponse
    {
        abort_unless(
            $message->conversation()->where('user_id', $request->user()->id)->exists(),
            404
        );

        $path = $message->images[$image] ?? null;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    /** @return array<string, mixed> */
    private function serializeMessage(AiAssistantMessage $message): array
    {
        $images = is_array($message->images) ? $message->images : [];

        return [
            'id' => $message->id,
            'role' => $message->role,
            'content' => $message->content ?? '',
            'images' => collect($images)
                ->map(fn ($path, $index) => url("/api/ai-assistant/messages/{$message->id}/images/{$index}"))
                ->values(),
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }
}
