<?php

namespace App\Services\Marketplace;

use Illuminate\Support\Facades\Http;

class TurnstileVerifier
{
    public function enabled(): bool
    {
        return config('security.turnstile.enabled', false)
            && (string) config('security.turnstile.secret_key') !== '';
    }

    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        if (! $this->enabled()) {
            return true;
        }

        $token = trim((string) $token);
        if ($token === '') {
            return false;
        }

        $response = Http::asForm()
            ->timeout(8)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => config('security.turnstile.secret_key'),
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

        if (! $response->successful()) {
            return false;
        }

        return (bool) data_get($response->json(), 'success', false);
    }
}