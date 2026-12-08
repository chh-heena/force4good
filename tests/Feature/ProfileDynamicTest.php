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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileDynamicTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_profile_shows_dynamic_volunteer_and_activity(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => 'Dynamic Volunteer',
            'job_title' => 'CSR Lead',
            'company_id' => Company::factory(),
            'bio' => 'I volunteer every month.',
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
            'total_hours' => 4,
        ]);
        $nfp = Nfp::factory()->create([
            'name' => 'Awaaz Foundation',
            'website' => 'www.awaaz.org',
        ]);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'cause' => '🌱 Environment',
            'hours' => 4,
            'description' => 'Beach cleanup with colleagues',
            'activity_date' => now()->toDateString(),
        ]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Dynamic Volunteer')
            ->assertSee('CSR Lead')
            ->assertSee('I volunteer every month.')
            ->assertSee('Beach cleanup with colleagues')
            ->assertSee('4.0')
            ->assertSee('Awaaz Foundation')
            ->assertSee('href="https://awaaz.org" target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('✏️ Edit profile')
            ->assertSee('name="name"', false)
            ->assertSee('name="hours"', false)
            ->assertSee('name="amount"', false)
            ->assertSee('data-share-type="activity"', false)
            ->assertSee('data-share-type="volunteer"', false)
            ->assertSee('✏️ Edit post')
            ->assertDontSee('Shared to LinkedIn!');

        $this->get(route('volunteers.show', $volunteer))
            ->assertOk()
            ->assertSee('Dynamic Volunteer')
            ->assertSee('Beach cleanup with colleagues')
            ->assertDontSee('✏️ Edit profile')
            ->assertDontSee('composer-card', false)
            ->assertDontSee('✏️ Edit post');
    }

    public function test_profile_shows_force4good_certificate(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => 'Certified Volunteer',
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
        ]);
        Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => Nfp::factory()->create(['name' => 'The Hans Foundation']),
            'certificate' => 'certificates/certified.svg',
            'verified' => true,
            'hours' => 16,
            'description' => 'Participated in The Hans Foundation Hackathon through Force4Good. Recognised for 8 hours plus 8 bonus hours.',
        ]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Force4Good certificates')
            ->assertSee('The Hans Foundation')
            ->assertSee('16 hours')
            ->assertSee(asset('storage/certificates/certified.svg'), false);
    }

    public function test_volunteer_can_upload_document_and_cannot_replace_pending_document(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post(route('profile.document.store'), [
            'document' => UploadedFile::fake()->image('identity-card.jpg'),
        ])->assertRedirect(route('profile'));

        $document = VolunteerDocument::query()->firstOrFail();
        $this->assertSame(VolunteerDocument::STATUS_PENDING, $document->status);
        Storage::disk('public')->assertExists($document->path);

        $this->actingAs($user)->post(route('profile.document.store'), [
            'document' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertForbidden();
        $this->assertDatabaseHas('volunteer_documents', ['volunteer_id' => $volunteer->id, 'status' => 'pending']);
    }

    public function test_rejected_document_can_be_replaced_and_returns_to_pending(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create(['user_id' => $user->id]);
        $document = VolunteerDocument::query()->create([
            'volunteer_id' => $volunteer->id,
            'path' => 'volunteer-documents/old.jpg',
            'status' => VolunteerDocument::STATUS_REJECTED,
        ]);

        $this->actingAs($user)->post(route('profile.document.store'), [
            'document' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('volunteer_documents', [
            'id' => $document->id,
            'volunteer_id' => $volunteer->id,
            'status' => VolunteerDocument::STATUS_PENDING,
        ]);
    }

    public function test_non_volunteer_cannot_upload_document(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($user)->post(route('profile.document.store'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_only_document_owner_can_view_document(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create(['user_id' => $owner->id]);
        $document = VolunteerDocument::query()->create([
            'volunteer_id' => $volunteer->id,
            'path' => 'volunteer-documents/identity.jpg',
        ]);
        Storage::disk('public')->put($document->path, 'image');

        $otherVolunteer = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $this->actingAs($otherVolunteer)->get(route('profile.document.show'))->assertNotFound();
        $this->actingAs($owner)->get(route('profile.document.show'))->assertOk();
    }
}
