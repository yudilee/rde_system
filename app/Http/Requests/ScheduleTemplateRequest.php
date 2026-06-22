<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sequence_code' => ['nullable', 'string', 'max:4'],
            'sequence_number' => ['nullable', 'integer'],
            'job_number' => ['nullable', 'string', 'max:10'],
            'job_type' => ['nullable', 'string', 'max:1'],
            'job_unit' => ['nullable', 'integer'],
            'operation_code' => ['nullable', 'string', 'max:10'],
            'work_date' => ['nullable', 'date'],
            'work_hours' => ['nullable', 'numeric', 'min:0'],
            'start_time' => ['nullable', 'string'],
            'stop_time' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:1'],
        ];
    }
}
