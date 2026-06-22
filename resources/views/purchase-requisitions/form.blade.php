<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ isset($requisition) ? 'Edit Requisition' : 'Create Requisition' }}</h2>
            <a href="{{ route('purchase-requisitions.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto">
            <form method="POST" action="{{ isset($requisition) ? route('purchase-requisitions.update', $requisition) : route('purchase-requisitions.store') }}" class="bg-white rounded-lg shadow p-6"
                x-data="{
                    partNumber: '{{ old('part_number', $requisition->part_number ?? '') }}',
                    selectedUom: '{{ old('uom', $requisition->uom ?? '') }}',
                    conversionFactor: '{{ old('conversion_factor', $requisition->conversion_factor ?? '1.0000') }}',
                    partsData: {{ json_encode($parts->mapWithKeys(fn($p) => [$p->part_number => [
                        'unit' => $p->unit,
                        'conversions' => $p->uomConversions->map(fn($c) => ['uom' => $c->uom, 'factor' => (float)$c->conversion_factor])->toArray()
                    ]])) }},
                    get uoms() {
                        let part = this.partsData[this.partNumber];
                        if (!part) return [];
                        let list = [{ uom: part.unit, factor: 1.0 }];
                        part.conversions.forEach(c => {
                            if (c.uom !== part.unit) {
                                list.push(c);
                            }
                        });
                        return list;
                    },
                    onPartChange() {
                        let part = this.partsData[this.partNumber];
                        if (part) {
                            let options = this.uoms;
                            let currentMatched = options.find(o => o.uom === this.selectedUom);
                            if (!currentMatched) {
                                this.selectedUom = part.unit || '';
                                this.conversionFactor = '1.0000';
                            }
                        } else {
                            this.selectedUom = '';
                            this.conversionFactor = '1.0000';
                        }
                    },
                    onUomChange() {
                        let match = this.uoms.find(u => u.uom === this.selectedUom);
                        if (match) {
                            this.conversionFactor = parseFloat(match.factor).toFixed(4);
                        } else {
                            this.conversionFactor = '1.0000';
                        }
                    }
                }"
                x-init="$watch('partNumber', () => onPartChange())"
            >
                @csrf
                @if(isset($requisition)) @method('PUT') @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Voucher Number</label>
                        <input type="text" name="voucher_number" value="{{ old('voucher_number', $requisition->voucher_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" {{ isset($requisition) ? 'readonly' : 'required' }}>
                        @error('voucher_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Voucher Date</label>
                        <input type="date" name="voucher_date" value="{{ old('voucher_date', isset($requisition) && $requisition->voucher_date ? $requisition->voucher_date->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Part Number</label>
                        <input type="text" name="part_number" x-model="partNumber" list="parts-list" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                        <datalist id="parts-list">@foreach($parts as $p)<option value="{{ $p->part_number }}">{{ $p->part_number }} - {{ $p->description }}</option>@endforeach</datalist>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <input type="text" name="description" value="{{ old('description', $requisition->description ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Quantity</label>
                        <input type="number" step="0.01" name="quantity" value="{{ old('quantity', $requisition->quantity ?? 1) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">UOM</label>
                        <select name="uom" x-model="selectedUom" @change="onUomChange()" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                            <template x-for="item in uoms" :key="item.uom">
                                <option :value="item.uom" x-text="item.uom + ' (factor: ' + parseFloat(item.factor).toFixed(4) + ')'" :selected="item.uom === selectedUom"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Conversion Factor</label>
                        <input type="number" step="0.0001" name="conversion_factor" x-model="conversionFactor" class="mt-1 block w-full rounded border-gray-300 shadow-sm bg-gray-50" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Requisition Type</label>
                        <input type="text" name="requisition_type" value="{{ old('requisition_type', $requisition->requisition_type ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Job Number</label>
                        <input type="text" name="job_number" list="jobs-list" value="{{ old('job_number', $requisition->job_number ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <datalist id="jobs-list">@foreach($jobOrders as $j)<option value="{{ $j->job_number }}">{{ $j->job_number }}</option>@endforeach</datalist>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Job Type</label>
                        <input type="text" name="job_type" value="{{ old('job_type', $requisition->job_type ?? '') }}" maxlength="1" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Priority</label>
                        <input type="number" name="priority" value="{{ old('priority', $requisition->priority ?? 0) }}" min="0" max="9" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <input type="text" name="status" value="{{ old('status', $requisition->status ?? '') }}" maxlength="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('notes', $requisition->notes ?? '') }}</textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('purchase-requisitions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Cancel</a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">{{ isset($requisition) ? 'Update' : 'Create' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
