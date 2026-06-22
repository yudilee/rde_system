<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_description_code' => 'required|max:255',
            'part_number' => 'required|max:255',
            'description' => 'nullable|max:255',
            'quantity' => 'nullable|numeric',
            'group_code' => 'nullable|max:255',
        ];
    }
}
