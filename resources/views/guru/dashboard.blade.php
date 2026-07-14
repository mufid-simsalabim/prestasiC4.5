<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Dashboard Wali Kelas') }}
                </h2>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mt-1">Evaluasi hasil prestasi belajar siswa Anda menggunakan C4.5 dan cetak lembaran e-raport.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md border-t-4 border-indigo-500 border-x border-b border-gray-150 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 transform hover:-translate-y-1 flex items-center">
                    <div class="p-3.5 rounded-xl bg-indigo-100/60 text-indigo-650 dark:bg-indigo-950/40 dark:text-indigo-400 mr-4 shadow-sm shadow-indigo-100/50">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Total Siswa Binaan</p>
                        <p class="text-3.5xl font-black text-indigo-900 dark:text-white mt-1 leading-none">{{ $totalSiswa }}</p>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md border-t-4 border-emerald-500 border-x border-b border-gray-150 dark:border-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 transform hover:-translate-y-1 flex items-center">
                    <div class="p-3.5 rounded-xl bg-emerald-100/60 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400 mr-4 shadow-sm shadow-emerald-100/50">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Siswa Berprestasi</p>
                        <p class="text-3.5xl font-black text-emerald-700 dark:text-white mt-1 leading-none">{{ $berprestasi }}</p>
                    </div>
                </div>
            </div>

            <!-- Evaluasi Action Area -->
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6 sm:p-8">
                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-750 text-xs font-bold rounded-md border border-indigo-100 uppercase dark:bg-indigo-950 dark:text-indigo-300">Aksi Wali Kelas</span>
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white mt-3 mb-2">Evaluasi Hasil Prestasi Siswa</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-6">
                    Pilih daftar siswa binaan Anda, kemudian masukkan nilai rata-rata ujian, tingkat kehadiran, keaktifan di kelas, dan sikap untuk memprediksi apakah siswa tersebut masuk kategori **Berprestasi** atau tidak berdasarkan data latih keputusan.
                </p>
                
                <div class="flex flex-wrap gap-4">
                    @if(isset($siswaTest))
                        <a href="{{ route('guru.siswa.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm rounded-xl shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            Mulai Evaluasi Siswa
                        </a>
                    @else
                        <button class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600/50 text-white font-extrabold text-sm rounded-xl cursor-not-allowed opacity-60" disabled>
                            Mulai Evaluasi (Tidak ada data siswa)
                        </button>
                    @endif
                    <a href="{{ route('guru.laporan.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold text-sm rounded-xl border border-gray-300 transition duration-300 transform hover:-translate-y-0.5 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Lihat Laporan E-Raport
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
