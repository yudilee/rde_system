<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Tax In: ' . $tax->tax_voucher }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <div class="grid grid-cols-2 gap-4">
                    <div><span class="font-semibold">Tax Voucher:</span> {{ $tax->tax_voucher }}</div>
                    <div><span class="font-semibold">Tax Date:</span> {{ $tax->tax_date ? \Carbon\Carbon::parse($tax->tax_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Report Date:</span> {{ $tax->report_date ? \Carbon\Carbon::parse($tax->report_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Voucher Number:</span> {{ $tax->voucher_number }}</div>
                    <div><span class="font-semibold">Voucher Date:</span> {{ $tax->voucher_date ? \Carbon\Carbon::parse($tax->voucher_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">VAT Amount:</span> {{ number_format($tax->vat_amount, 2) }}</div>
                    <div><span class="font-semibold">Luxury Tax:</span> {{ number_format($tax->luxury_tax, 2) }}</div>
                    <div><span class="font-semibold">Status:</span> {{ $tax->status }}</div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('tax-in.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
