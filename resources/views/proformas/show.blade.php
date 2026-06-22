<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Proforma: {{ $proforma->proforma_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('proformas.edit', $proforma) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('proformas.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Proforma Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Proforma Number</span><p class="font-mono font-semibold">{{ $proforma->proforma_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Description Code</span><p>{{ $proforma->job_description_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Price Unit</span><p>{{ number_format($proforma->price_unit, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Num Units</span><p>{{ $proforma->num_units }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $proforma->status }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono">{{ $proforma->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $proforma->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $proforma->description }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Cost Breakdown</h3>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div><span class="text-gray-500 text-sm">Total Sparepart</span><p class="text-xl font-bold">{{ number_format($proforma->total_sparepart, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Total Labor</span><p class="text-xl font-bold">{{ number_format($proforma->total_labor, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Total Overhead</span><p class="text-xl font-bold">{{ number_format($proforma->total_overhead, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Total Profit</span><p class="text-xl font-bold">{{ number_format($proforma->total_profit, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Grand Total</span><p class="text-xl font-bold">{{ number_format($proforma->grand_total, 2) }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Materials</h3>
                @if($materials->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Part Number</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Description</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Quantity</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Unit Price</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($materials as $material)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm font-mono">{{ $material->part_number }}</td>
                            <td class="py-2 text-sm">{{ $material->description }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($material->quantity, 2) }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($material->unit_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No materials.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
