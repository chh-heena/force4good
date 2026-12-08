<?php

namespace Database\Seeders;

use App\Models\Rank;
use Illuminate\Database\Seeder;

class RankSeeder extends Seeder
{
    public function run(): void
    {
        $ranks = [
            ['level' => 1, 'name' => 'Recruit', 'kit_item' => 'Digital badge', 'hours_required' => 0, 'shares_required' => 5],
            ['level' => 2, 'name' => 'Volunteer', 'kit_item' => 'Lapel pin', 'hours_required' => 8, 'shares_required' => 0],
            ['level' => 3, 'name' => 'Changemaker', 'kit_item' => 'Cap', 'hours_required' => 20, 'shares_required' => 0],
            ['level' => 4, 'name' => 'Champion', 'kit_item' => 'T-shirt', 'hours_required' => 50, 'shares_required' => 0],
            ['level' => 5, 'name' => 'Force Leader', 'kit_item' => 'Mug', 'hours_required' => 100, 'shares_required' => 0],
            ['level' => 6, 'name' => 'Legend', 'kit_item' => 'Hoodie', 'hours_required' => 0, 'shares_required' => 0],
            ['level' => 7, 'name' => 'Force of Nature', 'kit_item' => 'Laptop bag', 'hours_required' => 0, 'shares_required' => 0],
        ];

        foreach ($ranks as $rank) {
            Rank::query()->updateOrCreate(['level' => $rank['level']], $rank);
        }
    }
}
