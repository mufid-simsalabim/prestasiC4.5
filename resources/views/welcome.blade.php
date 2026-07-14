<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>MIS ASSOLAHIYYAH - Penentuan Prestasi Siswa</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,750,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS & JS (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 min-h-screen flex flex-col">
        
        <!-- Header / Navigation -->
        <header class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200 dark:border-gray-800 transition duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}" class="h-12 w-auto" alt="Logo MIS Assolahiyyah">
                    <div>
                        <h1 class="text-md font-extrabold text-indigo-650 dark:text-indigo-400 tracking-tight leading-none uppercase">MIS ASSOLAHIYYAH</h1>
                        <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block mt-0.5">Penentuan Prestasi Siswa</span>
                    </div>
                </div>
                <div>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Login Sistem
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            <!-- Hero Section -->
            <section class="relative overflow-hidden py-16 bg-gradient-to-br from-indigo-50 via-white to-gray-50 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 dark:bg-indigo-900/60 dark:text-indigo-300 mb-6">
                        Sistem Kecerdasan Buatan Algoritma C4.5
                    </span>
                    <h2 class="text-4xl sm:text-5xl font-black text-gray-900 dark:text-white tracking-tight leading-tight max-w-4xl mx-auto font-outfit">
                        Selamat Datang di Portal Prestasi Siswa <span class="text-indigo-600 dark:text-indigo-400">MIS Assolahiyyah</span>
                    </h2>
                    <p class="mt-6 text-md text-gray-600 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                        Sistem analisis prestasi terintegrasi untuk mengklasifikasikan siswa berprestasi berdasarkan evaluasi parameter akademik dan non-akademik menggunakan Engine Klasifikasi Data C4.5.
                    </p>
                </div>
            </section>

            <!-- Rankings Section -->
            <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="border-b border-gray-200 dark:border-gray-800 pb-5 mb-8 text-center sm:text-left">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white font-outfit">Daftar Rangking Tiap Kelas</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Berikut adalah data peringkat siswa berprestasi berdasarkan hasil evaluasi akademik terakhir di masing-masing kelas binaan.</p>
                </div>

                @if(count($classRankings) > 0)
                    <!-- Tabs Navigation -->
                    <div class="flex flex-wrap gap-2 mb-8 justify-center sm:justify-start">
                        @php $i = 0; @endphp
                        @foreach($classRankings as $className => $students)
                            <button onclick="switchTab('tab-{{ $i }}')" id="btn-tab-{{ $i }}" class="tab-btn px-5 py-2.5 font-bold text-sm rounded-lg shadow-sm border transition duration-300 focus:outline-none 
                                {{ $i === 0 
                                    ? 'bg-indigo-600 text-white border-indigo-600 dark:bg-indigo-600 dark:text-white' 
                                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700' 
                                }}">
                                Kelas {{ $className }}
                            </button>
                            @php $i++; @endphp
                        @endforeach
                    </div>

                    <!-- Tabs Content -->
                    <div class="space-y-6">
                        @php $i = 0; @endphp
                        @foreach($classRankings as $className => $students)
                            <div id="tab-{{ $i }}" class="tab-content {{ $i === 0 ? '' : 'hidden' }} bg-white dark:bg-gray-900 rounded-xl shadow-md border border-gray-200 dark:border-gray-800 overflow-hidden transition duration-300">
                                <div class="p-6 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-850">
                                    <h4 class="font-bold text-lg text-gray-850 dark:text-white">Peringkat Kelas {{ $className }}</h4>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                                        <thead class="bg-gray-100 dark:bg-gray-800/50">
                                            <tr>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider w-24">Rank</th>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider w-36">NIS</th>
                                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Lengkap</th>
                                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider w-40">Nilai Rata-rata</th>
                                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider w-44">Status Prestasi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                            @foreach($students as $s)
                                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-850/40 transition duration-150">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-gray-900 dark:text-white">
                                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold 
                                                            {{ $s->ranking == 1 ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                                            {{ $s->ranking == 2 ? 'bg-slate-100 text-slate-800 border border-slate-200' : '' }}
                                                            {{ $s->ranking == 3 ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}
                                                            {{ $s->ranking > 3 ? 'bg-gray-100 text-gray-800' : '' }}
                                                        ">
                                                            Peringkat {{ $s->ranking }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-gray-300">{{ $s->siswa->nis }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">{{ $s->siswa->nama_lengkap }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-center text-indigo-600 dark:text-indigo-400">{{ number_format($s->avg_score, 1) }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $s->decision == 'Berprestasi' ? 'bg-green-100 text-green-800 dark:bg-green-950 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300' }}">
                                                            {{ $s->decision }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                @else
                    <div class="bg-white dark:bg-gray-900 rounded-xl p-12 text-center border border-gray-200 dark:border-gray-800 shadow-md">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <h4 class="text-lg font-bold text-gray-850 dark:text-white">Data Rangking Belum Tersedia</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Belum ada siswa yang dievaluasi di kelas mana pun saat ini.</p>
                    </div>
                @endif
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-850 py-6 mt-16 transition duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-gray-500 dark:text-gray-400">
                <p>&copy; {{ date('Y') }} MIS ASSOLAHIYYAH Rengasdengklok. All rights reserved.</p>
            </div>
        </footer>

        <!-- Tabs Javascript logic -->
        <script>
            function switchTab(tabId) {
                // Hide all contents
                document.querySelectorAll('.tab-content').forEach(function(content) {
                    content.classList.add('hidden');
                });
                
                // Show selected tab content
                document.getElementById(tabId).classList.remove('hidden');

                // Update active tab button classes
                document.querySelectorAll('.tab-btn').forEach(function(btn) {
                    btn.className = "tab-btn px-5 py-2.5 font-bold text-sm rounded-lg shadow-sm border transition duration-300 focus:outline-none bg-white text-gray-700 border-gray-300 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700";
                });

                // Set selected button as active
                var activeBtn = document.querySelector('[onclick="switchTab(\'' + tabId + '\')"]');
                if (activeBtn) {
                    activeBtn.className = "tab-btn px-5 py-2.5 font-bold text-sm rounded-lg shadow-sm border transition duration-300 focus:outline-none bg-indigo-600 text-white border-indigo-600 dark:bg-indigo-600 dark:text-white";
                }
            }
        </script>
    </body>
</html>
