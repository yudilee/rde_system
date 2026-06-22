<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">GIRO Out: {{ $giroOut->nomor_urut ?? $giroOut->id }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('giro-out.edit', $giroOut) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('giro-out.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">GIRO Out Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Buku Code</span><p class="font-mono">{{ $giroOut->buku_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">No Urut</span><p class="font-mono">{{ $giroOut->nomor_urut }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account 1</span><p>{{ $giroOut->account1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Account 2</span><p>{{ $giroOut->account2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Entry Date</span><p>{{ $giroOut->entry_date ? \Carbon\Carbon::parse($giroOut->entry_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Amount</span><p>{{ number_format($giroOut->amount, 2) }}</p></div>
                    <div class="md:col-span-2"><span class="text-gray-500 text-sm">Description</span><p>{{ $giroOut->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Is Debet</span><p>{{ $giroOut->is_debet ? 'Yes' : 'No' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cancel Code</span><p>{{ $giroOut->cancel_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Cancel Date</span><p>{{ $giroOut->cancel_date ? \Carbon\Carbon::parse($giroOut->cancel_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Print Count</span><p>{{ $giroOut->print_count }}</p></div>
                    <div class="md:col-span-2"><span class="text-gray-500 text-sm">Notes</span><p>{{ $giroOut->notes ?? '-' }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
