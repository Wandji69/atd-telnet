<?php

namespace Database\Factories;

use App\Models\Intern;
use App\Models\RemoteCheckIn;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RemoteCheckIn> */
class RemoteCheckInFactory extends Factory
{
    public function definition(): array
    {
        return [
            'intern_id' => Intern::factory(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'cell_tower_ref' => 'cell-'.fake()->numerify('#####'),
            'occurred_at' => now(),
            'photo_key' => 'checkins/'.fake()->uuid().'.jpg',
        ];
    }
}