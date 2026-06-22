<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobDescriptionCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:10',
            'description' => 'nullable|string|max:100',
            'long_description' => 'nullable|string',
            'position' => 'nullable|integer',
            'length' => 'nullable|integer',
        ];
    }
}
