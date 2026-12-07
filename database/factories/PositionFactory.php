<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class PositionFactory extends Factory
{
    public function definition(): array
    {
        $titles = ['مهندس برمجيات', 'محاسب', 'مدير مبيعات', 'مصمم واجهات', 'محلل بيانات', 'مسؤول دعم فني', 'مدير مشروع'];

        return [
            'title' => $this->faker->randomElement($titles),
            'department_id' => Department::factory(),
            'level' => $this->faker->randomElement(['junior', 'mid', 'senior', 'lead']),
            'base_salary' => $this->faker->numberBetween(8000, 40000),
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
