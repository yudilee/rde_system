<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Goods Receipts') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex flex-wrap justify-between items-center gap-4">
                    <form method="GET" action="{{ route('goods-receipts.index') }}" class="flex gap-2 w-full md:w-auto">
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if(request('direction'))
                            <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search GR, PO, or Vendor..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1 md:w-72">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm transition duration-150">Search</button>
                    </form>
                    <div class="flex gap-2">
                        <a href="{{ route('goods-receipts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm shadow-sm transition duration-150">
                            Create Goods Receipt
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <x-sort-link field="gr_number" label="GR Number" :sort="$sort" :direction="$direction" />
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <x-sort-link field="gr_date" label="Date" :sort="$sort" :direction="$direction" />
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    PO Number
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Vendor
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Received By
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($goodsReceipts as $gr)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-4 py-4 text-sm font-mono font-bold text-blue-600">
                                        <a href="{{ route('goods-receipts.show', $gr) }}" class="hover:underline">
                                            {{ $gr->gr_number }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-900">
                                        {{ $gr->gr_date ? $gr->gr_date->format('d/m/Y') : '' }}
                                    </td>
                                    <td class="px-4 py-4 text-sm font-mono text-gray-600">
                                        {{ $gr->po_number }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        {{ $gr->vendor_code }} - {{ $gr->vendor->name1 ?? 'Vendor' }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-center">
                                        @if($gr->status === 'draft')
                                            <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                                Draft
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                                Posted
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        {{ $gr->receiver->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-center font-medium">
                                        <a href="{{ route('goods-receipts.show', $gr) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                        @if($gr->status === 'draft')
                                            <form action="{{ route('goods-receipts.post', $gr) }}" method="POST" class="inline" onsubmit="return confirm('Post this Goods Receipt? This will update stock levels and create inventory transactions.')">
                                                @csrf
                                                <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Post</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        No goods receipts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $goodsReceipts->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
