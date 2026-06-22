<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialRequisitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materialRequisitionId = $this->route('material_requisition')?->id;

        return [
            'requisition_number' => ['required', 'string', 'max:20', Rule::unique('material_requisitions', 'requisition_number')->ignore($materialRequisitionId)],
            'part_number' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'job_number' => ['nullable', 'string', 'max:10'],
            'job_type' => ['nullable', 'string', 'max:1'],
            'job_unit' => ['nullable', 'integer'],
            'requisition_date' => ['nullable', 'date'],
            'group_code' => ['nullable', 'string', 'max:10'],
            'sequence' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'max:1'],
            'printed' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
