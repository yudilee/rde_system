<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'voucher_number' => 'nullable|max:20',
            'payment_code' => 'nullable|max:20',
            'payment_date' => 'nullable|date',
            'vendor_code' => 'nullable|max:20',
            'amount' => 'nullable|numeric',
            'reference_payment' => 'nullable|max:50',
        ];
    }
}
