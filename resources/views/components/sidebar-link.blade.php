@props(['active'])

@php
$classes = ($active ?? false)
            ? 'bg-[#107A4B] text-white group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg shadow-sm'
            : 'text-emerald-100 hover:bg-[#0d6d42] hover:text-white group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
