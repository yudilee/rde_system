@props(['timelineable', 'entries'])

@php
    $transitions = method_exists($timelineable, 'getTransitionHistory') ? $timelineable->getTransitionHistory() : collect();
    
    // Merge entries and transitions into a unified activity feed
    $mergedActivity = collect();
    
    foreach ($entries as $entry) {
        $mergedActivity->push([
            'id' => $entry->id,
            'type' => 'timeline_entry',
            'entry_type' => $entry->type, // comment, note, system_log, attachment
            'user_name' => $entry->user->name ?? 'System',
            'user_avatar' => strtoupper(substr($entry->user->name ?? '?', 0, 2)),
            'created_at' => $entry->created_at,
            'content' => $entry->content,
            'file_path' => $entry->file_path,
            'file_name' => $entry->file_name,
            'file_size' => $entry->file_size,
            'original_entry' => $entry,
        ]);
    }
    
    foreach ($transitions as $transition) {
        $mergedActivity->push([
            'id' => $transition->id,
            'type' => 'workflow_transition',
            'entry_type' => 'system_log',
            'user_name' => $transition->transitionedBy->name ?? 'System',
            'user_avatar' => strtoupper(substr($transition->transitionedBy->name ?? '?', 0, 2)),
            'created_at' => $transition->created_at,
            'from_state' => $transition->from_state,
            'to_state' => $transition->to_state,
            'transition_name' => $transition->transition_name,
            'reason' => $transition->reason,
            'original_entry' => $transition,
        ]);
    }
    
    // Sort activity by date descending
    $mergedActivity = $mergedActivity->sortByDesc('created_at');
    
    // Get only notes and comments
    $notesFeed = $mergedActivity->filter(fn($a) => $a['type'] === 'timeline_entry' && in_array($a['entry_type'], ['comment', 'note']));
    
    // Get only attachments
    $attachments = $entries->filter(fn($e) => !empty($e->file_path));
@endphp

