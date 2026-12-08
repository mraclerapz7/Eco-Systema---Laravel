<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class InspectSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'staff';
    }

    public function rules(): array
    {
        return [
            'waste_category_id' => ['required', 'exists:waste_categories,id'],
            'actual_weight' => ['required', 'numeric', 'min:0.1', 'max:10000'],
            'staff_notes' => ['nullable', 'string', 'max:1000'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
