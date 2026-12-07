<?php

namespace App\Http\Requests;

class StoreProjectRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'hr', 'manager']);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:projects,code'],
            'description' => ['nullable', 'string'],
            'manager_id' => ['required', 'exists:users,id'],
            'status' => ['sometimes', 'in:planning,active,on_hold,completed,cancelled'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['exists:employees,id'],
        ];
    }
}
