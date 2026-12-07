<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $checkIn = $this->faker->time('H:i:s', '09:30:00');

        return [
            'employee_id' => Employee::factory(),
            'date' => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'check_in' => $checkIn,
            'check_out' => $this->faker->time('H:i:s', '18:00:00'),
            'status' => $this->faker->randomElement(['present', 'present', 'present', 'late']),
            'work_hours' => $this->faker->randomFloat(2, 6, 9),
            'late_minutes' => 0,
        ];
    }
}
