<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Stock Take: ' . $stockTake->part_number }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div><span class="font-semibold">Part Number:</span> {{ $stockTake->part_number }}</div>
                    <div><span class="font-semibold">System Qty:</span> {{ number_format($stockTake->system_qty, 2) }}</div>
                    <div><span class="font-semibold">Physical Qty:</span> {{ number_format($stockTake->physical_qty, 2) }}</div>
                    <div><span class="font-semibold">Difference:</span> {{ number_format($stockTake->physical_qty - $stockTake->system_qty, 2) }}</div>
                    <div><span class="font-semibold">Stock Date:</span> {{ $stockTake->stock_date ? \Carbon\Carbon::parse($stockTake->stock_date)->format('d/m/Y') : '' }}</div>
                    <div><span class="font-semibold">Stock Time:</span> {{ $stockTake->stock_time }}</div>
                    <div><span class="font-semibold">Status:</span> 
                        @if($stockTake->adjust_date)
                            <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">Posted on {{ \Carbon\Carbon::parse($stockTake->adjust_date)->format('d/m/Y') }}</span>
                        @else
                            <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">Draft</span>
                        @endif
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('stock-takes.index') }}" class="text-blue-600 hover:underline flex items-center">&larr; Back</a>
                    @if(!$stockTake->adjust_date)
                        <a href="{{ route('stock-takes.edit', $stockTake) }}" class="bg-green-500 hover:bg-green-700 text-white px-3 py-1.5 rounded text-sm font-semibold">Edit</a>
                        <form action="{{ route('stock-takes.post', $stockTake) }}" method="POST" class="inline" onsubmit="return confirm('Post this Stock Take? This will create an ADJ+/ADJ- transaction and update stock levels.')">
                            @csrf
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-sm font-semibold shadow-sm">
                                Post Stock Take
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
