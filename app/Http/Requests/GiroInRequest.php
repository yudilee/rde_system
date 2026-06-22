<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GiroInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_note' => 'nullable|max:8',
            'giro_number' => 'nullable|max:14',
            'bank_name' => 'nullable|max:10',
            'account_no' => 'nullable|max:14',
            'account1' => 'nullable|max:8',
            'account2' => 'nullable|max:8',
            'entry_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'due_date2' => 'nullable|date',
            'clear_date' => 'nullable|date',
            'from_party' => 'nullable|max:15',
            'notes' => 'nullable',
            'amount' => 'nullable|numeric',
            'cancel_code' => 'nullable|max:8',
            'cancel_date' => 'nullable|date',
            'reason' => 'nullable|max:30',
            'part_count' => 'nullable|numeric',
            'is_third' => 'nullable|max:1',
            'is_debit' => 'nullable|boolean',
            'is_ready' => 'nullable|max:1',
            'memo_notes' => 'nullable',
            'is_last' => 'nullable|max:1',
        ];
    }
}
