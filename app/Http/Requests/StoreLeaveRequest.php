<?php

namespace App\Http\Requests;

class StoreLeaveRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\LeaveRequest::class);
    }

    public function rules(): array
    {
        return [
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.after_or_equal' => 'تاريخ بداية الإجازة لا يمكن أن يكون في الماضي.',
            'end_date.after_or_equal' => 'تاريخ نهاية الإجازة يجب أن يكون بعد تاريخ البداية.',
        ];
    }
}
