<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Healthcare') }}</title>

        <script>
            (function () {
                try {
                    var t = localStorage.getItem('sh-theme');
                    if (t !== 'light' && t !== 'dark') {
                        t = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    }
                    document.documentElement.classList.toggle('dark', t === 'dark');
                    document.documentElement.setAttribute('data-theme', t);
                    document.documentElement.setAttribute('data-bs-theme', t);
                } catch (e) {}
            })();
        </script>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-900 dark:text-zinc-100 antialiased bg-[#f6f5f1] dark:bg-[#111214]">
        <div class="min-h-screen flex flex-col justify-between items-center py-6 px-4 sm:px-6">
            <div class="w-full flex justify-between items-center max-w-4xl">
                <a href="/" class="inline-flex items-center gap-2.5 text-zinc-900 dark:text-zinc-100 font-semibold text-base tracking-tight no-underline">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect width="24" height="24" rx="6" fill="#0f766e" />
                        <path d="M12 6.5V17.5M6.5 12H17.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span>Smart Healthcare</span>
                </a>
                <div class="flex items-center gap-3">
                    <button type="button"
                            data-theme-toggle
                            class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg border border-zinc-900/15 dark:border-white/15 bg-white dark:bg-[#18191c] text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-[#eeece6] dark:hover:bg-[#222429] transition-colors duration-150"
                            aria-label="Toggle theme">
                        <i class="bi bi-sun" data-theme-icon="sun" style="display: none;"></i>
                        <i class="bi bi-moon" data-theme-icon="moon"></i>
                        <span data-theme-label>Dark</span>
                    </button>
                    <a href="/" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors duration-150">
                        <i class="bi bi-arrow-left text-sm"></i>
                        <span>Back to home</span>
                    </a>
                </div>
            </div>

            <div class="w-full sm:max-w-md my-auto p-6 sm:p-8 bg-white dark:bg-[#18191c] rounded-2xl border border-zinc-900/10 dark:border-white/10 shadow-[0_8px_24px_rgba(24,24,27,0.05)] dark:shadow-[0_12px_32px_rgba(0,0,0,0.4)]">
                {{ $slot }}
            </div>

            <div class="text-xs text-zinc-500 dark:text-zinc-500">
                Smart Healthcare Clinical Portal
            </div>
        </div>
        <script src="{{ asset('js/theme-toggle.js') }}"></script>
    </body>
</html>
