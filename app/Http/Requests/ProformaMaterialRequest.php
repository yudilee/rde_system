<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProformaMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proforma_number' => ['required', 'string', 'max:10'],
            'part_number' => ['required', 'string', 'max:10'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:100'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
