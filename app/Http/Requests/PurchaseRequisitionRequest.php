<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseRequisitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'voucher_date' => 'required|date',
            'requisition_type' => 'nullable|max:1',
            'job_number' => 'nullable|max:5',
            'job_type' => 'nullable|max:1',
            'part_number' => ['required', 'max:10', Rule::exists('parts', 'part_number')],
            'description' => 'nullable|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'uom' => 'nullable|string|max:10',
            'conversion_factor' => 'nullable|numeric|min:0.0001',
            'priority' => 'nullable|integer|min:0|max:9',
            'notes' => 'nullable|string',
            'status' => 'nullable|max:3',
        ];

        if ($this->isMethod('POST')) {
            $rules['voucher_number'] = ['required', 'max:10', Rule::unique('purchase_requisitions', 'voucher_number')];
        }

        return $rules;
    }
}
