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
                    Dashboard Wali Kelas
                </h2>
                <p class="text-xs font-semibold text-gray-500 mt-1">Evaluasi hasil prestasi belajar siswa Anda menggunakan C4.5 dan cetak lembaran e-raport.</p>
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
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="bg-white border border-gray-200/85 rounded-2xl p-6 shadow-sm flex items-center hover:shadow-md transition duration-200">
                    <div class="p-3 rounded-full bg-[#eefcf3] text-[#0a5c36] mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Siswa Binaan</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $totalSiswa }}</p>
                        <span class="text-[10px] text-gray-500 font-medium block mt-1">Siswa di kelas Anda</span>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white border border-gray-200/85 rounded-2xl p-6 shadow-sm flex items-center hover:shadow-md transition duration-200">
                    <div class="p-3 rounded-full bg-[#eefcf3] text-[#0a5c36] mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Siswa Berprestasi</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $berprestasi }}</p>
                        <span class="text-[10px] text-emerald-700 font-bold block mt-1">Lulus kualifikasi prestasi</span>
                    </div>
                </div>
            </div>

            <!-- Main Split Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Wider Section -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Action Panel -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <span class="inline-flex items-center px-2.5 py-1 bg-[#eefcf3] text-[#0a5c36] text-[10px] font-extrabold rounded-md uppercase">
                            Aksi Wali Kelas
                        </span>
                        <h3 class="text-lg font-black text-[#0a5c36] mt-3 mb-2">Evaluasi Hasil Prestasi Siswa</h3>
                        <p class="text-xs text-gray-505 leading-relaxed mb-6">
                            Pilih daftar siswa binaan Anda, kemudian masukkan nilai rata-rata ujian, tingkat kehadiran, keaktifan di kelas, dan sikap untuk memprediksi apakah siswa tersebut masuk kategori **Berprestasi** atau tidak berdasarkan data latih keputusan.
                        </p>

                        <div class="flex flex-wrap gap-4">
                            @if(isset($siswaTest))
                                <a href="{{ route('guru.siswa.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-[#0a5c36] hover:bg-[#074629] text-white font-bold text-xs rounded-lg transition duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    Mulai Evaluasi Siswa
                                </a>
                            @else
                                <button class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-200 text-gray-450 font-bold text-xs rounded-lg cursor-not-allowed" disabled>
                                    Mulai Evaluasi (Tidak ada data siswa)
                                </button>
                            @endif
                            <a href="{{ route('guru.laporan.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-105 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg border border-gray-250 transition duration-200">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Lihat Laporan E-Raport
                            </a>
                        </div>
                    </div>

                    <!-- Donut Distribution Chart (Filtered for this class) -->
                    @php
                        $kelasIds = $kelas->pluck('id')->toArray();
                        $totalEvaluasiClass = \App\Models\EvaluasiPrestasi::whereIn('siswa_id', function($q) use ($kelasIds) {
                            $q->select('id')->from('siswas')->whereIn('kelas_id', $kelasIds);
                        })->count();
                        $berprestasiClassCount = \App\Models\EvaluasiPrestasi::whereIn('siswa_id', function($q) use ($kelasIds) {
                            $q->select('id')->from('siswas')->whereIn('kelas_id', $kelasIds);
                        })->where('keputusan_akhir', 'Berprestasi')->count();
                        $tidakClassCount = $totalEvaluasiClass - $berprestasiClassCount;

                        $pctClassBerprestasi = $totalEvaluasiClass > 0 ? round(($berprestasiClassCount / $totalEvaluasiClass) * 100, 1) : 0;
                        $pctClassTidak = $totalEvaluasiClass > 0 ? round(($tidakClassCount / $totalEvaluasiClass) * 100, 1) : 0;

                        // SVG dasharray: perimeter is 2 * pi * r = 2 * 3.14159 * 35 = 219.9
                        $strokeOffsetClass = $totalEvaluasiClass > 0 ? 219.9 - (219.9 * $pctClassBerprestasi) / 100 : 219.9;
                    @endphp
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-800 mb-6">Distribusi Prestasi Siswa Kelas Saya</h3>

                        <div class="flex flex-col sm:flex-row items-center justify-around gap-6">
                            <!-- SVG Donut Chart -->
                            <div class="relative w-32 h-32 flex-shrink-0">
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <!-- Background -->
                                    <circle class="text-gray-100" stroke-width="10" stroke="currentColor" fill="transparent" r="35" cx="50" cy="50"/>
                                    <!-- Dynamic segment -->
                                    <circle class="text-[#0a5c36]" stroke-width="10" stroke-dasharray="219.9" stroke-dashoffset="{{ $strokeOffsetClass }}" stroke-linecap="round" stroke="currentColor" fill="transparent" r="35" cx="50" cy="50"/>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-lg font-black text-gray-800">{{ $pctClassBerprestasi }}%</span>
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
                                        <span class="text-xs font-bold text-gray-800 mr-2">{{ $berprestasiClassCount }} siswa</span>
                                        <span class="text-xs font-black text-[#0a5c36]">{{ $pctClassBerprestasi }}%</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-xl border border-gray-200/50">
                                    <div class="flex items-center space-x-2">
                                        <span class="h-3.5 w-3.5 rounded-full bg-gray-300 inline-block"></span>
                                        <span class="text-xs font-bold text-gray-600">Tidak Berprestasi</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800 mr-2">{{ $tidakClassCount }} siswa</span>
                                        <span class="text-xs font-black text-emerald-700">{{ $pctClassTidak }}%</span>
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
                        <h3 class="text-sm font-bold text-gray-800 mb-5 border-b border-gray-150 pb-3">Ringkasan Kelas Saya</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-gray-100 text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Siswa Binaan</span>
                                </div>
                                <span class="text-xs font-extrabold text-gray-800">{{ $totalSiswa }} siswa</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-gray-100 text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Evaluasi Selesai</span>
                                </div>
                                <span class="text-xs font-extrabold text-[#0a5c36] font-bold">{{ $totalEvaluasiClass }} siswa</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <div class="p-1.5 rounded-lg bg-gray-100 text-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">Belum Dievaluasi</span>
                                </div>
                                <span class="text-xs font-extrabold text-orange-600">{{ max(0, $totalSiswa - $totalEvaluasiClass) }} siswa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
