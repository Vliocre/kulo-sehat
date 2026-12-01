<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use App\Models\KeluhanPremium;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PremiumChatController extends Controller
{
    public function doctors(Request $request): JsonResponse
    {
        $user = $request->user();

        $doctors = User::query()
            ->where('role', 'dokter')
            ->where('doctor_verification_status', 'approved')
            ->select('id', 'name', 'specialty', 'workplace', 'about')
            ->orderBy('name')
            ->get()
            ->map(static fn (User $doc) => [
                'id' => $doc->id,
                'name' => $doc->name,
                'specialty' => $doc->specialty ?: 'Dokter Umum',
                'workplace' => $doc->workplace,
                'about' => $doc->about,
            ])
            ->values();

        $activeConversation = Keluhan::query()
            ->where('user_id', $user->id)
            ->where('jenis', 'premium')
            ->whereIn('premium_status', ['requested', 'active'])
            ->latest('id')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'is_premium' => $user->hasActivePremium(),
                'premium_until' => $user->premium_until?->toIso8601String(),
                'active_conversation_id' => $activeConversation?->id,
                'active_doctor_id' => $activeConversation?->doctor_id,
                'doctors' => $doctors,
            ],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Keluhan::with([
            'doctor:id,name,specialty,workplace',
            'user:id,name,email',
            'pesanPremium.sender:id,name,role',
        ])
            ->where('jenis', 'premium')
            ->latest('updated_at');

        if ($user->isApprovedDoctor()) {
            $query->where('doctor_id', $user->id);
        } else {
            $query->where('user_id', $user->id);
        }

        $conversations = $query->limit(30)->get()
            ->map(fn (Keluhan $item) => $this->serializeConversationSummary($item, $user))
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'is_premium' => $user->hasActivePremium(),
                'premium_until' => $user->premium_until?->toIso8601String(),
                'conversations' => $conversations,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'pengguna', 403, 'Hanya akun pengguna yang dapat memulai konsultasi Premium.');

        if (! $user->hasActivePremium()) {
            return response()->json([
                'success' => false,
                'message' => 'Aktifkan Helavio Premium terlebih dahulu sebelum memulai konsultasi dokter.',
                'requires_premium' => true,
            ], 403);
        }

        $data = $request->validate([
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'judul' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $doctor = User::query()
            ->where('role', 'dokter')
            ->where('doctor_verification_status', 'approved')
            ->find($data['doctor_id']);

        if (! $doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Dokter tidak ditemukan atau belum terverifikasi.',
            ], 404);
        }

        $imagePath = $request->file('gambar')?->store('keluhan-premium', 'local');

        try {
            $keluhan = DB::transaction(function () use ($data, $doctor, $user, $imagePath) {
                User::lockForUpdate()->findOrFail($user->id);

                $existing = Keluhan::query()
                    ->where('user_id', $user->id)
                    ->where('jenis', 'premium')
                    ->whereIn('premium_status', ['requested', 'active'])
                    ->first();

                if ($existing) {
                    throw ValidationException::withMessages([
                        'premium' => 'Selesaikan konsultasi premium yang aktif sebelum memulai konsultasi baru.',
                    ]);
                }

                $keluhan = Keluhan::create([
                    'user_id' => $user->id,
                    'doctor_id' => $doctor->id,
                    'jenis' => 'premium',
                    'judul' => $data['judul'],
                    'isi' => $data['pesan'],
                    'status' => 'menunggu',
                    'premium_status' => 'requested',
                ]);

                $keluhan->pesanPremium()->create([
                    'sender_id' => $user->id,
                    'pesan' => $data['pesan'],
                    'gambar' => $imagePath,
                ]);

                return $keluhan;
            });
        } catch (\Throwable $exception) {
            if ($imagePath) {
                Storage::disk('local')->delete($imagePath);
            }

            throw $exception;
        }

        $keluhan->load(['doctor:id,name,specialty,workplace', 'user:id,name,email', 'pesanPremium.sender:id,name,role']);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan konsultasi berhasil dikirim. Ruang percakapan Anda telah dibuat.',
            'data' => $this->serializeConversationDetail($keluhan, $user),
        ], 201);
    }

    public function show(Request $request, Keluhan $keluhan): JsonResponse
    {
        $this->authorizeParticipant($request, $keluhan);
        $user = $request->user();

        KeluhanPremium::query()
            ->where('keluhan_id', $keluhan->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        $keluhan->load(['doctor:id,name,specialty,workplace', 'user:id,name,email', 'pesanPremium.sender:id,name,role']);

        return response()->json([
            'success' => true,
            'data' => $this->serializeConversationDetail($keluhan, $user),
        ]);
    }

    public function sendMessage(Request $request, Keluhan $keluhan): JsonResponse
    {
        $this->authorizeParticipant($request, $keluhan);
        $user = $request->user();

        if (! $keluhan->user?->hasActivePremium()) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Premium pasien tidak aktif. Percakapan hanya dapat dibaca.',
            ], 403);
        }

        $canSendWhileWaiting = $keluhan->premium_status === 'requested'
            && $keluhan->user_id === $user->id;

        if ($keluhan->premium_status !== 'active' && ! $canSendWhileWaiting) {
            return response()->json([
                'success' => false,
                'message' => 'Percakapan ini tidak sedang aktif.',
            ], 409);
        }

        $data = $request->validate([
            'pesan' => ['nullable', 'required_without:gambar', 'string', 'max:5000'],
            'gambar' => ['nullable', 'required_without:pesan', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $request->file('gambar')?->store('keluhan-premium', 'local');

        try {
            $message = $keluhan->pesanPremium()->create([
                'sender_id' => $user->id,
                'pesan' => trim((string) ($data['pesan'] ?? '')),
                'gambar' => $imagePath,
            ]);
            $keluhan->touch();
        } catch (\Throwable $exception) {
            if ($imagePath) {
                Storage::disk('local')->delete($imagePath);
            }

            throw $exception;
        }

        $message->load('sender:id,name,role');

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim.',
            'data' => $this->serializeMessage($keluhan, $message, $user),
        ], 201);
    }

    public function close(Request $request, Keluhan $keluhan): JsonResponse
    {
        $this->authorizeParticipant($request, $keluhan);

        DB::transaction(function () use ($keluhan) {
            $locked = Keluhan::lockForUpdate()->findOrFail($keluhan->id);
            abort_unless($locked->premium_status === 'active', 409, 'Konsultasi ini sudah tidak aktif.');
            $locked->update([
                'premium_status' => 'closed',
                'premium_ended_at' => now(),
            ]);
        });

        $fresh = $keluhan->fresh(['doctor:id,name,specialty,workplace', 'user:id,name,email', 'pesanPremium.sender:id,name,role']);

        return response()->json([
            'success' => true,
            'message' => 'Konsultasi telah diselesaikan. Riwayat percakapan tetap tersimpan.',
            'data' => $this->serializeConversationDetail($fresh, $request->user()),
        ]);
    }

    public function attachment(Request $request, Keluhan $keluhan, KeluhanPremium $message): StreamedResponse
    {
        $user = $request->user();
        abort_unless(
            $keluhan->isPremium()
            && ($user->isAdmin() || $keluhan->user_id === $user->id || $keluhan->doctor_id === $user->id),
            403
        );
        abort_unless($message->keluhan_id === $keluhan->id && $message->gambar, 404);
        abort_unless(Storage::disk('local')->exists($message->gambar), 404);

        return Storage::disk('local')->response($message->gambar);
    }

    private function authorizeParticipant(Request $request, Keluhan $keluhan): void
    {
        $userId = $request->user()->id;
        abort_unless(
            $keluhan->isPremium()
            && ($keluhan->user_id === $userId || $keluhan->doctor_id === $userId),
            403
        );
    }

    /** @return array<string, mixed> */
    private function serializeConversationSummary(Keluhan $keluhan, User $viewer): array
    {
        $messages = $keluhan->pesanPremium;
        $last = $messages->last();
        $unread = $messages->filter(
            static fn (KeluhanPremium $m) => $m->sender_id !== $viewer->id && $m->dibaca_at === null
        )->count();

        $partner = $viewer->id === $keluhan->doctor_id ? $keluhan->user : $keluhan->doctor;
        $partnerName = $partner?->name ?? 'Dokter Helavio';

        return [
            'id' => $keluhan->id,
            'judul' => $keluhan->judul,
            'premium_status' => $keluhan->premium_status,
            'doctor_id' => $keluhan->doctor_id,
            'doctor_name' => $keluhan->doctor?->name ?? 'Dokter Helavio',
            'doctor_specialty' => $keluhan->doctor?->specialty ?: 'Dokter Umum',
            'partner_name' => $partnerName,
            'last_message' => $last
                ? ($last->pesan !== '' ? $last->pesan : 'Lampiran foto')
                : ($keluhan->isi ?? ''),
            'last_message_at' => ($last?->created_at ?? $keluhan->updated_at)?->toIso8601String(),
            'last_message_is_mine' => $last ? $last->sender_id === $viewer->id : false,
            'last_message_read' => $last ? $last->dibaca_at !== null : false,
            'unread_count' => $unread,
            'can_send' => $this->canSend($keluhan, $viewer),
            'created_at' => $keluhan->created_at?->toIso8601String(),
        ];
    }

    /** @return array<string, mixed> */
    private function serializeConversationDetail(Keluhan $keluhan, User $viewer): array
    {
        return [
            'conversation' => $this->serializeConversationSummary($keluhan, $viewer),
            'messages' => $keluhan->pesanPremium
                ->map(fn (KeluhanPremium $msg) => $this->serializeMessage($keluhan, $msg, $viewer))
                ->values(),
        ];
    }

    /** @return array<string, mixed> */
    private function serializeMessage(Keluhan $keluhan, KeluhanPremium $message, User $viewer): array
    {
        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender?->name ?? 'Pengguna',
            'sender_role' => $message->sender?->role ?? 'pengguna',
            'is_mine' => $message->sender_id === $viewer->id,
            'pesan' => $message->pesan ?? '',
            'image_url' => $message->gambar
                ? url("/api/premium/conversations/{$keluhan->id}/attachments/{$message->id}")
                : null,
            'dibaca_at' => $message->dibaca_at?->toIso8601String(),
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    private function canSend(Keluhan $keluhan, User $viewer): bool
    {
        if (! $keluhan->user?->hasActivePremium()) {
            return false;
        }

        if ($keluhan->premium_status === 'active') {
            return true;
        }

        return $keluhan->premium_status === 'requested' && $keluhan->user_id === $viewer->id;
    }
}
