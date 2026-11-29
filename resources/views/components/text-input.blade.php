@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-zinc-900/15 bg-white text-sm text-zinc-900 placeholder:text-zinc-400 focus:border-[#0f766e] focus:ring-[#0f766e]/20 rounded-lg shadow-xs']) }}>
