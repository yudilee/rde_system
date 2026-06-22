<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartReplacementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'part_number' => 'required|max:255',
            'description_override' => 'nullable|max:255',
        ];
    }
}
