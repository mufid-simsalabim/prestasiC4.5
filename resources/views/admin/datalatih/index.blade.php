<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dataset Data Latih') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Form Area -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                        <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Impor Excel/CSV</h3>
                        
                        <form method="POST" action="{{ route('admin.datalatih.import') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <div>
                                <x-input-label for="file_csv" :value="__('Pilih File Excel / CSV')" />
                                <input type="file" id="file_csv" name="file_csv" accept=".csv, .txt, .xlsx, .xls" class="block mt-1 w-full text-sm text-gray-955 dark:text-gray-200 border border-gray-300 rounded-lg cursor-pointer bg-gray-55 focus:outline-none dark:bg-gray-700 dark:border-gray-600" required>
                                <x-input-error :messages="$errors->get('file_csv')" class="mt-2" />
                            </div>
                            
                            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                                Kolom wajib: <br><strong>nama, kelas, nilai_rata_rata, kehadiran, keaktifan, sikap, keputusan_akhir</strong>.
                            </div>

                            <div class="mt-4 flex flex-col space-y-2">
                                <x-primary-button class="w-full justify-center">
                                    {{ __('Unggah & Impor') }}
                                </x-primary-button>
                                
                                <a href="{{ route('admin.datalatih.template') }}" class="inline-flex justify-center items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-200 dark:hover:bg-gray-600 active:bg-gray-300 focus:outline-none transition ease-in-out duration-150 text-center">
                                    {{ __('Template Excel/CSV') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Table Area -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow lg:col-span-3">
                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Dataset</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kelas</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nilai Rata-rata</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kehadiran</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Keaktifan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Sikap</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Keputusan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($datalatih as $d)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $d->nama }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $d->kelas }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $d->nilai_rata_rata }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $d->kehadiran }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $d->keaktifan }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $d->sikap }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $d->keputusan_akhir == 'Berprestasi' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $d->keputusan_akhir }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                            <form action="{{ route('admin.datalatih.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">Tidak ada data dataset.</td>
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
