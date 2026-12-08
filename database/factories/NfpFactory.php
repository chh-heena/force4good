<?php

namespace Database\Factories;

use App\Models\Nfp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Nfp>
 */
class NfpFactory extends Factory
{
    protected $model = Nfp::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Foundation',
            'cause' => fake()->randomElement([
                '📚 Education',
                '❤️ Health',
                '🌱 Environment',
                '🏠 Poverty Alleviation',
            ]),
            'description' => fake()->paragraph(),
            'region' => 'india',
        ];
    }
}
