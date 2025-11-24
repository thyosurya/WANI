<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Winalya\'s') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="flex flex-col max-w-md mx-auto bg-white shadow-xl min-h-screen relative">
        <!-- Header -->
        @if (isset($header))
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-4 py-4">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- Cart FAB (Floating Action Button) -->
        <div id="cartFab" class="fixed bottom-20 right-4 z-50 hidden" style="display: none;">
            <a href="{{ route('customer.cart') }}" class="bg-pink-600 text-white p-3 rounded-full shadow-lg hover:bg-pink-700 transition-all flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0h15M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"></path>
                </svg>
                <div class="flex flex-col text-xs">
                    <span id="cartCount">0</span>
                    <span id="cartTotal">Rp 0</span>
                </div>
            </a>
        </div>

        <!-- Bottom Navigation or Footer if needed -->
        <footer class="bg-white border-t border-gray-100 p-4 text-center">
            @if (isset($footer))
                {{ $footer }}
            @else
                <p class="text-xs text-gray-400">&copy; {{ date('Y') }} Winalya's. All rights reserved.</p>
            @endif
        </footer>
    </div>
</body>
</html>
