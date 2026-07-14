<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Mata Pelajaran') }}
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
                        $editing = $isEdit ? \App\Models\MataPelajaran::find($editId) : null;
                    @endphp

                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">
                        {{ $isEdit ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}
                    </h3>

                    <form method="POST" action="{{ $isEdit ? route('admin.mapel.update', $editing->id) : route('admin.mapel.store') }}">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif

                        <!-- Nama Mapel -->
                        <div>
                            <x-input-label for="nama_mapel" :value="__('Nama Mata Pelajaran')" />
                            <x-text-input id="nama_mapel" class="block mt-1 w-full" type="text" name="nama_mapel" :value="old('nama_mapel', $editing?->nama_mapel)" required placeholder="Misal: Matematika, IPA" />
                            <x-input-error :messages="$errors->get('nama_mapel')" class="mt-2" />
                        </div>

                        <!-- Tingkat Kelas -->
                        <div class="mt-4">
                            <x-input-label for="tingkat_kelas" :value="__('Tingkat Kelas')" />
                            <select id="tingkat_kelas" name="tingkat_kelas" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                                <option value="">-- Pilih Tingkat Kelas --</option>
                                @foreach(range(1, 6) as $val)
                                    <option value="{{ $val }}" @selected(old('tingkat_kelas', $editing?->tingkat_kelas) == $val)>
                                        Kelas {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tingkat_kelas')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            @if($isEdit)
                                <a href="{{ route('admin.mapel.index') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none">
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
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 border-b border-gray-150 dark:border-gray-700 pb-3">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Daftar Mata Pelajaran</h3>
                        <form method="GET" action="{{ route('admin.mapel.index') }}" class="flex items-center space-x-2 mt-2 sm:mt-0">
                            <label for="filter_tingkat" class="text-xs text-gray-600 dark:text-gray-400 font-medium">Filter Tingkat:</label>
                            <select id="filter_tingkat" name="tingkat_kelas" onchange="this.form.submit()" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs py-1 px-3">
                                <option value="">Semua Tingkat</option>
                                @foreach(range(1, 6) as $val)
                                    <option value="{{ $val }}" @selected(($selectedTingkat ?? '') == $val)>
                                        Kelas {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Mata Pelajaran</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tingkat Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($mapels as $index => $m)
                                    <tr>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $index + 1 }}</td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $m->nama_mapel }}</td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Kelas {{ $m->tingkat_kelas }}</td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm font-medium flex space-x-2">
                                            <a href="{{ route('admin.mapel.index', ['edit' => $m->id]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                                            <form action="{{ route('admin.mapel.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Tidak ada data mata pelajaran.</td>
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
