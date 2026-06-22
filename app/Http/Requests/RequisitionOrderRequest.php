<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequisitionOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requisitionOrderId = $this->route('requisition_order')?->id;

        return [
            'requisition_number' => ['required', 'string', 'max:20', Rule::unique('requisition_orders', 'requisition_number')->ignore($requisitionOrderId)],
            'purchase_order_number' => ['nullable', 'string', 'max:20'],
            'part_number' => ['required', 'string', 'max:20'],
            'quantity_ordered' => ['required', 'numeric', 'min:0'],
        ];
    }
}
