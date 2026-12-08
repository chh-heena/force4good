<?php

namespace Tests\Feature;

use App\Mail\CommunityInviteMail;
use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCertificateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_admin_can_upload_and_generate_certificate(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $activity = $this->makeCertifiedActivity();

        $this->actingAs($admin)->put(route('admin.certificates.update', $activity), [
            'certificate' => UploadedFile::fake()->image('certificate.jpg', 800, 600),
        ])->assertRedirect(route('admin.certificates.index'));

        $activity->refresh();
        $this->assertNotNull($activity->certificate);
        $this->assertTrue(str_starts_with((string) $activity->certificate, 'certificates/'));
        Storage::disk('public')->assertExists($activity->certificate);

        $this->actingAs($admin)->post(route('admin.certificates.generate', $activity))
            ->assertRedirect(route('admin.certificates.index'));

        $activity->refresh();
        $this->assertSame('certificates/activity-'.$activity->id.'.svg', $activity->certificate);
        Storage::disk('public')->assertExists($activity->certificate);
        $this->assertStringContainsString('Certificate of Recognition', Storage::disk('public')->get($activity->certificate));
    }

    public function test_admin_can_send_pending_community_invites(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->makeCertifiedActivity();

        $this->actingAs($admin)->post(route('admin.certificates.send-invites'))
            ->assertRedirect(route('admin.certificates.index'));

        Mail::assertSent(CommunityInviteMail::class);
    }

    public function test_admin_can_send_invite_for_one_certificate_row(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $activity = $this->makeCertifiedActivity('Row Invite Volunteer', 'row.invite@example.test');

        $this->actingAs($admin)->post(route('admin.certificates.invite', $activity))
            ->assertRedirect(route('admin.certificates.index'));

        Mail::assertSent(CommunityInviteMail::class, function (CommunityInviteMail $mail) use ($activity): bool {
            return $mail->volunteer->is($activity->volunteer);
        });
    }

    public function test_admin_can_search_certificates_by_name_and_email(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $match = $this->makeCertifiedActivity('Searchable Cert', 'searchable.cert@example.test');
        $this->makeCertifiedActivity('Other Person', 'other.person@example.test');

        $this->actingAs($admin)->get(route('admin.certificates.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Cert')
            ->assertSee('searchable.cert@example.test')
            ->assertSee('S.No.')
            ->assertSee('Email invite')
            ->assertDontSee('Other Person');

        $this->actingAs($admin)->get(route('admin.certificates.index', ['search' => 'other.person@']))
            ->assertOk()
            ->assertSee('Other Person')
            ->assertDontSee('Searchable Cert');

        $this->assertNotNull($match->id);
    }

    public function test_non_admin_cannot_manage_certificates(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $activity = $this->makeCertifiedActivity();

        $this->actingAs($user)->get(route('admin.certificates.index'))->assertRedirect(route('profile'));
        $this->actingAs($user)->post(route('admin.certificates.generate', $activity))->assertRedirect(route('profile'));
        $this->actingAs($user)->post(route('admin.certificates.invite', $activity))->assertRedirect(route('profile'));
    }

    private function makeCertifiedActivity(string $name = 'Certified Volunteer', string $email = 'certified@example.test'): Activity
    {
        $user = User::factory()->create([
            'role' => User::ROLE_VOLUNTEER,
            'name' => $name,
            'email' => $email,
        ]);
        $volunteer = Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => $name,
            'company_id' => Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
            'community_join_status' => 'pending',
        ]);

        return Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => Nfp::factory(),
            'verified' => true,
            'certificate' => 'certificates/pending.svg',
            'description' => 'Participated in The Hans Foundation Hackathon through Force4Good. Recognised for 8 hours plus 8 bonus hours.',
        ]);
    }
}
