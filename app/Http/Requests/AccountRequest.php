<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_code' => 'nullable|max:8',
            'description' => 'nullable|max:25',
            'transaction_code' => 'nullable|max:10',
        ];
    }
}