<div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden mt-6" x-data="{ activeTab: 'all', showComposer: false, fileName: '' }">
    <!-- Chatter Header -->
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-150 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
            <h3 class="font-semibold text-gray-800 text-base">Chatter & Timeline</h3>
        </div>

        <!-- Tab Buttons (Odoo style) -->
        <div class="flex bg-gray-200/60 p-0.5 rounded-lg text-xs">
            <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-white shadow text-gray-900 font-semibold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1.5 rounded-md transition duration-150">
                All Activity ({{ $mergedActivity->count() }})
            </button>
            <button @click="activeTab = 'notes'" :class="activeTab === 'notes' ? 'bg-white shadow text-gray-900 font-semibold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1.5 rounded-md transition duration-150">
                Notes ({{ $notesFeed->count() }})
            </button>
            <button @click="activeTab = 'attachments'" :class="activeTab === 'attachments' ? 'bg-white shadow text-gray-900 font-semibold' : 'text-gray-600 hover:text-gray-900'" class="px-3 py-1.5 rounded-md transition duration-150">
                Files ({{ $attachments->count() }})
            </button>
        </div>

        <button @click="showComposer = !showComposer" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-1.5 px-4 rounded-lg shadow-sm transition flex items-center gap-1.5">
            <span x-show="!showComposer">
                <svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Log Note
            </span>
            <span x-show="showComposer">Cancel</span>
        </button>
    </div>

    <!-- Text / Note Composer -->
    <div x-show="showComposer" class="p-5 border-b border-gray-100 bg-gray-50/50" x-transition>
        <form method="POST" action="{{ route('timeline.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="timelineable_type" value="{{ get_class($timelineable) }}">
            <input type="hidden" name="timelineable_id" value="{{ $timelineable->id }}">
            <input type="hidden" name="type" value="comment">
            
            <div>
                <label for="content" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Write note / comment</label>
                <textarea id="content" name="content" rows="3" required class="block w-full rounded-lg border-gray-250 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm placeholder-gray-400" placeholder="Type internal communication or status updates here..."></textarea>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer hover:text-blue-600 bg-white border border-gray-200 px-3 py-1.5 rounded-md shadow-sm transition">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <span>Attach File</span>
                        <input type="file" name="attachment" class="hidden" @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                    </label>
                    <span x-text="fileName" class="text-xs text-gray-500 italic max-w-xs truncate"></span>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-1.5 px-4 rounded-lg shadow-sm transition">
                    Post Note
                </button>
            </div>
        </form>
    </div>

    <!-- Feed Content -->
    <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
        <!-- ALL ACTIVITY TAB -->
        <div x-show="activeTab === 'all'" class="divide-y divide-gray-100">
            @forelse($mergedActivity as $item)
                <div class="p-4 hover:bg-gray-50/50 transition duration-150">
                    <div class="flex items-start gap-4">
                        <!-- User Avatar -->
                        <div class="flex-shrink-0 w-9 h-9 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-xs font-bold text-white shadow-sm">
                            {{ $item['user_avatar'] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="font-semibold text-gray-900">{{ $item['user_name'] }}</span>
                                
                                @if($item['type'] === 'workflow_transition')
                                    <!-- Workflow Badges -->
                                    <span class="inline-flex items-center gap-1 text-xs bg-indigo-50 text-indigo-700 border border-indigo-100 px-2 py-0.5 rounded-full font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                        {{ $item['transition_name'] ?? 'State Change' }}
                                    </span>
                                    <span class="text-xs text-gray-400 font-mono">
                                        ({{ $item['from_state'] ?? 'draft' }} &rarr; {{ $item['to_state'] }})
                                    </span>
                                @elseif($item['entry_type'] === 'attachment')
                                    <span class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-100 px-2 py-0.5 rounded-full font-medium">file</span>
                                @else
                                    <span class="text-xs bg-amber-50 text-amber-700 border border-amber-100 px-2 py-0.5 rounded-full font-medium">note</span>
                                @endif

                                <span class="text-xs text-gray-400 ml-auto" title="{{ $item['created_at']->format('Y-m-d H:i:s') }}">
                                    {{ $item['created_at']->diffForHumans() }}
                                </span>
                            </div>

                            @if($item['type'] === 'workflow_transition')
                                <p class="text-sm text-gray-600 mt-1 italic">
                                    @if($item['reason'])
                                        "{{ $item['reason'] }}"
                                    @else
                                        Changed document state.
                                    @endif
                                </p>
                            @else
                                @if($item['content'])
                                    <p class="text-sm text-gray-750 mt-1 whitespace-pre-wrap leading-relaxed">{{ $item['content'] }}</p>
                                @endif
                                @if($item['file_path'])
                                    <div class="mt-2 p-2 bg-gray-50 border border-gray-200 rounded-lg inline-flex items-center gap-3">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <div class="text-xs">
                                            <p class="font-medium text-gray-700 truncate max-w-xs">{{ $item['file_name'] }}</p>
                                            <p class="text-gray-400">{{ number_format($item['file_size'] / 1024, 1) }} KB</p>
                                        </div>
                                        <a href="{{ route('timeline.download', $item['id']) }}" class="ml-2 text-blue-600 hover:text-blue-800 text-xs font-semibold bg-white border border-gray-200 hover:border-blue-200 px-2 py-1 rounded shadow-xs transition">
                                            Download
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>

                        @if($item['type'] === 'timeline_entry')
                            @can('delete-records')
                                <form method="POST" action="{{ route('timeline.destroy', $item['id']) }}" class="flex-shrink-0" onsubmit="return confirm('Delete this log entry?')">
                                    @csrf @method('DELETE')
                                    <button class="text-gray-300 hover:text-red-500 transition duration-150 p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            @endcan
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-gray-400">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    No activity recorded yet.
                </div>
            @endforelse
        </div>

        <!-- NOTES ONLY TAB -->
        <div x-show="activeTab === 'notes'" class="divide-y divide-gray-100">
            @forelse($notesFeed as $item)
                <div class="p-4 hover:bg-gray-50/50 transition">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-9 h-9 bg-gradient-to-br from-amber-500 to-orange-600 rounded-full flex items-center justify-center text-xs font-bold text-white shadow-sm">
                            {{ $item['user_avatar'] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="font-semibold text-gray-900">{{ $item['user_name'] }}</span>
                                <span class="text-xs bg-amber-50 text-amber-700 border border-amber-100 px-2 py-0.5 rounded-full font-medium">note</span>
                                <span class="text-xs text-gray-400 ml-auto">
                                    {{ $item['created_at']->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-750 mt-1 whitespace-pre-wrap leading-relaxed">{{ $item['content'] }}</p>
                            
                            @if($item['file_path'])
                                <div class="mt-2 p-2 bg-gray-50 border border-gray-200 rounded-lg inline-flex items-center gap-3">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <div class="text-xs">
                                        <p class="font-medium text-gray-700 truncate max-w-xs">{{ $item['file_name'] }}</p>
                                        <p class="text-gray-400">{{ number_format($item['file_size'] / 1024, 1) }} KB</p>
                                    </div>
                                    <a href="{{ route('timeline.download', $item['id']) }}" class="ml-2 text-blue-600 hover:text-blue-800 text-xs font-semibold bg-white border border-gray-200 hover:border-blue-200 px-2 py-1 rounded shadow-xs transition">
                                        Download
                                    </a>
                                </div>
                            @endif
                        </div>
                        
                        @can('delete-records')
                            <form method="POST" action="{{ route('timeline.destroy', $item['id']) }}" class="flex-shrink-0" onsubmit="return confirm('Delete this note?')">
                                @csrf @method('DELETE')
                                <button class="text-gray-300 hover:text-red-500 transition duration-150 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-gray-400">No notes written yet.</div>
            @endforelse
        </div>

        <!-- ATTACHMENTS TAB -->
        <div x-show="activeTab === 'attachments'" class="p-6">
            @if($attachments->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($attachments as $file)
                        <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-between gap-3 shadow-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate max-w-[150px] sm:max-w-[200px]" title="{{ $file->file_name }}">
                                        {{ $file->file_name }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ number_format($file->file_size / 1024, 1) }} KB &bull; by {{ $file->user->name ?? 'System' }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('timeline.download', $file->id) }}" class="text-blue-600 hover:text-blue-800 text-xs font-semibold bg-white border border-gray-200 hover:border-blue-200 px-2.5 py-1.5 rounded-lg shadow-xs transition">
                                    Download
                                </a>
                                @can('delete-records')
                                    <form method="POST" action="{{ route('timeline.destroy', $file->id) }}" class="inline" onsubmit="return confirm('Delete this file?')">
                                        @csrf @method('DELETE')
                                        <button class="text-gray-400 hover:text-red-500 transition duration-150 p-1.5">
                                            ✕
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-sm text-gray-400">No documents attached yet.</div>
            @endif
        </div>
    </div>
</div>
