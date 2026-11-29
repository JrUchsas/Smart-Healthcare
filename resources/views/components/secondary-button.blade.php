<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-white dark:bg-[#222429] border border-zinc-900/15 dark:border-white/15 rounded-lg font-medium text-sm text-zinc-900 dark:text-zinc-100 shadow-xs hover:bg-[#eeece6] dark:hover:bg-[#2b2e35] focus:outline-none focus:ring-2 focus:ring-[#0f766e] focus:ring-offset-2 dark:focus:ring-offset-[#18191c] disabled:opacity-40 transition-[background-color,border-color,transform] duration-150']) }}>
    {{ $slot }}
</button>
