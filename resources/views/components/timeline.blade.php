<div class="bg-white rounded-lg shadow" x-data="{ showForm: false }">
    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="font-semibold text-gray-700">Activity & Notes</h3>
        <button @click="showForm = !showForm" class="bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-3 rounded">
            <span x-show="!showForm">Add Note</span>
            <span x-show="showForm">Cancel</span>
        </button>
    </div>

    <div x-show="showForm" class="p-4 border-b border-gray-200 bg-gray-50">
        <form method="POST" action="{{ route('timeline.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="hidden" name="timelineable_type" value="{{ get_class($timelineable) }}">
            <input type="hidden" name="timelineable_id" value="{{ $timelineable->id }}">
            <input type="hidden" name="type" value="comment">
            <textarea name="content" rows="2" class="block w-full rounded border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Write a note or comment..."></textarea>
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-500 cursor-pointer hover:text-blue-600">
                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    Attach file
                    <input type="file" name="attachment" class="hidden">
                </label>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-3 rounded ml-auto">Post</button>
            </div>
        </form>
    </div>

    <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
        @forelse($entries as $entry)
        <div class="p-3 hover:bg-gray-50">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-bold text-gray-600">
                    {{ substr($entry->user->name ?? '?', 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 text-sm">
                        <span class="font-medium text-gray-900">{{ $entry->user->name ?? 'System' }}</span>
                        @if($entry->type === 'system_log')
                        <span class="text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded">system</span>
                        @elseif($entry->type === 'attachment')
                        <span class="text-xs bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded">file</span>
                        @elseif($entry->type === 'note')
                        <span class="text-xs bg-yellow-100 text-yellow-600 px-1.5 py-0.5 rounded">note</span>
                        @endif
                        <span class="text-xs text-gray-400 ml-auto">{{ $entry->created_at->diffForHumans() }}</span>
                    </div>
                    @if($entry->content)
                    <p class="text-sm text-gray-700 mt-1 whitespace-pre-wrap">{{ $entry->content }}</p>
                    @endif
                    @if($entry->file_path)
                    <a href="{{ Storage::url($entry->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-sm text-blue-600 hover:underline mt-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ $entry->file_name }}
                    </a>
                    @endif
                </div>
                @can('delete-records')
                <form method="POST" action="{{ route('timeline.destroy', $entry) }}" class="flex-shrink-0" onsubmit="return confirm('Delete this entry?')">
                    @csrf @method('DELETE')
                    <button class="text-gray-400 hover:text-red-500 text-xs">✕</button>
                </form>
                @endcan
            </div>
        </div>
        @empty
        <div class="p-6 text-center text-sm text-gray-400">No activity yet. Start the conversation!</div>
        @endforelse
    </div>
</div>
