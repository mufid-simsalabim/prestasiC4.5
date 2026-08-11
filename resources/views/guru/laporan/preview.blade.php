<x-app-layout>
    <x-slot name="header">
    </x-slot>

    <div class="py-12 print:py-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print:px-0">
            <!-- Action Buttons Bar -->
            <div class="flex justify-between items-center mb-6 print:hidden bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200/80 dark:border-gray-700/85 shadow-sm">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('guru.laporan.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        &larr; Kembali
                    </a>
                    <h2 class="font-bold text-lg text-gray-855 dark:text-white leading-tight">
                        {{ __('Pratinjau Cetak Laporan') }}
                    </h2>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition flex items-center text-xs">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Laporan
                    </button>
                    <button onclick="downloadPDF()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition flex items-center text-xs">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan PDF
                    </button>
                </div>
            </div>

            <!-- Print Help text (only visible on screen) -->
            <div class="mb-4 text-xs text-amber-700 bg-amber-50 dark:bg-amber-950/40 dark:text-amber-300 p-3 rounded-lg border border-amber-200 dark:border-amber-900/50 print:hidden">
                <strong>Tips:</strong> Untuk menyimpan sebagai file PDF, klik tombol <strong>Simpan PDF</strong> untuk mendownload file PDF laporan secara langsung.
            </div>

            <div id="laporan-card" class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow print:shadow-none print:p-0 dark:text-gray-100">
                
                <!-- Kop Surat / Letterhead -->
                <div class="text-center border-b-4 border-double border-black pb-4 mb-6">
                    <h1 class="text-2xl font-bold text-black dark:text-white uppercase leading-tight">MIS ASSOLAHIYYAH WARUNGKONDANG</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 italic">Kampung Cipadangkalapa RT 02 RW 04, Desa Cikaroya, Kecamatan Warungkondang, Kabupaten Cianjur, Provinsi Jawa Barat</p>
                    <p class="text-xs text-gray-500 mt-0.5">Telepon: (0267) 123456 | Email: mis.assolahiyyah@gmail.com</p>
                </div>

                <div class="text-center mb-8">
                    <h2 class="text-lg font-bold uppercase underline tracking-wider dark:text-white">Laporan Penentuan Prestasi Siswa</h2>
                    <p class="text-sm text-gray-500 mt-1 dark:text-gray-400">
                        Kelas: {{ $kelas->nama_kelas ?? 'N/A' }} | Tahun Ajaran: {{ $kelas->tahun_ajaran ?? 'N/A' }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}</p>
                </div>

                <!-- Dataset Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border dark:border-gray-700 print:border-black print:text-black">
                        <thead class="bg-gray-50 dark:bg-gray-700 print:bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Rank</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">NIS</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Nama Lengkap</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Kelas</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Nilai Rerata</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Kehadiran</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Keaktifan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Sikap</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase print:text-black print:border-b">Keputusan Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 print:divide-black">
                            @forelse($evaluasis as $ev)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 font-bold dark:text-white print:text-black">
                                        Peringkat {{ $ev->ranking }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-955 dark:text-white print:text-black">{{ $ev->siswa?->nis ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->siswa?->nama_lengkap ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->siswa?->kelas?->nama_kelas ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">
                                        <strong>{{ number_format($ev->nilai_rata_ujian, 1) }}</strong> ({{ $ev->kategori_nilai }})
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->kategori_kehadiran }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->kategori_keaktifan }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $ev->kategori_sikap }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $ev->keputusan_akhir == 'Berprestasi' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} print:bg-transparent print:text-black print:font-bold">
                                            {{ $ev->keputusan_akhir }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">Belum ada riwayat hasil evaluasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Signature Footer -->
                <div class="grid grid-cols-2 gap-12 text-sm mt-16 print:text-black">
                    <div class="text-center">
                        <p class="mb-16">Mengetahui,<br>Kepala Madrasah MIS Assolahiyyah</p>
                        <strong class="underline block">...................................................</strong>
                        <span class="text-xs text-gray-500 dark:text-gray-400 block mt-1">NIP: .......................................</span>
                    </div>
                    <div class="text-center">
                        <p class="mb-16">Warungkondang, {{ now()->translatedFormat('d F Y') }}<br>Wali Kelas</p>
                        <strong class="underline block">{{ auth()->user()->name }}</strong>
                        <span class="text-xs text-gray-500 dark:text-gray-400 block mt-1">NUPTK: ...................................</span>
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
            .print\:hidden,
            header,
            nav,
            aside,
            button,
            .hidden-print,
            form {
                display: none !important;
            }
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
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.getElementById('laporan-card');
            
            const opt = {
                margin:       [0.4, 0.4, 0.4, 0.4],
                filename:     'Laporan_Prestasi_Siswa_Kelas_{{ $kelas->nama_kelas ?? 'N-A' }}.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            
            const originalClass = element.className;
            // Temporarily force white background and dark text, removing any dark theme overrides for the PDF content
            element.className = "bg-white text-black p-8 rounded-lg";
            
            html2pdf().set(opt).from(element).toPdf().get('pdf').then(function (pdf) {
                element.className = originalClass;
            }).save();
        }
    </script>
</x-app-layout>
