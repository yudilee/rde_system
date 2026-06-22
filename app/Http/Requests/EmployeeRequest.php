<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'employee_code' => ['required', 'max:10', Rule::unique('employees', 'employee_code')->ignore($employeeId)],
            'name' => 'required|max:50',
            'job_title' => 'nullable|max:50',
        ];
    }
}
