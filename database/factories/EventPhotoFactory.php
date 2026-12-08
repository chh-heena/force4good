<?php

namespace Database\Factories;

use App\Models\EventPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventPhoto>
 */
class EventPhotoFactory extends Factory
{
    protected $model = EventPhoto::class;

    public function definition(): array
    {
        return [
            'event_key' => EventPhoto::HACKATHON_EVENT,
            'path' => 'event-photos/'.fake()->uuid().'.jpg',
            'caption' => fake()->sentence(4),
            'sort_order' => 0,
        ];
    }
}
