<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LedgerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_code' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric'],
            'reference' => ['nullable', 'string', 'max:20'],
            'reference_date' => ['nullable', 'string', 'max:10'],
            'transaction_id' => ['nullable', 'integer'],
            'area' => ['nullable', 'string', 'max:10'],
            'fact' => ['nullable', 'string', 'max:10'],
            'corrected' => ['nullable', 'boolean'],
            'flag' => ['nullable', 'string', 'max:1'],
        ];
    }
}
