<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    {{-- Prevent flash of light mode --}}
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-950 transition-colors duration-300">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        @include('layouts.navigation')

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-h-screen">

            @isset($header)
                <header
                    class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 px-8 py-5 transition-colors duration-300">
                    {{ $header }}
                </header>
            @endisset

            <main class="flex-1 p-8">
                {{ $slot }}
            </main>

        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>

</html>