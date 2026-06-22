<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorPeriodBalanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vendor_code' => 'required|max:255',
            'period_year' => 'required|numeric',
            'period_month' => 'required|numeric',
            'balance' => 'required|numeric',
        ];
    }
}
