<?php

namespace Database\Factories;

use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        // نستخدم منصب موجود لو فيه، عشان منعملش أقسام كتير على الفاضي
        $position = Position::inRandomOrder()->first() ?? Position::factory()->create();

        return [
            'user_id' => User::factory(),
            'employee_code' => 'EMP-'.strtoupper(Str::random(6)),
            'department_id' => $position->department_id,
            'position_id' => $position->id,
            'manager_id' => null,
            'hire_date' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'salary' => $this->faker->numberBetween(8000, 35000),
            'insurance_rate' => 11.0,
            'employment_type' => $this->faker->randomElement(['full_time', 'full_time', 'part_time', 'contract']),
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'probation']),
            'birth_date' => $this->faker->dateTimeBetween('-45 years', '-22 years'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'address' => $this->faker->address(),
            'national_id' => $this->faker->unique()->numerify('##############'),
            'bank_account' => $this->faker->bankAccountNumber(),
            'emergency_contact_name' => $this->faker->name(),
            'emergency_contact_phone' => $this->faker->phoneNumber(),
        ];
    }
}
