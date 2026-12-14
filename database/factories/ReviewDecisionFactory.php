<?php

namespace Database\Factories;

use App\Models\AttendanceEvent;
use App\Models\ReviewDecision;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ReviewDecision> */
class ReviewDecisionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject_type' => AttendanceEvent::class,
            'subject_id' => AttendanceEvent::factory(),
            'action' => 'override',
            'reason' => fake()->sentence(),
        ];
    }
}