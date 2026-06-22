<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GiroOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buku_code' => ['nullable', 'string', 'max:10'],
            'nomor_urut' => ['nullable', 'string', 'max:20'],
            'entry_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric'],
            'description' => ['nullable', 'string'],
            'account1' => ['nullable', 'string', 'max:10'],
            'account2' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
