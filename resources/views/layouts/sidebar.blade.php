<div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 print:hidden">
    <div class="flex-1 flex flex-col min-h-0 border-r border-gray-200 bg-white dark:bg-gray-800">
        <div class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto">
            <div class="flex flex-col items-center flex-shrink-0 px-4 mt-2 text-center">
                <a href="{{ route('dashboard') }}" class="block">
                    <img src="{{ asset('images/logo.png') }}" class="h-20 w-auto mx-auto mb-2" alt="Logo MIS Assolahiyyah">
                    <span class="text-xs font-extrabold text-indigo-650 dark:text-indigo-400 block leading-tight">
                        Penentuan Prestasi Siswa<br>MIS ASSOLAHIYYAH
                    </span>
                </a>
            </div>
            
            <nav class="mt-8 flex-1 px-2 space-y-2 bg-white dark:bg-gray-800">
                @if(auth()->user()->role === 'Admin')
                    <x-sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </x-sidebar-link>
                    
                    <x-sidebar-link :href="route('admin.guru.index')" :active="request()->routeIs('admin.guru.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Kelola Akun Guru
                    </x-sidebar-link>
                    
                    <x-sidebar-link :href="route('admin.kelas.index')" :active="request()->routeIs('admin.kelas.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Kelola Data Kelas
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('admin.mapel.index')" :active="request()->routeIs('admin.mapel.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Kelola Mata Pelajaran
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('admin.kriteria.index')" :active="request()->routeIs('admin.kriteria.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Parameter Kriteria
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('admin.datalatih.index')" :active="request()->routeIs('admin.datalatih.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                        </svg>
                        Data Latih
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('admin.rulec45.index')" :active="request()->routeIs('admin.rulec45.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Rule C4.5
                    </x-sidebar-link>
                @elseif(auth()->user()->role === 'Guru Kelas')
                    <x-sidebar-link :href="route('guru.dashboard')" :active="request()->routeIs('guru.dashboard')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('guru.siswa.index')" :active="request()->routeIs('guru.siswa.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Data Siswa
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('guru.evaluasi.index')" :active="request()->routeIs('guru.evaluasi.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Evaluasi Prestasi
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('guru.laporan.index')" :active="request()->routeIs('guru.laporan.*')">
                        <svg class="mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Laporan E-Raport
                    </x-sidebar-link>
                @endif
            </nav>
        </div>
        <div class="flex-shrink-0 flex flex-col border-t border-gray-200 dark:border-gray-700 p-4 bg-gray-50/60 dark:bg-gray-900/60 backdrop-blur-md">
            <div class="mb-2 text-xs font-bold text-gray-500 dark:text-gray-400 leading-none truncate max-w-[220px]">
                Selamat datang, {{ Auth::user()->name }}
            </div>
            <a href="{{ route('profile.edit') }}" class="flex-shrink-0 w-full group block mt-1">
                <div class="flex items-center">
                    <div>
                        @if(Auth::user()->photo)
                            <img class="inline-block h-9 w-9 rounded-full object-cover border border-indigo-400" src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto Profil">
                        @else
                            <div class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-indigo-600">
                                <span class="text-sm font-medium leading-none text-white">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white truncate max-w-[140px]">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-305">
                            {{ Auth::user()->role }}
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
