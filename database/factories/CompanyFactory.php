<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'industry' => fake()->randomElement([
                'Technology & IT',
                'Banking & Financial Services',
                'Consumer Goods',
                'Consulting & Professional Services',
            ]),
            'employee_count' => fake()->numberBetween(50, 50000),
            'description' => fake()->sentence(),
            'region' => 'india',
        ];
    }
}
