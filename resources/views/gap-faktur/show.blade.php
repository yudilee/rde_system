<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gap Faktur: {{ $gapFaktur->faktur_code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('gap-faktur.edit', $gapFaktur) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('gap-faktur.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Faktur Code</span><p class="font-mono font-semibold">{{ $gapFaktur->faktur_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Customer Code</span><p>{{ $gapFaktur->customer_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Bank Note</span><p>{{ $gapFaktur->bank_note }}</p></div>
                    <div><span class="text-gray-500 text-sm">Giro Number</span><p>{{ $gapFaktur->giro_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Entry Date</span><p>{{ $gapFaktur->entry_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Clear Date</span><p>{{ $gapFaktur->clear_date?->format('d/m/Y') }}</p></div>
                    <div><span class="text-gray-500 text-sm">Amount</span><p>{{ number_format($gapFaktur->amount, 2) }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
