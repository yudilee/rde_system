<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockTakeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'part_number' => 'required|string|max:10',
            'system_qty' => 'required|numeric',
            'physical_qty' => 'required|numeric',
            'stock_date' => 'required|date',
        ];
    }
}
