<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class PayrollFactory extends Factory
{
    public function definition(): array
    {
        $base = $this->faker->numberBetween(8000, 30000);
        $allowances = $this->faker->numberBetween(0, 2000);
        $deductions = $this->faker->numberBetween(0, 1000);
        $overtime = $this->faker->numberBetween(0, 1500);
        $insurance = round($base * 0.11, 2);

        return [
            'employee_id' => Employee::factory(),
            'salary_month' => now()->startOfMonth()->toDateString(),
            'base_salary' => $base,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'insurance_deduction' => $insurance,
            'overtime_pay' => $overtime,
            'bonus' => 0,
            'net_salary' => $base + $allowances + $overtime - $deductions - $insurance,
            'status' => 'draft',
        ];
    }
}
