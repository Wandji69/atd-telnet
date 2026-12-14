<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\Intern;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Card> */
class CardFactory extends Factory
{
    public function definition(): array
    {
        return ['intern_id' => Intern::factory()];
    }
}