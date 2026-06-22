<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaction Reports</h2>
            <a href="{{ route('transaction-reports.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Add New</a>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200">
                    <form method="GET" action="{{ url()->current() }}" class="flex gap-2">
                        @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if(request('direction'))
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                        @endif
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search voucher number, vendor code, job number..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>
@can('delete-records')
<div class="mb-4 flex items-center gap-2 px-4" id="batch-bar">
    <button id="btn-delete-selected" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled onclick="batchDelete()">Delete Selected</button>
    <span id="selected-count" class="text-sm text-gray-500">0 selected</span>
</div>
<form id="batch-form" method="POST" style="display:none">
    @csrf @method('DELETE')
    <input type="hidden" name="ids" id="batch-ids">
</form>
@endcan
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
@can('delete-records')
<th class="px-2 py-3 text-center"><input type="checkbox" id="select-all" class="rounded border-gray-300"></th>
@endcan
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_number" label="Voucher#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="voucher_date" label="Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="vendor_code" label="Vendor" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Job#</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Sparepart</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tax</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase"><x-sort-link field="total_amount" label="Total" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase"><x-sort-link field="status" label="Status" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactionReports as $transactionReport)
                        <tr class="even:bg-gray-50">
@can('delete-records')
<td class="px-2 py-3 text-center"><input type="checkbox" class="row-checkbox rounded border-gray-300" value="{{ $transactionReport->id }}"></td>
@endcan
                            <td class="px-4 py-3 text-sm font-mono">{{ $transactionReport->voucher_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $transactionReport->voucher_date?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm">{{ $transactionReport->vendor_code }}</td>
                            <td class="px-4 py-3 text-sm">{{ $transactionReport->job_number }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($transactionReport->sparepart_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($transactionReport->tax_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($transactionReport->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-center">{{ $transactionReport->status }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="{{ route('transaction-reports.show', $transactionReport) }}" class="text-blue-600 hover:underline mr-2">View</a>
                                <a href="{{ route('transaction-reports.edit', $transactionReport) }}" class="text-green-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="px-4 py-6 text-center text-gray-500">No transaction reports found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">
                    {{ $transactionReports->appends(['search' => $search])->links() }}
                </div>
            </div>
        </div>
    </div>
@can('delete-records')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const btnDelete = document.getElementById('btn-delete-selected');
    const countSpan = document.getElementById('selected-count');

    function updateBatchBar() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        countSpan.textContent = checked.length + ' selected';
        btnDelete.disabled = checked.length === 0;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateBatchBar();
        });
    }
    checkboxes.forEach(cb => cb.addEventListener('change', updateBatchBar));
});

function batchDelete() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    if (checked.length === 0) return;
    if (!confirm('Delete ' + checked.length + ' selected items?')) return;
    const ids = Array.from(checked).map(cb => cb.value).join(',');
    document.getElementById('batch-ids').value = ids;
    document.getElementById('batch-form').submit();
}
</script>
@endcan
</x-app-layout>
