<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'part_number' => 'nullable|max:10',
            'group_name' => 'nullable|max:25',
            'notes' => 'nullable',
        ];
    }
}
