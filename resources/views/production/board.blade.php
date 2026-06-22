<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Production Kanban Board</h2>
            <div class="flex gap-2">
                <a href="{{ route('production.gantt') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition flex items-center gap-1.5 shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
                    Gantt Chart
                </a>
                <a href="{{ route('system.production-stages') }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded text-sm transition flex items-center gap-1.5 shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pipeline Settings
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 h-[calc(100vh-140px)] overflow-hidden">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col space-y-4">
            
            <!-- Kanban Columns Container -->
            <div class="flex-1 overflow-x-auto pb-4 flex gap-4 items-stretch select-none" x-data="kanbanBoard()">
                @foreach($stages as $stage)
                    @php
                        $stageUnits = $groupedUnits[$stage->id] ?? collect();
                    @endphp
                    <div class="flex-shrink-0 w-80 bg-gray-50 rounded-xl border border-gray-200/80 flex flex-col max-h-full">
                        <!-- Column Header -->
                        <div class="p-3 border-b border-gray-200 flex items-center justify-between bg-white rounded-t-xl">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full" style="background-color: {{ $stage->color }}"></span>
                                <h3 class="font-bold text-gray-700 text-sm">{{ $stage->name }}</h3>
                            </div>
                            <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $stageUnits->count() }}
                            </span>
                        </div>

                        <!-- Card List -->
                        <div class="flex-1 overflow-y-auto p-3 space-y-3 max-h-[calc(100vh-260px)]">
                            @forelse($stageUnits as $unit)
                                @php
                                    $job = $unit->jobOrder;
                                    $isOverdue = false;
                                    $daysRemaining = 0;
                                    if ($unit->planned_completion_date) {
                                        $isOverdue = $unit->planned_completion_date->isPast();
                                        $daysRemaining = abs(now()->diffInDays($unit->planned_completion_date, false));
                                    }
                                @endphp
                                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 hover:shadow-md hover:border-blue-300 transition duration-150 cursor-pointer flex flex-col gap-2">
                                    <div class="flex justify-between items-start">
                                        <a href="{{ route('job-units.show', $unit) }}" class="font-bold font-mono text-gray-900 hover:text-blue-600">
                                            {{ $unit->unit_number }}
                                        </a>
                                        @if($unit->planned_completion_date)
                                            <span class="text-[10px] px-1.5 py-0.5 rounded-full font-bold {{ $isOverdue ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                                {{ $isOverdue ? 'Overdue' : 'SLA: ' . $daysRemaining . 'd' }}
                                            </span>
                                        @endif
                                    </div>

                                    @if($job)
                                        <div class="text-xs text-gray-600 font-medium">
                                            <div>{{ $job->vehicle_type ?? 'Body Structure' }} ({{ $job->body_variant ?? 'Std' }})</div>
                                            <div class="text-gray-400 mt-0.5 truncate">{{ $job->customer_name }}</div>
                                        </div>
                                    @endif

                                    <!-- Allowed transitions to advance -->
                                    @php
                                        $transitions = $stage->transitionsFrom;
                                    @endphp
                                    @if($transitions->count() > 0)
                                        <div class="mt-2 pt-2 border-t border-gray-100 flex flex-wrap gap-1">
                                            @foreach($transitions as $t)
                                                <button type="button" @click="openTransition({{ $unit->id }}, {{ $t->id }})" class="bg-gray-100 hover:bg-blue-50 text-gray-700 hover:text-blue-600 text-[10px] font-bold py-1 px-2 rounded border border-gray-200 hover:border-blue-200 transition">
                                                    {{ $t->transition_name }} &rarr;
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="py-12 text-center text-xs text-gray-400 italic">No units in this stage.</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach

                <!-- Transition Checklist Modal -->
                <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showModal = false">
                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                        </div>

                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <form method="POST" action="{{ route('production.board.advance') }}">
                                @csrf
                                <input type="hidden" name="unit_id" :value="activeUnitId">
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
                                                Advance Unit: <span class="font-mono text-blue-600" x-text="unitNumber"></span>
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1">
                                                Transitioning to stage: <strong class="text-gray-800" x-text="targetStageName"></strong>
                                            </p>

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

        </div>
    </div>

    <script>
        function kanbanBoard() {
            return {
                showModal: false,
                activeUnitId: null,
                activeTransitionId: null,
                unitNumber: '',
                targetStageName: '',
                checklist: [],
                openTransition(unitId, transitionId) {
                    this.activeUnitId = unitId;
                    this.activeTransitionId = transitionId;
                    
                    // Fetch transition details via AJAX
                    fetch(`/production/board/details/${unitId}/${transitionId}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                this.unitNumber = data.unit.unit_number;
                                this.targetStageName = data.transition.transition_name;
                                this.checklist = data.checklist;
                                this.showModal = true;
                            }
                        })
                        .catch(err => {
                            alert('Failed to load transition details. Please try again.');
                        });
                }
            }
        }
    </script>
</x-app-layout>
