<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Activity Log</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <form method="GET" class="flex gap-2">
                        <select name="model" class="rounded border-gray-300 shadow-sm text-sm" onchange="this.form.submit()">
                            <option value="">All Models</option>
                            @foreach(['Part','Customer','Vendor','JobOrder','Contract','Employee','PurchaseOrderHeader','PurchaseRequisition','TransactionDetail','StockTake'] as $m)
                                <option value="{{ $m }}" {{ request('model') === $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                        <select name="action" class="rounded border-gray-300 shadow-sm text-sm" onchange="this.form.submit()">
                            <option value="">All Actions</option>
                            @foreach(['created','updated','deleted'] as $a)
                                <option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ ucfirst($a) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($logs as $log)
                        <tr class="even:bg-gray-50">
                            <td class="px-4 py-3 text-sm whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-sm">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-3 text-sm">{{ class_basename($log->model_type) }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 rounded text-xs {{ $log->action === 'created' ? 'bg-green-100 text-green-700' : ($log->action === 'updated' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700') }}">{{ $log->action }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div>{{ $log->description }}</div>
                                @if($log->action === 'updated' && !empty($log->old_values))
                                    <div class="mt-2 text-xs bg-gray-50 border border-gray-200 p-2 rounded font-mono space-y-1">
                                        @foreach($log->new_values as $key => $new_val)
                                            @php
                                                $old_val = $log->old_values[$key] ?? '';
                                                $old_val_str = is_array($old_val) ? json_encode($old_val) : (string)$old_val;
                                                $new_val_str = is_array($new_val) ? json_encode($new_val) : (string)$new_val;
                                            @endphp
                                            <div class="flex flex-wrap items-center gap-1">
                                                <span class="font-semibold text-gray-700">{{ $key }}:</span>
                                                <span class="text-red-600 line-through bg-red-50 px-1 rounded">{{ $old_val_str }}</span>
                                                <span class="text-gray-400">&rarr;</span>
                                                <span class="text-green-600 font-semibold bg-green-50 px-1 rounded">{{ $new_val_str }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No activity logs.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $logs->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
