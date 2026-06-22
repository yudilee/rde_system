<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profile_code' => 'required|max:255',
            'job_description_code' => 'nullable|max:255',
            'unit_price' => 'nullable|numeric',
            'units' => 'nullable|numeric',
            'status' => 'nullable|max:255',
            'sparepart_cost' => 'nullable|numeric',
            'labor_cost' => 'nullable|numeric',
            'overhead_cost' => 'nullable|numeric',
            'profit' => 'nullable|numeric',
            'total_cost' => 'nullable|numeric',
            'job_number' => 'nullable|max:255',
            'job_type' => 'nullable|max:255',
            'description' => 'nullable',
        ];
    }
}
