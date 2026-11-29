<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-white border border-zinc-900/15 rounded-lg font-medium text-sm text-zinc-900 shadow-xs hover:bg-[#f0eee9] focus:outline-none focus:ring-2 focus:ring-[#0f766e] focus:ring-offset-2 disabled:opacity-40 transition-[background-color,border-color,transform] duration-150']) }}>
    {{ $slot }}
</button>
