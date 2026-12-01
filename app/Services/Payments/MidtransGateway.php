<?php

namespace App\Services\Payments;

use App\Models\PremiumPayment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransGateway
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    public function snapScriptUrl(): string
    {
        return 'https://'.$this->checkoutHost().'/snap/snap.js';
    }

    /**
     * @param  list<string>  $enabledPayments
     * @return array{checkout_url: string, checkout_token: string}
     */
    public function createCheckout(
        PremiumPayment $payment,
        string $returnUrl,
        array $enabledPayments = [],
    ): array {
        $host = $this->checkoutHost();
        $client = $this->client();
        $notificationUrl = config('services.midtrans.notification_url');

        if (filled($notificationUrl)) {
            if (! is_string($notificationUrl) || ! filter_var($notificationUrl, FILTER_VALIDATE_URL)
                || parse_url($notificationUrl, PHP_URL_SCHEME) !== 'https' || str_contains($notificationUrl, ',')) {
                throw new MidtransException('URL notifikasi Midtrans harus berupa satu URL HTTPS yang valid.');
            }

            $client->withHeader('X-Override-Notification', $notificationUrl);
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $payment->order_id,
                'gross_amount' => $payment->amount,
            ],
            'item_details' => [[
                'id' => $payment->plan,
                'name' => $payment->plan_name,
                'price' => $payment->amount,
                'quantity' => 1,
            ]],
            'credit_card' => ['secure' => true],
            'page_expiry' => ['duration' => 24, 'unit' => 'hour'],
            'expiry' => [
                'start_time' => $payment->expires_at->copy()->subDay()
                    ->timezone('Asia/Jakarta')->format('Y-m-d H:i:s O'),
                'duration' => 24,
                'unit' => 'hour',
            ],
            'callbacks' => ['finish' => $returnUrl],
        ];

        $channels = array_values(array_filter($enabledPayments, 'is_string'));
        if ($channels !== []) {
            $payload['enabled_payments'] = $channels;
        }

        try {
            $response = $client->post("https://{$host}/snap/v1/transactions", $payload);

            // If a specific channel is disabled in merchant Sandbox/Production settings,
            // fall back once to all merchant-enabled Snap channels instead of failing checkout.
            if ($response->status() === 400 && isset($payload['enabled_payments'])) {
                unset($payload['enabled_payments']);
                $response = $client->post("https://{$host}/snap/v1/transactions", $payload);
            }
        } catch (ConnectionException) {
            throw new MidtransException('Koneksi checkout Midtrans gagal.');
        }

        $url = $response->json('redirect_url');
        $token = $response->json('token');

        if (! $response->successful() || ! is_string($url) || ! $this->isCheckoutUrl($url)
            || ! is_string($token) || blank($token) || strlen($token) > 255) {
            throw new MidtransException("Midtrans gagal membuat checkout (HTTP {$response->status()}).");
        }

        return ['checkout_url' => $url, 'checkout_token' => $token];
    }

    public function popupToken(PremiumPayment $payment): ?string
    {
        if ($payment->checkout_url === null || ! $this->isCheckoutUrl($payment->checkout_url)) {
            return null;
        }

        if ($payment->checkout_token !== null) {
            return $payment->checkout_token;
        }

        // Older orders stored the Midtrans redirect URL, which includes the original Snap token.
        $path = parse_url($payment->checkout_url, PHP_URL_PATH);

        if (! is_string($path) || ! preg_match('~^/snap/(?:v2/vtweb|v[34]/redirection)/([^/]+)$~D', $path, $matches)) {
            return null;
        }

        return Str::isUuid($matches[1]) ? $matches[1] : null;
    }

    public function transactionStatus(string $orderId): ?array
    {
        $host = config('services.midtrans.is_production') ? 'api.midtrans.com' : 'api.sandbox.midtrans.com';

        try {
            $response = $this->client()->get("https://{$host}/v2/{$orderId}/status");
        } catch (ConnectionException) {
            throw new MidtransException('Koneksi pemeriksaan status Midtrans gagal.');
        }

        $data = $response->json();

        // Snap has no Core API transaction until the customer confirms a payment method.
        if ($response->notFound() || ($response->successful() && (string) data_get($data, 'status_code') === '404')) {
            return null;
        }

        if (! $response->successful() || ! is_array($data) || ! is_string($data['transaction_status'] ?? null)) {
            throw new MidtransException("Midtrans gagal mengembalikan status (HTTP {$response->status()}).");
        }

        return $data;
    }

    private function client(): PendingRequest
    {
        if (! $this->isConfigured()) {
            throw new MidtransException('Server Key Midtrans belum dikonfigurasi.');
        }

        return Http::acceptJson()->asJson()
            ->withBasicAuth(config('services.midtrans.server_key'), '')
            ->withoutRedirecting()
            ->connectTimeout(3)
            ->timeout(8);
    }

    private function checkoutHost(): string
    {
        return config('services.midtrans.is_production') ? 'app.midtrans.com' : 'app.sandbox.midtrans.com';
    }

    private function isCheckoutUrl(string $url): bool
    {
        return parse_url($url, PHP_URL_SCHEME) === 'https'
            && parse_url($url, PHP_URL_HOST) === $this->checkoutHost();
    }
}
