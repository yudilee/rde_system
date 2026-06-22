<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')?->id;

        return [
            'customer_code' => ['required', 'max:10', Rule::unique('customers', 'customer_code')->ignore($customerId)],
            'name1' => 'nullable|max:40',
            'address1_line1' => 'nullable|max:40',
            'address1_line2' => 'nullable|max:40',
            'city1' => 'nullable|max:25',
            'zip1' => 'nullable|max:8',
            'phone' => 'nullable|max:20',
            'name2' => 'nullable|max:40',
            'address2_line1' => 'nullable|max:40',
            'address2_line2' => 'nullable|max:40',
            'city2' => 'nullable|max:25',
            'zip2' => 'nullable|max:8',
            'name3' => 'nullable|max:40',
            'contact_person1' => 'nullable|max:20',
            'position1' => 'nullable|max:15',
            'contact_person2' => 'nullable|max:20',
            'position2' => 'nullable|max:15',
            'contact_person3' => 'nullable|max:20',
            'position3' => 'nullable|max:15',
            'sales_code' => 'nullable|max:10',
            'npwp' => 'nullable|max:16',
            'notes' => 'nullable',
        ];
    }
}
