<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Unit: {{ $jobUnit->job_number }} #{{ $jobUnit->unit_number }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-units.edit', $jobUnit) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-units.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Dynamic Production Stage Panel -->
            @if($jobUnit->stage)
                <div class="bg-white rounded-lg shadow p-6 mb-6" x-data="{ showModal: false, activeTransitionId: null, targetStageName: '', checklist: [] }">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-lg flex items-center gap-2">
                            <span>Production Stage:</span>
                            <span class="px-3 py-1 rounded-full text-sm font-bold text-white" style="background-color: {{ $jobUnit->stage->color }}">{{ $jobUnit->stage->name }}</span>
                        </h3>
                        @if($jobUnit->planned_completion_date)
                            <span class="text-xs text-gray-500 font-medium">SLA: {{ $jobUnit->planned_completion_date->format('d M Y') }}</span>
                        @endif
                    </div>
                    
                    @php
                        $transitions = $jobUnit->stage->transitionsFrom;
                    @endphp
                    @if($transitions->count() > 0)
                        <div class="border-t pt-4">
                            <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Available Actions</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($transitions as $t)
                                    <button type="button" @click="activeTransitionId = {{ $t->id }}; targetStageName = '{{ $t->transition_name }}'; checklist = {{ json_encode($t->checklist) }}; showModal = true" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                                        {{ $t->transition_name }} &rarr;
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">No available actions (this is a terminal stage).</p>
                    @endif

                    <!-- Modal -->
                    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showModal = false">
                                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                            </div>

                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                <form method="POST" action="{{ route('production.board.advance') }}">
                                    @csrf
                                    <input type="hidden" name="unit_id" value="{{ $jobUnit->id }}">
                                    <input type="hidden" name="transition_id" :value="activeTransitionId">

                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start">
                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                </svg>
                                            </div>
                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                <h3 class="text-lg leading-6 font-bold text-gray-900">
                                                    Advance Stage: <span x-text="targetStageName"></span>
                                                </h3>

                                                <!-- Checklist Form -->
                                                <div class="mt-4" x-show="checklist.length > 0">
                                                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Stage Checklist</h4>
                                                    <div class="space-y-2">
                                                        <template x-for="item in checklist" :key="item.id">
                                                            <label class="flex items-start gap-2.5 p-2 bg-gray-50 rounded border border-gray-100 hover:bg-gray-100 transition text-sm cursor-pointer select-none">
                                                                <input type="checkbox" name="checklist[]" :value="item.id" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mt-0.5" required>
                                                                <div>
                                                                    <span x-text="item.item_text"></span>
                                                                    <span class="text-[10px] text-red-500 font-bold ml-1" x-show="item.is_mandatory">* Required</span>
                                                                </div>
                                                            </label>
                                                        </template>
                                                    </div>
                                                </div>

                                                <div class="mt-4">
                                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Notes / Logs</label>
                                                    <textarea name="notes" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Notes for this transition..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                                        <button type="submit" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 hover:bg-blue-700 text-base font-medium text-white sm:text-sm focus:outline-none">
                                            Advance Stage
                                        </button>
                                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Unit Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-gray-500 text-sm">Job Number</span>
                        <p class="font-mono font-semibold">{{ $jobUnit->job_number }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Job Type</span>
                        <p>{{ $jobUnit->job_type }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Unit Number</span>
                        <p class="font-mono">{{ $jobUnit->unit_number }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Status</span>
                        <p>
                            @if($jobUnit->status == 'W')
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">Waiting</span>
                            @elseif($jobUnit->status == 'P')
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">Progress</span>
                            @elseif($jobUnit->status == 'F')
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">Finished</span>
                            @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ $jobUnit->status }}</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Operation Code</span>
                        <p class="font-mono">{{ $jobUnit->operation_code }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Operation Description</span>
                        <p>{{ $jobUnit->operation_description }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Last Operation Date</span>
                        <p>{{ $jobUnit->last_operation_date ? \Carbon\Carbon::parse($jobUnit->last_operation_date)->format('d/m/Y') : '' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Finish Date</span>
                        <p>{{ $jobUnit->finish_date ? \Carbon\Carbon::parse($jobUnit->finish_date)->format('d/m/Y') : '' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">Actual Delivery Date</span>
                        <p>{{ $jobUnit->actual_delivery_date ? \Carbon\Carbon::parse($jobUnit->actual_delivery_date)->format('d/m/Y') : '' }}</p>
                    </div>
                </div>
                @if($jobUnit->notes)
                <div class="mt-4">
                    <span class="text-gray-500 text-sm">Notes</span>
                    <p class="text-sm mt-1">{{ $jobUnit->notes }}</p>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Timeline</h3>
                @if($entries->count() > 0)
                <div class="space-y-3">
                    @foreach($entries as $entry)
                    <div class="flex gap-3 text-sm">
                        <div class="flex-shrink-0 w-24 text-gray-400">{{ $entry->created_at->format('d/m/Y H:i') }}</div>
                        <div class="flex-shrink-0 w-20">
                            @if($entry->type == 'system_log')
                            <span class="inline-block px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-800">system log</span>
                            @elseif($entry->type == 'status_change')
                            <span class="inline-block px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800">status change</span>
                            @else
                            <span class="inline-block px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-800">{{ str_replace('_', ' ', $entry->type) }}</span>
                            @endif
                        </div>
                        <div class="flex-1">{{ $entry->content }}</div>
                        <div class="flex-shrink-0 text-gray-400">{{ $entry->user?->name ?? 'System' }}</div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-sm">No timeline entries.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
