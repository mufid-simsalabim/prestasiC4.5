<x-app-layout>
    <x-slot name="header">
    </x-slot>

    <div class="py-12 print:py-0">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 print:px-0">
            <!-- Action Buttons Bar -->
            <div class="flex justify-between items-center mb-6 print:hidden bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200/80 dark:border-gray-700/85 shadow-sm">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('guru.laporan.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        &larr; Kembali
                    </a>
                    <h2 class="font-bold text-lg text-gray-850 dark:text-white leading-tight">
                        {{ __('E-Raport: ') }} {{ $evaluasi->siswa->nama_lengkap }}
                    </h2>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition flex items-center text-xs">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak E-Raport
                    </button>
                    <button onclick="downloadPDF()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition flex items-center text-xs">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan PDF
                    </button>
                </div>
            </div>

            <div id="eraport-card" class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow print:shadow-none print:p-0 dark:text-gray-100">
                
                <!-- Kop Surat / Letterhead -->
                <div class="text-center border-b-4 border-double border-black pb-4 mb-6">
                    <h1 class="text-2xl font-bold text-black dark:text-white uppercase leading-tight">MIS ASSOLAHIYYAH WARUNGKONDANG</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 italic">Kampung Cipadangkalapa RT 02 RW 04, Desa Cikaroya, Kecamatan Warungkondang, Kabupaten Cianjur, Provinsi Jawa Barat</p>
                    <p class="text-xs text-gray-500 mt-0.5">Telepon: (0267) 123456 | Email: mis.assolahiyyah@gmail.com</p>
                </div>

                <div class="text-center mb-8">
                    <h2 class="text-lg font-bold uppercase underline tracking-wider dark:text-white">Laporan Pencapaian Kompetensi Siswa (E-Raport)</h2>
                    <p class="text-sm text-gray-500 mt-1 dark:text-gray-400">Hasil Analisis Kelayakan Prestasi Siswa</p>
                </div>

                <!-- Info Siswa Grid -->
                <div class="grid grid-cols-2 gap-4 mb-8 text-sm border-b dark:border-gray-700 pb-6">
                    <div class="space-y-2">
                        <div class="grid grid-cols-3">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Nama Siswa</span>
                            <span class="col-span-2">: {{ $evaluasi->siswa->nama_lengkap }}</span>
                        </div>
                        <div class="grid grid-cols-3">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Nomor Induk (NIS)</span>
                            <span class="col-span-2">: {{ $evaluasi->siswa->nis }}</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="grid grid-cols-3">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Kelas</span>
                            <span class="col-span-2">: {{ $evaluasi->siswa->kelas?->nama_kelas ?? 'N/A' }}</span>
                        </div>
                        <div class="grid grid-cols-3">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Tahun Ajaran</span>
                            <span class="col-span-2">: {{ $evaluasi->siswa->kelas?->tahun_ajaran ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Nilai Akademik Table -->
                <div class="mb-8">
                    <h3 class="text-md font-bold uppercase tracking-wide mb-3 dark:text-white">A. Nilai Mata Pelajaran (Akademik)</h3>
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-750 print:border-black print:text-black">
                        <thead class="bg-gray-50 dark:bg-gray-700 print:bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider print:text-black print:border-b w-16">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider print:text-black print:border-b">Mata Pelajaran</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider print:text-black print:border-b w-32">Nilai Angka</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 print:divide-black">
                            @foreach($evaluasi->detailNilaiMapels as $index => $detail)
                                <tr>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 print:text-black">{{ $index + 1 }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white print:text-black">{{ $detail->mapel?->nama_mapel }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm text-center font-bold text-gray-900 dark:text-white print:text-black">{{ $detail->nilai_angka }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 dark:bg-gray-900 print:bg-gray-50">
                                <td colspan="2" class="px-6 py-3 text-sm font-bold text-right text-gray-900 dark:text-white print:text-black uppercase">Rata-rata Nilai Ujian</td>
                                <td class="px-6 py-3 text-sm font-bold text-center text-indigo-600 dark:text-indigo-400 print:text-black underline">{{ number_format($evaluasi->nilai_rata_ujian, 1) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Kriteria Non-Akademik -->
                <div class="grid grid-cols-3 gap-6 mb-8">
                    <div class="border dark:border-gray-750 p-4 rounded-lg print:border-black text-center">
                        <span class="text-xs uppercase font-bold text-gray-500 dark:text-gray-400 block mb-1">Kehadiran</span>
                        <strong class="text-lg text-gray-800 dark:text-white block">{{ $evaluasi->kategori_kehadiran }}</strong>
                    </div>
                    <div class="border dark:border-gray-750 p-4 rounded-lg print:border-black text-center">
                        <span class="text-xs uppercase font-bold text-gray-500 dark:text-gray-400 block mb-1">Keaktifan</span>
                        <strong class="text-lg text-gray-800 dark:text-white block">{{ $evaluasi->kategori_keaktifan }}</strong>
                    </div>
                    <div class="border dark:border-gray-750 p-4 rounded-lg print:border-black text-center">
                        <span class="text-xs uppercase font-bold text-gray-500 dark:text-gray-400 block mb-1">Sikap</span>
                        <strong class="text-lg text-gray-800 dark:text-white block">{{ $evaluasi->kategori_sikap }}</strong>
                    </div>
                </div>

                <!-- Keputusan Klasifikasi C4.5 -->
                <div class="mb-12 bg-indigo-50 dark:bg-gray-900 border-l-4 border-indigo-500 p-6 rounded print:border-black print:bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <h4 class="text-sm font-bold text-indigo-900 dark:text-indigo-300 uppercase tracking-wide">Status Keputusan Kelayakan Prestasi</h4>
                            <p class="text-xs text-indigo-700 dark:text-indigo-400 mt-1">Diproses otomatis menggunakan Engine AI Algoritma C4.5 MIS Assolahiyyah</p>
                        </div>
                        <div>
                            <span class="px-5 py-2.5 rounded text-sm font-extrabold uppercase tracking-widest {{ $evaluasi->keputusan_akhir == 'Berprestasi' ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }} print:bg-transparent print:text-black print:border-2 print:border-black">
                                {{ $evaluasi->keputusan_akhir }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Signature Footer -->
                <div class="grid grid-cols-2 gap-12 text-sm mt-16 print:text-black">
                    <div class="text-center">
                        <p class="mb-16">Mengetahui,<br>Kepala Madrasah MIS Assolahiyyah</p>
                        <strong class="underline block">...................................................</strong>
                        <span class="text-xs text-gray-500 dark:text-gray-400 block mt-1">NIP: .......................................</span>
                    </div>
                    <div class="text-center">
                        <p class="mb-16">Warungkondang, {{ \Carbon\Carbon::parse($evaluasi->tanggal_evaluasi)->translatedFormat('d F Y') }}<br>Wali Kelas</p>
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
            .hidden-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
            }
            .md\:pl-64 {
                padding-left: 0 !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                border: 1px solid black !important;
                padding: 8px !important;
                color: black !important;
            }
        }
    </style>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.getElementById('eraport-card');
            
            const opt = {
                margin:       [0.4, 0.4, 0.4, 0.4],
                filename:     'E-Raport_{{ str_replace(' ', '_', $evaluasi->siswa->nama_lengkap) }}.pdf',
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
