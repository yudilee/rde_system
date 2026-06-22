<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_code' => ['required', 'string', 'max:10'],
            'sales_code' => ['nullable', 'string', 'max:10'],
            'visit_date' => ['nullable', 'date'],
            'visit_time' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
