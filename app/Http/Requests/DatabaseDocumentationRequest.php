<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DatabaseDocumentationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file_name' => 'nullable|max:255',
            'field_name' => 'nullable|max:255',
            'sequence' => 'nullable|numeric',
            'field_type' => 'nullable|max:255',
            'field_length' => 'nullable|numeric',
            'field_decimals' => 'nullable|numeric',
            'file_name2' => 'nullable|max:255',
            'field_name2' => 'nullable|max:255',
            'notes' => 'nullable',
            'status' => 'nullable|max:255',
        ];
    }
}
