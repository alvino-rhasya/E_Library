<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<div class="flex min-h-screen">

    {{-- Kolom 1: Panel Kiri --}}
    <div class="hidden md:flex w-64 bg-blue-900 flex-col justify-between p-10 fixed top-0 left-0 h-full z-10">
        <p class="text-3xl text-blue-200">E-Library <em class="not-italic text-white block">App</em></p>
        <div>
            <div class="w-8 h-0.5 bg-blue-500 mb-3"></div>
            <p class="text-xs text-blue-400 uppercase tracking-widest leading-relaxed">Sign in to<br>continue</p>
        </div>
    </div>

    {{-- Kolom 2: Full Image Tengah --}}
    <div class="hidden lg:block flex-1 md:ml-64 bg-cover bg-center"
        style="background-image: url('https://unair.ac.id/wp-content/uploads/2022/07/perpustakaan.jpg')">
    </div>

    {{-- Kolom 3: Form Login --}}
    <div class="flex-1 lg:flex-none lg:w-96 flex items-center justify-center bg-white min-h-screen px-10 border-l border-gray-100">
        <div class="w-full">
            {{ $slot }}
        </div>
    </div>

</div>
</body>
</html>