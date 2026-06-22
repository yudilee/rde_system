<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'AP: ' . $ap->voucher_number }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">Vendor Code:</span> {{ $ap->vendor_code }}</div>
                    <div><span class="font-semibold">Voucher Number:</span> {{ $ap->voucher_number }}</div>
                    <div><span class="font-semibold">Voucher Date:</span> {{ $ap->voucher_date ? \Carbon\Carbon::parse($ap->voucher_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Reference Voucher:</span> {{ $ap->reference_voucher }}</div>
                    <div><span class="font-semibold">Total Amount:</span> {{ number_format($ap->total_amount, 2) }}</div>
                    <div><span class="font-semibold">Paid Amount:</span> {{ number_format($ap->paid_amount, 2) }}</div>
                    <div><span class="font-semibold">Balance:</span> {{ number_format($ap->total_amount - $ap->paid_amount, 2) }}</div>
                    <div><span class="font-semibold">Tax Amount:</span> {{ number_format($ap->tax_amount, 2) }}</div>
                    <div><span class="font-semibold">Status:</span> {{ $ap->status }}</div>
                    <div><span class="font-semibold">Last Paid Date:</span> {{ $ap->last_paid_date ? \Carbon\Carbon::parse($ap->last_paid_date)->format('d/m/Y') : '' }}</div>
                </div>
                @if($ap->notes)
                <div class="mt-4">
                    <span class="font-semibold">Notes:</span>
                    <p class="mt-1 text-gray-600">{{ $ap->notes }}</p>
                </div>
                @endif
                <div class="mt-4">
                    <a href="{{ route('accounts-payable.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
