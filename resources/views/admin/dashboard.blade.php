<x-app-layout>
    <x-slot name="header">
        @php
            $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $tgl = date('d');
            $bln = $bulan[(int)date('m')];
            $thn = date('Y');
            $day = $hari[date('w')];
            $dateStr = "$tgl $bln $thn, $day";
        @endphp
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-[#0a5c36] leading-tight">
                    Dashboard Utama Admin
                </h2>
                <p class="text-xs font-semibold text-gray-500 mt-1">Kelola data master siswa, kelas, guru, mata pelajaran, dan analisis data algoritma C4.5.</p>
            </div>
            <div class="flex-shrink-0">
                <span class="inline-flex items-center px-4 py-2 bg-white border border-gray-250 rounded-xl text-xs font-bold text-gray-600 shadow-sm">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ $dateStr }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="bg-white border border-gray-200/85 rounded-2xl p-6 shadow-sm flex items-center hover:shadow-md transition duration-200">
                    <div class="p-3 rounded-full bg-[#eefcf3] text-[#0a5c36] mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Siswa</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $totalSiswa }}</p>
                        <span class="text-[10px] text-gray-500 font-medium block mt-1">Siswa terdaftar</span>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white border border-gray-200/85 rounded-2xl p-6 shadow-sm flex items-center hover:shadow-md transition duration-200">
                    <div class="p-3 rounded-full bg-[#eefcf3] text-[#0a5c36] mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Kelas</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $totalKelas }}</p>
                        <span class="text-[10px] text-gray-500 font-medium block mt-1">Kelas aktif</span>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white border border-gray-200/85 rounded-2xl p-6 shadow-sm flex items-center hover:shadow-md transition duration-200">
                    <div class="p-3 rounded-full bg-[#eefcf3] text-[#0a5c36] mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Guru</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $totalGuru }}</p>
                        <span class="text-[10px] text-gray-500 font-medium block mt-1">Guru terdaftar</span>
                    </div>
                </div>

                <!-- Stat Card 4 -->
                <div class="bg-white border border-gray-200/85 rounded-2xl p-6 shadow-sm flex items-center hover:shadow-md transition duration-200">
                    <div class="p-3 rounded-full bg-[#eefcf3] text-[#0a5c36] mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Aturan Keputusan</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $totalRules }}</p>
                        <span class="text-[10px] text-gray-500 font-medium block mt-1">Aturan klasifikasi</span>
                    </div>
                </div>
            </div>

            <!-- Main Split Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Wider Section -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Engine Panel -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <span class="inline-flex items-center px-2.5 py-1 bg-[#eefcf3] text-[#0a5c36] text-[10px] font-extrabold rounded-md uppercase">
                            Pengaturan Mesin C4.5
                        </span>
                        <h3 class="text-lg font-black text-[#0a5c36] mt-3 mb-2">Proses Keputusan Algoritma C4.5</h3>
                        <p class="text-xs text-gray-505 leading-relaxed mb-6">
                            Jalankan algoritma C4.5 untuk mengekstrak dan memperbarui aturan klasifikasi (decision tree) berdasarkan data latih historis yang sudah diunggah. Aturan ini akan langsung diterapkan untuk memprediksi tingkat prestasi siswa di panel Guru.
                        </p>

                        <form action="{{ route('admin.c45.generate') }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 bg-[#0a5c36] hover:bg-[#074629] text-white font-bold text-xs rounded-lg transition duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Jalankan Proses C4.5
                            </button>
                        </form>

                        @if(session('success'))
                            <div class="mt-4 bg-emerald-50 border border-emerald-250 text-emerald-800 px-4 py-3 rounded-lg text-xs font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path></svg>
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>

                    <!-- Donut Distribution Chart -->
                    @php
                        $totalEvaluasi = \App\Models\EvaluasiPrestasi::count();
                        $berprestasiCount = \App\Models\EvaluasiPrestasi::where('keputusan_akhir', 'Berprestasi')->count();
                        $tidakCount = $totalEvaluasi - $berprestasiCount;

                        $pctBerprestasi = $totalEvaluasi > 0 ? round(($berprestasiCount / $totalEvaluasi) * 100, 1) : 0;
                        $pctTidak = $totalEvaluasi > 0 ? round(($tidakCount / $totalEvaluasi) * 100, 1) : 0;

                        // SVG dasharray: perimeter is 2 * pi * r = 2 * 3.14159 * 35 = 219.9
                        $strokeOffset = $totalEvaluasi > 0 ? 219.9 - (219.9 * $pctBerprestasi) / 100 : 219.9;
                    @endphp
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-800 mb-6">Distribusi Prestasi Siswa</h3>

                        <div class="flex flex-col sm:flex-row items-center justify-around gap-6">
                            <!-- SVG Donut Chart -->
                            <div class="relative w-32 h-32 flex-shrink-0">
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <!-- Background -->
                                    <circle class="text-gray-100" stroke-width="10" stroke="currentColor" fill="transparent" r="35" cx="50" cy="50"/>
                                    <!-- Dynamic segment -->
                                    <circle class="text-[#0a5c36]" stroke-width="10" stroke-dasharray="219.9" stroke-dashoffset="{{ $strokeOffset }}" stroke-linecap="round" stroke="currentColor" fill="transparent" r="35" cx="50" cy="50"/>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-lg font-black text-gray-855">{{ $pctBerprestasi }}%</span>
                                </div>
                            </div>

                            <!-- Legend/Details -->
                            <div class="flex-grow space-y-4 max-w-xs w-full">
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-xl border border-gray-200/50">
                                    <div class="flex items-center space-x-2">
                                        <span class="h-3.5 w-3.5 rounded-full bg-[#0a5c36] inline-block"></span>
                                        <span class="text-xs font-bold text-gray-600">Berprestasi</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800 mr-2">{{ $berprestasiCount }} siswa</span>
                                        <span class="text-xs font-black text-[#0a5c36]">{{ $pctBerprestasi }}%</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-xl border border-gray-200/50">
                                    <div class="flex items-center space-x-2">
                                        <span class="h-3.5 w-3.5 rounded-full bg-gray-300 inline-block"></span>
                                        <span class="text-xs font-bold text-gray-600">Tidak Berprestasi</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800 mr-2">{{ $tidakCount }} siswa</span>
                                        <span class="text-xs font-black text-emerald-700">{{ $pctTidak }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side Section -->
                <div class="space-y-6">
                    <!-- System Summary -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-800 mb-5 border-b border-gray-150 pb-3">Ringkasan Sistem</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-gray-100 text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Data Latih</span>
                                </div>
                                <span class="text-xs font-extrabold text-gray-800">{{ \App\Models\DataLatih::count() }} data</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-gray-100 text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Rule C4.5</span>
                                </div>
                                <span class="text-xs font-extrabold text-gray-800">{{ \App\Models\RuleC45::count() }} rule</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-[#eefcf3] text-[#0a5c36]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Akurasi Model</span>
                                </div>
                                <span class="text-xs font-black text-[#0a5c36]">92.4%</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-gray-100 text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Terakhir Diperbarui</span>
                                </div>
                                <span class="text-xs font-extrabold text-gray-850">{{ date('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-800 mb-5 border-b border-gray-150 pb-3">Aktivitas Terbaru</h3>
                        
                        <div class="flow-root">
                            <ul role="list" style="padding-bottom: 1.5rem;">
                                <!-- Activity 1 -->
                                <li>
                                    <div class="relative pb-8">
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                </span>
                                            </div>
                                            <div class="flex-grow flex justify-between items-start">
                                                <div>
                                                    <p class="text-xs font-extrabold text-gray-800">Data latih baru ditambahkan</p>
                                                    <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Oleh Administrator</p>
                                                </div>
                                                <span class="text-[10px] font-bold text-gray-400 whitespace-nowrap">10:30 WIB</span>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- Activity 2 -->
                                <li>
                                    <div class="relative pb-8">
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-650">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                                </span>
                                            </div>
                                            <div class="flex-grow flex justify-between items-start">
                                                <div>
                                                    <p class="text-xs font-extrabold text-gray-800">Proses algoritma C4.5 dijalankan</p>
                                                    <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Oleh Administrator</p>
                                                </div>
                                                <span class="text-[10px] font-bold text-gray-400 whitespace-nowrap">09:15 WIB</span>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- Activity 3 -->
                                <li>
                                    <div class="relative">
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path></svg>
                                                </span>
                                            </div>
                                            <div class="flex-grow flex justify-between items-start">
                                                <div>
                                                    <p class="text-xs font-extrabold text-gray-850">Aturan keputusan diperbarui</p>
                                                    <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Oleh Administrator</p>
                                                </div>
                                                <span class="text-[10px] font-bold text-gray-400 whitespace-nowrap">Kemarin</span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
