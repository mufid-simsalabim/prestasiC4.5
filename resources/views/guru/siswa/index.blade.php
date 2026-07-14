<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Data Siswa') }}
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
                        $editing = $isEdit ? $siswas->firstWhere('id', $editId) : null;
                    @endphp

                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">
                        {{ $isEdit ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}
                    </h3>

                    <form method="POST" action="{{ $isEdit ? route('guru.siswa.update', $editing->id) : route('guru.siswa.store') }}">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif

                        <!-- NIS -->
                        <div>
                            <x-input-label for="nis" :value="__('Nomor Induk Siswa (NIS)')" />
                            <x-text-input id="nis" class="block mt-1 w-full" type="text" name="nis" :value="old('nis', $editing?->nis)" required placeholder="Misal: 10002" />
                            <x-input-error :messages="$errors->get('nis')" class="mt-2" />
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="mt-4">
                            <x-input-label for="nama_lengkap" :value="__('Nama Lengkap')" />
                            <x-text-input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" :value="old('nama_lengkap', $editing?->nama_lengkap)" required placeholder="Misal: Ahmad Zaky" />
                            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                        </div>



                        <div class="flex items-center justify-end mt-6">
                            @if($isEdit)
                                <a href="{{ route('guru.siswa.index') }}" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none">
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
                    <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Daftar Siswa</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">NIS</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Lengkap</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kelas</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($siswas as $s)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $s->nis }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $s->nama_lengkap }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $s->kelas?->nama_kelas ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium flex space-x-2">
                                            <a href="{{ route('guru.siswa.index', ['edit' => $s->id]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                                            <form action="{{ route('guru.siswa.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">Tidak ada data siswa di kelas Anda.</td>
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
