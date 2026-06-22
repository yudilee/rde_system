<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobDescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jobDescriptionId = $this->route('job_description')?->id;

        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('job_descriptions', 'code')->ignore($jobDescriptionId)],
            'description' => 'nullable|string|max:100',
            'long_description' => 'nullable|string',
            'unit_price' => 'nullable|numeric|min:0',
        ];
    }
}
