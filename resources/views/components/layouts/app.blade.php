<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'Jasa pembuatan website profesional')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white font-sans antialiased">

<!-- ── NAVBAR ────────────────────────────────── -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-16">
        <a href="{{ route('home') }}" class="text-xl font-bold text-gray-900">
            {{ config('app.name') }}
        </a>
        <div class="hidden md:flex items-center gap-6">
            <a href="{{ route('home') }}"
               class="text-sm text-gray-600 hover:text-blue-600 transition">Home</a>
            <a href="{{ route('contact.index') }}"
               class="text-sm text-gray-600 hover:text-blue-600 transition">About</a>
            <a href="{{ route('services.index') }}"
               class="text-sm text-gray-600 hover:text-blue-600 transition">Services</a>
            <a href="{{ route('posts.index') }}"
               class="text-sm text-gray-600 hover:text-blue-600 transition">Blog</a>
            <a href="{{ route('contact.index') }}"
               class="bg-blue-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-700 transition">
               Contact Us
            </a>
        </div>
    </div>
</nav>

<!-- ── FLASH MESSAGE ─────────────────────────── -->
@if (session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4">
        {{ session('success') }}
    </div>
@endif

<!-- ── CONTENT ───────────────────────────────── -->
<main>
    @yield('content')
</main>

<!-- ── FOOTER ────────────────────────────────── -->
<footer class="bg-gray-900 text-white mt-20">
    <div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <h3 class="text-lg font-bold mb-3">{{ config('app.name') }}</h3>
            <p class="text-gray-400 text-sm">Solusi digital terbaik untuk bisnis Anda.</p>
        </div>
        <div>
            <h4 class="font-semibold mb-3">Menu</h4>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="{{ route('contact.index') }}" class="hover:text-white">About</a></li>
                <li><a href="{{ route('services.index') }}" class="hover:text-white">Services</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-white">Blog</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-3">Contact</h4>
            <p class="text-sm text-gray-400">hello@company.com</p>
        </div>
    </div>
    <div class="border-t border-gray-800 text-center text-xs text-gray-500 py-4">
        © {{ date('Y') }} {{ config('app.name') }}
    </div>
</footer>

@stack('scripts')
</body></html>