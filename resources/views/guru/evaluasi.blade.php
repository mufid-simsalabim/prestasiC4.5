<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Evaluasi Prestasi Siswa') }}
            </h2>
            <a href="{{ route('guru.evaluasi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                
                <form action="{{ route('guru.evaluasi.store', $siswa->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama Siswa</label>
                        <input type="text" value="{{ $siswa->nama_lengkap }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100 cursor-not-allowed dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" disabled>
                    </div>

                    <!-- Input Nilai Ujian per Mata Pelajaran -->
                    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg border border-gray-200 dark:border-gray-750 mb-6">
                        <h4 class="text-sm font-bold text-gray-800 dark:text-white mb-4">Input Nilai Mata Pelajaran</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($mapels as $mapel)
                                <div>
                                    <label class="block text-gray-700 dark:text-gray-300 text-xs font-semibold mb-1">
                                        {{ $mapel->nama_mapel }}
                                    </label>
                                    <input type="number" name="mapel[{{ $mapel->id }}]" min="0" max="100" required class="border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 rounded shadow-sm w-full text-sm py-1.5 px-3 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Nilai (0-100)">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Input Kehadiran -->
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Persentase Kehadiran (0-100)</label>
                            <input type="number" name="kehadiran" min="0" max="100" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 focus:border-indigo-500">
                        </div>

                        <!-- Input Keaktifan -->
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nilai Keaktifan (0-100)</label>
                            <input type="number" name="keaktifan" min="0" max="100" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 focus:border-indigo-500">
                        </div>

                        <!-- Input Sikap -->
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nilai Sikap (0-100)</label>
                            <input type="number" name="sikap" min="0" max="100" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <a href="{{ route('guru.evaluasi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            &larr; Kembali
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
                            Proses Evaluasi (C4.5)
                        </button>
                    </div>
                </form>
            </div>
            
            @if(isset($evaluasiList) && count($evaluasiList) > 0)
            <div class="mt-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Riwayat Evaluasi</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b dark:border-gray-600 dark:text-gray-300">Tanggal</th>
                            <th class="py-2 px-4 border-b dark:border-gray-600 dark:text-gray-300">Keputusan Akhir</th>
                            <th class="py-2 px-4 border-b dark:border-gray-600 dark:text-gray-300">Detail Rule</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evaluasiList as $ev)
                        <tr>
                            <td class="py-2 px-4 border-b dark:border-gray-600 dark:text-gray-400">{{ $ev->tanggal_evaluasi }}</td>
                            <td class="py-2 px-4 border-b dark:border-gray-600 dark:text-gray-400 font-bold {{ $ev->keputusan_akhir == 'Berprestasi' ? 'text-green-500' : 'text-red-500' }}">{{ $ev->keputusan_akhir }}</td>
                            <td class="py-2 px-4 border-b dark:border-gray-600 dark:text-gray-400 text-sm">
                                Rule ID: {{ $ev->rule_id ?? 'N/A' }} <br>
                                Nilai: {{ $ev->kategori_nilai }}, Hadir: {{ $ev->kategori_kehadiran }}, Aktif: {{ $ev->kategori_keaktifan }}, Sikap: {{ $ev->kategori_sikap }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
