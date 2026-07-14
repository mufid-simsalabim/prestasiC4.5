<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Dashboard Utama Admin') }}
                </h2>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mt-1">Kelola data master siswa, kelas, guru, mata pelajaran, dan analisis data algoritma C4.5.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md border-t-4 border-indigo-500 border-x border-b border-gray-150 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 transform hover:-translate-y-1 flex items-center">
                    <div class="p-3.5 rounded-xl bg-indigo-100/60 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400 mr-4 shadow-sm shadow-indigo-100/50">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Total Siswa</p>
                        <p class="text-3.5xl font-black text-indigo-900 dark:text-white mt-1 leading-none">{{ $totalSiswa }}</p>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md border-t-4 border-emerald-500 border-x border-b border-gray-150 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 transform hover:-translate-y-1 flex items-center">
                    <div class="p-3.5 rounded-xl bg-emerald-100/60 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400 mr-4 shadow-sm shadow-emerald-100/50">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Total Kelas</p>
                        <p class="text-3.5xl font-black text-emerald-700 dark:text-white mt-1 leading-none">{{ $totalKelas }}</p>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md border-t-4 border-cyan-500 border-x border-b border-gray-150 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 transform hover:-translate-y-1 flex items-center">
                    <div class="p-3.5 rounded-xl bg-cyan-100/60 text-cyan-600 dark:bg-cyan-950/40 dark:text-cyan-400 mr-4 shadow-sm shadow-cyan-100/50">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Total Guru</p>
                        <p class="text-3.5xl font-black text-cyan-700 dark:text-white mt-1 leading-none">{{ $totalGuru }}</p>
                    </div>
                </div>

                <!-- Stat Card 4 -->
                <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md border-t-4 border-fuchsia-500 border-x border-b border-gray-150 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 transform hover:-translate-y-1 flex items-center">
                    <div class="p-3.5 rounded-xl bg-fuchsia-100/60 text-fuchsia-600 dark:bg-fuchsia-950/40 dark:text-fuchsia-400 mr-4 shadow-sm shadow-fuchsia-100/50">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Rules C4.5</p>
                        <p class="text-3.5xl font-black text-fuchsia-700 dark:text-white mt-1 leading-none">{{ $totalRules }}</p>
                    </div>
                </div>
            </div>

            <!-- C4.5 Action Area -->
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="max-w-3xl">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-750 text-xs font-bold rounded-md border border-indigo-100 uppercase dark:bg-indigo-950 dark:text-indigo-300">Pengaturan Mesin C4.5</span>
                        <h3 class="text-xl font-extrabold text-gray-900 dark:text-white mt-3 mb-2">Proses Keputusan Algoritma C4.5</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            Jalankan algoritma C4.5 untuk mengekstrak dan memperbarui aturan klasifikasi (decision tree) berdasarkan Data Latih historis yang sudah diunggah. Aturan ini akan langsung diterapkan untuk memprediksi tingkat prestasi siswa di panel Guru.
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <form action="{{ route('admin.c45.generate') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-indigo-650 hover:bg-indigo-700 text-white font-extrabold text-sm rounded-xl shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Generate Rules C4.5
                            </button>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mt-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm flex items-center" role="alert">
                        <svg class="w-5 h-5 mr-2.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mt-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3.5 rounded-xl text-sm flex items-center" role="alert">
                        <svg class="w-5 h-5 mr-2.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
