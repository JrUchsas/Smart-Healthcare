@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-2 border-[#0f766e] text-start text-sm font-medium text-[#0f766e] bg-[#e6f3f1] focus:outline-none transition-colors duration-150'
            : 'block w-full ps-3 pe-4 py-2 border-l-2 border-transparent text-start text-sm font-medium text-zinc-600 hover:text-zinc-900 hover:bg-[#f0eee9] focus:outline-none transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
