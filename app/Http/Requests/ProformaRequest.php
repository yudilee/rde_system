<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProformaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $proformaId = $this->route('proforma')?->id;

        return [
            'proforma_number' => ['required', 'string', 'max:10', Rule::unique('proformas', 'proforma_number')->ignore($proformaId)],
            'job_description_code' => ['nullable', 'string', 'max:10'],
            'price_unit' => ['nullable', 'string', 'max:10'],
            'num_units' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'max:1'],
            'total_sparepart' => ['nullable', 'numeric'],
            'total_labor' => ['nullable', 'numeric'],
            'total_overhead' => ['nullable', 'numeric'],
            'total_profit' => ['nullable', 'numeric'],
            'grand_total' => ['nullable', 'numeric'],
            'job_number' => ['nullable', 'string', 'max:10'],
            'job_type' => ['nullable', 'string', 'max:1'],
            'description' => ['nullable', 'string'],
        ];
    }
}
