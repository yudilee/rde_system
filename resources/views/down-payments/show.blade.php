<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Down Payment: {{ $downPayment->payment_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('down-payments.edit', $downPayment) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('down-payments.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Down Payment Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Payment Code</span><p class="font-mono font-semibold">{{ $downPayment->payment_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Payment Date</span><p>{{ $downPayment->payment_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Contract Number</span><p>{{ $downPayment->contract_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Voucher Number</span><p class="font-mono">{{ $downPayment->voucher_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Vendor Code</span><p>{{ $downPayment->vendor_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Amount</span><p>{{ number_format($downPayment->amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Tax Amount</span><p>{{ number_format($downPayment->tax_amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Tax Voucher</span><p>{{ $downPayment->tax_voucher }}</p></div>
                    <div><span class="text-gray-500 text-sm">Reference Payment</span><p>{{ $downPayment->reference_payment }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
