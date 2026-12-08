<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Nfp;
use App\Models\Volunteer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'volunteer_id' => Volunteer::factory(),
            'nfp_id' => Nfp::factory(),
            'cause' => fake()->randomElement([
                '📚 Education',
                '❤️ Health',
                '🌱 Environment',
                '🏠 Poverty Alleviation',
            ]),
            'hours' => fake()->randomFloat(1, 1, 12),
            'activity_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'description' => fake()->paragraph(),
            'verified' => true,
        ];
    }
}
