<?php

namespace App\Http\Requests;

class UpdateEmployeeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('employee'));
    }

    public function rules(): array
    {
        $employee = $this->route('employee');

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'unique:users,email,'.$employee->user_id, 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'department_id' => ['sometimes', 'exists:departments,id'],
            'position_id' => ['sometimes', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'salary' => ['sometimes', 'numeric', 'min:0'],
            'insurance_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'employment_type' => ['sometimes', 'in:full_time,part_time,contract,internship'],
            'status' => ['sometimes', 'in:active,probation,on_leave,terminated,resigned'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female'],
            'address' => ['nullable', 'string', 'max:500'],
            'national_id' => ['nullable', 'string', 'max:20', 'unique:employees,national_id,'.$employee->id],
            'bank_account' => ['nullable', 'string', 'max:50'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}
