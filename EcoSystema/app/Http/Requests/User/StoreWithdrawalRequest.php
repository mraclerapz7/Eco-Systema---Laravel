<?php

namespace App\Http\Requests\User;

use App\Services\SettingService;
use Illuminate\Foundation\Http\FormRequest;

class StoreWithdrawalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'user';
    }

    public function rules(SettingService $settings): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:' . $settings->getMinWithdraw()],
            'method' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
        ];
    }
}
