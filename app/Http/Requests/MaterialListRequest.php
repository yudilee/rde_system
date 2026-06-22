<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaterialListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => ['required', 'string', 'max:10'],
            'part_number' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'job_type' => ['nullable', 'string', 'max:1'],
            'voucher_number' => ['nullable', 'string', 'max:20'],
            'voucher_date' => ['nullable', 'date'],
            'group_code' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'max:1'],
        ];
    }
}
