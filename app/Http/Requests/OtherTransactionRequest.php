<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OtherTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'nullable|max:20',
            'voucher_number' => 'nullable|max:20',
            'voucher_date' => 'nullable|date',
            'payment_code' => 'nullable|max:20',
            'payment_date' => 'nullable|date',
            'vendor_code' => 'nullable|max:20',
            'amount' => 'nullable|numeric',
            'notes' => 'nullable|max:500',
        ];
    }
}
