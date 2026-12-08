<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'user';
    }

    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:wallet,transfer,cod'],
            'shipping_address' => ['required', 'string', 'max:500'],
        ];
    }
}
