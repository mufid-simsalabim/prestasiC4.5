<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Laporan Hasil Evaluasi') }}
            </h2>
            <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
        </div>
    </x-slot>

    <!-- Letterhead for Print Mode Only -->
    <div class="hidden print:block text-center mb-8 border-b-2 border-black pb-4">
        <h1 class="text-2xl font-bold text-black uppercase">MIS ASSOLAHIYYAH</h1>
        <p class="text-sm text-black italic">Jl. Assolahiyyah No. 45, Karawang, Jawa Barat</p>
        <h2 class="text-lg font-bold text-black mt-4 uppercase underline">Laporan Penentuan Prestasi Siswa</h2>
        <p class="text-xs text-black mt-1">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}</p>
    </div>

    <div class="py-12 print:py-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print:px-0">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:bg-transparent">
                <div class="p-6 text-gray-900 dark:text-gray-100 print:p-0">
                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white print:hidden">Riwayat Prestasi Siswa</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border dark:border-gray-700 print:border-black print:text-black">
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

    <!-- Print Custom Stylesheet -->
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            /* Hide sidebar, topbar, footer and print button */
            .print\:hidden,
            header,
            nav,
            aside,
            button,
            .hidden-print,
            form {
                display: none !important;
            }
            /* Remove padding/margins of the wrapper divs */
            main {
                padding: 0 !important;
                margin: 0 !important;
            }
            .md\:pl-64 {
                padding-left: 0 !important;
            }
            .overflow-x-auto {
                overflow: visible !important;
            }
            /* Table formatting */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                border: 1px solid black !important;
                padding: 8px !important;
                font-size: 11px !important;
            }
        }
    </style>
</x-app-layout>
