<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimeRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required|string|max:10',
            'job_number' => 'required|string|max:10',
            'job_type' => 'nullable|string|max:1',
            'job_unit' => 'nullable|integer',
            'operation_code' => 'nullable|string|max:10',
            'operation_description' => 'nullable|string|max:100',
            'work_date' => 'required|date',
            'start_time' => 'nullable',
            'stop_time' => 'nullable',
            'work_hours' => 'required|numeric|min:0',
        ];
    }
}
