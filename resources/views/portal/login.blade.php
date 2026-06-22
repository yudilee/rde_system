<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Login - RDE Portal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center bg-gradient-to-tr from-indigo-950 via-slate-900 to-indigo-900 text-gray-100">
    <div class="w-full max-w-md p-6">
        <!-- Logo / Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold tracking-wider text-white">
                RDE <span class="text-indigo-400">PORTAL</span>
            </h1>
            <p class="mt-2 text-sm text-indigo-200">Coachbuild Client tracking & invoices portal</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-bold text-white mb-6 text-center">Access Your Account</h2>

            <!-- Errors -->
            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg bg-red-500/20 border border-red-500/30 text-red-200 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('portal.login.post') }}">
                @csrf

                <!-- Customer Code -->
                <div class="mb-5">
                    <label for="customer_code" class="block text-sm font-semibold text-indigo-200 mb-2">Customer Code</label>
                    <input type="text" id="customer_code" name="customer_code" value="{{ old('customer_code') }}" required autofocus
                        class="w-full px-4 py-3 rounded-lg bg-slate-950/50 border border-indigo-500/30 text-white placeholder-indigo-300/40 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="e.g. C00001">
                </div>

                <!-- PIN -->
                <div class="mb-6">
                    <label for="portal_pin" class="block text-sm font-semibold text-indigo-200 mb-2">Portal PIN</label>
                    <input type="password" id="portal_pin" name="portal_pin" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-950/50 border border-indigo-500/30 text-white placeholder-indigo-300/40 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="••••">
                    <p class="mt-1 text-xs text-indigo-300/60">If you do not know your PIN, please contact your sales representative.</p>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold rounded-lg shadow-lg hover:shadow-indigo-500/20 focus:outline-none transition">
                        Sign In
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-xs text-indigo-300/60 hover:text-indigo-200 hover:underline">
                Are you an employee? Access internal ERP login &rarr;
            </a>
        </div>
    </div>
</body>
</html>
