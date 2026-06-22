<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConstantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|max:10',
            'description' => 'nullable|max:50',
            'type' => 'required|max:20',
        ];
    }
}
