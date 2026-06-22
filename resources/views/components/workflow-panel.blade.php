@props(['document'])

@php
    $currentStatus = $document->getWorkflowStatus();
    $label = $document->getStateLabel();
    $color = $document->getStateColor();
    $icon = $document->getStateIcon();
    $transitions = $document->getAvailableTransitions();
    $history = $document->getTransitionHistory();
    $docClass = get_class($document);

    // Map to prevent Tailwind purging class issues
    $colorMap = [
        'gray' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'border' => 'border-gray-200', 'btn' => 'bg-gray-600 hover:bg-gray-700 focus:ring-gray-500'],
        'blue' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'border' => 'border-blue-200', 'btn' => 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500'],
        'amber' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'btn' => 'bg-amber-600 hover:bg-amber-700 focus:ring-amber-500'],
        'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'border' => 'border-orange-200', 'btn' => 'bg-orange-600 hover:bg-orange-700 focus:ring-orange-500'],
        'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'border' => 'border-green-200', 'btn' => 'bg-green-600 hover:bg-green-700 focus:ring-green-500'],
        'teal' => ['bg' => 'bg-teal-100', 'text' => 'text-teal-800', 'border' => 'border-teal-200', 'btn' => 'bg-teal-600 hover:bg-teal-700 focus:ring-teal-500'],
        'red' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'border' => 'border-red-200', 'btn' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500'],
        'indigo' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 'border' => 'border-indigo-200', 'btn' => 'bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500'],
        'purple' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'border' => 'border-purple-200', 'btn' => 'bg-purple-600 hover:bg-purple-700 focus:ring-purple-500'],
    ];

    $c = $colorMap[$color] ?? $colorMap['gray'];
@endphp

<div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden mb-6">
    <!-- Header/Status Bar -->
    <div class="p-4 bg-gray-50 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Workflow Status:</span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold {{ $c['bg'] }} {{ $c['text'] }} border {{ $c['border'] }}">
                @if($color === 'green' || $color === 'teal')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif($color === 'amber' || $color === 'orange')
                    <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif($color === 'red')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                @endif
                {{ $label }}
            </span>
        </div>

        <!-- Available Transitions -->
        @if(count($transitions) > 0)
            <div class="flex items-center gap-2" x-data="{ showReasonModal: false, activeTargetState: '', activeLabel: '', activeColor: 'blue' }">
                @foreach($transitions as $t)
                    @php
                        $tc = $colorMap[$t['color'] ?? 'blue'] ?? $colorMap['blue'];
                    @endphp
                    <button @click="activeTargetState = '{{ $t['to'] }}'; activeLabel = '{{ $t['label'] }}'; activeColor = '{{ $t['color'] ?? 'blue' }}'; showReasonModal = true" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-semibold rounded-md shadow-sm text-white {{ $tc['btn'] }} transition duration-150">
                        @if(($t['icon'] ?? '') === 'play')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                        @elseif(($t['icon'] ?? '') === 'pause')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6"/></svg>
                        @elseif(($t['icon'] ?? '') === 'x-mark')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        @endif
                        {{ $t['label'] }}
                    </button>
                @endforeach

                <!-- Reason Modal -->
                <div x-show="showReasonModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition>
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showReasonModal = false">
                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                        </div>

                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <form method="POST" action="{{ route('workflow.transition') }}">
                                @csrf
                                <input type="hidden" name="document_type" value="{{ $docClass }}">
                                <input type="hidden" name="document_id" value="{{ $document->id }}">
                                <input type="hidden" name="to_state" :value="activeTargetState">

                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" x-text="'Confirm Transition: ' + activeLabel"></h3>
                                            <div class="mt-2">
                                                <p class="text-sm text-gray-500">
                                                    Are you sure you want to transition this document state? You can provide an optional note/reason below.
                                                </p>
                                                <textarea name="reason" rows="3" class="mt-3 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Reason / notes for this transition..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                                    <button type="submit" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 text-base font-medium text-white sm:text-sm" :class="'bg-' + activeColor + '-600 hover:bg-' + activeColor + '-700 focus:outline-none'">
                                        Confirm
                                    </button>
                                    <button type="button" @click="showReasonModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <span class="text-sm text-gray-400 italic">No transitions available in this state.</span>
        @endif
    </div>

    <!-- Timeline History -->
    @if(count($history) > 0)
        <div class="p-4 border-t border-gray-100 bg-gray-50/50">
            <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Workflow Log</h4>
            <div class="flow-root">
                <ul role="list" class="-mb-8">
                    @foreach($history as $index => $log)
                        <li>
                            <div class="relative pb-8">
                                @if($index < count($history) - 1)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center ring-8 ring-white text-gray-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></span>
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-800">
                                                Moved to <span class="font-semibold text-gray-900">{{ $document->workflowStates()[$log->to_state]['label'] ?? $log->to_state }}</span>
                                                by <span class="font-medium text-gray-900">{{ $log->transitionedBy->name ?? 'System' }}</span>
                                            </p>
                                            @if($log->reason)
                                                <p class="text-xs text-gray-500 mt-1 italic">"{{ $log->reason }}"</p>
                                            @endif
                                        </div>
                                        <div class="text-right text-xs whitespace-nowrap text-gray-400">
                                            <span>{{ $log->formatted_date }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
