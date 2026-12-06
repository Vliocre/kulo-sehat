<?php

namespace Tests\Feature;

use App\Models\PremiumPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PremiumPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => 'sandbox-test-key',
            'services.midtrans.client_key' => null,
            'services.midtrans.is_production' => false,
            'services.midtrans.notification_url' => null,
        ]);
        Http::preventStrayRequests();
    }

    public function test_checkout_reuses_the_order_and_prices_the_plan_on_the_server(): void
    {
        $notificationUrl = 'https://payments.example.test/api/payments/midtrans/notification';
        config([
            'services.midtrans.notification_url' => $notificationUrl,
            'services.midtrans.client_key' => 'sandbox-public-key',
        ]);
        $user = User::factory()->create(['role' => 'pengguna']);
        $checkoutUrl = 'https://app.sandbox.midtrans.com/snap/v3/redirection/test';

        Http::fake(['https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::sequence()
            ->push([], 503)
            ->push(['token' => 'checkout-test', 'redirect_url' => $checkoutUrl], 201)]);

        $payment = $this->order($user);
        $this->get(route('premium.payments.show', $payment))->assertOk()
            ->assertSee('https://app.sandbox.midtrans.com/snap/snap.js')
            ->assertSee('data-client-key="sandbox-public-key"', false)
            ->assertDontSee('sandbox-test-key');

        $this->post(route('premium.activate'), ['plan' => 'monthly'])
            ->assertRedirect(route('premium.payments.show', $payment));
        $this->assertDatabaseCount('premium_payments', 1);

        $this->post(route('premium.payments.checkout', $payment))
            ->assertRedirect(route('premium.payments.show', $payment))->assertSessionHasErrors('payment');
        $this->assertNull($payment->fresh()->checkout_url);
        $this->postJson(route('premium.payments.checkout', $payment))->assertOk()
            ->assertExactJson(['snap_token' => 'checkout-test', 'redirect_url' => $checkoutUrl]);
        $this->post(route('premium.payments.checkout', $payment))->assertRedirect($checkoutUrl);

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request['transaction_details']['gross_amount'] === 49000
            && $request->hasHeader('X-Override-Notification', $notificationUrl)
            && $request['transaction_details']['order_id'] === $payment->order_id);
        $this->assertFalse($user->fresh()->hasActivePremium());
    }

    public function test_existing_checkout_url_can_open_popup_without_a_new_transaction(): void
    {
        $payment = $this->order(User::factory()->create(['role' => 'pengguna']));
        $snapToken = 'cf9534e3-ddf7-43f9-a1b7-5f618d2d1c96';
        $checkoutUrl = "https://app.sandbox.midtrans.com/snap/v4/redirection/{$snapToken}";
        $payment->update(['checkout_url' => $checkoutUrl]);

        $this->postJson(route('premium.payments.checkout', $payment))->assertOk()
            ->assertExactJson(['snap_token' => $snapToken, 'redirect_url' => $checkoutUrl]);

        Http::assertNothingSent();
    }

    public function test_only_verified_success_extends_an_active_membership_once(): void
    {
        $user = User::factory()->create(['role' => 'pengguna', 'premium_until' => now()->addDays(8)->endOfDay()]);
        $originalExpiration = $user->premium_until->copy();
        $payment = $this->order($user);
        $status = [
            'order_id' => $payment->order_id,
            'gross_amount' => '49000.00',
            'currency' => 'IDR',
        ];

        Http::fake(['https://api.sandbox.midtrans.com/v2/*/status' => Http::sequence()
            ->push($status + ['status_code' => '201', 'transaction_status' => 'pending'])
            ->push($status + ['status_code' => '200', 'transaction_status' => 'capture', 'fraud_status' => 'challenge'])
            ->push(array_replace($status, ['status_code' => '200', 'transaction_status' => 'settlement', 'gross_amount' => '1.00']))
            ->push($status + ['status_code' => '200', 'transaction_status' => 'settlement'])]);

        $event = ['order_id' => $payment->order_id, 'transaction_status' => 'settlement'];
        $route = route('payments.midtrans.notification');

        $this->postJson($route, $event)->assertNoContent();
        $this->postJson($route, $event)->assertNoContent();
        $this->postJson($route, $event)->assertStatus(503);
        $this->assertSame(PremiumPayment::PENDING, $payment->fresh()->status);
        $this->assertTrue($originalExpiration->equalTo($user->fresh()->premium_until));

        $this->postJson($route, $event)->assertNoContent();
        $this->postJson($route, $event)->assertNoContent();

        Http::assertSentCount(4);
        $this->assertSame(PremiumPayment::PAID, $payment->fresh()->status);
        $this->assertTrue($originalExpiration->addDays(30)->equalTo($user->fresh()->premium_until));
    }

    public function test_an_expired_order_never_grants_access_and_can_be_replaced(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $payment = $this->order($user);
        $payment->update(['expires_at' => now()->subMinute()]);

        Http::fake(['https://api.sandbox.midtrans.com/v2/*/status' => Http::response(['status_code' => '404'], 404)]);

        $this->post(route('premium.payments.refresh', $payment))
            ->assertRedirect(route('premium.payments.show', $payment));
        $this->assertSame(PremiumPayment::EXPIRED, $payment->fresh()->status);
        $this->assertFalse($user->fresh()->hasActivePremium());

        $this->post(route('premium.activate'), ['plan' => 'monthly'])->assertRedirect();
        $this->assertDatabaseCount('premium_payments', 2);
    }

    public function test_only_the_owner_can_open_or_check_a_payment(): void
    {
        $payment = $this->order(User::factory()->create(['role' => 'pengguna']));
        $this->actingAs(User::factory()->create(['role' => 'pengguna']));

        $this->get(route('premium.payments.show', $payment))->assertNotFound();
        $this->post(route('premium.payments.checkout', $payment))->assertNotFound();
        $this->postJson(route('premium.payments.checkout', $payment))->assertNotFound();
        $this->post(route('premium.payments.refresh', $payment))->assertNotFound();
        Http::assertNothingSent();
    }

    public function test_missing_credentials_do_not_grant_premium_or_create_an_order(): void
    {
        config(['services.midtrans.server_key' => null]);
        $user = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($user)->from(route('premium.register'))
            ->post(route('premium.activate'), ['plan' => 'monthly'])
            ->assertRedirect(route('premium.register'))->assertSessionHasErrors('payment');

        $this->assertDatabaseCount('premium_payments', 0);
        $this->assertFalse($user->fresh()->hasActivePremium());
        Http::assertNothingSent();
    }

    public function test_inline_checkout_and_status_refresh_stay_on_premium_register_page(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $checkoutUrl = 'https://app.sandbox.midtrans.com/snap/v4/redirection/inline-token-123';

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'inline-token-123',
                'redirect_url' => $checkoutUrl,
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '404',
            ], 404),
        ]);

        $this->actingAs($user)->get(route('premium.register'))
            ->assertOk()
            ->assertSee('inline-refresh-btn')
            ->assertDontSee('submitRefresh');

        $response = $this->actingAs($user)->postJson(route('premium.activate'), [
            'plan' => 'quarterly',
            'payment_method' => 'bca_va',
        ])->assertOk()->assertJsonPath('snap_token', 'inline-token-123');

        $payment = PremiumPayment::query()->where('user_id', $user->id)->sole();
        $response->assertJsonPath('refresh_url', route('premium.payments.refresh', $payment));

        Http::assertSent(fn (Request $request) => str_contains($request->url(), '/snap/v1/transactions')
            && $request['callbacks']['finish'] === route('premium.register', ['cek' => $payment->order_id])
            && $request['enabled_payments'] === ['bca_va']);

        $this->actingAs($user)->postJson(route('premium.payments.refresh', $payment))
            ->assertOk()
            ->assertJson([
                'status' => PremiumPayment::PENDING,
                'is_premium' => false,
            ]);

        $this->actingAs($user)->get(route('premium.payments.show', ['payment' => $payment, 'kembali' => 1]))
            ->assertRedirect(route('premium.register', ['cek' => $payment->order_id]));
    }

    private function order(User $user): PremiumPayment
    {
        $response = $this->actingAs($user)->post(route('premium.activate'), ['plan' => 'monthly', 'amount' => 1]);
        $payment = PremiumPayment::query()->where('user_id', $user->id)->sole();
        $response->assertRedirect(route('premium.payments.show', $payment));

        return $payment;
    }
}
