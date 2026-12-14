<?php

namespace Database\Factories;

use App\Models\Evidence;
use App\Models\Intern;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Evidence> */
class EvidenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'intern_id' => Intern::factory(),
            'object_key' => 'checkins/'.fake()->uuid().'.jpg',
            'captured_at' => now(),
        ];
    }
}