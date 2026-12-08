<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Volunteer>
 */
class VolunteerFactory extends Factory
{
    protected $model = Volunteer::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'job_title' => fake()->jobTitle(),
            'company_id' => Company::factory(),
            'linkedin' => null,
            'bio' => fake()->sentence(12),
            'rank_id' => Rank::query()->where('level', 1)->value('id'),
            'total_hours' => 0,
            'status' => Volunteer::STATUS_PENDING,
        ];
    }
}
