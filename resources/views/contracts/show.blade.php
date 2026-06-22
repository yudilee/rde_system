<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Contract: {{ $contract->contract_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('contracts.edit', $contract) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('contracts.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <x-workflow-panel :document="$contract" />
            <x-document-links :document="$contract" />

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Contract Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Contract #</span><p class="font-mono font-semibold">{{ $contract->contract_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name</span><p>{{ $contract->contract_name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Date</span><p>{{ $contract->contract_date ? \Carbon\Carbon::parse($contract->contract_date)->format('d/m/Y') : '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sales Amount</span><p class="font-semibold">Rp {{ number_format($contract->sales_amount, 0, ',', '.') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sales Code</span><p>{{ $contract->sales_code ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Status</span><p>{{ $contract->status ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Finish Date</span><p>{{ $contract->finish_date ? \Carbon\Carbon::parse($contract->finish_date)->format('d/m/Y') : '-' }}</p></div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Customer Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Code</span><p>{{ $contract->customer_code ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name</span><p>{{ $contract->customer_name ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address</span><p>{{ $contract->customer_address ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">City</span><p>{{ $contract->customer_city ?? '-' }}</p></div>
                </div>
            </div>
            @if($contractJobs && $contractJobs->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Items</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Description Code</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Description</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Units</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Unit Price</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Amount</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($contractJobs as $cj)
                        <tr class="even:bg-gray-50">
                            <td class="py-2 text-sm font-mono">{{ $cj->job_description_code }}</td>
                            <td class="py-2 text-sm">{{ $cj->description }}</td>
                            <td class="py-2 text-sm text-right">{{ $cj->units }}</td>
                            <td class="py-2 text-sm text-right">{{ number_format($cj->unit_price, 0) }}</td>
                            <td class="py-2 text-sm text-right font-semibold">{{ number_format($cj->unit_price * $cj->units, 0) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
            @if($contract->payment_notes || $contract->delivery_notes || $contract->notes)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Notes</h3>
                <div class="space-y-2 text-sm">
                    @if($contract->payment_notes)<div><strong>Payment:</strong> {{ $contract->payment_notes }}</div>@endif
                    @if($contract->delivery_notes)<div><strong>Delivery:</strong> {{ $contract->delivery_notes }}</div>@endif
                    @if($contract->notes)<div><strong>General:</strong> {{ $contract->notes }}</div>@endif
                </div>
            </div>
            @endif

            <div class="mt-6 max-w-3xl">
                <x-timeline :timelineable="$contract" :entries="$entries" />
            </div>
        </div>
    </div>
</x-app-layout>
