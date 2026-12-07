<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LeaveTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['إجازة سنوية', 'إجازة مرضية', 'إجازة طارئة', 'إجازة بدون أجر']),
            'code' => strtoupper($this->faker->unique()->lexify('LV-???')),
            'days_per_year' => $this->faker->numberBetween(5, 30),
            'is_paid' => true,
            'is_active' => true,
        ];
    }
}
