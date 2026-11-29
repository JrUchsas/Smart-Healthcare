<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Healthcare') }}</title>

        <script>
            (function () {
                try {
                    var t = localStorage.getItem('sh-theme');
                    if (t !== 'light' && t !== 'dark') { t = 'dark'; }
                    document.documentElement.classList.toggle('dark', t === 'dark');
                    document.documentElement.setAttribute('data-theme', t);
                    document.documentElement.setAttribute('data-bs-theme', t);
                    document.documentElement.style.colorScheme = t;
                } catch (e) {}
            })();
        </script>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans text-zinc-900 dark:text-[#ededed] antialiased bg-[#f6f5f1] dark:bg-[#141415] selection:bg-[#14b8a6]/25">
        <div class="min-h-screen flex flex-col lg:flex-row">

            {{-- Left Column: Product Context (Fitness-Tracker split-screen) --}}
            <div class="lg:w-1/2 bg-[#eeece6] dark:bg-[#0f0f10] p-8 sm:p-12 lg:p-16 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-zinc-900/10 dark:border-white/[0.08]">

                {{-- Brand --}}
                <div class="flex items-center justify-between">
                    <a href="/" class="inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2dd4bf]/60 rounded-md">
                        <x-application-logo />
                    </a>
                </div>

                {{-- Copy --}}
                <div class="my-10 lg:my-0 max-w-md space-y-4">
                    <h1 class="text-[32px] sm:text-[40px] font-medium text-zinc-900 dark:text-[#ededed] leading-[1.12] tracking-[-0.025em]">
                        Every appointment, invoice, and prescription in one portal
                    </h1>
                    <p class="text-[15px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">
                        Connect patients, physicians, and hospital administrators across slot-locked scheduling, fee checkout, PDF prescriptions, and direct consultation chat.
                    </p>

                    <div class="pt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] text-[12px] text-zinc-700 dark:text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2dd4bf]"></span>
                            Patient Booking
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] text-[12px] text-zinc-700 dark:text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#4cc38a]"></span>
                            Doctor Shifts
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] text-[12px] text-zinc-700 dark:text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#60a5fa]"></span>
                            PDF Prescriptions
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] text-[12px] text-zinc-700 dark:text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#f59e0b]"></span>
                            Consultation Chat
                        </span>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="text-[12px] text-zinc-500 dark:text-[#85858b]">
                    &copy; {{ date('Y') }} Smart Healthcare
                </div>
            </div>

            {{-- Right Column: Form Container --}}
            <div class="lg:w-1/2 p-6 sm:p-12 lg:p-16 flex flex-col justify-between bg-[#f6f5f1] dark:bg-[#141415]">
                <div class="flex items-center justify-end gap-3">
                    <button type="button"
                            data-theme-toggle
                            class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg border border-zinc-900/15 dark:border-white/[0.08] bg-white dark:bg-[#19191b] text-xs font-medium text-zinc-700 dark:text-[#a1a1a6] hover:bg-[#eeece6] dark:hover:bg-[#232325] transition-colors duration-150 cursor-pointer"
                            aria-label="Toggle theme">
                        <i class="bi bi-sun" data-theme-icon="sun" style="display: none;"></i>
                        <i class="bi bi-moon" data-theme-icon="moon"></i>
                        <span data-theme-label>Light</span>
                    </button>
                    <a href="/" class="inline-flex items-center gap-1.5 text-[13px] font-medium text-zinc-600 dark:text-[#a1a1a6] hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150">
                        <i class="bi bi-arrow-left text-xs"></i>
                        <span>Back to home</span>
                    </a>
                </div>

                <div class="w-full max-w-md mx-auto my-auto py-8">
                    {{ $slot }}
                </div>

                <div class="h-4"></div>
            </div>

        </div>
        <script src="{{ asset('js/theme-toggle.js') }}"></script>
    </body>
</html>
