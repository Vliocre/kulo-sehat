<?php

namespace Tests\Feature;

use App\Models\PremiumPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MobileApiCaptchaAndMidtransTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.client_key' => 'sandbox-client-key',
            'services.midtrans.is_production' => false,
            'services.midtrans.notification_url' => null,
        ]);

        Http::preventStrayRequests();
    }

    public function test_captcha_config_reports_turnstile_status_and_widget_page(): void
    {
        $this->getJson('/api/auth/captcha-config')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.enabled', true)
            ->assertJsonPath('data.provider', 'cloudflare_turnstile')
            ->assertJsonPath('data.site_key', 'test-site-key');

        $this->get('/captcha/turnstile')
            ->assertOk()
            ->assertSee('data-sitekey="test-site-key"', false)
            ->assertSee('TurnstileChannel');
    }

    public function test_mobile_register_requires_and_verifies_turnstile_when_configured(): void
    {
        $payload = [
            'name' => 'Raka Pratama',
            'email' => 'raka@example.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'phone' => '081234567890',
            'age' => 24,
        ];

        $this->postJson('/api/register', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('turnstile_token');

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
                ->push(['success' => false], 200)
                ->push(['success' => true], 200),
        ]);

        $this->postJson('/api/register', $payload + ['turnstile_token' => 'bad-token'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('turnstile_token');

        $this->postJson('/api/register', $payload + ['turnstile_token' => 'valid-token'])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'raka@example.test')
            ->assertJsonPath('user.is_premium', false);

        $this->assertDatabaseHas('users', [
            'email' => 'raka@example.test',
            'phone' => '081234567890',
            'age' => 24,
            'role' => 'pengguna',
        ]);
    }

    public function test_mobile_premium_midtrans_end_to_end_flow_and_owner_isolation(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $otherUser = User::factory()->create(['role' => 'pengguna']);
        Sanctum::actingAs($user);

        $this->getJson('/api/premium/plans')
            ->assertOk()
            ->assertJsonPath('data.payment_available', true)
            ->assertJsonPath('data.is_premium', false)
            ->assertJsonCount(3, 'data.plans');

        $createResponse = $this->postJson('/api/premium/payments', ['plan' => 'quarterly'])
            ->assertCreated()
            ->assertJsonPath('data.payment.plan', 'quarterly')
            ->assertJsonPath('data.payment.amount', 129000)
            ->assertJsonPath('data.payment.status', PremiumPayment::PENDING);

        $orderId = $createResponse->json('data.payment.order_id');
        $checkoutUrl = 'https://app.sandbox.midtrans.com/snap/v4/redirection/11111111-1111-4111-8111-111111111111';

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => $checkoutUrl,
            ], 201),
            "https://api.sandbox.midtrans.com/v2/{$orderId}/status" => Http::response([
                'order_id' => $orderId,
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'gross_amount' => '129000.00',
                'currency' => 'IDR',
            ], 200),
        ]);

        $this->postJson("/api/premium/payments/{$orderId}/checkout")
            ->assertOk()
            ->assertJsonPath('data.snap_token', 'snap-token-123')
            ->assertJsonPath('data.redirect_url', $checkoutUrl);

        // Other user cannot access or mutate this payment (IDOR protection)
        Sanctum::actingAs($otherUser);
        $this->getJson("/api/premium/payments/{$orderId}")->assertNotFound();
        $this->postJson("/api/premium/payments/{$orderId}/checkout")->assertNotFound();
        $this->postJson("/api/premium/payments/{$orderId}/status")->assertNotFound();

        // Original owner refreshes status -> Midtrans confirms settlement -> Premium granted!
        Sanctum::actingAs($user);
        $this->postJson("/api/premium/payments/{$orderId}/status")
            ->assertOk()
            ->assertJsonPath('data.payment.status', PremiumPayment::PAID)
            ->assertJsonPath('data.is_premium', true);

        $this->assertTrue($user->fresh()->hasActivePremium());
    }

    public function test_mobile_premium_rejects_non_pengguna_and_missing_midtrans_config(): void
    {
        $doctor = User::factory()->create(['role' => 'dokter']);
        Sanctum::actingAs($doctor);

        $this->postJson('/api/premium/payments', ['plan' => 'monthly'])
            ->assertForbidden();

        $patient = User::factory()->create(['role' => 'pengguna']);
        Sanctum::actingAs($patient);
        config(['services.midtrans.server_key' => null]);

        $this->postJson('/api/premium/payments', ['plan' => 'monthly'])
            ->assertStatus(503);
    }

    public function test_mobile_checkout_forwards_payment_method_and_falls_back_on_disabled_channel(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        Sanctum::actingAs($user);

        $orderId = $this->postJson('/api/premium/payments', ['plan' => 'monthly'])
            ->assertCreated()
            ->json('data.payment.order_id');

        $checkoutUrl = 'https://app.sandbox.midtrans.com/snap/v4/redirection/22222222-2222-4222-8222-222222222222';
        $capturedPayloads = [];

        Http::fake(function ($request) use (&$capturedPayloads, $checkoutUrl) {
            if ($request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions') {
                $capturedPayloads[] = $request->data();
                if (count($capturedPayloads) === 1) {
                    return Http::response(['error_messages' => ['channel disabled']], 400);
                }

                return Http::response([
                    'token' => 'snap-fallback-token',
                    'redirect_url' => $checkoutUrl,
                ], 201);
            }

            return Http::response([], 404);
        });

        $this->postJson("/api/premium/payments/{$orderId}/checkout", [
            'payment_method' => 'bni_va',
        ])
            ->assertOk()
            ->assertJsonPath('data.snap_token', 'snap-fallback-token')
            ->assertJsonPath('data.redirect_url', $checkoutUrl);

        $this->assertCount(2, $capturedPayloads);
        $this->assertSame(['bni_va'], $capturedPayloads[0]['enabled_payments'] ?? null);
        $this->assertArrayNotHasKey('enabled_payments', $capturedPayloads[1]);
    }
}
