<x-portal-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Your Active Job Orders</h1>
        <p class="text-sm text-gray-600">Track the design, fabrication, and delivery progress of your custom vehicle builds.</p>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($jobs as $job)
                <li>
                    <div class="px-4 py-4 sm:px-6 hover:bg-gray-50 transition duration-150">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div class="flex items-center space-x-3">
                                <p class="text-sm font-semibold text-indigo-600 font-mono">
                                    {{ $job->job_number }}
                                </p>
                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($job->workflow_status === 'completed' || $job->workflow_status === 'delivered') bg-green-100 text-green-800 
                                    @elseif($job->workflow_status === 'in_production') bg-amber-100 text-amber-800 
                                    @elseif($job->workflow_status === 'on_hold') bg-orange-100 text-orange-800 
                                    @elseif($job->workflow_status === 'cancelled') bg-red-100 text-red-800 
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $job->workflow_status)) }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <span>Ordered on: <strong class="text-gray-700">{{ $job->job_date ? $job->job_date->format('M d, Y') : 'N/A' }}</strong></span>
                            </div>
                        </div>
                        
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-700 font-medium">
                                    {{ $job->job_description_code }}
                                </p>
                                <p class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ms-6">
                                    <svg class="flex-shrink-0 me-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    Quantity: {{ $job->units }} units
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                <svg class="flex-shrink-0 me-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p>
                                    Est. Delivery: 
                                    <span class="font-semibold text-gray-700">
                                        {{ $job->delivery_date ? $job->delivery_date->format('M d, Y') : 'TBD' }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end space-x-3 border-t border-gray-100 pt-3">
                            <a href="{{ route('portal.jobs.show', $job->id) }}" class="inline-flex items-center px-3 py-1.5 border border-indigo-600 text-xs font-semibold rounded-md text-indigo-600 bg-white hover:bg-indigo-50 focus:outline-none transition">
                                View Build Status
                            </a>
                            <a href="{{ route('portal.jobs.timeline', $job->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-semibold rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                                View Timeline History
                            </a>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    You currently do not have any active jobs on our system.
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $jobs->links() }}
    </div>
</x-portal-layout>
