<?php

namespace App\Services\Marketplace;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RegisterAbuseGuard
{
    public function cacheKey(Request $request): string
    {
        return 'register-abuse:'.sha1($request->ip());
    }

    public function recordFailure(Request $request): void
    {
        $key = $this->cacheKey($request);
        $count = (int) Cache::get($key, 0) + 1;
        Cache::put($key, $count, now()->addHours(6));
    }

    public function failureCount(Request $request): int
    {
        return (int) Cache::get($this->cacheKey($request), 0);
    }

    public function requiresCaptcha(Request $request): bool
    {
        if (! config('security.turnstile.enabled', false)) {
            return false;
        }

        if (config('security.turnstile.register_always', false)) {
            return true;
        }

        $threshold = max(1, (int) config('security.turnstile.register_after_failures', 2));

        return $this->failureCount($request) >= $threshold;
    }

    public function clearFailures(Request $request): void
    {
        Cache::forget($this->cacheKey($request));
    }
}