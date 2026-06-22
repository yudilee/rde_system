<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Material Requirements</h2>
            <div class="flex gap-2">
                <a href="{{ route('material-requirements.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Add New</a>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
            </div>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200">
                    <form method="GET" class="flex gap-2">
                        @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                        @if(request('direction'))<input type="hidden" name="direction" value="{{ request('direction') }}">@endif
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search..." class="rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 flex-1">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">Search</button>
                    </form>
                </div>
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center gap-4 flex-wrap">
                    <span id="selected-count" class="text-sm font-semibold text-gray-700">0 selected</span>
                    <button id="btn-create-pr" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1.5 px-3 rounded text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled onclick="batchAction('pr')">Create PR</button>
                    @can('delete-records')
                        <button id="btn-delete-selected" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1.5 px-3 rounded text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled onclick="batchAction('delete')">Delete Selected</button>
                    @endcan
                </div>

                <form id="batch-pr-form" method="POST" action="{{ route('material-requirements.batch-create-pr') }}" style="display:none">
                    @csrf
                    <input type="hidden" name="ids" id="batch-pr-ids">
                </form>

                <form id="batch-delete-form" method="POST" action="{{ route('material-requirements.batch-destroy') }}" style="display:none">
                    @csrf
                    <input type="hidden" name="ids" id="batch-delete-ids">
                </form>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-2 py-3 text-center w-10"><input type="checkbox" id="select-all" class="rounded border-gray-300"></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="requisition_number" label="Requisition#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="part_number" label="Part#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase"><x-sort-link field="quantity" label="Quantity" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="job_number" label="Job#" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="requisition_date" label="Date" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"><x-sort-link field="status" label="Status" :sort="$sort ?? null" :direction="$direction ?? null" /></th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($materialRequirements as $item)
                        <tr class="even:bg-gray-50">
                            <td class="px-2 py-3 text-center"><input type="checkbox" class="row-checkbox rounded border-gray-300" value="{{ $item->id }}"></td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $item->requisition_number }}</td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $item->part_number }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ number_format($item->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->job_number }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->requisition_date ? \Carbon\Carbon::parse($item->requisition_date)->format('d/m/Y') : '' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->status }}</td>
                            <td class="px-4 py-3 text-sm text-center">
                                <a href="{{ route('material-requirements.show', $item) }}" class="text-blue-600 hover:underline mr-2">View</a>
                                <a href="{{ route('material-requirements.edit', $item) }}" class="text-green-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No items found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">{{ $materialRequirements->appends(['search' => $search])->links() }}</div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        const btnCreatePr = document.getElementById('btn-create-pr');
        const btnDeleteSelected = document.getElementById('btn-delete-selected');
        const countSpan = document.getElementById('selected-count');

        function updateBatchBar() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            countSpan.textContent = checked.length + ' selected';
            btnCreatePr.disabled = checked.length === 0;
            if (btnDeleteSelected) {
                btnDeleteSelected.disabled = checked.length === 0;
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateBatchBar();
            });
        }
        checkboxes.forEach(cb => cb.addEventListener('change', updateBatchBar));
    });

    function batchAction(type) {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        if (checked.length === 0) return;
        const ids = Array.from(checked).map(cb => cb.value).join(',');
        
        if (type === 'pr') {
            if (!confirm('Create Purchase Requisitions for the ' + checked.length + ' selected requirements?')) return;
            document.getElementById('batch-pr-ids').value = ids;
            document.getElementById('batch-pr-form').submit();
        } else if (type === 'delete') {
            if (!confirm('Delete ' + checked.length + ' selected items?')) return;
            document.getElementById('batch-delete-ids').value = ids;
            document.getElementById('batch-delete-form').submit();
        }
    }
    </script>
</x-app-layout>
