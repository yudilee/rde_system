<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => 'required|max:5',
            'job_type' => 'required|max:1',
            'job_date' => 'nullable|date',
            'contract_number' => 'nullable|max:6',
            'units' => 'nullable|integer',
            'job_description_code' => 'nullable|max:9',
            'notes' => 'nullable',
            'chassis' => 'nullable|max:25',
            'police_number' => 'nullable|max:10',
            'customer_code' => 'nullable|max:10',
            'customer_name' => 'nullable|max:25',
            'customer_address' => 'nullable|max:30',
            'customer_city' => 'nullable|max:20',
            'status' => 'nullable|max:1',
        ];
    }
}
