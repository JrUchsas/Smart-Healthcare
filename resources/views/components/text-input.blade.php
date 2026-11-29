@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-zinc-900/15 dark:border-white/[0.08] bg-white dark:bg-[#0f0f10] text-[14px] text-zinc-900 dark:text-[#ededed] placeholder:text-zinc-400 dark:placeholder-[#85858b] focus:border-[#0f766e] dark:focus:border-[#2dd4bf]/60 focus:ring-1 focus:ring-[#0f766e]/20 dark:focus:ring-[#2dd4bf]/40 rounded-lg py-2.5 px-3 transition-colors duration-150']) }}>
