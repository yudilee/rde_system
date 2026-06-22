<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bill of Materials: {{ $bom->bom_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('bom.edit', $bom) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md text-sm transition">Edit BOM</a>
                <a href="{{ route('bom.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md text-sm transition">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column: Header Information & Costing -->
                <div class="space-y-6">
                    <!-- Info Card -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                        <h3 class="font-bold text-lg text-gray-800 border-b pb-2 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            General Info
                        </h3>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Type</span>
                                <span class="font-bold text-gray-800">{{ ucfirst(str_replace('_', ' ', $bom->bom_type)) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Status</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $bom->status === 'active' ? 'green' : ($bom->status === 'draft' ? 'gray' : 'red') }}-100 text-{{ $bom->status === 'active' ? 'green' : ($bom->status === 'draft' ? 'gray' : 'red') }}-800">
                                    {{ ucfirst($bom->status) }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Revision</span>
                                <span class="font-bold font-mono text-gray-800">v{{ $bom->revision }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Job Code</span>
                                <span class="font-bold font-mono text-gray-800">{{ $bom->job_code ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Vehicle Type</span>
                                <span class="font-bold text-gray-800">{{ $bom->vehicle_type ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Body Variant</span>
                                <span class="font-bold text-gray-800">{{ $bom->body_variant ?? '-' }}</span>
                            </div>
                            <div class="col-span-2">
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Effective From</span>
                                <span class="font-medium text-gray-800">{{ $bom->effective_from ? $bom->effective_from->format('d M Y') : '-' }}</span>
                            </div>
                        </div>

                        @if($bom->notes)
                            <div class="mt-4 pt-4 border-t border-gray-100 text-sm">
                                <span class="text-gray-500 block text-xs font-semibold uppercase tracking-wider">Notes</span>
                                <p class="text-gray-700 mt-1 whitespace-pre-wrap">{{ $bom->notes }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Estimated Costing Card -->
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg shadow-md p-6 text-white">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-lg uppercase tracking-wider">Est. Material Cost</h3>
                            <svg class="w-8 h-8 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="mt-4">
                            <span class="text-3xl font-extrabold font-mono">
                                Rp {{ number_format($totalEstimatedCost, 0, ',', '.') }}
                            </span>
                            <p class="text-xs text-blue-100 mt-2">
                                * Calculated using current average cost or last purchase price of components. Excludes scrap factor unless configured.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: BOM Component Lines list -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-lg text-gray-800 border-b pb-3 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            BOM Component Lines
                        </h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-12">#</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Part Number</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Description</th>
                                        <th class="px-3 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Qty</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-20">Unit</th>
                                        <th class="px-3 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider w-24">Scrap %</th>
                                        <th class="px-3 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Cost</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @forelse($bom->bomLines as $index => $line)
                                        @php
                                            $partCost = 0;
                                            if ($line->component_type === 'part' && $line->part) {
                                                $partCost = $line->part->avg_cost > 0 ? $line->part->avg_cost : $line->part->last_cost;
                                            }
                                        @endphp
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-3 py-3.5 text-sm text-gray-500 font-semibold font-mono">{{ $index + 1 }}</td>
                                            <td class="px-3 py-3.5 text-sm font-bold font-mono text-gray-900">
                                                @if($line->part_number)
                                                    <a href="{{ route('parts.show', $line->part->id ?? '#') }}" class="text-blue-600 hover:underline">
                                                        {{ $line->part_number }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-3 py-3.5 text-sm text-gray-900">
                                                {{ $line->description }}
                                            </td>
                                            <td class="px-3 py-3.5 text-sm text-right font-semibold text-gray-700">
                                                {{ number_format($line->quantity, 2) }}
                                            </td>
                                            <td class="px-3 py-3.5 text-sm text-gray-500 font-medium">
                                                {{ $line->unit }}
                                            </td>
                                            <td class="px-3 py-3.5 text-sm text-right text-gray-500 font-mono">
                                                {{ number_format($line->scrap_factor * 100, 1) }}%
                                            </td>
                                            <td class="px-3 py-3.5 text-sm text-right text-gray-900 font-mono font-semibold">
                                                @if($partCost > 0)
                                                    Rp {{ number_format($partCost, 0, ',', '.') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-3 py-6 text-center text-sm text-gray-400">
                                                No component lines defined for this BOM.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Revision History Log -->
                    @if($bom->revisions->count() > 0)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                            <h3 class="font-bold text-lg text-gray-800 border-b pb-3 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Revision History Log
                            </h3>

                            <div class="space-y-4">
                                @foreach($bom->revisions as $rev)
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-sm font-bold text-gray-800">
                                                Revision #{{ $rev->revision_number }}
                                            </span>
                                            <span class="text-xs text-gray-400 font-mono">
                                                {{ $rev->created_at ? $rev->created_at->format('d M Y H:i') : '' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 mb-2">
                                            Changed by <span class="font-semibold text-gray-800">{{ $rev->user->name ?? 'System' }}</span>: {{ $rev->change_summary }}
                                        </p>
                                        <!-- Show simplified list of before/after differences -->
                                        @if(is_array($rev->changes_json) && isset($rev->changes_json['before']) && isset($rev->changes_json['after']))
                                            <div class="text-xs font-mono bg-white p-2 rounded border space-y-1 max-h-40 overflow-y-auto">
                                                <div class="font-bold text-gray-500 uppercase tracking-wider text-[10px] mb-1">Detailed Diff:</div>
                                                @php
                                                    $beforeParts = collect($rev->changes_json['before'])->pluck('part_number')->toArray();
                                                    $afterParts = collect($rev->changes_json['after'])->pluck('part_number')->toArray();
                                                    $added = array_diff($afterParts, $beforeParts);
                                                    $removed = array_diff($beforeParts, $afterParts);
                                                @endphp
                                                @foreach($added as $a)
                                                    <div class="text-green-600">+ Added: {{ $a }}</div>
                                                @endforeach
                                                @foreach($removed as $r)
                                                    <div class="text-red-600">- Removed: {{ $r }}</div>
                                                @endforeach
                                                @if(empty($added) && empty($removed))
                                                    <div class="text-gray-500">Quantities or descriptions updated.</div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
