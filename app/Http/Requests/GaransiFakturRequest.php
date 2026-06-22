<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GaransiFakturRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faktur_code' => 'nullable|max:255',
            'customer_code' => 'nullable|max:255',
            'bank_note' => 'nullable|max:255',
            'giro_number' => 'nullable|max:255',
            'entry_date' => 'nullable|date',
            'clear_date' => 'nullable|date',
            'amount' => 'nullable|numeric',
            'payment_status' => 'nullable|max:255',
        ];
    }
}
