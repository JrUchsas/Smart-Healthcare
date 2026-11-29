<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-[#0f766e] hover:bg-[#115e59] active:scale-[0.98] border border-transparent rounded-lg font-medium text-sm text-white focus:outline-none focus:ring-2 focus:ring-[#0f766e] focus:ring-offset-2 transition-[background-color,transform] duration-150']) }}>
    {{ $slot }}
</button>
