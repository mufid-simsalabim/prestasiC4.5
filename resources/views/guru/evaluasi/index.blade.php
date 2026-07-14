<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Evaluasi Prestasi Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-gray-150 dark:border-gray-700 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Pilih Siswa untuk Dievaluasi</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                Berikut daftar siswa kelas Anda. Urutan berdasarkan perangkingan parameter filter di samping.
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <form method="GET" action="{{ route('guru.evaluasi.index') }}" class="flex items-center space-x-2">
                                <label class="text-sm text-gray-700 dark:text-gray-300 font-medium">Urutkan / Rangking:</label>
                                <select name="sort_by" onchange="this.form.submit()" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                    <option value="rata_rata" @selected($sortBy == 'rata_rata')>Rata-rata Nilai Ujian</option>
                                    @foreach($mapels as $m)
                                        <option value="{{ $m->id }}" @selected($sortBy == $m->id)>Nilai: {{ $m->nama_mapel }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Rank</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">NIS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Lengkap</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Rata-rata Nilai</th>
                                    @if($sortBy !== 'rata_rata')
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nilai Mapel</th>
                                    @endif
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Hasil Terakhir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($siswas as $s)
                                    @php
                                        $latestEvaluasi = $s->evaluasiPrestasis->first();
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                            @if($s->ranking !== '-')
                                                <span class="inline-flex items-center justify-center px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-850 dark:bg-indigo-900 dark:text-indigo-200">
                                                    Peringkat {{ $s->ranking }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-950 dark:text-white">{{ $s->nis }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $s->nama_lengkap }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                            {{ $s->avg_score !== null ? number_format($s->avg_score, 1) : '-' }}
                                        </td>
                                        @if($sortBy !== 'rata_rata')
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                                {{ $s->subject_score !== null ? number_format($s->subject_score, 1) : '-' }}
                                            </td>
                                        @endif
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($latestEvaluasi)
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $latestEvaluasi->keputusan_akhir == 'Berprestasi' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $latestEvaluasi->keputusan_akhir }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500 text-xs italic">Belum Dievaluasi</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('guru.evaluasi.create', $s->id) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                                                {{ $latestEvaluasi ? 'Evaluasi Ulang' : 'Mulai Evaluasi' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $sortBy !== 'rata_rata' ? 7 : 6 }}" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Tidak ada data siswa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
