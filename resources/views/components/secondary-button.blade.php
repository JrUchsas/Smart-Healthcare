<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-white dark:bg-[#232325] border border-zinc-900/15 dark:border-white/[0.08] rounded-lg font-medium text-[13px] text-zinc-900 dark:text-[#ededed] hover:bg-[#eeece6] dark:hover:bg-[#2c2c30] focus:outline-none focus:ring-2 focus:ring-[#2dd4bf]/60 disabled:opacity-40 transition-[background-color,border-color,transform] duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
