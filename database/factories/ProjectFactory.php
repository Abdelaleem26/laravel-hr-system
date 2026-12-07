<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'code' => strtoupper($this->faker->unique()->lexify('PRJ-???')),
            'description' => $this->faker->paragraph(),
            'manager_id' => User::factory(),
            'status' => $this->faker->randomElement(['planning', 'active', 'active']),
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            'budget' => $this->faker->numberBetween(50000, 500000),
        ];
    }
}
