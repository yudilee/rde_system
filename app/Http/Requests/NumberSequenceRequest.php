<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NumberSequenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|max:5',
            'description' => 'nullable|max:20',
            'last_number' => 'required|integer',
            'date_format' => 'nullable|max:10',
        ];
    }
}
