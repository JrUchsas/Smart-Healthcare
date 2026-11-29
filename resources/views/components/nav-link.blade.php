@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#0f766e] text-sm font-medium leading-5 text-zinc-900 focus:outline-none transition-colors duration-150'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-zinc-600 hover:text-zinc-900 hover:border-zinc-300 focus:outline-none focus:text-zinc-900 focus:border-zinc-300 transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
