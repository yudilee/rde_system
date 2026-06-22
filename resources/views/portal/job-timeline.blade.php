<x-portal-layout>
    <div class="mb-6">
        <a href="{{ route('portal.jobs.show', $job->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">&larr; Back to Job Progress</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Full Timeline History</h1>
        <p class="text-sm text-gray-600 font-mono">Job Order: {{ $job->job_number }} &bull; {{ $job->job_description_code }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
        <div class="flow-root">
            <ul class="-mb-8">
                @forelse($timeline as $t)
                    <li>
                        <div class="relative pb-8">
                            @if(!$loop->last)
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            @endif
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white 
                                        @if($t->type === 'status_change') bg-indigo-50 text-indigo-600
                                        @elseif($t->type === 'attachment') bg-green-50 text-green-600
                                        @else bg-gray-50 text-gray-600 @endif">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($t->type === 'status_change')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 6H16" />
                                            @elseif($t->type === 'attachment')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            @endif
                                        </svg>
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0 pt-1.5">
                                    <div class="flex justify-between items-center">
                                        <p class="text-xs text-gray-500">
                                            {{ $t->created_at->format('M d, Y H:i') }}
                                        </p>
                                        <span class="text-xs font-semibold text-gray-400 capitalize px-2 py-0.5 bg-gray-100 rounded">
                                            {{ str_replace('_', ' ', $t->type) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-800 mt-2">
                                        {!! nl2br(e($t->content)) !!}
                                    </p>
                                    @if($t->file_path)
                                        <div class="mt-2 text-xs">
                                            <a href="{{ Storage::url($t->file_path) }}" target="_blank" class="inline-flex items-center text-indigo-600 hover:underline">
                                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                </svg>
                                                {{ $t->file_name ?? 'Download Attachment' }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                    <p class="text-sm text-gray-500 py-8 text-center">No history log found for this job.</p>
                @endforelse
            </ul>
        </div>

        <div class="mt-8">
            {{ $timeline->links() }}
        </div>
    </div>
</x-portal-layout>
