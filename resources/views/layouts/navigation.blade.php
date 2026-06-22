<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Global Search -->
            <div x-data="{ 
                query: '', 
                results: { parts: [], customers: [], vendors: [], jobs: [], purchase_orders: [] }, 
                open: false,
                loading: false,
                performSearch() {
                    if (this.query.length < 2) {
                        this.results = { parts: [], customers: [], vendors: [], jobs: [], purchase_orders: [] };
                        return;
                    }
                    this.loading = true;
                    fetch(`/search?q=${encodeURIComponent(this.query)}`)
                        .then(res => res.json())
                        .then(data => {
                            this.results = data;
                            this.loading = false;
                        })
                        .catch(() => {
                            this.loading = false;
                        });
                }
            }" 
            @keydown.window.ctrl.k.prevent="document.getElementById('global-search-input').focus(); open = true"
            @keydown.window.ctrl.f.prevent="document.getElementById('global-search-input').focus(); open = true"
            @keydown.window.escape="open = false; document.getElementById('global-search-input').blur()"
            @keydown.window.ctrl.s="
                if ($event.target.form) {
                    $event.preventDefault();
                    $event.target.form.submit();
                } else {
                    let activeForm = document.querySelector('form');
                    if (activeForm) {
                        $event.preventDefault();
                        activeForm.submit();
                    }
                }
            "
            @click.outside="open = false" 
            class="relative flex items-center ms-6 flex-grow max-w-sm hidden md:flex">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input x-model="query" @input.debounce.300ms="performSearch()" @focus="open = true" type="text" placeholder="Search... (Ctrl+K)" id="global-search-input"
                        class="w-full ps-10 pe-4 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                </div>

                <div x-show="open && (results.parts.length || results.customers.length || results.vendors.length || results.jobs.length || results.purchase_orders.length || loading)"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute left-0 right-0 top-full mt-1 bg-white border border-gray-100 rounded-lg shadow-xl overflow-hidden z-50 text-gray-900 max-h-[400px] overflow-y-auto"
                     style="display: none;">
                    
                    <div x-show="loading" class="p-4 text-center text-sm text-gray-500 flex justify-center items-center space-x-2">
                        <svg class="animate-spin h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Searching...</span>
                    </div>

                    <div x-show="!loading" class="divide-y divide-gray-100">
                        <template x-if="results.parts.length">
                            <div class="p-2">
                                <div class="px-2 py-1 text-xs font-bold text-gray-400 uppercase tracking-wider">Parts</div>
                                <template x-for="item in results.parts">
                                    <a :href="item.url" class="block px-2 py-1.5 rounded hover:bg-indigo-50 transition">
                                        <div class="text-sm font-semibold text-gray-800" x-text="item.title"></div>
                                        <div class="text-xs text-gray-500" x-text="item.subtitle"></div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <template x-if="results.customers.length">
                            <div class="p-2">
                                <div class="px-2 py-1 text-xs font-bold text-gray-400 uppercase tracking-wider">Customers</div>
                                <template x-for="item in results.customers">
                                    <a :href="item.url" class="block px-2 py-1.5 rounded hover:bg-indigo-50 transition">
                                        <div class="text-sm font-semibold text-gray-800" x-text="item.title"></div>
                                        <div class="text-xs text-gray-505" x-text="item.subtitle"></div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <template x-if="results.vendors.length">
                            <div class="p-2">
                                <div class="px-2 py-1 text-xs font-bold text-gray-400 uppercase tracking-wider">Vendors</div>
                                <template x-for="item in results.vendors">
                                    <a :href="item.url" class="block px-2 py-1.5 rounded hover:bg-indigo-50 transition">
                                        <div class="text-sm font-semibold text-gray-800" x-text="item.title"></div>
                                        <div class="text-xs text-gray-500" x-text="item.subtitle"></div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <template x-if="results.jobs.length">
                            <div class="p-2">
                                <div class="px-2 py-1 text-xs font-bold text-gray-400 uppercase tracking-wider">Job Orders</div>
                                <template x-for="item in results.jobs">
                                    <a :href="item.url" class="block px-2 py-1.5 rounded hover:bg-indigo-50 transition">
                                        <div class="text-sm font-semibold text-gray-800" x-text="item.title"></div>
                                        <div class="text-xs text-gray-500" x-text="item.subtitle"></div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <template x-if="results.purchase_orders.length">
                            <div class="p-2">
                                <div class="px-2 py-1 text-xs font-bold text-gray-400 uppercase tracking-wider">Purchase Orders</div>
                                <template x-for="item in results.purchase_orders">
                                    <a :href="item.url" class="block px-2 py-1.5 rounded hover:bg-indigo-50 transition">
                                        <div class="text-sm font-semibold text-gray-800" x-text="item.title"></div>
                                        <div class="text-xs text-gray-500" x-text="item.subtitle"></div>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @include('components.dark-mode-toggle')

                <!-- Notification Bell Dropdown -->
                <div class="relative ms-3" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-1 text-gray-400 hover:text-gray-500 focus:outline-none transition">
                        <span class="sr-only">View notifications</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-indigo-600"></span>
                        @endif
                    </button>

                    <div x-show="open" @click.outside="open = false" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-80 bg-white border border-gray-100 rounded-lg shadow-xl overflow-hidden z-50 text-gray-900"
                         style="display: none;">
                        <div class="px-4 py-2 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Unread Notifications</span>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <form action="{{ route('notifications.read-all') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-[10px] text-indigo-600 hover:text-indigo-800 font-bold uppercase">Mark all as read</button>
                                </form>
                            @endif
                        </div>
                        <div class="divide-y divide-gray-100 max-h-[300px] overflow-y-auto">
                            @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="block w-full text-left">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-3 hover:bg-indigo-50/50 transition block">
                                        <div class="text-xs font-bold text-gray-900">{{ $notification->data['title'] ?? 'Notification' }}</div>
                                        <div class="text-[11px] text-gray-600 mt-0.5 line-clamp-2">{{ $notification->data['message'] ?? '' }}</div>
                                        <div class="text-[9px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                                    </button>
                                </form>
                            @empty
                                <div class="px-4 py-6 text-center text-sm text-gray-500">
                                    No unread notifications.
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="block text-center py-2 text-xs font-semibold bg-gray-50 text-indigo-600 hover:bg-gray-100 hover:text-indigo-800 border-t border-gray-100 transition">
                            View All Notifications
                        </a>
                    </div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.index')">
                {{ __('Notifications') }}
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="inline-flex items-center justify-center px-2 py-0.5 ml-2 text-xs font-bold leading-none text-white bg-indigo-600 rounded-full">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
