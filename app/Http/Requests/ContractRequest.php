<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contractId = $this->route('contract')?->id;

        return [
            'contract_number' => ['required', 'max:6', Rule::unique('contracts', 'contract_number')->ignore($contractId)],
            'contract_name' => 'nullable|max:30',
            'contract_date' => 'nullable|date',
            'sales_amount' => 'nullable|numeric',
            'sales_code' => 'nullable|max:2',
            'customer_code' => 'nullable|max:10',
            'customer_name' => 'nullable|max:25',
            'customer_address' => 'nullable|max:30',
            'customer_city' => 'nullable|max:20',
            'finish_date' => 'nullable|date',
            'status' => 'nullable|max:1',
            'payment_notes' => 'nullable',
            'delivery_notes' => 'nullable',
            'notes' => 'nullable',
        ];
    }
}
