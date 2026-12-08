<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\Nfp;
use App\Models\Volunteer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    protected $model = Donation::class;

    public function definition(): array
    {
        return [
            'volunteer_id' => Volunteer::factory(),
            'nfp_id' => Nfp::factory(),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'donated_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
