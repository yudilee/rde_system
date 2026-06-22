<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'AR: ' . $ar->voucher_number }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">Customer Code:</span> {{ $ar->customer_code }}</div>
                    <div><span class="font-semibold">Voucher Number:</span> {{ $ar->voucher_number }}</div>
                    <div><span class="font-semibold">Voucher Date:</span> {{ $ar->voucher_date ? \Carbon\Carbon::parse($ar->voucher_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Reference Voucher:</span> {{ $ar->reference_voucher }}</div>
                    <div><span class="font-semibold">Total Amount:</span> {{ number_format($ar->total_amount, 2) }}</div>
                    <div><span class="font-semibold">Paid Amount:</span> {{ number_format($ar->paid_amount, 2) }}</div>
                    <div><span class="font-semibold">Balance:</span> {{ number_format($ar->total_amount - $ar->paid_amount, 2) }}</div>
                    <div><span class="font-semibold">Status:</span> {{ $ar->status }}</div>
                </div>
                @if($ar->notes)
                <div class="mt-4">
                    <span class="font-semibold">Notes:</span>
                    <p class="mt-1 text-gray-600">{{ $ar->notes }}</p>
                </div>
                @endif
                <div class="mt-4">
                    <a href="{{ route('accounts-receivable.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
