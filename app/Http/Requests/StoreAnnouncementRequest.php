<?php

namespace App\Http\Requests;

class StoreAnnouncementRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'hr']);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'audience' => ['required', 'in:all,departments,employees'],
            'department_id' => ['required_if:audience,departments', 'nullable', 'exists:departments,id'],
            'published_at' => ['nullable', 'date'],
            'is_pinned' => ['sometimes', 'boolean'],
        ];
    }
}
