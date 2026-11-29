<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Healthcare') }}</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-900 antialiased bg-[#f7f6f3]">
        <div class="min-h-screen flex flex-col justify-between items-center py-6 px-4 sm:px-6">
            <div class="w-full flex justify-between items-center max-w-4xl">
                <a href="/" class="inline-flex items-center gap-2.5 text-zinc-900 font-semibold text-base tracking-tight no-underline">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect width="24" height="24" rx="6" fill="#0f766e" />
                        <path d="M12 6.5V17.5M6.5 12H17.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span>Smart Healthcare</span>
                </a>
                <a href="/" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-600 hover:text-zinc-900 transition-colors duration-150">
                    <i class="bi bi-arrow-left text-sm"></i>
                    <span>Back to home</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md my-auto p-6 sm:p-8 bg-white rounded-2xl border border-zinc-900/10 shadow-[0_8px_24px_rgba(24,24,27,0.05)]">
                {{ $slot }}
            </div>

            <div class="text-xs text-zinc-500">
                Smart Healthcare Clinical Portal
            </div>
        </div>
    </body>
</html>
