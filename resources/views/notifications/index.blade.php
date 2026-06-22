<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifications') }}
            </h2>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm transition">
                        {{ __('Mark All as Read') }}
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-md border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    @forelse($notifications as $notification)
                        <div class="flex items-start justify-between p-4 mb-4 rounded-lg border transition {{ $notification->read() ? 'bg-gray-50 border-gray-200 text-gray-600' : 'bg-indigo-50/30 border-indigo-100 text-gray-900 font-semibold' }}">
                            <div class="flex-grow">
                                <div class="flex items-center space-x-2">
                                    @if(!$notification->read())
                                        <span class="w-2.5 h-2.5 bg-indigo-600 rounded-full shrink-0"></span>
                                    @endif
                                    <h4 class="text-base font-bold text-gray-900">
                                        {{ $notification->data['title'] ?? 'Notification' }}
                                    </h4>
                                </div>
                                <p class="text-sm mt-1 text-gray-600">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>
                                <span class="text-xs text-gray-400 mt-2 block">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2 ms-4">
                                @if(!$notification->read())
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs bg-white hover:bg-gray-100 text-indigo-600 border border-gray-200 rounded px-2.5 py-1.5 font-medium shadow-sm transition">
                                            {{ __('Mark as Read') }}
                                        </button>
                                    </form>
                                @endif
                                @if(isset($notification->data['url']))
                                    @if($notification->read())
                                        <a href="{{ $notification->data['url'] }}" class="text-xs bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 rounded px-2.5 py-1.5 font-medium shadow-sm transition">
                                            {{ __('View Details') }}
                                        </a>
                                    @else
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white rounded px-2.5 py-1.5 font-medium shadow-sm transition">
                                                {{ __('View Details') }}
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('No notifications') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('You are all caught up!') }}</p>
                        </div>
                    @endforelse

                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
