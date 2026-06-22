<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $partId = $this->route('part')?->id;

        return [
            'part_number' => ['required', 'max:10', Rule::unique('parts', 'part_number')->ignore($partId)],
            'description' => 'required|max:25',
            'unit' => 'nullable|max:3',
            'location' => 'nullable|max:8',
            'account_code' => 'nullable|max:8',
            'stock_qty' => 'nullable|numeric',
            'min_stock' => 'nullable|numeric',
            'max_stock' => 'nullable|numeric',
            'avg_cost' => 'nullable|numeric',
            'last_cost' => 'nullable|numeric',
            'sales_price' => 'nullable|numeric',
            'profit_percent' => 'nullable|numeric',
            'price1' => 'nullable|numeric',
            'price2' => 'nullable|numeric',
            'price3' => 'nullable|numeric',
            'vendor1_code' => 'nullable|max:10',
            'vendor2_code' => 'nullable|max:10',
            'vendor3_code' => 'nullable|max:10',
            'status_flags' => 'nullable|max:3',
            'uom_conversions' => 'nullable|array',
            'uom_conversions.*.uom' => 'required_with:uom_conversions|string|max:10',
            'uom_conversions.*.conversion_factor' => 'required_with:uom_conversions|numeric|min:0.0001',
        ];
    }
}
