<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Penentuan Prestasi Siswa') }}</title>

        <!-- Favicon -->
        <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,750,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-emerald-50 via-white to-gray-100 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="text-center">
                <a href="/">
                    <img src="{{ asset('images/logo.png') }}" style="height: 88px;" class="w-auto mx-auto drop-shadow-md hover:scale-105 transition-transform duration-300" alt="Logo MIS Assolahiyyah">
                </a>
                <h1 class="text-xl font-extrabold text-[#0a5c36] dark:text-[#107A4B] mt-4 tracking-tight leading-none uppercase font-outfit">MIS ASSOLAHIYYAH</h1>
                <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block mt-1">Penentuan Prestasi Siswa</span>
            </div>

            <div class="w-full sm:max-w-md bg-white dark:bg-gray-900 shadow-md overflow-hidden" style="margin-top: 2rem; padding: 2rem; border: 1px solid rgba(229, 231, 235, 0.5); border-radius: 1rem;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
