<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Donation;
use App\Models\Nfp;
use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dynamic_hours_reports(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $volunteerUser = User::factory()->create(['role' => User::ROLE_VOLUNTEER, 'name' => 'Report Volunteer']);
        $company = Company::query()->create(['name' => 'Report Company', 'region' => 'india']);
        $nfp = Nfp::query()->create(['name' => 'Report NFP', 'cause' => 'Education', 'region' => 'india']);
        $volunteer = Volunteer::query()->create([
            'user_id' => $volunteerUser->id,
            'name' => $volunteerUser->name,
            'company_id' => $company->id,
            'total_hours' => 12,
        ]);
        Activity::query()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'cause' => 'Education',
            'hours' => 12,
            'verified' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.reports.hours-cause'))
            ->assertOk()->assertSee('Education')->assertSee('12.0');
        $this->actingAs($admin)->get(route('admin.reports.hours-nfp'))
            ->assertOk()->assertSee('Report NFP')->assertSee('Education');
        $this->actingAs($admin)->get(route('admin.reports.hours-company'))
            ->assertOk()->assertSee('Report Company')->assertSee('12.0');
    }

    public function test_admin_can_view_private_individual_and_corporate_donation_reports(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $volunteer = Volunteer::query()->create([
            'user_id' => User::factory()->create(['role' => User::ROLE_VOLUNTEER])->id,
            'name' => 'Donor Volunteer',
        ]);
        $company = Company::query()->create(['name' => 'Donor Company', 'region' => 'india']);
        $nfp = Nfp::query()->create(['name' => 'Donation NFP', 'cause' => 'Health', 'region' => 'india']);
        Donation::query()->create(['volunteer_id' => $volunteer->id, 'nfp_id' => $nfp->id, 'amount' => 100]);
        Donation::query()->create(['company_id' => $company->id, 'nfp_id' => $nfp->id, 'amount' => 250]);

        $this->actingAs($admin)->get(route('admin.reports.donations-cause'))
            ->assertOk()->assertSee('Health')->assertSee('100.00')->assertSee('250.00');
        $this->actingAs($admin)->get(route('admin.reports.donations-nfp'))
            ->assertOk()->assertSee('Donation NFP')->assertSee('Health')->assertSee('250.00');

        $this->actingAs($admin)->get(route('admin.reports.hours-cause', ['page' => 2]))
            ->assertOk();
    }
}
