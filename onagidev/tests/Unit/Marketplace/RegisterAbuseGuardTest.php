<?php

namespace Tests\Unit\Marketplace;

use App\Services\Marketplace\RegisterAbuseGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RegisterAbuseGuardTest extends TestCase
{
    public function test_requires_captcha_after_failure_threshold(): void
    {
        config([
            'security.turnstile.enabled' => true,
            'security.turnstile.register_after_failures' => 2,
            'security.turnstile.register_always' => false,
        ]);

        Cache::flush();
        $guard = app(RegisterAbuseGuard::class);
        $request = Request::create('/register', 'POST', server: ['REMOTE_ADDR' => '203.0.113.9']);

        $this->assertFalse($guard->requiresCaptcha($request));

        $guard->recordFailure($request);
        $this->assertFalse($guard->requiresCaptcha($request));

        $guard->recordFailure($request);
        $this->assertTrue($guard->requiresCaptcha($request));
    }
}