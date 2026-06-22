<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Approval Workflows Settings</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6" x-data="{ tab: 'workflows' }">
            
            <!-- Tabs Menu -->
            <div class="flex border-b border-gray-200">
                <button @click="tab = 'workflows'" :class="tab === 'workflows' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="py-4 px-6 border-b-2 font-bold text-sm transition focus:outline-none">
                    Workflows
                </button>
                <button @click="tab = 'steps'" :class="tab === 'steps' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="py-4 px-6 border-b-2 font-bold text-sm transition focus:outline-none">
                    Workflow Steps
                </button>
            </div>

            <!-- Tab 1: Workflows -->
            <div x-show="tab === 'workflows'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Add Workflow Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Add New Workflow</h3>
                        <form method="POST" action="{{ route('system.approval-workflows.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="workflow_name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Workflow Name *</label>
                                <input type="text" name="workflow_name" id="workflow_name" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="e.g. PR Approval Policy" required>
                            </div>
                            <div>
                                <label for="document_type" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Document Type *</label>
                                <select name="document_type" id="document_type" class="block w-full rounded border-gray-300 shadow-sm text-sm" required>
                                    <option value="">-- Select Type --</option>
                                    @foreach($documentTypes as $class => $label)
                                        <option value="{{ $class }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-center gap-2 pt-2">
                                <input type="checkbox" name="is_active" id="is_active" value="1" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <label for="is_active" class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Active Workflow</label>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded text-sm transition shadow-sm">
                                Create Workflow
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Workflows Table -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Workflow Name</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Document Type</th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Steps Count</th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Toggle Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($workflows as $workflow)
                                    <tr class="hover:bg-gray-50/50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $workflow->workflow_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">{{ $documentTypes[$workflow->document_type] ?? class_basename($workflow->document_type) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-semibold text-gray-700">{{ $workflow->steps->count() }} steps</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-xs">
                                            @if($workflow->is_active)
                                                <span class="bg-green-100 text-green-800 font-bold px-2.5 py-1 rounded-full border border-green-200">Active</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 font-bold px-2.5 py-1 rounded-full border border-gray-200">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                            <form action="{{ route('system.approval-workflows.update', $workflow) }}" method="POST">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="workflow_name" value="{{ $workflow->workflow_name }}">
                                                @if($workflow->is_active)
                                                    <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold">Deactivate</button>
                                                @else
                                                    <input type="hidden" name="is_active" value="1">
                                                    <button type="submit" class="text-xs text-green-600 hover:text-green-800 font-semibold">Activate</button>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Workflow Steps -->
            <div x-show="tab === 'steps'" class="grid grid-cols-1 lg:grid-cols-3 gap-6" style="display: none;">
                <!-- Add Step Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Add Workflow Step</h3>
                        <form method="POST" action="{{ route('system.approval-workflows.store-step') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="workflow_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Target Workflow *</label>
                                <select name="workflow_id" id="workflow_id" class="block w-full rounded border-gray-300 shadow-sm text-sm" required>
                                    <option value="">-- Choose Workflow --</option>
                                    @foreach($workflows as $wf)
                                        <option value="{{ $wf->id }}">{{ $wf->workflow_name }} ({{ class_basename($wf->document_type) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="step_number" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Step Number *</label>
                                    <input type="number" name="step_number" id="step_number" class="block w-full rounded border-gray-300 shadow-sm text-sm" min="1" value="1" required>
                                </div>
                                <div>
                                    <label for="step_name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Step Name *</label>
                                    <input type="text" name="step_name" id="step_name" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="e.g. Supervisor Sign-off" required>
                                </div>
                            </div>
                            <div class="border-t pt-3 space-y-3">
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Approver Guard (Set Role OR User)</h4>
                                <div>
                                    <label for="approver_role" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Approver Role</label>
                                    <select name="approver_role" id="approver_role" class="block w-full rounded border-gray-300 shadow-sm text-sm">
                                        <option value="">None (Specify User instead)</option>
                                        @foreach($roles as $r)
                                            <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="approver_user_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Specific Approver User</label>
                                    <select name="approver_user_id" id="approver_user_id" class="block w-full rounded border-gray-300 shadow-sm text-sm">
                                        <option value="">None (Use Role guard instead)</option>
                                        @foreach($users as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="border-t pt-3 space-y-3">
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Amount Thresholds (Optional)</h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="amount_min" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Min Amount</label>
                                        <input type="number" name="amount_min" id="amount_min" step="0.01" min="0" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="0.00">
                                    </div>
                                    <div>
                                        <label for="amount_max" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Max Amount</label>
                                        <input type="number" name="amount_max" id="amount_max" step="0.01" min="0" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="No limit">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded text-sm transition shadow-sm">
                                Add Step
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Steps List Table -->
                <div class="lg:col-span-2 space-y-6">
                    @foreach($workflows as $wf)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                                <h4 class="font-bold text-gray-800">{{ $wf->workflow_name }} <span class="text-xs font-mono text-gray-400">({{ class_basename($wf->document_type) }})</span></h4>
                            </div>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-6 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Step</th>
                                        <th class="px-6 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Step Name</th>
                                        <th class="px-6 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Authorized Approver</th>
                                        <th class="px-6 py-2.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount Thresholds</th>
                                        <th class="px-6 py-2.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @forelse($wf->steps as $step)
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-3 whitespace-nowrap text-sm font-semibold font-mono text-gray-700">{{ $step->step_number }}</td>
                                            <td class="px-6 py-3 whitespace-nowrap text-sm font-bold text-gray-900">{{ $step->step_name }}</td>
                                            <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600">
                                                @if($step->approver_user_id)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800">
                                                        User: {{ $step->approverUser->name }}
                                                    </span>
                                                @elseif($step->approver_role)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                        Role: {{ ucfirst($step->approver_role) }}
                                                    </span>
                                                @else
                                                    <span class="text-xs italic text-gray-400">Anyone</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-3 whitespace-nowrap text-sm text-right font-semibold text-gray-700">
                                                @if($step->amount_min && $step->amount_max)
                                                    {{ number_format($step->amount_min, 2) }} - {{ number_format($step->amount_max, 2) }}
                                                @elseif($step->amount_min)
                                                    &ge; {{ number_format($step->amount_min, 2) }}
                                                @elseif($step->amount_max)
                                                    &le; {{ number_format($step->amount_max, 2) }}
                                                @else
                                                    <span class="text-xs italic text-gray-400">Any Amount</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-3 whitespace-nowrap text-sm text-center font-medium">
                                                <form action="{{ route('system.approval-workflows.destroy-step', $step) }}" method="POST" onsubmit="return confirm('Remove this step?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-400 italic">No steps configured for this workflow.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
