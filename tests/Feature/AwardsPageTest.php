<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AwardsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
        $this->withSession(['region' => 'india']);
    }

    public function test_awards_page_shows_certificates_and_hours_without_event_photo_section(): void
    {
        $volunteer = $this->makeVolunteer('Priya Mehta', communityJoinStatus: 'accepted');
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => Nfp::factory(),
            'certificate' => 'certificates/priya.svg',
            'verified' => true,
            'hours' => 16,
            'description' => 'Participated in The Hans Foundation Hackathon through Force4Good. Recognised for 8 hours plus 8 bonus hours.',
        ]);

        $this->get(route('awards'))
            ->assertOk()
            ->assertSee('Awards')
            ->assertSee('Priya Mehta')
            ->assertSee('These attendees volunteered with The Hans Foundation and are recognised for their 8 hour contribution')
            ->assertSee($activity->certificateUrl(), false)
            ->assertDontSee('16 hours (8 hours plus 8 bonus hours)')
            ->assertDontSee('Opening circle at the hackathon')
            ->assertDontSee('Photos of the first event will appear here shortly.')
            ->assertDontSee('>Accept</button>', false);
    }

    public function test_awards_page_filters_certificates_by_the_volunteers_user_region(): void
    {
        $indiaUser = User::factory()->create(['region' => 'india']);
        $australiaUser = User::factory()->create(['region' => 'australia']);
        $indiaVolunteer = $this->makeVolunteer('India Award Volunteer', $indiaUser, 'accepted');
        $australiaVolunteer = $this->makeVolunteer('Australia Award Volunteer', $australiaUser, 'accepted');

        foreach ([$indiaVolunteer, $australiaVolunteer] as $volunteer) {
            Activity::factory()->create([
                'volunteer_id' => $volunteer->id,
                'certificate' => 'certificates/'.$volunteer->name.'.svg',
                'verified' => true,
            ]);
        }

        $this->withSession(['region' => 'australia'])
            ->get(route('awards'))
            ->assertOk()
            ->assertSee('Australia Award Volunteer')
            ->assertDontSee('India Award Volunteer');
    }

    public function test_logged_in_volunteer_sees_accepted_status_on_own_certificate_card(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = $this->makeVolunteer('Own Card Volunteer', $user, 'accepted');
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'certificate' => 'certificates/own.svg',
            'verified' => true,
        ]);

        $this->actingAs($user)->get(route('awards'))
            ->assertOk()
            ->assertSee('Own Card Volunteer')
            ->assertSee('Joined the community')
            ->assertDontSee('>Accept</button>', false)
            ->assertDontSee('>Decline</button>', false);
    }

    public function test_awards_page_hides_pending_and_declined_certificates(): void
    {
        $accepted = $this->makeVolunteer('Accepted Volunteer', communityJoinStatus: 'accepted');
        $pending = $this->makeVolunteer('Pending Volunteer');
        $declined = $this->makeVolunteer('Declined Volunteer', communityJoinStatus: 'declined');

        foreach ([$accepted, $pending, $declined] as $volunteer) {
            Activity::factory()->create([
                'volunteer_id' => $volunteer->id,
                'certificate' => 'certificates/'.$volunteer->id.'.svg',
                'verified' => true,
            ]);
        }

        $this->get(route('awards'))
            ->assertOk()
            ->assertSee('Accepted Volunteer')
            ->assertDontSee('Pending Volunteer')
            ->assertDontSee('Declined Volunteer');
    }

    private function makeVolunteer(string $name, ?User $user = null, string $communityJoinStatus = 'pending'): Volunteer
    {
        $user ??= User::factory()->create(['role' => User::ROLE_VOLUNTEER, 'name' => $name]);

        return Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => $name,
            'company_id' => Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
            'community_join_status' => $communityJoinStatus,
        ]);
    }
}
