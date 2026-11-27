<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('marketplace.admin.dashboard'))
            ->assertRedirect(route('marketplace.login'));
    }

    public function test_non_admin_receives_forbidden(): void
    {
        $user = User::factory()->create(['role' => UserRole::Buyer]);

        $this->actingAs($user)
            ->get(route('marketplace.admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_catalogue_browser(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->get(route('marketplace.admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin dashboard');

        $this->actingAs($admin)
            ->get(route('marketplace.admin.categories.index'))
            ->assertOk()
            ->assertSee('Category catalogue');
    }
}