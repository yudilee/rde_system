<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProspectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $prospectId = $this->route('prospect')?->id;

        return [
            'customer_code' => ['required', 'string', 'max:10', Rule::unique('prospects', 'customer_code')->ignore($prospectId)],
            'name1' => ['nullable', 'string', 'max:40'],
            'address1_line1' => ['nullable', 'string', 'max:40'],
            'address1_line2' => ['nullable', 'string', 'max:40'],
            'city1' => ['nullable', 'string', 'max:25'],
            'zip1' => ['nullable', 'string', 'max:8'],
            'phone' => ['nullable', 'string', 'max:20'],
            'name2' => ['nullable', 'string', 'max:40'],
            'address2_line1' => ['nullable', 'string', 'max:40'],
            'address2_line2' => ['nullable', 'string', 'max:40'],
            'city2' => ['nullable', 'string', 'max:25'],
            'zip2' => ['nullable', 'string', 'max:8'],
            'contact_person1' => ['nullable', 'string', 'max:20'],
            'position1' => ['nullable', 'string', 'max:15'],
            'contact_person2' => ['nullable', 'string', 'max:20'],
            'position2' => ['nullable', 'string', 'max:15'],
            'contact_person3' => ['nullable', 'string', 'max:20'],
            'position3' => ['nullable', 'string', 'max:15'],
            'sales_code' => ['nullable', 'string', 'max:10'],
            'npwp' => ['nullable', 'string', 'max:16'],
            'product1' => ['nullable', 'string', 'max:10'],
            'product2' => ['nullable', 'string', 'max:10'],
            'product3' => ['nullable', 'string', 'max:10'],
            'last_visit_date' => ['nullable', 'date'],
            'registration_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
