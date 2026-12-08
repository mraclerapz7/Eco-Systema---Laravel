<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWasteReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:pending,verified,assigned,resolved,rejected'],
            'assigned_staff_id' => ['nullable', 'exists:users,id'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
