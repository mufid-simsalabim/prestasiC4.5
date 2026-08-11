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
    <body class="font-outfit antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 min-h-screen relative overflow-x-hidden">
        <!-- Premium Ambient Light Effects -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-200/30 rounded-full blur-3xl pointer-events-none dark:bg-indigo-900/10 print:hidden"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-pink-200/20 rounded-full blur-3xl pointer-events-none dark:bg-purple-900/10 print:hidden"></div>
        
        <!-- Sidebar for desktop -->
        @include('layouts.sidebar')

        <!-- Mobile header & nav could go here if needed, keeping simple for now -->
        <div class="md:hidden">
            @include('layouts.navigation')
        </div>

        <div class="md:pl-64 print:pl-0 flex flex-col flex-1">
            <div class="hidden md:flex flex-row justify-between items-center px-8 py-4 bg-white border-b border-gray-150 print:hidden sticky top-0 z-40">
                <!-- Left: Date -->
                <div>
                    @php
                        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $tgl = date('d');
                        $bln = $bulan[(int)date('m')];
                        $thn = date('Y');
                        $day = $hari[date('w')];
                        $dateStr = "$tgl $bln $thn, $day";
                    @endphp
                    <span class="inline-flex items-center px-4 py-2 bg-gray-50 border border-gray-200/80 rounded-xl text-xs font-bold text-gray-600 shadow-sm leading-none">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ $dateStr }}
                    </span>
                </div>
                <!-- Right: Icons & Profile -->
                <div class="flex items-center space-x-6">
                    <!-- Notification Bell -->
                    <button class="relative p-2 text-gray-400 hover:text-emerald-600 transition duration-150 focus:outline-none bg-gray-50 rounded-full border border-gray-200/60">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full bg-emerald-600 ring-2 ring-white"></span>
                    </button>

                    <!-- Profile Dropdown Trigger / Info -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-3 bg-gray-50 hover:bg-gray-100/80 transition px-3 py-1.5 rounded-xl border border-gray-250/60 focus:outline-none">
                            @if(Auth::user()->photo)
                                <img class="h-8 w-8 rounded-full object-cover border-2 border-emerald-500" src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Avatar">
                            @else
                                <div class="h-8 w-8 rounded-full bg-[#107A4B] flex items-center justify-center text-white text-xs font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="text-left">
                                <p class="text-xs font-bold text-gray-800 leading-none">{{ Auth::user()->name }}</p>
                                <span class="text-[9px] px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-extrabold uppercase mt-1 inline-block leading-none">{{ Auth::user()->role }}</span>
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 rounded-xl bg-white shadow-lg border border-gray-250/80 py-1 z-50 transition duration-150">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100">Profil Saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-gray-100">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Heading (Removed globally) -->

            <!-- Page Content -->
            <main class="flex-1 p-6 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
