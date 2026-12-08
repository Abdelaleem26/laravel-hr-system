<?php

namespace App\Http\Requests;

class StoreEmployeeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Employee::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:admin,hr,manager,employee'],
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'hire_date' => ['required', 'date', 'before_or_equal:today'],
            'salary' => ['required', 'numeric', 'min:0'],
            'insurance_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,internship'],
            'status' => ['sometimes', 'in:active,probation,on_leave,terminated,resigned'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female'],
            'address' => ['nullable', 'string', 'max:500'],
            'national_id' => ['nullable', 'string', 'max:20', 'unique:employees,national_id'],
            'bank_account' => ['nullable', 'string', 'max:50'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}
