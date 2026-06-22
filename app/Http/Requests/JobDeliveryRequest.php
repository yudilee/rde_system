<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jobDeliveryId = $this->route('job_delivery')?->id;

        return [
            'delivery_number' => ['required', 'string', 'max:20', Rule::unique('job_deliveries', 'delivery_number')->ignore($jobDeliveryId)],
            'delivery_date' => 'nullable|date',
            'accounting_date' => 'nullable|date',
            'contract_number' => 'nullable|string|max:10',
            'job_number' => 'nullable|string|max:10',
            'job_type' => 'nullable|string|max:1',
            'job_unit' => 'nullable|integer',
            'vehicle_type' => 'nullable|string|max:10',
            'job_description_code' => 'nullable|string|max:10',
            'invoice_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'chassis_number' => 'nullable|string|max:20',
            'engine_number' => 'nullable|string|max:20',
            'product_number' => 'nullable|string|max:20',
            'police_number' => 'nullable|string|max:20',
        ];
    }
}
