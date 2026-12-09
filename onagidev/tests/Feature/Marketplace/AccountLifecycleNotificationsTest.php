<?php

namespace Tests\Feature\Marketplace;

use App\Models\EmailOtpChallenge;
use App\Models\User;
use App\Notifications\Marketplace\WelcomeAccountNotification;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountLifecycleNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_sent_after_registration_email_verification(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        EmailOtpChallenge::query()->create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('654321'),
            'failed_attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->withSession([
            PendingEmailOtp::SESSION_USER => $user->id,
            PendingEmailOtp::SESSION_REMEMBER => false,
            PendingEmailOtp::SESSION_PURPOSE => PendingEmailOtp::PURPOSE_REGISTER,
        ])->post(route('marketplace.verify-email.store'), [
            'code' => '654321',
        ]);

        $response->assertRedirect(route('marketplace.account'));
        Notification::assertSentTo($user, WelcomeAccountNotification::class);
    }

    public function test_welcome_not_sent_for_login_email_verification(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        EmailOtpChallenge::query()->create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('654321'),
            'failed_attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->withSession([
            PendingEmailOtp::SESSION_USER => $user->id,
            PendingEmailOtp::SESSION_REMEMBER => true,
            PendingEmailOtp::SESSION_PURPOSE => PendingEmailOtp::PURPOSE_LOGIN,
        ])->post(route('marketplace.verify-email.store'), [
            'code' => '654321',
        ]);

        Notification::assertNothingSent();
    }
}