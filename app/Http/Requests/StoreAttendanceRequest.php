<?php

namespace App\Http\Requests;

class StoreAttendanceRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()->employee;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:check_in,check_out'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
