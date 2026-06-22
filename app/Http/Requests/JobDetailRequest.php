<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => 'nullable|max:5',
            'job_type' => 'nullable|max:1',
            'job_unit' => 'nullable|numeric',
            'cost0' => 'nullable|numeric',
            'cost1' => 'nullable|numeric',
            'cost2' => 'nullable|numeric',
            'cost3' => 'nullable|numeric',
            'total_cost' => 'nullable|numeric',
            'status' => 'nullable|max:1',
            'status2' => 'nullable|max:1',
            'chassis' => 'nullable|max:25',
            'engineer' => 'nullable|max:25',
            'police_number' => 'nullable|max:15',
            'product' => 'nullable|max:15',
            'received_by' => 'nullable|max:10',
            'receive_date' => 'nullable|date',
            'finish_code' => 'nullable|max:6',
            'finish_date' => 'nullable|date',
            'delivery_code' => 'nullable|max:6',
            'delivery_date' => 'nullable|date',
            'acc_date' => 'nullable|date',
            'actual_date' => 'nullable|date',
            'last_operation_date' => 'nullable|date',
            'last_operation_time' => 'nullable|max:8',
            'operation_code' => 'nullable|max:10',
            'operation_desc' => 'nullable|max:20',
            'notes' => 'nullable',
        ];
    }
}
