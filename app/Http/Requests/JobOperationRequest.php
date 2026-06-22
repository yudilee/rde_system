<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobOperationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_description_code' => 'required|string|max:10',
            'sequence_number' => 'nullable|integer',
            'operation_code' => 'required|string|max:10',
            'work_hours' => 'nullable|numeric|min:0',
        ];
    }
}
