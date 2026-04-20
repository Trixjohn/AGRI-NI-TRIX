<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGRICULTURE TRENDS NI TRIXJOHN</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        body { font-family: 'Figtree', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Hero Section --}}
    <div class="relative h-72 md:h-96 overflow-hidden">
        <img src="{{ asset('images/hero.png') }}"
             alt="Agriculture Hero"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-green-900/60 to-green-800/80 flex flex-col items-center justify-center text-white text-center px-4">
            <img src="{{ asset('images/logo.png') }}" alt="System Logo" class="h-16 w-16 rounded-xl shadow-lg mb-4 object-contain bg-white p-1">
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight drop-shadow-lg">AGRICULTURE TRENDS NI TRIXJOHN</h1>
            <p class="mt-2 text-lg md:text-xl text-green-100 drop-shadow">Track crop prices, market trends &amp; farming insights in real time</p>
        </div>
    </div>

    {{-- Action Cards --}}
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="/login"
               class="flex flex-col items-center p-8 bg-green-600 hover:bg-green-700 text-white rounded-2xl shadow-lg transition-all duration-200 hover:scale-105">
                <svg class="h-10 w-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                <span class="text-lg font-semibold">Login</span>
                <span class="text-sm text-green-100 mt-1">Access your account</span>
            </a>

            <a href="/register"
               class="flex flex-col items-center p-8 bg-white hover:bg-green-50 text-green-700 rounded-2xl shadow-lg border border-green-200 transition-all duration-200 hover:scale-105">
                <svg class="h-10 w-10 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                <span class="text-lg font-semibold">Register</span>
                <span class="text-sm text-gray-500 mt-1">Create a new account</span>
            </a>

            <a href="/viewer"
               class="flex flex-col items-center p-8 bg-white hover:bg-gray-50 text-gray-700 rounded-2xl shadow-lg border border-gray-200 transition-all duration-200 hover:scale-105">
                <svg class="h-10 w-10 mb-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span class="text-lg font-semibold">View Data</span>
                <span class="text-sm text-gray-500 mt-1">Browse without logging in</span>
            </a>
        </div>

        {{-- Gallery Section --}}
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">GREATEST CREATOR AND A HELP BY AI</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Pic 1 -->
                <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg aspect-w-4 aspect-h-3">
                    <img src="{{ asset('images/avatars/Pic.jpeg') }}" alt="Pic 1" class="w-full h-full object-cover">
                </div>
                <!-- Pic 2 -->
                <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg aspect-w-4 aspect-h-3">
                    <img src="{{ asset('images/avatars/Pic2.jpeg') }}" alt="Pic 2" class="w-full h-full object-cover">
                </div>
                <!-- Pic 3 -->
                <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg aspect-w-4 aspect-h-3">
                    <img src="{{ asset('images/avatars/Pic3.jpeg') }}" alt="Pic 3" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <p class="text-center text-gray-400 text-sm mt-10">
            &copy; {{ date('Y') }} E-Agriculture System &mdash; IT224 Systems Integration and Architecture
        </p>
    </div>

</body>
</html>