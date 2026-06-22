<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title ?? 'Purchase Requisitions' }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex justify-between">
                    <form method="GET" action="{{ url()->current() }}" class="flex gap-2">
                        @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if(request('direction'))
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search voucher or part..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                    <a href="{{ route('purchase-requisitions.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Add New</a>
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_number" label="Voucher" :sort="$sort ?? null" :direction="$direction ?? null" /></th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_date" label="Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="part_number" label="Part" :sort="$sort ?? null" :direction="$direction ?? null" /></th><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="job_number" label="Job" :sort="$sort ?? null" :direction="$direction ?? null" /></th><th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase"><x-sort-link field="quantity" label="Qty" :sort="$sort ?? null" :direction="$direction ?? null" /></th><th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase"><x-sort-link field="status" label="Status" :sort="$sort ?? null" :direction="$direction ?? null" /></th><th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($requisitions as $r)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $r->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $r->voucher_date ? \Carbon\Carbon::parse($r->voucher_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $r->part_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $r->job_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($r->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-center">{{ $r->status ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="{{ route('purchase-requisitions.show', $r) }}" class="text-blue-600 hover:underline mr-2">Show</a>
                                <a href="{{ route('purchase-requisitions.edit', $r) }}" class="text-green-600 hover:underline mr-2">Edit</a>
                                @can('delete-records')
                                <form action="{{ route('purchase-requisitions.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:underline text-sm">Delete</button></form>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No requisitions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $requisitions->appends(['search' => $search ?? ''])->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
