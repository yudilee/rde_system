<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ isset($header) ? 'Edit Purchase Order' : 'Create Purchase Order' }}</h2>
            <a href="{{ route('purchase-orders.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <form method="POST" action="{{ isset($header) ? route('purchase-orders.update', $header) : route('purchase-orders.store') }}" class="space-y-6">
                @csrf
                @if(isset($header)) @method('PUT') @endif

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-lg mb-4">Header Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Voucher Number</label>
                            <input type="text" name="voucher_number" value="{{ old('voucher_number', $header->voucher_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" {{ isset($header) ? 'readonly' : 'required' }}>
                            @error('voucher_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Voucher Date</label>
                            <input type="date" name="voucher_date" value="{{ old('voucher_date', isset($header) && $header->voucher_date ? $header->voucher_date->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                            @error('voucher_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Vendor</label>
                            <select name="vendor_code" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $v)
                                <option value="{{ $v->vendor_code }}" {{ old('vendor_code', $header->vendor_code ?? '') == $v->vendor_code ? 'selected' : '' }}>{{ $v->vendor_code }} - {{ $v->name }}</option>
                                @endforeach
                            </select>
                            @error('vendor_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Notes</label>
                            <textarea name="notes" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $header->notes ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-lg">Line Items</h3>
                        <button type="button" onclick="addRow()" class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">Add Item</button>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200" id="items-table">
                        <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Part #</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Description</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Qty</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">UOM</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Factor</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Unit Price</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Disc %</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Amount</th><th class="text-center text-xs font-medium text-gray-500 uppercase py-2"></th></tr></thead>
                        <tbody id="items-body" class="divide-y">
                        </tbody>
                        <tfoot><tr><td colspan="9" class="text-right py-2"><strong>Total: <span id="grand-total">0</span></strong></td></tr></tfoot>
                    </table>
                    @error('items') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('purchase-orders.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Cancel</a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">{{ isset($header) ? 'Update' : 'Create' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
let rowIndex = 0;
const parts = @json($parts);

@if(isset($details) && $details->count() > 0)
@foreach($details as $item)
addRow({{ Js::from($item) }});
@endforeach
@endif

function getUomOptions(partNumber, selectedUom) {
    const part = parts.find(p => p.part_number === partNumber);
    if (!part) return `<option value="">Select UOM</option>`;
    let uoms = [{ uom: part.unit, factor: 1.0 }];
    if (part.uom_conversions) {
        part.uom_conversions.forEach(c => {
            if (c.uom !== part.unit) {
                uoms.push({ uom: c.uom, factor: parseFloat(c.conversion_factor) });
            }
        });
    }
    return uoms.map(u => `<option value="${u.uom}" data-factor="${u.factor}" ${u.uom === selectedUom ? 'selected' : ''}>${u.uom} (${u.factor})</option>`).join('');
}

function addRow(data) {
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.className = 'even:bg-gray-50';
    tr.dataset.index = rowIndex;
    
    const partNo = data?.part_number || '';
    const uomVal = data?.uom || '';
    const factorVal = data?.conversion_factor || 1.0000;
    
    tr.innerHTML = `
        <td class="py-2"><input type="text" name="items[${rowIndex}][part_number]" value="${partNo}" list="parts-list-${rowIndex}" class="w-28 rounded border-gray-300 text-sm part-input" required onchange="updatePartDetails(this, ${rowIndex})">
        <datalist id="parts-list-${rowIndex}">${parts.map(p => `<option value="${p.part_number}">${p.part_number} - ${p.description}</option>`).join('')}</datalist></td>
        <td class="py-2"><input type="text" name="items[${rowIndex}][description]" value="${data?.description || ''}" class="w-40 rounded border-gray-300 text-sm"></td>
        <td class="py-2"><input type="number" step="0.01" name="items[${rowIndex}][quantity]" value="${data?.quantity || 1}" class="w-20 rounded border-gray-300 text-sm text-right qty-input" required onchange="calcRow(${rowIndex})" onkeyup="calcRow(${rowIndex})"></td>
        <td class="py-2">
            <select name="items[${rowIndex}][uom]" class="w-24 rounded border-gray-300 text-sm uom-select" onchange="updateUomFactor(this, ${rowIndex})">
                ${getUomOptions(partNo, uomVal)}
            </select>
        </td>
        <td class="py-2"><input type="number" step="0.0001" name="items[${rowIndex}][conversion_factor]" value="${parseFloat(factorVal).toFixed(4)}" class="w-20 rounded border-gray-300 text-sm text-right bg-gray-50 factor-input" readonly></td>
        <td class="py-2"><input type="number" step="0.01" name="items[${rowIndex}][unit_price]" value="${data?.unit_price || 0}" class="w-28 rounded border-gray-300 text-sm text-right price-input" required onchange="calcRow(${rowIndex})" onkeyup="calcRow(${rowIndex})"></td>
        <td class="py-2"><input type="number" step="0.01" name="items[${rowIndex}][discount_percent]" value="${data?.discount_percent || 0}" class="w-16 rounded border-gray-300 text-sm text-right disc-input" onchange="calcRow(${rowIndex})" onkeyup="calcRow(${rowIndex})"></td>
        <td class="py-2 text-right"><span class="amount-display text-sm" id="amount-${rowIndex}">0</span></td>
        <td class="py-2 text-center"><button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700 text-sm">X</button></td>
    `;
    tbody.appendChild(tr);
    if (data) calcRow(rowIndex);
    rowIndex++;
    calcTotal();
}

function calcRow(idx) {
    const tr = document.querySelector(`tr[data-index="${idx}"]`);
    if (!tr) return;
    const qty = parseFloat(tr.querySelector('.qty-input').value) || 0;
    const price = parseFloat(tr.querySelector('.price-input').value) || 0;
    const disc = parseFloat(tr.querySelector('.disc-input').value) || 0;
    const amount = qty * price * (1 - disc / 100);
    tr.querySelector('.amount-display').textContent = amount.toLocaleString('id-ID', {minimumFractionDigits: 2});
    calcTotal();
}

function calcTotal() {
    let total = 0;
    document.querySelectorAll('.amount-display').forEach(el => {
        total += parseFloat(el.textContent.replace(/[.,]/g, '')) / 100 || 0;
    });
    document.getElementById('grand-total').textContent = total.toLocaleString('id-ID', {minimumFractionDigits: 2});
}

function removeRow(btn) {
    btn.closest('tr').remove();
    calcTotal();
}

function updatePartDetails(input, idx) {
    const tr = document.querySelector(`tr[data-index="${idx}"]`);
    if (!tr) return;
    const match = parts.find(p => p.part_number === input.value);
    if (match) {
        tr.querySelector('input[name*="[description]"]').value = match.description;
        const uomSelect = tr.querySelector('.uom-select');
        uomSelect.innerHTML = getUomOptions(match.part_number, match.unit);
        tr.querySelector('.factor-input').value = '1.0000';
    }
}

function updateUomFactor(select, idx) {
    const tr = document.querySelector(`tr[data-index="${idx}"]`);
    if (!tr) return;
    const selectedOption = select.options[select.selectedIndex];
    const factor = selectedOption ? selectedOption.dataset.factor : 1.0000;
    tr.querySelector('.factor-input').value = parseFloat(factor).toFixed(4);
}
</script>
