<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HolidayFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'عطلة رسمية',
            'date' => $this->faker->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d'),
            'is_recurring' => false,
            'description' => null,
        ];
    }
}
