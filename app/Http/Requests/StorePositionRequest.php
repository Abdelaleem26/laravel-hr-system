<?php

namespace App\Http\Requests;

class StorePositionRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'hr']);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'exists:departments,id'],
            'level' => ['required', 'in:junior,mid,senior,lead'],
            'base_salary' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
