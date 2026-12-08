<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'coin_rate' => ['required', 'numeric', 'min:1'],
            'min_withdraw' => ['required', 'numeric', 'min:1000'],
        ];
    }
}
