<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Portal - RDE System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navbar -->
        <nav x-data="{ open: false }" class="bg-indigo-900 text-white border-b border-indigo-800 shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('portal.jobs') }}" class="flex items-center space-x-2">
                                <span class="font-extrabold text-xl tracking-wider text-white">RDE <span class="text-indigo-400">PORTAL</span></span>
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex h-full">
                            <a href="{{ route('portal.jobs') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('portal.jobs*') ? 'border-indigo-400 text-white' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
                                Active Jobs
                            </a>
                            <a href="{{ route('portal.invoices') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('portal.invoices*') ? 'border-indigo-400 text-white' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
                                Invoices & Payments
                            </a>
                        </div>
                    </div>

                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <div class="text-xs text-indigo-300 uppercase tracking-widest font-semibold">Logged in as</div>
                                <div class="text-sm font-medium text-white">{{ $portalCustomer->name1 }}</div>
                            </div>
                            <span class="text-indigo-400">|</span>
                            <form method="POST" action="{{ route('portal.logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-200 hover:text-white hover:bg-indigo-800 focus:outline-none transition ease-in-out duration-150">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Hamburger -->
                    <div class="-me-2 flex items-center sm:hidden">
                        <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-800 focus:outline-none transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-indigo-950 border-t border-indigo-800">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ route('portal.jobs') }}" class="block ps-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out {{ request()->routeIs('portal.jobs*') ? 'border-indigo-400 text-white bg-indigo-900' : 'border-transparent text-indigo-200 hover:text-white hover:bg-indigo-900' }}">
                        Active Jobs
                    </a>
                    <a href="{{ route('portal.invoices') }}" class="block ps-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out {{ request()->routeIs('portal.invoices*') ? 'border-indigo-400 text-white bg-indigo-900' : 'border-transparent text-indigo-200 hover:text-white hover:bg-indigo-900' }}">
                        Invoices & Payments
                    </a>
                </div>

                <!-- Responsive Customer Options -->
                <div class="pt-4 pb-1 border-t border-indigo-800">
                    <div class="px-4">
                        <div class="font-medium text-base text-white">{{ $portalCustomer->name1 }}</div>
                        <div class="font-medium text-sm text-indigo-300">Customer Code: {{ $portalCustomer->customer_code }}</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <form method="POST" action="{{ route('portal.logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left ps-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-indigo-200 hover:text-white hover:bg-indigo-900 transition duration-150 ease-in-out">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content Slot -->
        <main class="flex-grow p-4 lg:p-8 max-w-7xl mx-auto w-full">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} RDE Coachbuilder Customer Portal. All rights reserved.
        </footer>
    </div>
</body>
</html>
