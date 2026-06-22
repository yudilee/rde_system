<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Customer Code *</label>
        <input type="text" name="customer_code" value="{{ old('customer_code', $customer->customer_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono" required>
        @error('customer_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Name 1</label>
        <input type="text" name="name1" value="{{ old('name1', $customer->name1 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Address 1 - Line 1</label>
        <input type="text" name="address1_line1" value="{{ old('address1_line1', $customer->address1_line1 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Address 1 - Line 2</label>
        <input type="text" name="address1_line2" value="{{ old('address1_line2', $customer->address1_line2 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">City 1</label>
        <input type="text" name="city1" value="{{ old('city1', $customer->city1 ?? '') }}" maxlength="25" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">ZIP 1</label>
        <input type="text" name="zip1" value="{{ old('zip1', $customer->zip1 ?? '') }}" maxlength="8" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">NPWP</label>
        <input type="text" name="npwp" value="{{ old('npwp', $customer->npwp ?? '') }}" maxlength="16" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Sales Code</label>
        <input type="text" name="sales_code" value="{{ old('sales_code', $customer->sales_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Contact Persons</h4>
    </div>
    <div><label class="block text-sm font-medium text-gray-700">Contact Person 1</label><input type="text" name="contact_person1" value="{{ old('contact_person1', $customer->contact_person1 ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Position 1</label><input type="text" name="position1" value="{{ old('position1', $customer->position1 ?? '') }}" maxlength="15" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Contact Person 2</label><input type="text" name="contact_person2" value="{{ old('contact_person2', $customer->contact_person2 ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Position 2</label><input type="text" name="position2" value="{{ old('position2', $customer->position2 ?? '') }}" maxlength="15" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Contact Person 3</label><input type="text" name="contact_person3" value="{{ old('contact_person3', $customer->contact_person3 ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Position 3</label><input type="text" name="position3" value="{{ old('position3', $customer->position3 ?? '') }}" maxlength="15" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>

    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Alternate Address (Name 2)</h4>
    </div>
    <div><label class="block text-sm font-medium text-gray-700">Name 2</label><input type="text" name="name2" value="{{ old('name2', $customer->name2 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Address 2 - Line 1</label><input type="text" name="address2_line1" value="{{ old('address2_line1', $customer->address2_line1 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">Address 2 - Line 2</label><input type="text" name="address2_line2" value="{{ old('address2_line2', $customer->address2_line2 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">City 2</label><input type="text" name="city2" value="{{ old('city2', $customer->city2 ?? '') }}" maxlength="25" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
    <div><label class="block text-sm font-medium text-gray-700">ZIP 2</label><input type="text" name="zip2" value="{{ old('zip2', $customer->zip2 ?? '') }}" maxlength="8" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>

    <div class="md:col-span-2">
        <h4 class="font-medium text-gray-700 mb-2 mt-4 border-t pt-4">Name 3</h4>
    </div>
    <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700">Name 3</label><input type="text" name="name3" value="{{ old('name3', $customer->name3 ?? '') }}" maxlength="40" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></div>
</div>
