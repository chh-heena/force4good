<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Inspiration;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InspirationToggleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RankSeeder::class);
    }

    public function test_guest_cannot_toggle_inspiration(): void
    {
        $activity = $this->makeActivity();

        $this->postJson(route('inspirations.toggle', $activity))
            ->assertUnauthorized();
    }

    public function test_user_can_toggle_inspiration_and_feed_shows_persisted_state(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $activity = $this->makeActivity();

        $this->actingAs($user)
            ->postJson(route('inspirations.toggle', $activity))
            ->assertOk()
            ->assertJson([
                'inspired' => true,
                'count' => 1,
            ]);

        $this->assertDatabaseHas('inspirations', [
            'user_id' => $user->id,
            'activity_id' => $activity->id,
        ]);

        $this->actingAs($user)
            ->get(route('feed'))
            ->assertOk()
            ->assertSee('data-inspired="1"', false)
            ->assertSee('Inspired ✓');

        $this->actingAs($user)
            ->postJson(route('inspirations.toggle', $activity))
            ->assertOk()
            ->assertJson([
                'inspired' => false,
                'count' => 0,
            ]);

        $this->assertDatabaseMissing('inspirations', [
            'user_id' => $user->id,
            'activity_id' => $activity->id,
        ]);
    }

    public function test_inspiration_is_unique_per_user_activity(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $activity = $this->makeActivity();

        Inspiration::query()->create([
            'user_id' => $user->id,
            'activity_id' => $activity->id,
        ]);

        $this->actingAs($user)
            ->postJson(route('inspirations.toggle', $activity))
            ->assertOk()
            ->assertJson([
                'inspired' => false,
                'count' => 0,
            ]);

        $this->assertSame(0, Inspiration::query()->count());
    }

    private function makeActivity(): Activity
    {
        $owner = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);
        $volunteer = Volunteer::factory()->create([
            'user_id' => $owner->id,
            'company_id' => Company::factory(),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
        ]);

        return Activity::factory()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => Nfp::factory(),
            'description' => 'Inspiration test activity',
        ]);
    }
}
