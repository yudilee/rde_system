<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_code' => 'nullable|max:20',
            'payment_date' => 'nullable|date',
            'customer_code' => 'nullable|max:20',
            'voucher_number' => 'nullable|max:20',
            'amount' => 'nullable|numeric',
            'status' => 'nullable|max:20',
            'reference_payment' => 'nullable|max:50',
            'notes' => 'nullable|max:500',
        ];
    }
}
