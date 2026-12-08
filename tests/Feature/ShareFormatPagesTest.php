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

class ShareFormatPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_feed_share_buttons_use_fixed_format_on_every_platform(): void
    {
        $volunteer = $this->makeVolunteer('Nishita Goswami');
        $nfp = Nfp::factory()->create([
            'name' => 'The Hans Foundation',
            'website' => 'https://thehansfoundation.org',
        ]);
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'hours' => 16,
            'description' => 'Recognised for 8 hours plus 8 bonus hours.',
        ]);
        $caption = 'Nishita is a Force4Good! Giving 16 hours to help The Hans Foundation';

        $this->actingAs(User::query()->findOrFail($volunteer->user_id))->get(route('feed'))
            ->assertOk()
            ->assertSee($caption, false)
            ->assertSee('data-share-text="'.$caption, false)
            ->assertSee('https://thehansfoundation.org', false)
            ->assertSee('data-share-platform="linkedin"', false)
            ->assertSee('data-share-platform="instagram"', false)
            ->assertSee('data-share-platform="facebook"', false)
            ->assertSee('data-share-platform="x"', false)
            ->assertSee('data-share-platform="whatsapp"', false)
            ->assertSee('sharing/share-offsite', false)
            ->assertSee('sharer.php', false)
            ->assertSee('intent/tweet', false)
            ->assertSee('wa.me', false)
            ->assertSee('data-share-id="'.$activity->id.'"', false)
            ->assertDontSee('data-share-text="Recognised for 8 hours plus 8 bonus hours.', false);
    }

    public function test_guests_are_sent_to_login_instead_of_social_share_links_on_feed(): void
    {
        $volunteer = $this->makeVolunteer('Nishita Goswami');
        Activity::factory()->create(['volunteer_id' => $volunteer->id]);

        $this->get(route('feed'))
            ->assertOk()
            ->assertSee('href="'.route('login').'" class="share-btn share-li"', false)
            ->assertSee('href="'.route('login').'" class="share-btn share-wa"', false)
            ->assertDontSee('data-share-platform="linkedin"', false);
    }

    public function test_volunteer_profile_open_graph_and_share_buttons_use_fixed_format(): void
    {
        $volunteer = $this->makeVolunteer('Nishita Goswami');
        $nfp = Nfp::factory()->create(['name' => 'The Hans Foundation']);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'hours' => 16,
        ]);
        $volunteer->update(['total_hours' => 16]);
        $caption = 'Nishita is a Force4Good! Giving 16 hours to help The Hans Foundation';

        $this->get(route('volunteers.show', $volunteer))
            ->assertOk()
            ->assertSee($caption, false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('data-share-type="volunteer"', false)
            ->assertSee('data-share-text="'.$caption, false);
    }

    public function test_company_dashboard_share_buttons_use_fixed_format(): void
    {
        $companyUser = User::factory()->create(['role' => User::ROLE_COMPANY]);
        $company = Company::factory()->create(['user_id' => $companyUser->id, 'name' => 'Kotak Life']);
        $volunteer = $this->makeVolunteer('Nishita Goswami', $company);
        $nfp = Nfp::factory()->create(['name' => 'The Hans Foundation']);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'hours' => 16,
        ]);
        $volunteer->update(['total_hours' => 16]);
        $caption = 'Nishita is a Force4Good! Giving 16 hours to help The Hans Foundation';

        $this->actingAs($companyUser)->get(route('company-dashboard'))
            ->assertOk()
            ->assertSee($caption, false)
            ->assertSee('data-share-platform="linkedin"', false)
            ->assertSee('data-share-platform="instagram"', false)
            ->assertSee('data-share-platform="facebook"', false)
            ->assertSee('data-share-platform="x"', false)
            ->assertSee('data-share-platform="whatsapp"', false)
            ->assertSee('data-share-text="'.$caption, false);
    }

    private function makeVolunteer(string $name, ?Company $company = null): Volunteer
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER, 'name' => $name]);

        return Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => $name,
            'company_id' => $company?->id ?? Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
        ]);
    }
}
