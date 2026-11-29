<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-[#b91c1c] hover:bg-[#991b1b] active:scale-[0.98] border border-transparent rounded-lg font-medium text-sm text-white focus:outline-none focus:ring-2 focus:ring-[#b91c1c] focus:ring-offset-2 transition-[background-color,transform] duration-150']) }}>
    {{ $slot }}
</button>
