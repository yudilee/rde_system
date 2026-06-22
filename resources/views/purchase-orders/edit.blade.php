<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Purchase Order: {{ $header->voucher_number }}</h2>
            @can('delete-records')
            <form action="{{ route('purchase-orders.destroy', $header) }}" method="POST" class="inline" onsubmit="return confirm('Delete this PO?')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">Delete</button>
            </form>
            @endcan
        </div>
    </x-slot>
    @include('purchase-orders.form', ['header' => $header, 'details' => $details, 'vendors' => $vendors, 'parts' => $parts])
</x-app-layout>
