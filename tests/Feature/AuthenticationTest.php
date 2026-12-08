<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\User;
use App\Models\Volunteer;
use App\Notifications\ResetPasswordNotification;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_join_focused_copy(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Force4Good is Free to Join')
            ->assertSee('Help Us Promote More Volunteering')
            ->assertDontSee('Welcome back');
    }

    public function test_guest_is_redirected_from_profile_to_login(): void
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_guest_without_region_is_redirected_to_country_selection(): void
    {
        $this->withSession(['region' => null])
            ->get(route('home'))
            ->assertRedirect(route('region.select'));
    }

    public function test_country_selection_is_stored_in_session_and_user_region_is_used_for_signup(): void
    {
        $notice = "Your account is registered in Australia. We're redirecting you to the Australia site.";

        $this->withSession([])
            ->post(route('region.select.store'), ['region' => 'india'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('region', 'india');

        $this->postJson(route('register.volunteer'), [
            'name' => 'Alicia Brown',
            'email' => 'alicia@example.com',
            'password' => 'password12',
            'job_title' => 'People Lead',
            'company' => 'Telstra',
            'bio' => 'I volunteer in Australia.',
            'region' => 'australia',
        ])->assertOk()
            ->assertJsonPath('notice', $notice)
            ->assertSessionHas('region', 'australia')
            ->assertSessionHas('region_notice', $notice);

        $this->assertDatabaseHas('users', [
            'email' => 'alicia@example.com',
            'role' => User::ROLE_VOLUNTEER,
            'region' => 'australia',
        ]);
    }

    public function test_volunteer_login_redirects_to_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'vol@example.com',
            'role' => User::ROLE_VOLUNTEER,
        ]);

        $user->volunteer()->create([
            'name' => 'Active Volunteer',
            'status' => 1,
            'company_id' => null,
            'rank_id' => null,
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('profile'));
    }

    public function test_login_switches_to_account_region_and_shows_a_notice_when_session_region_does_not_match(): void
    {
        $user = User::factory()->create([
            'email' => 'india-volunteer@example.com',
            'role' => User::ROLE_VOLUNTEER,
            'region' => 'india',
        ]);

        $user->volunteer()->create([
            'name' => 'India Volunteer',
            'status' => 1,
            'company_id' => null,
            'rank_id' => null,
        ]);

        $notice = "Your account is registered in India. We're redirecting you to the India site.";

        $this->withSession(['region' => 'australia'])
            ->postJson(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk()
            ->assertJsonPath('redirect', route('profile'))
            ->assertJsonPath('notice', $notice)
            ->assertSessionHas('region', 'india')
            ->assertSessionHas('region_notice', $notice);

        $this->assertAuthenticatedAs($user);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee($notice);
    }

    public function test_full_page_login_shows_the_region_notice_after_redirecting_to_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'india-full-login@example.com',
            'role' => User::ROLE_VOLUNTEER,
            'region' => 'india',
        ]);

        $user->volunteer()->create([
            'name' => 'India Full Login Volunteer',
            'status' => 1,
            'company_id' => null,
            'rank_id' => null,
        ]);

        $notice = "Your account is registered in India. We're redirecting you to the India site.";

        $this->withSession(['region' => 'australia'])
            ->from(route('login', ['role' => 'volunteer']))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('profile'))
            ->assertSessionHas('region', 'india')
            ->assertSessionHas('region_notice', $notice);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee($notice)
            ->assertSee('class="region-notice"', false);
    }

    public function test_login_uses_the_default_site_region_when_session_region_is_missing(): void
    {
        $user = User::factory()->create([
            'email' => 'australia-volunteer@example.com',
            'role' => User::ROLE_VOLUNTEER,
            'region' => 'australia',
        ]);

        $user->volunteer()->create([
            'name' => 'Australia Volunteer',
            'status' => 1,
            'company_id' => null,
            'rank_id' => null,
        ]);

        $notice = "Your account is registered in Australia. We're redirecting you to the Australia site.";

        $this->withSession([])
            ->postJson(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk()
            ->assertJsonPath('redirect', route('profile'))
            ->assertJsonPath('notice', $notice)
            ->assertSessionHas('region', 'australia')
            ->assertSessionHas('region_notice', $notice);

        $this->assertAuthenticatedAs($user);
    }

    public function test_pending_volunteer_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'pending-vol@example.com',
            'role' => User::ROLE_VOLUNTEER,
        ]);

        $user->volunteer()->create([
            'name' => 'Pending Volunteer',
            'status' => 0,
            'company_id' => null,
            'rank_id' => null,
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_nfp_login_redirects_to_nfp_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'nfp@example.com',
            'role' => User::ROLE_NFP,
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('nfp-dashboard'));
    }

    public function test_company_login_redirects_to_company_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'co@example.com',
            'role' => User::ROLE_COMPANY,
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('company-dashboard'));
    }

    public function test_guest_can_request_a_password_reset_link(): void
    {
        NotificationFacade::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
        ]);

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertRedirect();

        NotificationFacade::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_guest_gets_a_generic_success_message_for_unknown_email(): void
    {
        NotificationFacade::fake();

        $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'missing@example.com',
            ])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', 'If an account exists for that email, a reset link has been sent.');

        NotificationFacade::assertNothingSent();
    }

    public function test_guest_can_reset_their_password_with_a_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'reset-user@example.com',
        ]);

        $token = app('auth.password.broker')->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newPassword123',
            'password_confirmation' => 'newPassword123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(auth()->guard()->validate([
            'email' => $user->email,
            'password' => 'newPassword123',
        ]));
    }

    public function test_volunteer_cannot_open_nfp_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);

        $this->actingAs($user)
            ->get(route('nfp-dashboard'))
            ->assertRedirect(route('profile'));
    }

    public function test_volunteer_can_register_and_land_on_profile(): void
    {
        $this->seed(RankSeeder::class);

        $this->postJson(route('register.volunteer'), [
            'name' => 'Sarah Chen',
            'email' => 'sarah@example.com',
            'password' => 'password12',
            'job_title' => 'Head of Sustainability',
            'company' => 'Unilever',
            'employee_count' => 500,
            'bio' => 'I volunteer to give back to my city.',
        ])->assertOk()->assertJsonPath('redirect', route('profile'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'sarah@example.com',
            'role' => User::ROLE_VOLUNTEER,
        ]);
    }

    public function test_nfp_can_register_and_land_on_nfp_dashboard(): void
    {
        $notice = "Your account is registered in Australia. We're redirecting you to the Australia site.";

        $this->withSession(['region' => 'india'])
            ->post(route('register.nfp'), [
                'name' => 'Anjali Sharma',
                'job_title' => 'Programme Director',
                'nfp_name' => 'Teach For India',
                'description' => 'We work with under-resourced schools.',
                'website' => 'https://www.teachforindia.org',
                'cause' => 'Education',
                'email' => 'anjali@example.com',
                'password' => 'password12',
                'region' => 'australia',
            ])->assertRedirect(route('nfp-dashboard'))
            ->assertSessionHas('region', 'australia')
            ->assertSessionHas('region_notice', $notice);

        $this->get(route('nfp-dashboard'))
            ->assertOk()
            ->assertSee($notice)
            ->assertSee('src="'.asset('Force4Good.png').'"', false)
            ->assertSee('class="brand-name"', false)
            ->assertSee('Inspiring Employee Giving');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'anjali@example.com',
            'role' => User::ROLE_NFP,
            'region' => 'australia',
        ]);
    }

    public function test_company_can_register_and_land_on_company_dashboard(): void
    {
        $notice = "Your account is registered in Australia. We're redirecting you to the Australia site.";

        $this->withSession(['region' => 'india'])
            ->post(route('register.company'), [
                'name' => 'Alex Taylor',
                'job_title' => 'Head of CSR',
                'company_name' => 'Unilever',
                'industry' => 'Consumer Goods',
                'employee_count' => 5000,
                'email' => 'alex@example.com',
                'password' => 'password12',
                'region' => 'australia',
            ])->assertRedirect(route('company-dashboard'))
            ->assertSessionHas('region', 'australia')
            ->assertSessionHas('region_notice', $notice);

        $this->get(route('company-dashboard'))
            ->assertOk()
            ->assertSee($notice)
            ->assertSee('src="'.asset('Force4Good.png').'"', false)
            ->assertSee('class="brand-name"', false)
            ->assertSee('Inspiring Employee Giving');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'alex@example.com',
            'role' => User::ROLE_COMPANY,
            'region' => 'australia',
        ]);
    }

    public function test_nfp_dashboard_shows_only_activities_from_selected_region(): void
    {
        $nfpUser = User::factory()->create([
            'role' => User::ROLE_NFP,
            'region' => 'australia',
        ]);
        $nfp = Nfp::factory()->create([
            'user_id' => $nfpUser->id,
            'region' => 'australia',
            'name' => 'Regional NFP',
        ]);
        $australiaUser = User::factory()->create(['region' => 'australia']);
        $indiaUser = User::factory()->create(['region' => 'india']);
        $australiaVolunteer = Volunteer::factory()->create([
            'user_id' => $australiaUser->id,
            'name' => 'Australia NFP Volunteer',
        ]);
        $indiaVolunteer = Volunteer::factory()->create([
            'user_id' => $indiaUser->id,
            'name' => 'India NFP Volunteer',
        ]);

        Activity::factory()->create([
            'volunteer_id' => $australiaVolunteer->id,
            'nfp_id' => $nfp->id,
            'description' => 'Australia region activity',
        ]);
        Activity::factory()->create([
            'volunteer_id' => $indiaVolunteer->id,
            'nfp_id' => $nfp->id,
            'description' => 'India region activity',
        ]);

        $this->withSession(['region' => 'australia'])
            ->actingAs($nfpUser)
            ->get(route('nfp-dashboard'))
            ->assertOk()
            ->assertSee('Australia NFP Volunteer')
            ->assertDontSee('India NFP Volunteer')
            ->assertSee('Australia region activity')
            ->assertDontSee('India region activity');
    }

    public function test_company_dashboard_shows_only_volunteers_from_selected_region(): void
    {
        $companyUser = User::factory()->create([
            'role' => User::ROLE_COMPANY,
            'region' => 'australia',
        ]);
        $company = Company::factory()->create([
            'user_id' => $companyUser->id,
            'region' => 'australia',
        ]);
        $australiaUser = User::factory()->create(['region' => 'australia']);
        $indiaUser = User::factory()->create(['region' => 'india']);

        Volunteer::factory()->create([
            'user_id' => $australiaUser->id,
            'company_id' => $company->id,
            'name' => 'Australia Company Volunteer',
        ]);
        Volunteer::factory()->create([
            'user_id' => $indiaUser->id,
            'company_id' => $company->id,
            'name' => 'India Company Volunteer',
        ]);

        $this->withSession(['region' => 'australia'])
            ->actingAs($companyUser)
            ->get(route('company-dashboard'))
            ->assertOk()
            ->assertSee('Australia Company Volunteer')
            ->assertDontSee('India Company Volunteer');
    }
}
