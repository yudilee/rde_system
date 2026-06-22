<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimeInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => 'nullable|max:255',
            'job_type' => 'nullable|max:255',
            'job_unit' => 'nullable|numeric',
            'hind_code' => 'nullable|max:255',
            'hind_desc' => 'nullable|max:255',
            'work_date' => 'nullable|date',
            'start_time' => 'nullable|max:255',
            'stop_time' => 'nullable|max:255',
            'work_hours' => 'nullable|numeric',
        ];
    }
}
