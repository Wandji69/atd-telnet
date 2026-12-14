<?php

namespace Database\Factories;

use App\Models\Intern;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** @extends Factory<Intern> */
class InternFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'pin_hash' => Hash::make('123456'),
            'reference_photo_key' => 'references/'.fake()->uuid().'.jpg',
        ];
    }
}