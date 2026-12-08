<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\HackathonAttendeeVolunteerSeeder;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HackathonAttendeeVolunteerSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_seeder_creates_sheet_attendees_as_volunteers(): void
    {
        $this->seed(RankSeeder::class);
        $this->seed(HackathonAttendeeVolunteerSeeder::class);

        $this->assertSame(42, User::query()->where('role', User::ROLE_VOLUNTEER)->count());
        $this->assertSame(10, User::query()->where('role', User::ROLE_COMPANY)->count());
        $this->assertSame(1, User::query()->where('role', User::ROLE_NFP)->count());
        $this->assertSame(42, Volunteer::query()->count());
        $this->assertSame(42, Activity::query()->count());
        $this->assertSame(1, Nfp::query()->count());

        $this->assertDatabaseHas('users', [
            'email' => 'deepak.arora3@gds.ey.com',
            'name' => 'Deepak Arora',
            'role' => User::ROLE_VOLUNTEER,
            'region' => 'india',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'ey-global-delivery-service@force4good.biz',
            'name' => 'EY Global Delivery Service Admin',
            'role' => User::ROLE_COMPANY,
            'region' => 'india',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'hans.foundation@force4good.biz',
            'name' => 'The Hans Foundation Admin',
            'role' => User::ROLE_NFP,
            'region' => 'india',
        ]);

        $companyUser = User::query()->where('email', 'ey-global-delivery-service@force4good.biz')->firstOrFail();

        $this->assertDatabaseHas('companies', [
            'name' => 'EY Global Delivery Service',
            'user_id' => $companyUser->id,
            'industry' => 'Corporate',
            'region' => 'india',
        ]);

        $company = Company::query()->where('name', 'EY Global Delivery Service')->firstOrFail();
        $hansFoundation = Nfp::query()->where('name', 'The Hans Foundation')->firstOrFail();

        $this->assertDatabaseHas('volunteers', [
            'name' => 'Deepak Arora',
            'job_title' => 'Associate Director',
            'company_id' => $company->id,
            'bio' => 'Force4Good Hackathon attendee. Challenge: Challenge 2: Education - Learning Recovery.',
            'community_join_status' => 'pending',
        ]);

        $volunteer = Volunteer::query()->where('name', 'Deepak Arora')->firstOrFail();

        $this->assertDatabaseHas('activities', [
            'volunteer_id' => $volunteer->id,
            'cause' => 'Education',
            'hours' => 16,
            'activity_date' => '2026-09-08 00:00:00',
            'description' => 'Participated in The Hans Foundation Hackathon through Force4Good: Challenge 2: Education - Learning Recovery. Recognised for 8 hours plus 8 bonus hours.',
            'verified' => true,
            'nfp_id' => $hansFoundation->id,
        ]);

        $activity = Activity::query()->where('volunteer_id', $volunteer->id)->firstOrFail();
        $this->assertNotNull($activity->certificate);
        $this->assertSame('certificates/activity-'.$activity->id.'.svg', $activity->certificate);
        $this->assertSame('16 hours', $activity->recognisedHoursLabel());

        $this->assertNotNull($volunteer->photo);
        $this->assertStringContainsString('dicebear.com', $volunteer->photo);

        $this->assertDatabaseHas('nfps', [
            'name' => 'The Hans Foundation',
            'website' => 'https://thehansfoundation.org',
            'cause' => 'Health, Education, Disability Inclusion',
        ]);

        $nfpUser = User::query()->where('email', 'hans.foundation@force4good.biz')->firstOrFail();
        $this->assertDatabaseHas('nfps', [
            'user_id' => $nfpUser->id,
        ]);
    }

    public function test_seeder_can_run_more_than_once_without_duplicate_attendees(): void
    {
        $this->seed(RankSeeder::class);
        $this->seed(HackathonAttendeeVolunteerSeeder::class);
        $this->seed(HackathonAttendeeVolunteerSeeder::class);

        $this->assertSame(42, User::query()->where('role', User::ROLE_VOLUNTEER)->count());
        $this->assertSame(10, User::query()->where('role', User::ROLE_COMPANY)->count());
        $this->assertSame(1, User::query()->where('role', User::ROLE_NFP)->count());
        $this->assertSame(42, Volunteer::query()->count());
        $this->assertSame(42, Activity::query()->count());
        $this->assertSame(10, Company::query()->count());
        $this->assertSame(1, Nfp::query()->count());
    }

    public function test_seeder_links_activities_to_hans_foundation(): void
    {
        $this->seed(RankSeeder::class);
        $this->seed(HackathonAttendeeVolunteerSeeder::class);

        $hansFoundation = Nfp::query()->where('name', 'The Hans Foundation')->firstOrFail();
        $activities = Activity::query()->where('nfp_id', $hansFoundation->id)->get();

        $this->assertSame(42, $activities->count());
    }
}
