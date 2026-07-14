<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $title ?? 'Halaman Kosong' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Halaman Dalam Pengerjaan</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Halaman <strong>{{ $title ?? 'ini' }}</strong> saat ini belum diimplementasikan fungsi CRUD-nya. Ini adalah tampilan <em>placeholder</em> (sementara).
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
