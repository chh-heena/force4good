<?php

namespace Tests\Feature;

use App\Models\Rank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminRankTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_rank(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.ranks.store'), [
            'level' => 8,
            'name' => 'Impact leader',
            'image' => UploadedFile::fake()->image('rank.png'),
            'background_color' => '#123456',
            'kit_item' => 'Gold badge',
            'hours_required' => 120,
            'shares_required' => 10,
        ])->assertRedirect(route('admin.ranks.index'));

        $rank = Rank::query()->where('level', 8)->firstOrFail();
        $this->assertSame('Impact leader', $rank->name);
        $this->assertSame('#123456', $rank->background_color);
        $this->assertNotNull($rank->image);
        Storage::disk('public')->assertExists($rank->image);
        $this->assertSame('Gold badge', $rank->kit_item);
        $this->assertSame(120, $rank->hours_required);
        $this->assertSame(10, $rank->shares_required);
        $this->actingAs($admin)->get(route('admin.ranks.edit', $rank))
            ->assertOk()
            ->assertSee('value="#123456"', false);

        $this->actingAs($admin)->put(route('admin.ranks.update', $rank), [
            'level' => 9,
            'name' => 'Impact champion',
            'kit_item' => 'Platinum badge',
            'hours_required' => 150,
            'shares_required' => 12,
            'background_color' => '#abcdef',
        ])->assertRedirect(route('admin.ranks.index'));

        $rank->refresh();
        $this->assertSame('Impact champion', $rank->name);
        $this->assertSame(9, $rank->level);
        $this->assertSame('#abcdef', $rank->background_color);

        $this->actingAs($admin)->delete(route('admin.ranks.destroy', $rank))
            ->assertRedirect(route('admin.ranks.index'));
        $this->assertDatabaseMissing('ranks', ['id' => $rank->id]);
        Storage::disk('public')->assertMissing($rank->image);
    }

    public function test_non_admin_cannot_manage_ranks(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);

        $this->actingAs($user)->get(route('admin.ranks.index'))->assertRedirect(route('profile'));
        $this->actingAs($user)->post(route('admin.ranks.store'))->assertRedirect(route('profile'));
    }

    public function test_admin_can_create_rank_without_an_image(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.ranks.store'), [
            'level' => 8,
            'name' => 'Impact leader',
            'kit_item' => 'Gold badge',
            'hours_required' => 120,
            'shares_required' => 10,
        ])->assertRedirect(route('admin.ranks.index'));

        $this->assertDatabaseHas('ranks', [
            'level' => 8,
            'name' => 'Impact leader',
            'image' => null,
        ]);
    }
}
