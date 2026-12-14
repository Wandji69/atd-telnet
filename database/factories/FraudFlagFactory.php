<?php

namespace Database\Factories;

use App\Models\AttendanceEvent;
use App\Models\FraudFlag;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FraudFlag> */
class FraudFlagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'attendance_event_id' => AttendanceEvent::factory(),
            'score' => 70,
            'scorer' => 'stub',
        ];
    }
}