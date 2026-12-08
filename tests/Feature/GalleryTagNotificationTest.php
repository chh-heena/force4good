<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerPhoto;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Tests\TestCase;

class GalleryTagNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_gallery_tag_creates_notification_for_tagged_volunteer(): void
    {
        [$user] = $this->makeVolunteerUser();
        $taggedUser = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $taggedVolunteer = Volunteer::factory()->create([
            'user_id' => $taggedUser->id,
            'name' => $taggedUser->name,
        ]);

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [
                File::fake()->image('team-1.jpg', 1200, 800),
                File::fake()->image('team-2.jpg', 1200, 800),
                File::fake()->image('team-3.jpg', 1200, 800),
            ],
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
        ])->assertRedirect(route('profile'));

        $this->assertCount(1, $taggedUser->refresh()->notifications);
        $galleryPostId = VolunteerPhoto::query()
            ->where('volunteer_id', $user->volunteer->id)
            ->value('gallery_post_id');
        $notification = $taggedUser->refresh()->notifications->first();
        $this->assertSame('gallery_tag', $notification->data['type']);
        $this->assertSame(3, VolunteerPhoto::query()->where('gallery_post_id', $galleryPostId)->count());
        $this->assertSame(route('volunteers.show', $user->volunteer).'#gallery-post-'.$galleryPostId, $notification->data['link']);
    }

    public function test_gallery_shows_only_own_uploads(): void
    {
        [$user] = $this->makeVolunteerUser();
        $taggedUser = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $taggedVolunteer = Volunteer::factory()->create([
            'user_id' => $taggedUser->id,
            'name' => $taggedUser->name,
        ]);

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [File::fake()->image('team-1.jpg', 1200, 800)],
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
        ])->assertRedirect(route('profile'));

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('storage/volunteer-photos/');

        $this->actingAs($taggedUser)->get(route('profile'))
            ->assertOk()
            ->assertDontSee('storage/volunteer-photos/');
    }

    public function test_tagged_volunteer_can_poll_notifications_and_mark_read(): void
    {
        [$user] = $this->makeVolunteerUser();
        $taggedUser = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $taggedVolunteer = Volunteer::factory()->create([
            'user_id' => $taggedUser->id,
            'name' => $taggedUser->name,
        ]);

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [
                File::fake()->image('team-1.jpg', 1200, 800),
                File::fake()->image('team-2.jpg', 1200, 800),
            ],
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
        ])->assertRedirect(route('profile'));

        $galleryPostId = VolunteerPhoto::query()
            ->where('volunteer_id', $user->volunteer->id)
            ->value('gallery_post_id');

        $this->actingAs($taggedUser)->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('notifications.0.tagger_name', $user->volunteer->name)
            ->assertJsonPath('notifications.0.link', route('volunteers.show', $user->volunteer).'#gallery-post-'.$galleryPostId);

        $this->actingAs($taggedUser)->postJson(route('notifications.read'))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        $this->assertSame(0, $taggedUser->refresh()->unreadNotifications()->count());
    }

    public function test_notifications_are_scoped_to_logged_in_user(): void
    {
        [$user] = $this->makeVolunteerUser();
        $taggedUser = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $taggedVolunteer = Volunteer::factory()->create(['user_id' => $taggedUser->id]);
        [$otherUser] = $this->makeVolunteerUser();

        $this->actingAs($user)->post(route('profile.gallery.store'), [
            'images' => [File::fake()->image('team-1.jpg', 1200, 800)],
            'tagged_volunteer_ids' => [$taggedVolunteer->id],
        ])->assertRedirect(route('profile'));

        $this->actingAs($otherUser)->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);
    }

    public function test_guest_cannot_poll_notifications(): void
    {
        $this->getJson(route('notifications.index'))->assertUnauthorized();
        $this->postJson(route('notifications.read'))->assertUnauthorized();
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
