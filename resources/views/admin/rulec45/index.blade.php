<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Rule Hasil Algoritma C4.5') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Daftar Decision Rules</h3>
                        <form action="{{ route('admin.c45.generate') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300">
                                Re-Generate Rules C4.5
                            </button>
                        </form>
                    </div>

                    <div class="bg-gray-55 dark:bg-gray-900 p-4 rounded-lg font-mono text-sm leading-relaxed border border-gray-200 dark:border-gray-700">
                        @forelse($rules as $index => $rule)
                            <div class="py-2 border-b border-gray-100 dark:border-gray-800 last:border-b-0">
                                <span class="text-indigo-600 dark:text-indigo-400">Rule {{ $index + 1 }}:</span> <br>
                                <span class="text-gray-800 dark:text-gray-200 font-semibold">IF</span> 
                                <span class="text-green-600 dark:text-green-400">{{ $rule->rule_condition }}</span> <br>
                                <span class="text-gray-800 dark:text-gray-200 font-semibold">THEN</span> 
                                <span class="px-2 py-0.5 rounded text-xs {{ $rule->keputusan == 'Berprestasi' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $rule->keputusan }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400 text-center py-4">Belum ada rule terbentuk. Silakan klik tombol **"Re-Generate Rules C4.5"** di atas untuk melatih algoritma C4.5.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
