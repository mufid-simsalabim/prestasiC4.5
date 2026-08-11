<x-app-layout>
    <x-slot name="header">
    </x-slot>



    <div class="py-12 print:py-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print:px-0">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:bg-transparent">
                <div class="p-6 text-gray-900 dark:text-gray-100 print:p-0">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Riwayat Prestasi Siswa</h3>
                        <a href="{{ route('guru.laporan.preview') }}" class="bg-[#0a5c36] hover:bg-[#074629] text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 flex items-center text-xs">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Cetak Laporan
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border dark:border-gray-700 print:border-black print:text-black" style="min-width: 1200px;">
                            <thead class="bg-gray-50 dark:bg-gray-700 print:bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Rank</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">NIS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Nama Lengkap</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Nilai Rerata</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Kehadiran</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Keaktifan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Sikap</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Keputusan Akhir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Tanggal Evaluasi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase print:hidden">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 print:divide-black">
                                @forelse($evaluasis as $ev)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold dark:text-white print:text-black">
                                            Peringkat {{ $ev->ranking }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-950 dark:text-white print:text-black">{{ $ev->siswa?->nis ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->siswa?->nama_lengkap ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->siswa?->kelas?->nama_kelas ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">
                                            <strong>{{ number_format($ev->nilai_rata_ujian, 1) }}</strong> ({{ $ev->kategori_nilai }})
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->kategori_kehadiran }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->kategori_keaktifan }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->kategori_sikap }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $ev->keputusan_akhir == 'Berprestasi' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} print:bg-transparent print:text-black print:font-bold">
                                                {{ $ev->keputusan_akhir }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">
                                            {{ \Carbon\Carbon::parse($ev->tanggal_evaluasi)->format('d-m-Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium print:hidden">
                                            <a href="{{ route('guru.laporan.eraport', $ev->id) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-semibold rounded shadow-sm text-white bg-green-600 hover:bg-green-700">
                                                Cetak E-Raport
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada riwayat hasil evaluasi.</td>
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
