<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleEmployeeRequest extends FormRequest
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
            'employee_code' => ['required', 'string', 'max:10'],
        ];
    }
}
