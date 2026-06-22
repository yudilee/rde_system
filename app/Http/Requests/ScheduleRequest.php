<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => 'nullable|string|max:10',
            'job_type' => 'nullable|string|max:1',
            'job_unit' => 'nullable|integer',
            'operation_code' => 'nullable|string|max:10',
            'work_date' => 'nullable|date',
            'work_hours' => 'numeric|min:0|max:24',
            'start_time' => 'nullable',
            'stop_time' => 'nullable',
            'status' => 'nullable|string|max:1',
            'sequence_code' => 'nullable|string|max:4',
            'sequence_number' => 'nullable|integer',
        ];
    }
}
