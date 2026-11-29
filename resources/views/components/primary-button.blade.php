<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-[#18181b] hover:bg-[#27272a] dark:bg-[#ededed] dark:hover:bg-white text-white dark:text-[#141415] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] border border-transparent rounded-lg font-medium text-[13px] focus:outline-none focus:ring-2 focus:ring-[#2dd4bf]/60 transition-[background-color,transform] duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
