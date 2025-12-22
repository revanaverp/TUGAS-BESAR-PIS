<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-b from-indigo-50 via-white to-gray-50 text-gray-800">
        <div class="min-h-screen flex flex-col">
            <!-- Top navigation (kept in separate partial for reusability) -->
            <div class="bg-white/60 backdrop-blur sticky top-0 z-40 border-b">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    @include('layouts.navigation')
                </div>
            </div>

            <!-- Optional page header -->
            @isset($header)
                <header class="mt-8">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="bg-white shadow-md rounded-xl px-6 py-6 md:py-8 border">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Main content -->
            <main class="flex-1 w-full">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="space-y-6">
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="mt-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-600">
                        <div>
                            &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                        </div>
                        <div class="flex items-center gap-4">
                            <a href="/about" class="hover:text-gray-900">About</a>
                            <a href="/privacy" class="hover:text-gray-900">Privacy</a>
                            <a href="/contact" class="hover:text-gray-900">Contact</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
