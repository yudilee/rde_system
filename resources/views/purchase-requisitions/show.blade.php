<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'PR: ' . $requisition->voucher_number }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-workflow-panel :document="$requisition" />
            <x-document-links :document="$requisition" />
            @include('partials.approval-action-panel', ['document' => $requisition])

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">Voucher Number:</span> {{ $requisition->voucher_number }}</div>
                    <div><span class="font-semibold">Date:</span> {{ $requisition->voucher_date ? \Carbon\Carbon::parse($requisition->voucher_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Part Number:</span> {{ $requisition->part_number }}</div>
                    <div><span class="font-semibold">Description:</span> {{ $requisition->description }}</div>
                    <div><span class="font-semibold">Quantity:</span> {{ number_format($requisition->quantity, 2) }} {{ $requisition->uom }}</div>
                    <div><span class="font-semibold">Conversion Factor:</span> {{ number_format($requisition->conversion_factor, 4) }}</div>
                    <div><span class="font-semibold">Stock Quantity:</span> {{ number_format($requisition->stock_qty, 2) }}</div>
                    <div><span class="font-semibold">Quantity Ordered:</span> {{ number_format($requisition->quantity_ordered, 2) }}</div>
                    <div><span class="font-semibold">Status:</span> {{ $requisition->status }}</div>
                    <div><span class="font-semibold">Priority:</span> {{ $requisition->priority }}</div>
                </div>
                @if($requisition->notes)
                <div class="mt-4">
                    <span class="font-semibold">Notes:</span>
                    <p class="mt-1 text-gray-600">{{ $requisition->notes }}</p>
                </div>
                @endif
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('purchase-requisitions.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
                    <a href="{{ route('purchase-requisitions.edit', $requisition) }}" class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">Edit</a>
                    @if($requisition->getWorkflowStatus() === 'approved')
                        <form action="{{ route('purchase-requisitions.create-po', $requisition) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded text-sm font-semibold">
                                Create PO
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="mt-6 max-w-3xl">
                <x-timeline :timelineable="$requisition" :entries="$entries" />
            </div>
        </div>
    </div>
</x-app-layout>
