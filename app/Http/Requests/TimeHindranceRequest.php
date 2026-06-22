<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimeHindranceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => ['required', 'string', 'max:10'],
            'hindrance_code' => ['required', 'string', 'max:20'],
            'work_date' => ['required', 'date'],
            'work_hours' => ['required', 'numeric', 'min:0'],
            'job_type' => ['nullable', 'string', 'max:1'],
            'job_unit' => ['nullable', 'integer'],
            'hindrance_description' => ['nullable', 'string', 'max:100'],
            'start_time' => ['nullable', 'string'],
            'stop_time' => ['nullable', 'string'],
        ];
    }
}
