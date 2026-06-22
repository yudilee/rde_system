<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vendorId = $this->route('vendor')?->id;

        return [
            'vendor_code' => ['required', 'max:10', Rule::unique('vendors', 'vendor_code')->ignore($vendorId)],
            'name' => 'nullable|max:25',
            'address' => 'nullable|max:30',
            'city' => 'nullable|max:20',
            'phone' => 'nullable|max:20',
            'npwp' => 'nullable|max:16',
            'pkp' => 'nullable|max:16',
            'notes' => 'nullable',
        ];
    }
}
