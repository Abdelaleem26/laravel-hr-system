<?php

namespace App\Http\Requests;

class StoreDepartmentRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'hr']);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
