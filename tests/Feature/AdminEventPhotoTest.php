<?php

namespace Tests\Feature;

use App\Models\EventPhoto;
use App\Models\User;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEventPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_admin_can_upload_and_delete_event_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $file = UploadedFile::fake()->image('hackathon.jpg', 640, 480);

        $this->actingAs($admin)->post(route('admin.event-photos.store'), [
            'photo' => $file,
            'caption' => 'Team huddle',
        ])->assertRedirect(route('admin.event-photos.index'));

        $photo = EventPhoto::query()->first();
        $this->assertNotNull($photo);
        $this->assertSame('Team huddle', $photo->caption);
        $this->assertSame(EventPhoto::HACKATHON_EVENT, $photo->event_key);
        Storage::disk('public')->assertExists($photo->path);

        $this->get(route('awards'))
            ->assertOk()
            ->assertDontSee('Team huddle')
            ->assertDontSee('Opening circle at the hackathon');

        $this->actingAs($admin)->delete(route('admin.event-photos.destroy', $photo))
            ->assertRedirect(route('admin.event-photos.index'));

        $this->assertDatabaseMissing('event_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->path);
    }

    public function test_non_admin_cannot_upload_event_photos(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);

        $this->actingAs($user)->get(route('admin.event-photos.index'))->assertRedirect(route('profile'));
        $this->actingAs($user)->post(route('admin.event-photos.store'))->assertRedirect(route('profile'));
    }
}
