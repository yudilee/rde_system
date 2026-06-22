<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $poId = $this->route('purchase_order');

        $rules = [
            'voucher_date' => 'required|date',
            'vendor_code' => ['required', 'max:10', Rule::exists('vendors', 'vendor_code')],
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.part_number' => ['required', 'max:10', Rule::exists('parts', 'part_number')],
            'items.*.description' => 'nullable|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.uom' => 'nullable|string|max:10',
            'items.*.conversion_factor' => 'nullable|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ];

        if ($this->isMethod('POST')) {
            $rules['voucher_number'] = ['required', 'max:10', Rule::unique('purchase_order_headers', 'voucher_number')];
        }

        return $rules;
    }
}
