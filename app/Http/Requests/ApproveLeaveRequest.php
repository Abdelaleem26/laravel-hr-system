<?php

namespace App\Http\Requests;

class ApproveLeaveRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('approve', $this->route('leave_request'));
    }

    public function rules(): array
    {
        return [
            'action' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:action,reject', 'nullable', 'string', 'max:1000'],
        ];
    }
}
