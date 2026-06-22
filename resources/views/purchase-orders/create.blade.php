<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Purchase Order</h2>
            <a href="{{ route('purchase-orders.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
        </div>
    </x-slot>
    @include('purchase-orders.form', ['vendors' => $vendors, 'parts' => $parts])
</x-app-layout>
