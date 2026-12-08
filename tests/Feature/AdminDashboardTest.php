<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_admin_login_page(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_users_cannot_open_the_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertRedirect(route('profile'));
    }

    public function test_admin_can_login_and_see_the_server_rendered_dashboard(): void
    {
        $this->seed(AdminUserSeeder::class);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@force4good.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs(User::query()->where('role', User::ROLE_ADMIN)->first());

        $dashboard = $this->get(route('admin.dashboard'));

        $dashboard->assertOk()
            ->assertSee('Platform overview')
            ->assertSee('Volunteers joined')
            ->assertSee('Recent corporate enquiries')
            ->assertSee('class="nav-submenu"', false)
            ->assertDontSee('>Engagement Enquiries</summary>', false)
            ->assertSee('Brand Engagement Enquiries')
            ->assertSee('Employee Engagement Enquiries')
            ->assertDontSee('Feedback Enquiries');
    }

    public function test_admin_seeder_is_idempotent(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::query()->where('email', 'admin@force4good.test')->count());
        $this->assertTrue(User::query()->where('email', 'admin@force4good.test')->value('role') === User::ROLE_ADMIN);
    }
}
