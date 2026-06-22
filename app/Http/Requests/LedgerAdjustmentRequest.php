<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LedgerAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_code' => ['required', 'string', 'max:10'],
            'adjustment_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric'],
        ];
    }
}
