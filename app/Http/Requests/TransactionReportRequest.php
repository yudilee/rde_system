<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_type3' => 'nullable|max:20',
            'voucher_number' => 'required|max:30',
            'voucher_date' => 'nullable|date',
            'reference_voucher' => 'nullable|max:30',
            'vendor_code' => 'nullable|max:20',
            'vendor_name' => 'nullable|max:100',
            'job_number' => 'nullable|max:20',
            'job_type' => 'nullable|max:20',
            'job_unit' => 'nullable|numeric',
            'sparepart_amount' => 'nullable|numeric',
            'tax_type' => 'nullable|max:10',
            'tax_amount' => 'nullable|numeric',
            'total_amount' => 'nullable|numeric',
            'status' => 'nullable|max:20',
            'notes' => 'nullable|max:500',
            'operator_code' => 'nullable|max:20',
        ];
    }
}
