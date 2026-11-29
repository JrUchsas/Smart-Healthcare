@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#0f766e] dark:border-[#2dd4bf] text-[14px] font-medium leading-5 text-zinc-900 dark:text-[#ededed] focus:outline-none transition-colors duration-150'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-[14px] font-medium leading-5 text-zinc-500 dark:text-[#85858b] hover:text-zinc-900 dark:hover:text-[#ededed] focus:outline-none transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
