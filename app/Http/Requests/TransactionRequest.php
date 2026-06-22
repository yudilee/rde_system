<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'voucher_number' => 'required|string|max:10',
            'voucher_date' => 'required|date',
            'quantity' => 'required|numeric|min:0.01',
            'uom' => 'nullable|string|max:10',
            'conversion_factor' => 'nullable|numeric|min:0.0001',
            'description' => 'nullable|string|max:255',
            'job_number' => 'nullable|string|max:10',
            'reference_voucher' => 'nullable|string|max:10',
            'status' => 'nullable|string|max:3',
        ];

        if ($this->isMethod('POST')) {
            $rules['transaction_type2'] = 'required|string|in:00,10,11,20,21,22,09,18,19';
            $rules['part_number'] = ['required', 'string', 'max:10', Rule::exists('parts', 'part_number')];
            $rules['unit_price'] = 'nullable|numeric|min:0';
            $rules['net_price'] = 'nullable|numeric|min:0';
            $rules['amount'] = 'nullable|numeric|min:0';
        } else {
            $rules['transaction_type2'] = 'required|string';
            $rules['part_number'] = 'required|string|max:10';
            $rules['unit_price'] = 'nullable|numeric';
            $rules['net_price'] = 'nullable|numeric';
            $rules['amount'] = 'nullable|numeric';
        }

        return $rules;
    }
}
