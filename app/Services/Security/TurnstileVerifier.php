<?php

namespace App\Services\Security;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class TurnstileVerifier
{
    public function isConfigured(): bool
    {
        return filled(config('services.turnstile.site_key'))
            && filled(config('services.turnstile.secret_key'));
    }

    public function siteKey(): ?string
    {
        $siteKey = config('services.turnstile.site_key');

        return is_string($siteKey) && trim($siteKey) !== '' ? trim($siteKey) : null;
    }

    public function verify(string $token, ?string $remoteIp = null): void
    {
        if (! filled(config('services.turnstile.secret_key'))) {
            throw ValidationException::withMessages([
                'turnstile_token' => 'Verifikasi keamanan belum dikonfigurasi di server.',
            ]);
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(5)
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', array_filter([
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $remoteIp,
                ], static fn ($value) => $value !== null && $value !== ''));
        } catch (ConnectionException) {
            throw ValidationException::withMessages([
                'turnstile_token' => 'Verifikasi keamanan sedang tidak tersedia. Silakan coba lagi.',
            ]);
        }

        if (! $response->successful() || ! $response->json('success', false)) {
            throw ValidationException::withMessages([
                'turnstile_token' => 'Verifikasi keamanan gagal. Silakan selesaikan CAPTCHA dan coba lagi.',
            ]);
        }
    }
}
