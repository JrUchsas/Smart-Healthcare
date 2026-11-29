@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-[13px] text-zinc-700 dark:text-[#a1a1a6]']) }}>
    {{ $value ?? $slot }}
</label>
