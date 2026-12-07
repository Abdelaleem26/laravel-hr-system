<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date->toDateString(),
            'check_in' => $this->check_in,
            'check_out' => $this->check_out,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'work_hours' => $this->work_hours !== null ? (float) $this->work_hours : null,
            'late_minutes' => $this->late_minutes,
            'notes' => $this->notes,
            'employee' => $this->whenLoaded('employee', fn () => [
                'id' => $this->employee->id,
                'name' => $this->employee->user->name,
                'employee_code' => $this->employee->employee_code,
            ]),
        ];
    }
}
