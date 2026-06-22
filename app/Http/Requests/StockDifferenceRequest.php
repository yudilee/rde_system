<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockDifferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'part_number' => 'nullable|max:255',
            'system_qty' => 'nullable|numeric',
            'physical_qty' => 'nullable|numeric',
            'stock_date' => 'nullable|date',
            'stock_time' => 'nullable|max:255',
        ];
    }
}
