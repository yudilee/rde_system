<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Bank Note</label>
        <input type="text" name="bank_note" value="{{ old('bank_note', $generalEntry->bank_note ?? '') }}" maxlength="50" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        @error('bank_note') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Giro Number</label>
        <input type="text" name="giro_number" value="{{ old('giro_number', $generalEntry->giro_number ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Account1</label>
        <input type="text" name="account1" value="{{ old('account1', $generalEntry->account1 ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Account2</label>
        <input type="text" name="account2" value="{{ old('account2', $generalEntry->account2 ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Entry Date</label>
        <input type="date" name="entry_date" value="{{ old('entry_date', $generalEntry->entry_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Amount</label>
        <input type="number" step="0.01" name="amount" value="{{ old('amount', $generalEntry->amount ?? 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Is Debit</label>
        <input type="checkbox" name="is_debit" value="1" {{ old('is_debit', $generalEntry->is_debit ?? false) ? 'checked' : '' }} class="rounded border-gray-300">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Notes</label>
        <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $generalEntry->notes ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Cancel Code</label>
        <input type="text" name="cancel_code" value="{{ old('cancel_code', $generalEntry->cancel_code ?? '') }}" maxlength="20" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Cancel Date</label>
        <input type="date" name="cancel_date" value="{{ old('cancel_date', $generalEntry->cancel_date ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Memo Notes</label>
        <textarea name="memo_notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('memo_notes', $generalEntry->memo_notes ?? '') }}</textarea>
    </div>
</div>
