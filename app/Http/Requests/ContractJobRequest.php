<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContractJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contract_number' => 'required|max:6',
            'job_description_code' => 'required|max:9',
            'description' => 'nullable',
            'units' => 'nullable|numeric',
            'unit_price' => 'nullable|numeric',
        ];
    }
}
