<?php

namespace Tests\Feature\Marketplace;

use App\Models\EmailOtpChallenge;
use App\Models\User;
use App\Services\Marketplace\EmailLoginOtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmailOtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_otp_locks_after_max_failed_attempts(): void
    {
        config(['marketplace.otp_max_failed_attempts' => 3]);

        $user = User::factory()->create();
        EmailOtpChallenge::query()->create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'failed_attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $service = app(EmailLoginOtpService::class);

        $this->assertSame('invalid', $service->verify($user, '000000'));
        $this->assertSame('invalid', $service->verify($user, '000001'));
        $this->assertSame('locked', $service->verify($user, '000002'));
    }
}