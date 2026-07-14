<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Parameter Kriteria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Form Area -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                    @php
                        $isEdit = request()->has('edit');
                        $editId = request('edit');
                        $editing = $isEdit ? $kriterias->firstWhere('id', $editId) : null;
                        $labelVal = $editing ? ($editing->label_nilai ?? $editing->label_kehadiran ?? $editing->label_keaktifan ?? $editing->label_sikap) : '';
                    @endphp

                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">
                        {{ $isEdit ? 'Edit Parameter' : 'Tambah Parameter' }}
                    </h3>

                    <form method="POST" action="{{ $isEdit ? route('admin.kriteria.update', $editing->id) : route('admin.kriteria.store') }}">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif

                        <!-- Nama Kriteria -->
                        <div>
                            <x-input-label for="nama_kriteria" :value="__('Nama Kriteria')" />
                            <select id="nama_kriteria" name="nama_kriteria" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                                <option value="">-- Pilih Kriteria --</option>
                                <option value="Nilai Ujian" @selected(old('nama_kriteria', $editing?->nama_kriteria) == 'Nilai Ujian')>Nilai Ujian</option>
                                <option value="Kehadiran" @selected(old('nama_kriteria', $editing?->nama_kriteria) == 'Kehadiran')>Kehadiran</option>
                                <option value="Keaktifan" @selected(old('nama_kriteria', $editing?->nama_kriteria) == 'Keaktifan')>Keaktifan</option>
                                <option value="Sikap" @selected(old('nama_kriteria', $editing?->nama_kriteria) == 'Sikap')>Sikap</option>
                            </select>
                            <x-input-error :messages="$errors->get('nama_kriteria')" class="mt-2" />
                        </div>

                        <!-- Batas Bawah -->
                        <div class="mt-4">
                            <x-input-label for="batas_bawah" :value="__('Batas Bawah')" />
                            <x-text-input id="batas_bawah" class="block mt-1 w-full" type="number" step="0.01" name="batas_bawah" :value="old('batas_bawah', $editing?->batas_bawah)" required placeholder="Misal: 80" />
                            <x-input-error :messages="$errors->get('batas_bawah')" class="mt-2" />
                        </div>

                        <!-- Batas Atas -->
                        <div class="mt-4">
                            <x-input-label for="batas_atas" :value="__('Batas Atas')" />
                            <x-text-input id="batas_atas" class="block mt-1 w-full" type="number" step="0.01" name="batas_atas" :value="old('batas_atas', $editing?->batas_atas)" required placeholder="Misal: 100" />
                            <x-input-error :messages="$errors->get('batas_atas')" class="mt-2" />
                        </div>

                        <!-- Label Kategori -->
                        <div class="mt-4">
                            <x-input-label for="label" :value="__('Kategori / Label')" />
                            <select id="label" name="label" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                                <option value="">-- Pilih Kategori --</option>
                            </select>
                            <x-input-error :messages="$errors->get('label')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            @if($isEdit)
                                <a href="{{ route('admin.kriteria.index') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none">
                                    {{ __('Batal') }}
                                </a>
                            @endif
                            <x-primary-button class="ms-4">
                                {{ $isEdit ? __('Update') : __('Simpan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>

                <!-- Table Area -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow md:col-span-2">
                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Daftar Parameter Kriteria</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kriteria</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Rentang Nilai</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kategori</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($kriterias as $k)
                                    @php
                                        $label = $k->label_nilai ?? $k->label_kehadiran ?? $k->label_keaktifan ?? $k->label_sikap;
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $k->nama_kriteria }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $k->batas_bawah }} - {{ $k->batas_atas }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $label }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium flex space-x-2">
                                            <a href="{{ route('admin.kriteria.index', ['edit' => $k->id]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                                            <form action="{{ route('admin.kriteria.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">Tidak ada data parameter kriteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kriteriaSelect = document.getElementById('nama_kriteria');
            const labelSelect = document.getElementById('label');
            
            // Define labels mapped to criteria
            const labelsMap = {
                'Nilai Ujian': ['Tinggi', 'Sedang', 'Rendah'],
                'Kehadiran': ['Baik', 'Cukup', 'Kurang'],
                'Keaktifan': ['Aktif', 'Cukup', 'Kurang'],
                'Sikap': ['Sangat Baik', 'Baik', 'Cukup']
            };

            // Saved label value if editing or old input
            const selectedLabel = "{{ old('label', $labelVal) }}";

            function updateLabels() {
                const selectedKriteria = kriteriaSelect.value;
                // Clear existing options, keep default placeholder
                labelSelect.innerHTML = '<option value="">-- Pilih Kategori --</option>';

                if (selectedKriteria && labelsMap[selectedKriteria]) {
                    labelsMap[selectedKriteria].forEach(function(val) {
                        const opt = document.createElement('option');
                        opt.value = val;
                        opt.textContent = val;
                        if (val === selectedLabel) {
                            opt.selected = true;
                        }
                        labelSelect.appendChild(opt);
                    });
                }
            }

            // Listen for changes
            kriteriaSelect.addEventListener('change', updateLabels);

            // Initial run
            updateLabels();
        });
    </script>
</x-app-layout>
