<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DownPaymentRequest extends FormRequest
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
            'contract_number' => 'nullable|max:20',
            'voucher_number' => 'nullable|max:20',
            'vendor_code' => 'nullable|max:20',
            'amount' => 'nullable|numeric',
            'tax_amount' => 'nullable|numeric',
            'tax_voucher' => 'nullable|max:20',
            'reference_payment' => 'nullable|max:50',
        ];
    }
}
