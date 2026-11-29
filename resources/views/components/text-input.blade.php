@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-zinc-900/15 dark:border-white/15 bg-white dark:bg-[#111214] text-sm text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:border-[#0f766e] dark:focus:border-[#2dd4bf] focus:ring-[#0f766e]/20 dark:focus:ring-[#2dd4bf]/20 rounded-lg shadow-xs']) }}>
