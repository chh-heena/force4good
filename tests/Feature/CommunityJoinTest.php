<?php

namespace Tests\Feature;

use App\Mail\CommunityInviteMail;
use App\Mail\CommunityJoinDecisionMail;
use App\Models\Activity;
use App\Models\Company;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Services\CommunityInvitationService;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CommunityJoinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_unsigned_accept_from_guest_is_forbidden(): void
    {
        $volunteer = $this->makeVolunteer('Guest Target');

        $this->post(route('awards.accept', $volunteer))->assertForbidden();
        $this->assertSame('pending', $volunteer->fresh()->community_join_status);
    }

    public function test_unsigned_invite_page_is_forbidden(): void
    {
        $volunteer = $this->makeVolunteer('Invite Target');

        $this->get(route('awards.invite', $volunteer))->assertForbidden();
    }

    public function test_signed_invite_page_shows_personal_certificate_actions(): void
    {
        $volunteer = $this->makeVolunteer('Signed Invite');
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'certificate' => 'certificates/signed.svg',
            'verified' => true,
        ]);
        $url = app(CommunityInvitationService::class)->signedInviteUrl($volunteer);

        $this->get($url)
            ->assertOk()
            ->assertSee('Signed Invite')
            ->assertSee('Accept invite')
            ->assertSee('Decline invite');
    }

    public function test_signed_accept_records_decision_and_sends_confirmation_email(): void
    {
        Mail::fake();
        $volunteer = $this->makeVolunteer('Accepted Volunteer');
        $url = app(CommunityInvitationService::class)->signedAcceptUrl($volunteer);

        $this->get($url)->assertRedirect(route('awards'));

        $this->assertSame('accepted', $volunteer->fresh()->community_join_status);
        $this->assertSame(1, $volunteer->fresh()->status);
        Mail::assertSent(CommunityJoinDecisionMail::class, function (CommunityJoinDecisionMail $mail) use ($volunteer): bool {
            return $mail->volunteer->is($volunteer) && $mail->status === 'accepted';
        });
    }

    public function test_signed_decline_records_decision_and_sends_confirmation_email(): void
    {
        Mail::fake();
        $volunteer = $this->makeVolunteer('Declined Volunteer');
        $url = app(CommunityInvitationService::class)->signedDeclineUrl($volunteer);

        $this->get($url)->assertRedirect(route('awards'));

        $this->assertSame('declined', $volunteer->fresh()->community_join_status);
        Mail::assertSent(CommunityJoinDecisionMail::class, function (CommunityJoinDecisionMail $mail): bool {
            return $mail->status === 'declined';
        });
    }

    public function test_logged_in_volunteer_can_accept_own_invite_without_signature(): void
    {
        Mail::fake();
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = $this->makeVolunteer('Self Accept', $user);

        $this->actingAs($user)->post(route('awards.accept', $volunteer))->assertRedirect(route('awards'));

        $this->assertSame('accepted', $volunteer->fresh()->community_join_status);
        Mail::assertSent(CommunityJoinDecisionMail::class);
    }

    public function test_logged_in_volunteer_cannot_accept_another_volunteers_invite(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $this->makeVolunteer('Acting Volunteer', $user);
        $other = $this->makeVolunteer('Other Volunteer');

        $this->actingAs($user)->post(route('awards.accept', $other))->assertForbidden();
        $this->assertSame('pending', $other->fresh()->community_join_status);
    }

    public function test_invite_email_contains_personal_accept_and_decline_links(): void
    {
        Mail::fake();
        $volunteer = $this->makeVolunteer('Mail Volunteer');
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'certificate' => 'certificates/mail.svg',
            'verified' => true,
        ]);

        $sent = app(CommunityInvitationService::class)->invitePendingCertificateHolders();

        $this->assertSame(1, $sent);
        Mail::assertSent(CommunityInviteMail::class, function (CommunityInviteMail $mail) use ($volunteer): bool {
            return $mail->volunteer->is($volunteer)
                && str_contains($mail->acceptUrl, '/awards/'.$volunteer->id.'/accept')
                && str_contains($mail->declineUrl, '/awards/'.$volunteer->id.'/decline');
        });
    }

    private function makeVolunteer(string $name, ?User $user = null): Volunteer
    {
        $user ??= User::factory()->create(['role' => User::ROLE_VOLUNTEER, 'name' => $name, 'email' => strtolower(str_replace(' ', '.', $name)).'@example.test']);

        return Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => $name,
            'company_id' => Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
            'community_join_status' => 'pending',
        ]);
    }
}
