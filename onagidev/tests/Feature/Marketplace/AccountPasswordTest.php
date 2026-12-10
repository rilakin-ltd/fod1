<?php

namespace Tests\Feature\Marketplace;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_hints_google_when_no_password_login(): void
    {
        User::factory()->create([
            'email' => 'google@example.com',
            'google_id' => 'gid-1',
            'password_set_at' => null,
            'password' => Hash::make('secret-random'),
        ]);

        $response = $this->post(route('marketplace.login.store'), [
            'email' => 'google@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Google sign-in', session('errors')->get('email')[0]);
    }

    public function test_google_user_can_create_password_without_current(): void
    {
        $user = User::factory()->create([
            'google_id' => 'gid-2',
            'password_set_at' => null,
        ]);

        $response = $this->actingAs($user)->post(route('marketplace.account.password.update'), [
            'password' => 'New-Secure-Pass1',
            'password_confirmation' => 'New-Secure-Pass1',
        ]);

        $response->assertRedirect(route('marketplace.account.edit'));
        $user->refresh();
        $this->assertNotNull($user->password_set_at);
        $this->assertTrue(Hash::check('New-Secure-Pass1', (string) $user->password));
    }
}