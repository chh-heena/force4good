<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Donation;
use App\Models\Nfp;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\DemoDataSeeder;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_seeder_creates_enough_records_for_manual_testing(): void
    {
        $this->seed(RankSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertGreaterThanOrEqual(15, Company::query()->count());
        $this->assertGreaterThanOrEqual(15, Nfp::query()->count());
        $this->assertGreaterThanOrEqual(18, Volunteer::query()->count());
        $this->assertGreaterThanOrEqual(18, User::query()->where('role', User::ROLE_VOLUNTEER)->count());
        $this->assertGreaterThanOrEqual(30, Activity::query()->count());
        $this->assertGreaterThanOrEqual(15, Donation::query()->count());

        $this->assertDatabaseHas('users', ['email' => 'sarah@force4good.test']);
        $this->assertDatabaseHas('users', ['email' => 'company@force4good.test']);
        $this->assertDatabaseHas('users', ['email' => 'nfp@force4good.test']);
    }

    public function test_volunteers_page_company_view_matches_nfp_list_layout(): void
    {
        $this->seed(RankSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->get(route('volunteers', ['view' => 'companies']))
            ->assertOk()
            ->assertSee('nfp-section', false)
            ->assertSee('nfp-vol-list', false)
            ->assertSee('hours received')
            ->assertSee('Unilever');
    }
}
