<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountMappingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $accountMappingId = $this->route('account_mapping')?->id;

        return [
            'transaction_type' => ['required', 'string', 'max:2', Rule::unique('account_mappings', 'transaction_type')->ignore($accountMappingId)],
            'account_code' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:100'],
        ];
    }
}
