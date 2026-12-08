<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $canSeeSalary = $request->user()?->hasAnyRole(['admin', 'hr'])
            || $request->user()?->id === $this->user_id;

        return [
            'id' => $this->id,
            'employee_code' => $this->employee_code,
            'name' => $this->user->name,
            'email' => $this->user->email,
            'phone' => $this->user->phone,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'position' => new PositionResource($this->whenLoaded('position')),
            'manager' => $this->whenLoaded('manager', fn () => [
                'id' => $this->manager->id,
                'name' => $this->manager->user->name,
            ]),
            'hire_date' => $this->hire_date?->toDateString(),
            'salary' => $this->when($canSeeSalary, (float) $this->salary),
            'insurance_rate' => $this->when($canSeeSalary, $this->insuranceRate()),
            'employment_type' => $this->employment_type,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'birth_date' => $this->birth_date?->toDateString(),
            'gender' => $this->gender,
            'address' => $this->address,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
