<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Bill of Materials: {{ $bom->bom_code }}</h2>
            <a href="{{ route('bom.show', $bom) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md text-sm transition">Cancel</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('bom.update', $bom) }}" x-data="bomForm()">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Header Info -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                            <h3 class="font-bold text-lg text-gray-800 border-b pb-2 mb-2 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Header Info
                            </h3>

                            <div>
                                <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">BOM Code</span>
                                <p class="text-sm font-bold font-mono text-gray-900 bg-gray-50 border p-2 rounded-md">{{ $bom->bom_code }}</p>
                            </div>

                            <div>
                                <label for="bom_name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">BOM Name *</label>
                                <input type="text" name="bom_name" id="bom_name" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" value="{{ old('bom_name', $bom->bom_name) }}" required>
                                @error('bom_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bom_type" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">BOM Type *</label>
                                <select name="bom_type" id="bom_type" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="manufactured" {{ $bom->bom_type === 'manufactured' ? 'selected' : '' }}>Manufactured (Finished Product)</option>
                                    <option value="semi_finished" {{ $bom->bom_type === 'semi_finished' ? 'selected' : '' }}>Semi Finished (Sub-Assembly)</option>
                                    <option value="phantom" {{ $bom->bom_type === 'phantom' ? 'selected' : '' }}>Phantom (Virtual Assembly)</option>
                                    <option value="purchased" {{ $bom->bom_type === 'purchased' ? 'selected' : '' }}>Purchased</option>
                                </select>
                                @error('bom_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Status *</label>
                                <select name="status" id="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="draft" {{ $bom->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="active" {{ $bom->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="obsolete" {{ $bom->status === 'obsolete' ? 'selected' : '' }}>Obsolete</option>
                                </select>
                                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="job_code" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Job Description Code</label>
                                <select name="job_code" id="job_code" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <option value="">None</option>
                                    @foreach($jobDescriptions as $jd)
                                        <option value="{{ $jd->job_code }}" {{ $bom->job_code === $jd->job_code ? 'selected' : '' }}>{{ $jd->job_code }} - {{ $jd->description }}</option>
                                    @endforeach
                                </select>
                                @error('job_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="vehicle_type" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Vehicle Type</label>
                                    <input type="text" name="vehicle_type" id="vehicle_type" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" value="{{ old('vehicle_type', $bom->vehicle_type) }}" placeholder="e.g. Microbus">
                                </div>
                                <div>
                                    <label for="body_variant" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Body Variant</label>
                                    <input type="text" name="body_variant" id="body_variant" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" value="{{ old('body_variant', $bom->body_variant) }}" placeholder="e.g. Luxury">
                                </div>
                            </div>

                            <div>
                                <label for="routing_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Routing Sequence</label>
                                <select name="routing_id" id="routing_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <option value="">None</option>
                                    @foreach($routings as $routing)
                                        <option value="{{ $routing->id }}" {{ $bom->routing_id === $routing->id ? 'selected' : '' }}>{{ $routing->routing_code }} - {{ $routing->routing_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="effective_from" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Effective From</label>
                                <input type="date" name="effective_from" id="effective_from" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" value="{{ old('effective_from', $bom->effective_from ? $bom->effective_from->format('Y-m-d') : '') }}">
                            </div>

                            <div>
                                <label for="notes" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Notes</label>
                                <textarea name="notes" id="notes" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Add notes here...">{{ old('notes', $bom->notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: BOM Lines Dynamic Editor -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                            <div class="flex justify-between items-center border-b pb-3 mb-4">
                                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    BOM Component Lines
                                </h3>
                                <button type="button" @click="addLine()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-3 rounded text-xs transition flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Add Component
                                </button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-12">#</th>
                                            <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-48">Part Number</th>
                                            <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Description</th>
                                            <th class="px-2 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider w-24">Qty</th>
                                            <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-20">Unit</th>
                                            <th class="px-2 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider w-24">Scrap %</th>
                                            <th class="px-2 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider w-16">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <template x-for="(line, index) in lines" :key="index">
                                            <tr class="hover:bg-gray-50/50">
                                                <td class="px-2 py-3 text-sm text-gray-500 font-semibold font-mono" x-text="index + 1"></td>
                                                <td class="px-2 py-3">
                                                    <select :name="'lines[' + index + '][part_number]'" x-model="line.part_number" @change="onPartChange(index)" class="block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-xs font-mono select2-input">
                                                        <option value="">-- Custom / Select Part --</option>
                                                        @foreach($parts as $part)
                                                            <option value="{{ $part->part_number }}" data-desc="{{ $part->description }}" data-unit="{{ $part->unit }}">{{ $part->part_number }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="px-2 py-3">
                                                    <input type="text" :name="'lines[' + index + '][description]'" x-model="line.description" class="block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-xs" placeholder="Component description..." required>
                                                </td>
                                                <td class="px-2 py-3">
                                                    <input type="number" step="0.0001" :name="'lines[' + index + '][quantity]'" x-model="line.quantity" class="block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-xs text-right" required>
                                                </td>
                                                <td class="px-2 py-3">
                                                    <input type="text" :name="'lines[' + index + '][unit]'" x-model="line.unit" class="block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-xs" required>
                                                </td>
                                                <td class="px-2 py-3">
                                                    <input type="number" step="0.01" :name="'lines[' + index + '][scrap_factor]'" x-model="line.scrap_factor" class="block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-xs text-right" placeholder="0.00">
                                                </td>
                                                <td class="px-2 py-3 text-center">
                                                    <button type="button" @click="removeLine(index)" class="text-red-500 hover:text-red-700 font-bold text-sm">✕</button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md shadow text-sm transition">
                                    Update BOM & Save Revision
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bomForm() {
            return {
                lines: @json($bom->bomLines->map(fn($l) => [
                    'part_number' => $l->part_number ?? '',
                    'description' => $l->description ?? '',
                    'quantity' => (float)$l->quantity,
                    'unit' => $l->unit ?? 'pcs',
                    'scrap_factor' => (float)$l->scrap_factor
                ])),
                addLine() {
                    this.lines.push({ part_number: '', description: '', quantity: 1, unit: 'pcs', scrap_factor: 0 });
                },
                removeLine(index) {
                    if (this.lines.length > 1) {
                        this.lines.splice(index, 1);
                    }
                },
                onPartChange(index) {
                    const select = document.getElementsByName('lines[' + index + '][part_number]')[0];
                    if (select && select.selectedIndex > 0) {
                        const selectedOption = select.options[select.selectedIndex];
                        this.lines[index].description = selectedOption.getAttribute('data-desc');
                        this.lines[index].unit = selectedOption.getAttribute('data-unit') || 'pcs';
                    }
                }
            }
        }
    </script>
</x-app-layout>
