<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Production Pipeline & Stage Settings</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6" x-data="{ tab: 'stages' }">
            
            <!-- Tabs Menu -->
            <div class="flex border-b border-gray-200">
                <button @click="tab = 'stages'" :class="tab === 'stages' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="py-4 px-6 border-b-2 font-bold text-sm transition focus:outline-none">
                    Production Stages
                </button>
                <button @click="tab = 'transitions'" :class="tab === 'transitions' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="py-4 px-6 border-b-2 font-bold text-sm transition focus:outline-none">
                    Pipeline Transitions
                </button>
            </div>

            <!-- Tab 1: Stages List & Add Stage Form -->
            <div x-show="tab === 'stages'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Add Stage Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Add New Stage</h3>
                        <form method="POST" action="{{ route('system.production-stages.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="code" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Stage Code *</label>
                                <input type="text" name="code" id="code" class="block w-full rounded border-gray-300 shadow-sm text-sm font-mono" placeholder="e.g. CHASSIS_IN" required>
                            </div>
                            <div>
                                <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Stage Name *</label>
                                <input type="text" name="name" id="name" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="e.g. Chassis In" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="sequence" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Sequence *</label>
                                    <input type="number" name="sequence" id="sequence" class="block w-full rounded border-gray-300 shadow-sm text-sm" value="1" required>
                                </div>
                                <div>
                                    <label for="color" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Color *</label>
                                    <input type="color" name="color" id="color" class="block w-full h-9 p-1 rounded border border-gray-300 shadow-sm" value="#3B82F6" required>
                                </div>
                            </div>
                            <div>
                                <label for="department" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Responsible Dept.</label>
                                <input type="text" name="department" id="department" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="e.g. Metal Shop">
                            </div>
                            <div>
                                <label for="stage_type" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Stage Type *</label>
                                <select name="stage_type" id="stage_type" class="block w-full rounded border-gray-300 shadow-sm text-sm" required>
                                    <option value="in_progress">In Progress</option>
                                    <option value="qc">Quality Control (QC)</option>
                                    <option value="waiting">Waiting / Pending</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="planned_days" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">SLA Target Days</label>
                                    <input type="number" name="planned_days" id="planned_days" class="block w-full rounded border-gray-300 shadow-sm text-sm" value="0">
                                </div>
                                <div class="flex items-center gap-2 pt-6">
                                    <input type="checkbox" name="is_start" id="is_start" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <label for="is_start" class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Start Stage</label>
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded text-sm transition">
                                Create Stage
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Stages Table -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Seq</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider font-mono">Code</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Dept</th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">SLA</th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Flags</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($stages as $stage)
                                    <tr class="hover:bg-gray-50/50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold font-mono text-gray-700">{{ $stage->sequence }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold font-mono text-gray-900">{{ $stage->code }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 flex items-center gap-2">
                                            <span class="w-3.5 h-3.5 rounded-full inline-block border" style="background-color: {{ $stage->color }}"></span>
                                            {{ $stage->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">{{ $stage->department ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-semibold text-gray-700">{{ $stage->planned_days }} days</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-xs">
                                            @if($stage->is_start)
                                                <span class="bg-blue-100 text-blue-800 font-bold px-2 py-0.5 rounded mr-1">Start</span>
                                            @endif
                                            @if($stage->is_terminal)
                                                <span class="bg-red-100 text-red-800 font-bold px-2 py-0.5 rounded">Terminal</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Transitions & Checklists Settings -->
            <div x-show="tab === 'transitions'" class="grid grid-cols-1 lg:grid-cols-3 gap-6" style="display: none;">
                <!-- Add Transition Form -->
                <div class="lg:col-span-1" x-data="{ requiresChecklist: false, checklistItems: [''] }">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="font-bold text-lg text-gray-800 mb-4 border-b pb-2">Add Transition</h3>
                        <form method="POST" action="{{ route('system.production-transitions.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="from_stage_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">From Stage *</label>
                                <select name="from_stage_id" id="from_stage_id" class="block w-full rounded border-gray-300 shadow-sm text-sm" required>
                                    @foreach($stages as $stage)
                                        <option value="{{ $stage->id }}">{{ $stage->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="to_stage_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">To Stage *</label>
                                <select name="to_stage_id" id="to_stage_id" class="block w-full rounded border-gray-300 shadow-sm text-sm" required>
                                    @foreach($stages as $stage)
                                        <option value="{{ $stage->id }}">{{ $stage->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="transition_name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Transition/Action Label *</label>
                                <input type="text" name="transition_name" id="transition_name" class="block w-full rounded border-gray-300 shadow-sm text-sm" placeholder="e.g. Start Painting" required>
                            </div>
                            <div>
                                <label for="required_role" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Required Role (Guard)</label>
                                <select name="required_role" id="required_role" class="block w-full rounded border-gray-300 shadow-sm text-sm">
                                    <option value="">Anyone</option>
                                    <option value="admin">Administrator</option>
                                    <option value="manager">Manager</option>
                                    <option value="supervisor">Supervisor</option>
                                    <option value="operator">Operator</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="requires_checklist" id="requires_checklist" value="1" x-model="requiresChecklist" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <label for="requires_checklist" class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Requires Checklist</label>
                            </div>

                            <!-- Checklist Items Inputs -->
                            <div x-show="requiresChecklist" class="space-y-2 pt-2 border-t" style="display: none;">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Checklist Items</label>
                                <template x-for="(item, index) in checklistItems" :key="index">
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="checklist_items[]" class="flex-1 rounded border-gray-300 shadow-sm text-xs" placeholder="Checklist item text...">
                                        <button type="button" @click="checklistItems.splice(index, 1)" class="text-red-500 font-bold hover:text-red-700">✕</button>
                                    </div>
                                </template>
                                <button type="button" @click="checklistItems.push('')" class="text-xs text-blue-600 hover:text-blue-800 font-bold flex items-center gap-0.5">
                                    + Add Item
                                </button>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded text-sm transition">
                                Create Transition
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Transitions Table -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">From</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">To</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Action Label</th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Checklist</th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($transitions as $t)
                                    <tr class="hover:bg-gray-50/50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $t->fromStage->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $t->toStage->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600">{{ $t->transition_name }}</td>
                                        <td class="px-6 py-4 text-xs text-gray-500">
                                            @if($t->requires_checklist)
                                                <ul class="list-disc pl-4 space-y-0.5 font-medium">
                                                    @foreach($t->checklist as $item)
                                                        <li>{{ $item->item_text }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="italic text-gray-400">None</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                            <form action="{{ route('system.production-transitions.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete this transition?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-500 hover:text-red-700 font-bold">✕ Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
