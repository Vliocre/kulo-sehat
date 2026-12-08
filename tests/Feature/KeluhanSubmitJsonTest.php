<?php

namespace Tests\Feature;

use App\Models\Keluhan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeluhanSubmitJsonTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_keluhan_form_renders_and_accepts_ajax_json_submission(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($user)
            ->get(route('keluhan.index'))
            ->assertOk()
            ->assertSee('data-keluhan-confirm-form', false);

        $this->actingAs($user)
            ->postJson(route('keluhan.store'), [
                'judul' => 'Demam sejak kemarin',
                'isi' => 'Suhu tubuh 38 derajat disertai pusing ringan.',
            ])
            ->assertCreated()
            ->assertJson([
                'ok' => true,
                'message' => 'Keluhan berhasil dikirim.',
            ]);

        $this->assertDatabaseHas('keluhans', [
            'user_id' => $user->id,
            'judul' => 'Demam sejak kemarin',
            'status' => 'menunggu',
        ]);
    }

    public function test_regular_keluhan_ajax_returns_validation_errors(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($user)
            ->postJson(route('keluhan.store'), [
                'judul' => '',
                'isi' => '',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['judul', 'isi']);
    }

    public function test_premium_keluhan_accepts_ajax_json_submission_with_redirect_url(): void
    {
        $user = User::factory()->create([
            'role' => 'pengguna',
            'premium_until' => now()->addDays(30),
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'doctor_verification_status' => 'approved',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('keluhan.premium.store', $doctor), [
                'judul' => 'Ruam merah di lengan',
                'pesan' => 'Muncul sejak dua hari lalu dan terasa gatal.',
            ])
            ->assertCreated()
            ->assertJsonPath('ok', true);

        $keluhan = Keluhan::query()->where('user_id', $user->id)->where('jenis', 'premium')->sole();
        $response->assertJsonPath('redirect_url', route('premium.conversations.show', $keluhan));
    }
}
