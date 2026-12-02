<?php

namespace Tests\Feature;

use App\Models\Keluhan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MobileSyncChatAndAiTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $filename): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO7Z0s0AAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBytes);
    }

    public function test_mobile_premium_chat_syncs_doctors_messages_attachments_and_isolation(): void
    {
        Storage::fake('local');

        $doctor = User::factory()->create([
            'role' => 'dokter',
            'doctor_verification_status' => 'approved',
            'specialty' => 'Penyakit Dalam',
            'workplace' => 'RS Medika Utama',
        ]);
        $freeUser = User::factory()->create(['role' => 'pengguna']);
        $premiumUser = User::factory()->create([
            'role' => 'pengguna',
            'premium_until' => now()->addDays(30),
        ]);
        $otherUser = User::factory()->create(['role' => 'pengguna']);

        Sanctum::actingAs($freeUser);
        $this->getJson('/api/doctors')
            ->assertOk()
            ->assertJsonPath('data.is_premium', false)
            ->assertJsonCount(1, 'data.doctors')
            ->assertJsonPath('data.doctors.0.name', $doctor->name);

        $this->postJson('/api/premium/conversations', [
            'doctor_id' => $doctor->id,
            'judul' => 'Demam tinggi',
            'pesan' => 'Sudah 2 hari demam',
        ])->assertForbidden()->assertJsonPath('requires_premium', true);

        Sanctum::actingAs($premiumUser);
        $created = $this->post('/api/premium/conversations', [
            'doctor_id' => $doctor->id,
            'judul' => 'Demam dan batuk',
            'pesan' => 'Suhu 38C disertai batuk kering',
            'gambar' => $this->fakePng('lab.png'),
        ], ['Accept' => 'application/json'])->assertCreated();

        $keluhanId = $created->json('data.conversation.id');
        $firstMessageId = $created->json('data.messages.0.id');
        $this->assertNotNull($created->json('data.messages.0.image_url'));

        // Doctor accepts on website -> status becomes active & doctor replies
        $keluhan = Keluhan::findOrFail($keluhanId);
        $keluhan->update(['premium_status' => 'active', 'premium_started_at' => now()]);

        Sanctum::actingAs($doctor);
        $this->postJson("/api/premium/conversations/{$keluhanId}/messages", [
            'pesan' => 'Halo, istirahat cukup dan minum paracetamol ya.',
        ])->assertCreated();

        // Other user cannot inspect conversation or attachment (IDOR protection)
        Sanctum::actingAs($otherUser);
        $this->getJson("/api/premium/conversations/{$keluhanId}")->assertForbidden();
        $this->get("/api/premium/conversations/{$keluhanId}/attachments/{$firstMessageId}")->assertForbidden();

        // Premium patient lists inbox (sees unread_count = 1), opens chat (marks read), and closes
        Sanctum::actingAs($premiumUser);
        $this->getJson('/api/premium/conversations')
            ->assertOk()
            ->assertJsonPath('data.conversations.0.id', $keluhanId)
            ->assertJsonPath('data.conversations.0.unread_count', 1);

        $this->getJson("/api/premium/conversations/{$keluhanId}")
            ->assertOk()
            ->assertJsonCount(2, 'data.messages')
            ->assertJsonPath('data.messages.1.is_mine', false);

        $this->get("/api/premium/conversations/{$keluhanId}/attachments/{$firstMessageId}")
            ->assertOk();

        $this->getJson('/api/premium/conversations')
            ->assertOk()
            ->assertJsonPath('data.conversations.0.unread_count', 0);

        $this->patchJson("/api/premium/conversations/{$keluhanId}/close")
            ->assertOk()
            ->assertJsonPath('data.conversation.premium_status', 'closed');
    }

    public function test_mobile_ai_assistant_persists_messages_images_and_isolates_owners(): void
    {
        config(['services.deepseek.api_key' => '']);
        Storage::fake('local');

        $user = User::factory()->create(['role' => 'pengguna']);
        $other = User::factory()->create(['role' => 'pengguna']);

        Sanctum::actingAs($user);
        $this->getJson('/api/ai-assistant')
            ->assertOk()
            ->assertJsonPath('data.ai_available', false)
            ->assertJsonCount(0, 'data.messages');

        $res = $this->post('/api/ai-assistant/messages', [
            'content' => 'Bantu baca hasil lab darah ini',
            'image' => $this->fakePng('hasil.png'),
        ], ['Accept' => 'application/json'])->assertCreated();

        $messageId = $res->json('data.message.id');
        $this->assertCount(1, $res->json('data.message.images'));

        $this->getJson('/api/ai-assistant')
            ->assertOk()
            ->assertJsonCount(1, 'data.messages');

        $this->get("/api/ai-assistant/messages/{$messageId}/images/0")->assertOk();

        // Owner isolation
        Sanctum::actingAs($other);
        $this->get("/api/ai-assistant/messages/{$messageId}/images/0")->assertNotFound();

        // Reset clears messages & stored files
        Sanctum::actingAs($user);
        $this->deleteJson('/api/ai-assistant')->assertOk();
        $this->getJson('/api/ai-assistant')
            ->assertOk()
            ->assertJsonCount(0, 'data.messages');
    }

    public function test_mobile_ai_assistant_calls_deepseek_when_api_key_is_configured(): void
    {
        config([
            'services.deepseek.api_key' => 'sk-test-deepseek-key',
            'services.deepseek.base_url' => 'https://api.deepseek.com',
            'services.deepseek.model' => 'deepseek-chat',
        ]);

        Http::fake([
            'https://api.deepseek.com/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => 'Istirahat cukup, perbanyak minum air putih, dan konsultasikan ke dokter jika demam > 3 hari.',
                    ],
                ]],
            ], 200),
        ]);

        $user = User::factory()->create(['role' => 'pengguna']);
        Sanctum::actingAs($user);

        $this->getJson('/api/ai-assistant')
            ->assertOk()
            ->assertJsonPath('data.ai_available', true);

        $this->postJson('/api/ai-assistant/messages', [
            'content' => 'Saya demam 38 derajat sejak semalam',
        ])
            ->assertCreated()
            ->assertJsonPath('data.ai_available', true)
            ->assertJsonPath('data.reply.role', 'assistant')
            ->assertJsonPath(
                'data.reply.content',
                'Istirahat cukup, perbanyak minum air putih, dan konsultasikan ke dokter jika demam > 3 hari.'
            );

        $this->getJson('/api/ai-assistant')
            ->assertOk()
            ->assertJsonCount(2, 'data.messages')
            ->assertJsonPath('data.messages.1.role', 'assistant');
    }

    public function test_mobile_ai_assistant_uses_deepseek_vision_when_image_is_attached(): void
    {
        Storage::fake('local');

        config([
            'services.deepseek.api_key' => 'sk-test-deepseek-key',
            'services.deepseek.base_url' => 'https://api.deepseek.com',
            'services.deepseek.model' => 'deepseek-chat',
            'services.deepseek.vision_model' => 'deepseek-flash',
        ]);

        Http::fake([
            'https://api.deepseek.com/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => 'Pada foto tampak area kemerahan dan lepuhan kecil di kulit jari. Ini bisa mengarah ke dermatitis kontak atau infeksi kulit; jaga kebersihan dan periksakan ke dokter.',
                    ],
                ]],
            ], 200),
        ]);

        $user = User::factory()->create(['role' => 'pengguna']);
        Sanctum::actingAs($user);

        $this->post('/api/ai-assistant/messages', [
            'content' => 'ini kenapa?',
            'image' => $this->fakePng('ruam.png'),
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.ai_available', true)
            ->assertJsonPath('data.reply.role', 'assistant');

        Http::assertSent(function ($request) {
            $body = $request->data();
            $lastMessage = end($body['messages']);

            return $body['model'] === 'deepseek-flash'
                && ($body['thinking']['type'] ?? null) === 'disabled'
                && is_array($lastMessage['content'])
                && ($lastMessage['content'][0]['type'] ?? null) === 'text'
                && ($lastMessage['content'][1]['type'] ?? null) === 'image_url'
                && str_starts_with($lastMessage['content'][1]['image_url']['url'] ?? '', 'data:image/png;base64,');
        });
    }
}
