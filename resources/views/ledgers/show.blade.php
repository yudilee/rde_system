<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ledger: {{ $ledger->reference ?? $ledger->id }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('ledgers.edit', $ledger) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('ledgers.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Ledger Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Account Code</span><p class="font-mono font-semibold">{{ $ledger->account_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $ledger->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Amount</span><p class="text-xl font-bold">{{ number_format($ledger->amount, 2) }}</p></div>
                    <div><span class="text-gray-500 text-sm">Reference</span><p>{{ $ledger->reference }}</p></div>
                    <div><span class="text-gray-500 text-sm">Reference Date</span><p>{{ $ledger->reference_date }}</p></div>
                    <div><span class="text-gray-500 text-sm">Transaction ID</span><p>{{ $ledger->transaction_id }}</p></div>
                    <div><span class="text-gray-500 text-sm">Area</span><p>{{ $ledger->area }}</p></div>
                    <div><span class="text-gray-500 text-sm">Fact</span><p>{{ $ledger->fact }}</p></div>
                    <div><span class="text-gray-500 text-sm">Corrected</span><p>{{ $ledger->corrected ? 'Yes' : 'No' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Flag</span><p>{{ $ledger->flag }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
