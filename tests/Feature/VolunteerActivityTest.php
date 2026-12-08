<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryConfirmation;
use App\Mail\ContactEnquiryReceived;
use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerPhoto;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VolunteerActivityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_volunteer_can_post_activity_and_see_it_on_profile_and_feed(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $nfp = Nfp::factory()->create([
            'name' => 'Awaaz Foundation',
            'website' => 'https://www.awaaz.org/feed',
        ]);

        $this->actingAs($user)->post(route('activities.store'), [
            'cause' => '🌱 Environment',
            'nfp_id' => $nfp->id,
            'hours' => 4,
            'activity_date' => now()->toDateString(),
            'description' => 'Beach cleanup with colleagues',
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('activities', [
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'description' => 'Beach cleanup with colleagues',
        ]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Beach cleanup with colleagues')
            ->assertDontSee('nfp-site-preview', false)
            ->assertSee('🌟')
            ->assertSee('4.0');

        $this->get(route('feed'))
            ->assertOk()
            ->assertSee('Beach cleanup with colleagues')
            ->assertDontSee('nfp-site-preview', false);
    }

    public function test_new_activity_nfp_website_is_stored_as_main_domain(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();

        $this->actingAs($user)->post(route('activities.store'), [
            'cause' => '🌱 Environment',
            'nfp_name' => 'Awaaz Foundation',
            'nfp_website' => 'https://www.awaaz.org/feed',
            'hours' => 4,
            'activity_date' => now()->toDateString(),
            'description' => 'Beach cleanup with colleagues',
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('nfps', [
            'name' => 'Awaaz Foundation',
            'website' => 'https://awaaz.org',
        ]);
        $this->assertDatabaseHas('activities', [
            'volunteer_id' => $volunteer->id,
            'description' => 'Beach cleanup with colleagues',
        ]);
    }

    public function test_profile_displays_rank_based_on_total_hours_instead_of_saved_rank_id(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $legend = Rank::query()->where('name', 'Legend')->firstOrFail();
        $legend->update(['hours_required' => 200]);
        $volunteer->update([
            'rank_id' => $legend->id,
            'total_hours' => 16,
        ]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('class="track-current">🟠 Volunteer</span>', false);

        $this->assertSame($legend->id, $volunteer->fresh()->rank_id);
    }

    public function test_volunteer_can_upload_activity_photo_and_see_posted_time_and_notification(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $taggedVolunteer = Volunteer::factory()->create(['name' => 'Priya Singh']);
        $nfp = Nfp::factory()->create(['name' => 'Awaaz Foundation']);

        $this->actingAs($user)->post(route('activities.store'), [
            'cause' => '🌱 Environment',
            'nfp_id' => $nfp->id,
            'hours' => 4,
            'activity_date' => now()->toDateString(),
            'description' => 'Beach cleanup with colleagues',
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
            'photo' => File::fake()->image('activity-photo.jpg', 1200, 800),
        ])->assertRedirect(route('profile'));

        $activity = Activity::query()->latest('id')->firstOrFail();

        $this->assertNotNull($activity->photo);
        $this->assertStringContainsString('activities/', $activity->photo);
        $this->assertDatabaseHas('activity_tags', [
            'activity_id' => $activity->id,
            'tagged_volunteer_id' => $taggedVolunteer->id,
        ]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Beach cleanup with colleagues')
            ->assertSee('storage/activities/')
            ->assertSee('Notified')
            ->assertSee($activity->created_at->format('j M Y'));
    }

    public function test_volunteer_can_delete_owned_activity_and_recalculate_hours(): void
    {
        Storage::fake('public');
        Rank::query()->where('level', 6)->update(['hours_required' => 200]);
        Rank::query()->where('level', 7)->update(['hours_required' => 500]);
        [$user, $volunteer] = $this->makeVolunteerUser();
        $taggedVolunteer = Volunteer::factory()->create();
        $inspirationUser = User::factory()->create();
        $deletedActivityPhoto = 'activities/deleted-photo.jpg';
        Storage::disk('public')->put($deletedActivityPhoto, 'photo');

        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'hours' => 4,
            'photo' => $deletedActivityPhoto,
        ]);
        $remainingActivity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'hours' => 2,
        ]);
        $volunteer->update(['total_hours' => 6]);
        $activity->taggedVolunteers()->attach($taggedVolunteer->id);
        $activity->inspirations()->create(['user_id' => $inspirationUser->id]);
        $activity->shares()->create(['user_id' => $user->id, 'platform' => 'linkedin']);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee(route('activities.destroy', $activity))
            ->assertSee('Delete this activity?');

        $this->actingAs($user)
            ->delete(route('activities.destroy', $activity))
            ->assertRedirect(route('profile'))
            ->assertSessionHas('status', 'Activity deleted.');

        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
        $this->assertDatabaseHas('activities', ['id' => $remainingActivity->id]);
        $this->assertDatabaseMissing('shares', [
            'shareable_type' => Activity::class,
            'shareable_id' => $activity->id,
        ]);
        $this->assertDatabaseMissing('activity_tags', ['activity_id' => $activity->id]);
        $this->assertDatabaseMissing('inspirations', ['activity_id' => $activity->id]);
        $this->assertDatabaseHas('volunteers', [
            'id' => $volunteer->id,
            'total_hours' => 2,
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
        ]);
        Storage::disk('public')->assertMissing($deletedActivityPhoto);
    }

    public function test_volunteer_cannot_delete_another_volunteers_activity(): void
    {
        [$user] = $this->makeVolunteerUser();
        $activity = Activity::factory()->create();

        $this->actingAs($user)
            ->delete(route('activities.destroy', $activity))
            ->assertNotFound();

        $this->assertDatabaseHas('activities', ['id' => $activity->id]);
    }

    public function test_guest_cannot_delete_activity(): void
    {
        $activity = Activity::factory()->create();

        $this->delete(route('activities.destroy', $activity))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('activities', ['id' => $activity->id]);
    }

    public function test_volunteer_can_upload_multiple_profile_gallery_images_and_tag_colleagues(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $taggedVolunteer = Volunteer::factory()->create([
            'name' => 'Priya Singh',
            'user_id' => User::factory()->create(['name' => 'Priya Singh', 'email' => 'priya@example.com'])->id,
        ]);
        $secondTaggedVolunteer = Volunteer::factory()->create([
            'name' => 'Asha Kapoor',
            'user_id' => User::factory()->create(['name' => 'Asha Kapoor', 'email' => 'asha@example.com'])->id,
        ]);

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [
                File::fake()->image('team-1.jpg', 1200, 800),
                File::fake()->image('team-2.jpg', 1200, 800),
                File::fake()->image('team-3.jpg', 1200, 800),
                File::fake()->image('team-4.jpg', 1200, 800),
                File::fake()->image('team-5.jpg', 1200, 800),
                File::fake()->image('team-6.jpg', 1200, 800),
            ],
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
        ])->assertRedirect(route('profile'));

        $firstUploadPhotoIds = $volunteer->galleryPhotos()->orderBy('id')->pluck('id');
        $firstUploadPostId = VolunteerPhoto::query()->findOrFail($firstUploadPhotoIds[0])->gallery_post_id;

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [File::fake()->image('team-7.jpg', 1200, 800)],
            'tagged_volunteer_ids' => [$secondTaggedVolunteer->id],
        ])->assertRedirect(route('profile'));

        $secondUploadPhoto = $volunteer->galleryPhotos()->latest('id')->firstOrFail();
        $secondUploadPostId = $secondUploadPhoto->gallery_post_id;

        $this->assertDatabaseHas('volunteer_gallery', [
            'volunteer_id' => $volunteer->id,
        ]);

        $this->assertDatabaseHas('volunteer_gallery_tag', [
            'volunteer_id' => $taggedVolunteer->id,
        ]);
        $this->assertSame(6, $volunteer->galleryPhotos()->where('gallery_post_id', $firstUploadPostId)->count());
        $this->assertSame(1, $volunteer->galleryPhotos()->where('gallery_post_id', $secondUploadPostId)->count());
        $this->assertNotSame($firstUploadPostId, $secondUploadPostId);

        $publicProfile = $this->get(route('volunteers.show', $volunteer));
        $publicProfile->assertOk()
            ->assertSee('1 volunteer tagged')
            ->assertSee('name="gallery-'.$volunteer->id.'-tagged-volunteers"', false)
            ->assertSee('Priya Singh');

        $profileHtml = $publicProfile->getContent();
        preg_match('/<article id="gallery-post-'.$secondUploadPostId.'"[^>]*>(.*?)<\/article>/s', $profileHtml, $secondUploadPhotoCard);
        preg_match('/<article id="gallery-post-'.$firstUploadPostId.'"[^>]*>(.*?)<\/article>/s', $profileHtml, $firstUploadPhotoCard);
        $this->assertSame(2, count($secondUploadPhotoCard));
        $this->assertSame(2, count($firstUploadPhotoCard));
        $this->assertSame(1, substr_count($secondUploadPhotoCard[1], 'gallery-photo-post-tile'));
        $this->assertSame(5, substr_count($firstUploadPhotoCard[1], 'gallery-photo-post-tile'));
        $this->assertSame(6, substr_count($firstUploadPhotoCard[1], 'gallery-photo-preview-trigger'));
        $this->assertStringContainsString('gallery-photo-post-hidden-previews', $firstUploadPhotoCard[1]);
        $this->assertStringContainsString('gallery-photo-post-images many', $firstUploadPhotoCard[1]);
        $this->assertStringContainsString('+1', $firstUploadPhotoCard[1]);
        $this->assertStringContainsString('Asha Kapoor', $secondUploadPhotoCard[1]);
        $this->assertStringNotContainsString('Priya Singh', $secondUploadPhotoCard[1]);
        $this->assertStringContainsString('Priya Singh', $firstUploadPhotoCard[1]);
        $this->assertStringNotContainsString('Asha Kapoor', $firstUploadPhotoCard[1]);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Photos')
            ->assertSee('storage/volunteer-photos/');

        $this->actingAs($taggedVolunteer->user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Photos')
            ->assertDontSee('storage/volunteer-photos/');
    }

    public function test_photo_post_rejects_more_than_ten_images(): void
    {
        Storage::fake('public');
        [$user, $volunteer] = $this->makeVolunteerUser();
        $images = [];

        for ($index = 1; $index <= 11; $index++) {
            $images[] = File::fake()->image('photo-'.$index.'.jpg', 1200, 800);
        }

        $this->followingRedirects()->actingAs($user)->from(route('profile'))->post(route('profile.gallery.store'), [
            'images' => $images,
        ])
            ->assertOk()
            ->assertSee('A photo post can contain up to 10 photos.')
            ->assertSee('class="modal-overlay open" id="gallery-overlay"', false);

        $this->assertSame(0, $volunteer->galleryPhotos()->count());
        $this->assertSame([], Storage::disk('public')->allFiles('volunteer-photos'));
    }

    public function test_photo_upload_modal_lists_all_volunteers_and_offers_tag_all(): void
    {
        [$user] = $this->makeVolunteerUser();

        for ($index = 1; $index <= 50; $index++) {
            Volunteer::factory()->create([
                'name' => sprintf('Volunteer %02d', $index),
            ]);
        }
        Volunteer::factory()->create(['name' => 'ZZZ Volunteer Beyond Fifty']);

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('Tag all')
            ->assertSee('Untag all')
            ->assertSee('id="gallery-untag-all"', false)
            ->assertSee('gallery-tag-count', false)
            ->assertSee('aria-label="Tag all 51 volunteers"', false)
            ->assertSee('ZZZ Volunteer Beyond Fifty')
            ->assertSee('onfocus="renderGalleryTagResults()"', false);
    }

    public function test_profile_gallery_images_include_social_share_menu(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $volunteer->update(['name' => 'Priya Mehta']);
        Storage::fake('public');

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [
                File::fake()->image('gallery-share-one.jpg', 1200, 800),
                File::fake()->image('gallery-share-two.jpg', 1200, 800),
            ],
        ])->assertRedirect(route('profile'));

        $photo = $volunteer->galleryPhotos()->oldest('id')->firstOrFail();
        auth()->logout();

        $profileResponse = $this->get(route('volunteers.show', $volunteer));
        $profileResponse
            ->assertOk()
            ->assertSee('gallery-photo-share-action')
            ->assertSee('gallery-share-trigger')
            ->assertSee('Share photo')
            ->assertSee('Copy post link')
            ->assertSee('data-share-type="gallery_photo"', false)
            ->assertDontSee('Volunteer moment from Priya Mehta')
            ->assertDontSee('my Force4Good profile')
            ->assertSee('gallery-photo-file-share-btn')
            ->assertSee('Copy post link')
            ->assertSee('gallery-photo-preview-trigger')
            ->assertSee('gallery-photo-preview-modal')
            ->assertSee('gallery-preview-share-trigger')
            ->assertDontSee('data-authenticated', false)
            ->assertDontSee('requireGalleryShareLogin', false)
            ->assertSee('data-share-id="'.$photo->id.'"', false);

        $profileHtml = $profileResponse->getContent();
        $this->assertSame(1, preg_match('/data-share-images="([^"]+)"/', $profileHtml, $shareImagesMatch));
        $shareImageUrls = json_decode(html_entity_decode($shareImagesMatch[1], ENT_QUOTES), true, 512, JSON_THROW_ON_ERROR);
        $this->assertCount(2, $shareImageUrls);
        $this->assertStringContainsString(
            'data-share-url="'.route('volunteers.show', $volunteer).'#gallery-post-'.$photo->gallery_post_id.'"',
            $profileHtml
        );
    }

    public function test_gallery_photo_share_requires_login_and_records_authenticated_shares(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $photo = VolunteerPhoto::query()->create([
            'volunteer_id' => $volunteer->id,
            'path' => 'volunteer-photos/photo.jpg',
        ]);
        $payload = [
            'platform' => 'whatsapp',
            'shareable_type' => 'gallery_photo',
            'shareable_id' => $photo->id,
        ];

        $this->actingAs($user)
            ->postJson(route('shares.store'), $payload)
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('shares', [
            'user_id' => $user->id,
            'platform' => 'whatsapp',
            'shareable_type' => VolunteerPhoto::class,
            'shareable_id' => $photo->id,
        ]);

        auth()->logout();

        $this->post(route('shares.store'), $payload)
            ->assertRedirect(route('login'));
    }

    public function test_volunteer_can_delete_owned_photo_post_but_not_another_volunteers_post(): void
    {
        Storage::fake('public');
        [$user, $volunteer] = $this->makeVolunteerUser();
        [$otherUser] = $this->makeVolunteerUser();

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [
                File::fake()->image('team-1.jpg', 1200, 800),
                File::fake()->image('team-2.jpg', 1200, 800),
            ],
        ])->assertRedirect(route('profile'));

        $photos = $volunteer->galleryPhotos()->latest('id')->get();
        $photo = $photos->firstOrFail();

        foreach ($photos as $postPhoto) {
            Storage::disk('public')->assertExists($postPhoto->path);
        }

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('gallery-photo-share-action')
            ->assertSee('gallery-share-trigger')
            ->assertSee('gallery-photo-delete-action')
            ->assertSee('aria-label="Delete photo post"', false)
            ->assertDontSee('aria-label="Delete gallery image"', false);

        $this->actingAs($otherUser)
            ->delete(route('profile.gallery.destroy', $photo))
            ->assertForbidden();

        $this->assertSame(2, $volunteer->galleryPhotos()->count());
        foreach ($photos as $postPhoto) {
            Storage::disk('public')->assertExists($postPhoto->path);
        }

        $this->actingAs($user)
            ->delete(route('profile.gallery.destroy', $photo))
            ->assertRedirect(route('profile'));

        $this->assertSame(0, $volunteer->galleryPhotos()->count());
        foreach ($photos as $postPhoto) {
            Storage::disk('public')->assertMissing($postPhoto->path);
        }
    }

    public function test_deleting_legacy_photo_does_not_delete_other_legacy_photos(): void
    {
        Storage::fake('public');
        [$user, $volunteer] = $this->makeVolunteerUser();
        $photo = VolunteerPhoto::query()->create([
            'volunteer_id' => $volunteer->id,
            'path' => 'volunteer-photos/legacy-delete.jpg',
        ]);
        $otherPhoto = VolunteerPhoto::query()->create([
            'volunteer_id' => $volunteer->id,
            'path' => 'volunteer-photos/legacy-keep.jpg',
        ]);
        Storage::disk('public')->put($photo->path, 'photo');
        Storage::disk('public')->put($otherPhoto->path, 'photo');

        $this->actingAs($user)
            ->delete(route('profile.gallery.destroy', $photo))
            ->assertRedirect(route('profile'));

        $this->assertDatabaseMissing('volunteer_gallery', ['id' => $photo->id]);
        $this->assertDatabaseHas('volunteer_gallery', ['id' => $otherPhoto->id]);
        Storage::disk('public')->assertMissing($photo->path);
        Storage::disk('public')->assertExists($otherPhoto->path);
    }

    public function test_volunteer_can_log_private_donation(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $nfp = Nfp::factory()->create();

        $this->actingAs($user)->post(route('donations.store'), [
            'nfp_id' => $nfp->id,
            'amount' => 1500,
            'donated_at' => now()->toDateString(),
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('donations', [
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'amount' => 1500,
        ]);
    }

    public function test_volunteer_can_update_profile_and_record_share(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $activity = Activity::factory()->create(['volunteer_id' => $volunteer->id]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Updated Name',
            'job_title' => 'CSR Lead',
            'company' => 'Acme Corp',
            'bio' => 'I volunteer every month.',
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('volunteers', [
            'id' => $volunteer->id,
            'name' => 'Updated Name',
            'job_title' => 'CSR Lead',
        ]);
        $this->assertDatabaseHas('companies', ['name' => 'Acme Corp']);

        $this->actingAs($user)->postJson(route('shares.store'), [
            'platform' => 'linkedin',
            'shareable_type' => 'activity',
            'shareable_id' => $activity->id,
        ])->assertOk();

        $this->assertDatabaseHas('shares', [
            'user_id' => $user->id,
            'platform' => 'linkedin',
            'shareable_type' => Activity::class,
            'shareable_id' => $activity->id,
        ]);
    }

    public function test_activity_requires_website_when_entering_a_new_nfp_name(): void
    {
        [$user] = $this->makeVolunteerUser();

        $this->actingAs($user)
            ->from(route('profile'))
            ->post(route('activities.store'), [
                'cause' => '📚 Education',
                'nfp_name' => 'Teach For India',
                'hours' => 2,
                'activity_date' => now()->toDateString(),
                'description' => 'Classroom support',
            ])
            ->assertRedirect(route('profile'))
            ->assertSessionHasErrors(['nfp_website']);
    }

    public function test_activity_reuses_nfp_matched_by_website(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $nfp = Nfp::factory()->create([
            'name' => 'Teach For India',
            'website' => 'https://teachforindia.org',
        ]);

        $this->actingAs($user)->post(route('activities.store'), [
            'cause' => '📚 Education',
            'nfp_name' => 'TFI',
            'nfp_website' => 'https://www.teachforindia.org',
            'hours' => 2,
            'activity_date' => now()->toDateString(),
            'description' => 'Classroom support',
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('activities', [
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'description' => 'Classroom support',
        ]);
        $this->assertSame(1, Nfp::query()->where('website', 'https://teachforindia.org')->count());
    }

    public function test_volunteer_can_update_activity_nfp_and_hours(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $nfp = Nfp::factory()->create(['name' => 'Awaaz Foundation']);
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfp->id,
            'hours' => 4,
            'description' => 'Beach cleanup with colleagues',
        ]);

        $this->actingAs($user)->put(route('activities.update', $activity), [
            'nfp_id' => $nfp->id,
            'hours' => 6,
        ])->assertRedirect(route('profile'));

        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'nfp_id' => $nfp->id,
            'hours' => 6,
        ]);
        $this->assertDatabaseHas('volunteers', [
            'id' => $volunteer->id,
            'total_hours' => 6,
        ]);
    }

    public function test_volunteer_can_update_all_activity_details(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $taggedVolunteer = Volunteer::factory()->create();
        $newNfp = Nfp::factory()->create(['name' => 'Teach For India']);
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'cause' => '🌱 Environment',
            'hours' => 4,
            'activity_date' => now()->subDays(5)->toDateString(),
            'description' => 'Old description',
        ]);

        $this->actingAs($user)->put(route('activities.update', $activity), [
            'cause' => '📚 Education',
            'nfp_id' => $newNfp->id,
            'hours' => 6,
            'activity_date' => now()->toDateString(),
            'description' => 'Updated full post description',
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
            'photo' => File::fake()->image('updated-photo.jpg', 1200, 800),
        ])->assertRedirect(route('profile'));

        $activity->refresh();

        $this->assertSame('📚 Education', $activity->cause);
        $this->assertSame($newNfp->id, $activity->nfp_id);
        $this->assertSame('Updated full post description', $activity->description);
        $this->assertNotNull($activity->photo);
        $this->assertStringContainsString('activities/', (string) $activity->photo);
        $this->assertDatabaseHas('activity_tags', [
            'activity_id' => $activity->id,
            'tagged_volunteer_id' => $taggedVolunteer->id,
        ]);
        $this->assertDatabaseHas('volunteers', [
            'id' => $volunteer->id,
            'total_hours' => 6,
        ]);
    }

    public function test_volunteer_cannot_update_another_volunteers_activity(): void
    {
        [$user] = $this->makeVolunteerUser();
        $activity = Activity::factory()->create(['hours' => 3]);

        $this->actingAs($user)->put(route('activities.update', $activity), [
            'hours' => 8,
        ])->assertNotFound();

        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'hours' => 3,
        ]);
    }

    public function test_activity_update_requires_website_when_entering_a_new_nfp_name(): void
    {
        [$user, $volunteer] = $this->makeVolunteerUser();
        $activity = Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'hours' => 4,
        ]);

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('activities.update', $activity), [
                'nfp_name' => 'Teach For India',
                'hours' => 5,
            ])
            ->assertRedirect(route('profile'))
            ->assertSessionHasErrors(['nfp_website']);
    }

    public function test_guest_cannot_post_activity(): void
    {
        $this->post(route('activities.store'), [
            'cause' => '📚 Education',
            'hours' => 2,
            'activity_date' => now()->toDateString(),
            'description' => 'Nope',
        ])->assertRedirect(route('login'));
    }

    public function test_feedback_enquiry_is_emailed_to_admin_and_user(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);
        Mail::fake();

        $this->from(route('feedback'))->post(route('contact.store'), [
            'name' => 'Priya Mehta',
            'email' => 'priya@example.com',
            'message' => 'Typo on the about page heading.',
            'type' => 'feedback',
            'cf-turnstile-response' => 'valid-turnstile-token',
        ])->assertRedirect(route('feedback').'#feedback-form')
            ->assertSessionHas('status');

        Mail::assertSent(ContactEnquiryReceived::class, function (ContactEnquiryReceived $mail): bool {
            return $mail->hasTo(config('mail.contact_admin_address'))
                && $mail->envelope()->subject === 'New Force4Good beta feedback';
        });
        Mail::assertSent(ContactEnquiryConfirmation::class, function (ContactEnquiryConfirmation $mail): bool {
            return $mail->hasTo('priya@example.com');
        });
    }

    public function test_contact_enquiry_is_emailed_to_admin_and_user(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);
        Mail::fake();

        $this->from(route('about'))->post(route('contact.store'), [
            'name' => 'Priya Mehta',
            'email' => 'priya@example.com',
            'message' => 'We would like to bring Force4Good to our team.',
            'type' => 'about',
            'cf-turnstile-response' => 'valid-turnstile-token',
        ])->assertRedirect(route('about').'#contact')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'Priya Mehta',
            'email' => 'priya@example.com',
        ]);
        Mail::assertSent(ContactEnquiryReceived::class, function (ContactEnquiryReceived $mail): bool {
            return $mail->hasTo(config('mail.contact_admin_address'))
                && $mail->hasReplyTo('priya@example.com');
        });
        Mail::assertSent(ContactEnquiryConfirmation::class, function (ContactEnquiryConfirmation $mail): bool {
            return $mail->hasTo('priya@example.com');
        });
    }

    /**
     * @return array{0: User, 1: Volunteer}
     */
    private function makeVolunteerUser(): array
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create([
            'user_id' => $user->id,
            'name' => $user->name,
            'company_id' => Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
        ]);

        return [$user, $volunteer];
    }
}
