<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Data Kelas') }}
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
                        $editing = $isEdit ? $kelas->firstWhere('id', $editId) : null;
                    @endphp

                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">
                        {{ $isEdit ? 'Edit Kelas' : 'Tambah Kelas' }}
                    </h3>

                    <form method="POST" action="{{ $isEdit ? route('admin.kelas.update', $editing->id) : route('admin.kelas.store') }}">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif

                        <!-- Nama Kelas -->
                        <div>
                            <x-input-label for="nama_kelas" :value="__('Nama Kelas')" />
                            <x-text-input id="nama_kelas" class="block mt-1 w-full" type="text" name="nama_kelas" :value="old('nama_kelas', $editing?->nama_kelas)" required placeholder="Misal: 1A, 2B" />
                            <x-input-error :messages="$errors->get('nama_kelas')" class="mt-2" />
                        </div>

                        <!-- Tahun Ajaran -->
                        <div class="mt-4">
                            <x-input-label for="tahun_ajaran" :value="__('Tahun Ajaran')" />
                            <x-text-input id="tahun_ajaran" class="block mt-1 w-full" type="text" name="tahun_ajaran" :value="old('tahun_ajaran', $editing?->tahun_ajaran)" required placeholder="Misal: 2023/2024" />
                            <x-input-error :messages="$errors->get('tahun_ajaran')" class="mt-2" />
                        </div>

                        <!-- Wali Kelas -->
                        <div class="mt-4">
                            <x-input-label for="user_id" :value="__('Wali Kelas (Guru)')" />
                            <select id="user_id" name="user_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-650 focus:ring-indigo-500 dark:focus:ring-indigo-650 rounded-md shadow-sm block mt-1 w-full" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $guru)
                                    <option value="{{ $guru->id }}" @selected(old('user_id', $editing?->user_id) == $guru->id)>
                                        {{ $guru->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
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
                                <a href="{{ route('admin.kelas.index') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none">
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
                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Daftar Kelas</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kelas</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tingkat</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tahun Ajaran</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Wali Kelas</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($kelas as $k)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $k->nama_kelas }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">Kelas {{ $k->tingkat_kelas }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $k->tahun_ajaran }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $k->guru?->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium flex space-x-2">
                                            <a href="{{ route('admin.kelas.index', ['edit' => $k->id]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                                            <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">Tidak ada data kelas.</td>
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
