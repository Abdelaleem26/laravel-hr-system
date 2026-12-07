<?php

namespace App\Http\Requests;

class StoreTaskRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('assign', \App\Models\Task::class);
    }

    public function rules(): array
    {
        return [
            'project_id' => ['nullable', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['required', 'exists:employees,id'],
            'priority' => ['sometimes', 'in:low,medium,high,urgent'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}
