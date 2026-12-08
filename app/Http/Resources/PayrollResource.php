<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PayrollResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'salary_month' => $this->salary_month->format('Y-m'),
            'base_salary' => (float) $this->base_salary,
            'allowances' => (float) $this->allowances,
            'deductions' => (float) $this->deductions,
            'insurance_deduction' => (float) $this->insurance_deduction,
            'insurance_rate' => $this->employee ? $this->employee->insuranceRate() : null,
            'overtime_pay' => (float) $this->overtime_pay,
            'bonus' => (float) $this->bonus,
            'net_salary' => (float) $this->net_salary,
            'status' => $this->status,
            'paid_at' => $this->paid_at?->toDateTimeString(),
            'notes' => $this->notes,
            'employee' => $this->whenLoaded('employee', fn () => [
                'id' => $this->employee->id,
                'name' => $this->employee->user->name,
                'employee_code' => $this->employee->employee_code,
            ]),
        ];
    }
}
