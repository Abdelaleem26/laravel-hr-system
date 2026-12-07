<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        $names = ['الموارد البشرية', 'تكنولوجيا المعلومات', 'المبيعات', 'التسويق', 'المالية', 'العمليات', 'خدمة العملاء'];

        return [
            'name' => $this->faker->randomElement($names).' '.$this->faker->numberBetween(10, 999),
            'code' => strtoupper($this->faker->unique()->lexify('DEPT-???')),
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
