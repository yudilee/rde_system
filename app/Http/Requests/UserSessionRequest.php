<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => 'nullable|max:255',
            'session_id' => 'nullable|max:255',
            'work_date' => 'nullable|date',
            'start_time' => 'nullable|max:255',
            'stop_time' => 'nullable|max:255',
            'code' => 'nullable|max:255',
            'program' => 'nullable|max:255',
        ];
    }
}
