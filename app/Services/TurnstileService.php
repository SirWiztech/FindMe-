<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TurnstileService
{
    // Cloudflare's always-pass test secret. It accepts any non-empty token.
    private const TEST_SECRET = '1x0000000000000000000000000000000AA';

    public function siteKey(): ?string
    {
        return config('services.turnstile.site_key');
    }

    /**
     * Cloudflare Turnstile is active only when both keys are set in the environment.
     */
    public function enabled(): bool
    {
        return filled($this->siteKey()) && filled(config('services.turnstile.secret_key'));
    }

    public function verify(?string $token, ?string $ip): bool
    {
        if (! filled($token)) {
            return false;
        }

        if (! $this->enabled()) {
            // Without Cloudflare keys the form falls back to a simple confirmation checkbox.
            return true;
        }

        $secret = (string) config('services.turnstile.secret_key');

        // The always-pass test key accepts any token, so skip the network call.
        // This keeps local logins working when the page-load token has expired or the network is slow.
        if (hash_equals(self::TEST_SECRET, $secret)) {
            return true;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            if (! $response->successful() || ! $response->json('success')) {
                Log::warning('Turnstile verification failed.', [
                    'status' => $response->status(),
                    'error_codes' => $response->json('error-codes'),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('Turnstile verification error.', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
