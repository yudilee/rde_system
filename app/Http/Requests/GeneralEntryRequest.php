<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneralEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_note' => 'nullable|max:50',
            'giro_number' => 'nullable|max:20',
            'account1' => 'nullable|max:20',
            'account2' => 'nullable|max:20',
            'entry_date' => 'nullable|date',
            'amount' => 'nullable|numeric',
            'is_debit' => 'nullable|boolean',
            'notes' => 'nullable|max:500',
            'cancel_code' => 'nullable|max:20',
            'cancel_date' => 'nullable|date',
            'memo_notes' => 'nullable|max:500',
        ];
    }
}
