<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerDocument;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_feed_shows_database_activities(): void
    {
        $volunteer = $this->makeVolunteer('Sarah Chen');
        $nfp = Nfp::factory()->create(['name' => 'Teach For India']);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'description' => 'Mentored students on career storytelling',
            'cause' => '📚 Education',
        ]);

        $this->get(route('feed'))
            ->assertOk()
            ->assertSee('Sarah Chen')
            ->assertSee('Mentored students on career storytelling')
            ->assertSee('Teach For India')
            ->assertSee('https://www.humanityinbusiness.com.au/', false)
            ->assertSee('https://thehansfoundation.org/', false)
            ->assertSee('HiB-logo_new_small.png', false)
            ->assertSee('THF-Logo.png', false);
    }

    public function test_footer_companies_link_targets_company_login_and_removes_requested_links(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('login', ['role' => 'company']).'"', false)
            ->assertSee('Companies')
            ->assertSee('My profile')
            ->assertDontSee('Our mission')
            ->assertDontSee('Log an activity');
    }

    public function test_feed_shows_verified_badge_from_volunteer_document_status(): void
    {
        $verifiedVolunteer = $this->makeVolunteer('Verified Document Volunteer');
        VolunteerDocument::query()->create([
            'volunteer_id' => $verifiedVolunteer->id,
            'path' => 'volunteer-documents/verified.jpg',
            'status' => VolunteerDocument::STATUS_VERIFIED,
        ]);
        Activity::factory()->create(['volunteer_id' => $verifiedVolunteer->id, 'verified' => false]);

        $pendingVolunteer = $this->makeVolunteer('Pending Document Volunteer');
        VolunteerDocument::query()->create([
            'volunteer_id' => $pendingVolunteer->id,
            'path' => 'volunteer-documents/pending.jpg',
            'status' => VolunteerDocument::STATUS_PENDING,
        ]);
        Activity::factory()->create(['volunteer_id' => $pendingVolunteer->id, 'verified' => true]);

        $response = $this->get(route('feed'));

        $response
            ->assertOk()
            ->assertSee('Verified Document Volunteer')
            ->assertSee('Pending Document Volunteer')
            ->assertSee('class="feed-i31"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'class="feed-i31"'));
    }

    public function test_feed_search_and_cause_filter_use_query_params(): void
    {
        $match = $this->makeVolunteer('Searchable Volunteer');
        $other = $this->makeVolunteer('Other Person');
        $nfp = Nfp::factory()->create(['name' => 'Green Earth']);

        Activity::factory()->create([
            'volunteer_id' => $match->id,
            'nfp_id' => $nfp->id,
            'description' => 'Tree planting drive',
            'cause' => '🌱 Environment',
        ]);
        Activity::factory()->create([
            'volunteer_id' => $other->id,
            'nfp_id' => $nfp->id,
            'description' => 'Classroom mentoring',
            'cause' => '📚 Education',
        ]);

        $this->get(route('feed', ['q' => 'Tree planting']))
            ->assertOk()
            ->assertSee('Searchable Volunteer')
            ->assertDontSee('Classroom mentoring');

        $this->get(route('feed', ['cause' => 'Education']))
            ->assertOk()
            ->assertSee('Classroom mentoring')
            ->assertDontSee('Tree planting drive');
    }

    public function test_feed_uses_custom_pagination_without_default_tailwind_svgs(): void
    {
        $volunteer = $this->makeVolunteer('Pager Volunteer');
        $nfp = Nfp::factory()->create();

        Activity::factory()->count(21)->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
        ]);

        $this->get(route('feed'))
            ->assertOk()
            ->assertSee('f4g-pagination', false)
            ->assertSee('Showing')
            ->assertSee('Next »')
            ->assertDontSee('w-5 h-5', false);
    }

    public function test_feed_share_buttons_are_present_for_authenticated_users(): void
    {
        $volunteer = $this->makeVolunteer('Shareable Guest Case');
        $nfp = Nfp::factory()->create();
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'description' => 'Guest can share this story',
        ]);

        $this->actingAs(User::query()->findOrFail($volunteer->user_id))->get(route('feed'))
            ->assertOk()
            ->assertSee('data-share-platform="linkedin"', false)
            ->assertSee('data-share-id="'.$activity->id.'"', false)
            ->assertSee('Share to inspire:');
    }

    public function test_volunteers_page_search_filters_results(): void
    {
        $company = Company::factory()->create(['name' => 'Acme Corp']);
        $otherCompany = Company::factory()->create(['name' => 'Other Inc']);
        $this->makeVolunteer('Alice Finder', $company);
        $this->makeVolunteer('Bob Hidden', $otherCompany);

        $this->get(route('volunteers', ['view' => 'volunteers', 'q' => 'Alice']))
            ->assertOk()
            ->assertSee('Alice Finder')
            ->assertDontSee('Bob Hidden');

        $this->get(route('volunteers', ['view' => 'companies', 'q' => 'Acme']))
            ->assertOk()
            ->assertSee('Acme Corp')
            ->assertDontSee('Other Inc');

        $this->get(route('volunteers', ['view' => 'companies']))
            ->assertOk()
            ->assertSee('Acme Corp')
            ->assertSee('Other Inc')
            ->assertSee('id="force-search-q"', false)
            ->assertSee('resetSearchResults', false);
    }

    public function test_leaderboard_and_force_use_live_volunteer_hours(): void
    {
        $company = Company::factory()->create(['name' => 'Unilever']);
        $volunteer = $this->makeVolunteer('Rajiv Gupta', $company);
        $volunteer->update(['total_hours' => 18]);

        $this->get(route('leaderboard'))
            ->assertOk()
            ->assertSee('Rajiv Gupta')
            ->assertSee('<span style="display:none;">Rank</span>', false)
            ->assertSee('class="rank-badge rb-1" style="display:none;">1</div>', false)
            ->assertSee('18.0');

        $this->get(route('volunteers', ['view' => 'volunteers']))
            ->assertOk()
            ->assertSee('Rajiv Gupta')
            ->assertSee('Unilever');

        $this->get(route('company-profile', $company))
            ->assertOk()
            ->assertSee('Unilever');
    }

    public function test_leaderboard_orders_by_hours_then_name(): void
    {
        $highest = $this->makeVolunteer('Zeta Volunteer');
        $highest->update(['total_hours' => 20]);

        $alphaTie = $this->makeVolunteer('Alpha Volunteer');
        $alphaTie->update(['total_hours' => 10]);

        $betaTie = $this->makeVolunteer('Beta Volunteer');
        $betaTie->update(['total_hours' => 10]);

        $response = $this->get(route('leaderboard'));

        $this->assertSame(
            ['Zeta Volunteer', 'Alpha Volunteer', 'Beta Volunteer'],
            $response->viewData('volunteers')->pluck('name')->all()
        );
    }

    public function test_leaderboard_shows_nfps_supported_by_each_volunteer(): void
    {
        $volunteer = $this->makeVolunteer('Rajiv Gupta');
        $nfp = Nfp::factory()->create(['name' => 'The Hans Foundation']);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
        ]);

        $this->get(route('leaderboard'))
            ->assertOk()
            ->assertSee('<div class="nfps-cell">', false)
            ->assertSee('<div class="nfp-mini">The Hans Foundation</div>', false);
    }

    public function test_rewards_page_lists_seeded_ranks(): void
    {
        $this->get(route('rewards'))
            ->assertOk()
            ->assertSee('Recruit')
            ->assertSee('Force of Nature');
    }

    public function test_privacy_policy_page_renders_policy_and_keeps_terms_link_separate(): void
    {
        $this->get(route('privacy-policy'))
            ->assertOk()
            ->assertSee('Force4Good Privacy Policy')
            ->assertSee('<strong>Last updated:</strong> 2026/27', false)
            ->assertSee('Version 1.0 · 2026/27')
            ->assertSee('Who we are and why we collect data')
            ->assertSee('Force4Good is run by volunteers, for volunteers. We have no interest in selling your data, and we never will.')
            ->assertSee('Your rights and choices')
            ->assertSee('<strong>To engage more employees as volunteers.</strong>', false)
            ->assertSee('<strong>Information from others.</strong>', false)
            ->assertSee('<strong>Essential cookies</strong>', false)
            ->assertSee('<strong>Withdraw consent</strong>', false)
            ->assertSee('<strong>Australia:</strong>', false)
            ->assertSee('servers located in the USA')
            ->assertSee('href="'.route('privacy-policy').'"', false)
            ->assertSee('href="'.route('terms').'"', false);
    }

    public function test_nfp_and_company_dashboards_show_dynamic_stats(): void
    {
        $nfpUser = User::factory()->create(['role' => User::ROLE_NFP]);
        $nfp = Nfp::factory()->create(['user_id' => $nfpUser->id, 'name' => 'SNEHA']);
        $companyUser = User::factory()->create(['role' => User::ROLE_COMPANY]);
        $company = Company::factory()->create(['user_id' => $companyUser->id, 'name' => 'HSBC India']);
        $volunteer = $this->makeVolunteer('Priya Mehta', $company);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'hours' => 5,
            'description' => 'Health outreach',
        ]);
        $volunteer->update(['total_hours' => 5]);

        $this->actingAs($nfpUser)->get(route('nfp-dashboard'))
            ->assertOk()
            ->assertSee('SNEHA')
            ->assertSee('Priya Mehta')
            ->assertSee('Health outreach')
            ->assertSee('Switch account');

        $this->actingAs($companyUser)->get(route('company-dashboard'))
            ->assertOk()
            ->assertSee('HSBC India')
            ->assertSee('Priya Mehta')
            ->assertSee('Switch account')
            ->assertSee('data-share-platform="linkedin"', false)
            ->assertSee('js-share-emp', false)
            ->assertSee('/volunteers/'.$volunteer->id, false);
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
