<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,750,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-outfit antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 min-h-screen relative overflow-x-hidden">
        <!-- Premium Ambient Light Effects -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-200/30 rounded-full blur-3xl pointer-events-none dark:bg-indigo-900/10"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-pink-200/20 rounded-full blur-3xl pointer-events-none dark:bg-purple-900/10"></div>
        
        <!-- Sidebar for desktop -->
        @include('layouts.sidebar')

        <!-- Mobile header & nav could go here if needed, keeping simple for now -->
        <div class="md:hidden">
            @include('layouts.navigation')
        </div>

        <div class="md:pl-64 print:pl-0 flex flex-col flex-1">
            <div class="hidden md:flex flex-row justify-end items-center px-8 py-4 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 print:hidden sticky top-0 z-40">
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-3 border-r border-gray-200 dark:border-gray-700 pr-6">
                        @if(Auth::user()->photo)
                            <img class="h-8 w-8 rounded-full object-cover border border-indigo-400" src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Avatar">
                        @else
                            <div class="h-8 w-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                        <span class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold border border-indigo-100 uppercase dark:bg-indigo-950 dark:text-indigo-300">{{ Auth::user()->role }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center text-sm font-bold text-red-500 hover:text-red-700 transition duration-155 focus:outline-none">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 border-b border-gray-150 dark:border-gray-700 shadow-sm">
                    <div class="max-w-7xl mx-auto py-5 px-6 sm:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1 p-6 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
