<?php

namespace Database\Factories;

use App\Models\AttendanceEvent;
use App\Models\Intern;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AttendanceEvent> */
class AttendanceEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'intern_id' => Intern::factory(),
            'kind' => 'terminal',
            'status' => 'CHECKED_IN',
            'occurred_at' => now(),
        ];
    }
}