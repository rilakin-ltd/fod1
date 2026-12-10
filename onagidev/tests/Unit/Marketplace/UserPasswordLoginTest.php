<?php

namespace Tests\Unit\Marketplace;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPasswordLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_only_user_can_create_password_without_current(): void
    {
        $user = User::factory()->create([
            'google_id' => 'google-123',
            'password_set_at' => null,
        ]);

        $this->assertTrue($user->usesGoogleSignIn());
        $this->assertFalse($user->hasPasswordLogin());
        $this->assertTrue($user->canSetPasswordWithoutCurrent());
    }

    public function test_google_user_with_password_requires_current(): void
    {
        $user = User::factory()->create([
            'google_id' => 'google-123',
            'password_set_at' => now(),
        ]);

        $this->assertFalse($user->canSetPasswordWithoutCurrent());
    }

    public function test_email_user_requires_current_password(): void
    {
        $user = User::factory()->create([
            'google_id' => null,
            'password_set_at' => now(),
        ]);

        $this->assertFalse($user->usesGoogleSignIn());
        $this->assertFalse($user->canSetPasswordWithoutCurrent());
    }
}