<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'user';
    }

    public function rules(): array
    {
        return [
            'collection_point_id' => ['required', 'exists:waste_collection_points,id'],
            'waste_category_id' => ['required', 'exists:waste_categories,id'],
            'estimated_weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
            'user_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
