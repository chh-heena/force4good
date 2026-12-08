<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Services\ShareMessage;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareMessageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_activity_share_uses_first_name_hours_nfp_and_profile_link(): void
    {
        $volunteer = $this->makeVolunteer('Nishita Goswami');
        $nfp = Nfp::factory()->create([
            'name' => 'The Hans Foundation',
            'website' => 'www.thehansfoundation.org',
        ]);
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'hours' => 16,
            'description' => 'Recognised for 8 hours plus 8 bonus hours.',
        ]);

        $share = app(ShareMessage::class)->forActivity($activity);
        $profileUrl = route('volunteers.show', $volunteer);

        $this->assertSame('Nishita is a Force4Good! Giving 16 hours to help The Hans Foundation', $share['caption']);
        $this->assertSame($profileUrl, $share['url']);
        $this->assertSame(
            "Nishita is a Force4Good! Giving 16 hours to help The Hans Foundation\nhttps://thehansfoundation.org\n".$profileUrl,
            $share['text']
        );
        $this->assertStringContainsString('linkedin.com/sharing/share-offsite', $share['urls']['linkedin']);
        parse_str((string) parse_url($share['urls']['linkedin'], PHP_URL_QUERY), $linkedinQuery);
        $this->assertSame($profileUrl, $linkedinQuery['url']);
        $this->assertSame(
            "Nishita is a Force4Good! Giving 16 hours to help The Hans Foundation\nhttps://thehansfoundation.org\n",
            $linkedinQuery['text']
        );
        $this->assertStringNotContainsString('linkedin.com/feed', $share['urls']['linkedin']);
        $this->assertStringContainsString(rawurlencode($share['text']), $share['urls']['facebook']);
        $this->assertStringContainsString(rawurlencode($share['text']), $share['urls']['x']);
        $this->assertStringContainsString(rawurlencode($share['text']), $share['urls']['whatsapp']);
        $this->assertSame('https://www.instagram.com/', $share['urls']['instagram']);
    }

    public function test_volunteer_share_uses_total_hours_and_primary_nfp(): void
    {
        $volunteer = $this->makeVolunteer('Priya Mehta');
        $primary = Nfp::factory()->create(['name' => 'SNEHA']);
        $secondary = Nfp::factory()->create(['name' => 'Awaaz Foundation']);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $secondary->id,
            'hours' => 4,
        ]);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $primary->id,
            'hours' => 12,
        ]);
        $volunteer->update(['total_hours' => 16]);

        $share = app(ShareMessage::class)->forVolunteer($volunteer->fresh());

        $this->assertSame('Priya is a Force4Good! Giving 16 hours to help SNEHA', $share['caption']);
    }

    public function test_share_falls_back_to_community_when_nfp_is_missing(): void
    {
        $volunteer = $this->makeVolunteer('Akshay Sadalge');
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => null,
            'hours' => 8,
        ]);

        $share = app(ShareMessage::class)->forActivity($activity);

        $this->assertSame('Akshay is a Force4Good! Giving 8 hours to help the community', $share['caption']);
    }

    public function test_share_image_skips_svg_photos(): void
    {
        $volunteer = $this->makeVolunteer('Nishita Goswami');
        $volunteer->update(['photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=nishita']);

        $share = app(ShareMessage::class)->forVolunteer($volunteer->fresh());

        $this->assertSame(asset('HiB-logo_new_small.png'), $share['image']);
    }

    public function test_share_uses_singular_hour_and_time_fallback(): void
    {
        $service = app(ShareMessage::class);

        $this->assertSame('Aditi is a Force4Good! Giving 1 hour to help Teach For India', $service->caption('Aditi Garg', 1, 'Teach For India'));
        $this->assertSame('Aditi is a Force4Good! Giving time to help Teach For India', $service->caption('Aditi Garg', 0, 'Teach For India'));
    }

    private function makeVolunteer(string $name): Volunteer
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER, 'name' => $name]);

        return Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => $name,
            'company_id' => Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
        ]);
    }
}
