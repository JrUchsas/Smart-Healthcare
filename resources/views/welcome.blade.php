<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Smart Healthcare Management & Online Doctor Appointment System</title>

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

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full bg-[#f6f5f1] dark:bg-[#141415] text-[#18181b] dark:text-[#ededed] font-sans antialiased selection:bg-[#14b8a6]/25">
    <div class="min-h-screen flex flex-col justify-between bg-[#f6f5f1] dark:bg-[#141415]">

        {{-- Sticky Top Navbar --}}
        <header class="sticky top-0 z-30 border-b border-zinc-900/10 dark:border-white/[0.08] bg-[#eeece6]/90 dark:bg-[#0f0f10]/90 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="/" class="flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2dd4bf]/60 rounded-md">
                    <x-application-logo />
                </a>

                <nav class="flex items-center gap-3 sm:gap-4">
                    <button type="button"
                            data-theme-toggle
                            class="inline-flex items-center gap-1.5 h-9 px-3 rounded-lg border border-zinc-900/15 dark:border-white/[0.08] bg-white dark:bg-[#19191b] text-[13px] font-medium text-zinc-700 dark:text-[#a1a1a6] hover:bg-[#e8e5dd] dark:hover:bg-[#232325] dark:hover:text-[#ededed] transition-colors duration-150 cursor-pointer"
                            aria-label="Toggle theme">
                        <i class="bi bi-sun" data-theme-icon="sun" style="display: none;"></i>
                        <i class="bi bi-moon" data-theme-icon="moon"></i>
                        <span data-theme-label class="hidden sm:inline">Light</span>
                    </button>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center h-9 px-4 rounded-lg bg-[#18181b] hover:bg-[#27272a] dark:bg-[#ededed] dark:hover:bg-white text-white dark:text-[#141415] font-medium text-[13px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] transition-colors duration-150">
                                Open dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-[13px] font-medium text-zinc-600 dark:text-[#a1a1a6] hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150 px-2 py-1.5">
                                Sign in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center h-9 px-4 rounded-lg bg-[#18181b] hover:bg-[#27272a] dark:bg-[#ededed] dark:hover:bg-white text-white dark:text-[#141415] font-medium text-[13px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] transition-colors duration-150">
                                    Get started
                                </a>
                            @endif
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        {{-- Main Hero + Capabilities --}}
        <main class="flex-1">
            {{-- Hero + Rising Full-Width Product Preview --}}
            <section class="relative overflow-hidden border-b border-zinc-900/10 dark:border-white/[0.08]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 lg:pt-24 pb-0">
                    {{-- Text Block --}}
                    <div class="max-w-2xl space-y-5">
                        <h1 class="text-[36px] sm:text-[48px] lg:text-[56px] font-medium text-zinc-900 dark:text-[#ededed] tracking-[-0.03em] leading-[1.06]">
                            Book specialists, manage clinical care in one portal
                        </h1>

                        <p class="text-[16px] sm:text-[18px] text-zinc-600 dark:text-[#a1a1a6] leading-[1.6] max-w-[36rem]">
                            Search verified doctors by department, reserve time-locked consultation slots, complete fee checkout with itemized invoices, receive PDF prescriptions, and message your physician directly.
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center h-11 px-5 rounded-lg bg-[#18181b] hover:bg-[#27272a] dark:bg-[#ededed] dark:hover:bg-white text-white dark:text-[#141415] font-medium text-[14px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150">
                                    Open dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center h-11 px-5 rounded-lg bg-[#18181b] hover:bg-[#27272a] dark:bg-[#ededed] dark:hover:bg-white text-white dark:text-[#141415] font-medium text-[14px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150">
                                        Book appointment
                                    </a>
                                @endif
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}" class="inline-flex items-center h-11 px-5 rounded-lg bg-white hover:bg-[#eeece6] dark:bg-[#19191b] dark:hover:bg-[#232325] border border-zinc-900/15 dark:border-white/[0.08] text-zinc-900 dark:text-[#ededed] font-medium text-[14px] transition-colors duration-150">
                                        Sign in
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    {{-- Rising Product Preview Window --}}
                    <div class="mt-12 sm:mt-16 rounded-t-2xl border border-b-0 border-zinc-900/10 dark:border-white/[0.08] bg-white dark:bg-[#19191b] shadow-[0_20px_56px_rgba(24,24,27,0.08)] dark:shadow-[0_24px_64px_rgba(0,0,0,0.6)] overflow-hidden">
                        {{-- Window Chrome --}}
                        <div class="h-11 px-4 sm:px-6 border-b border-zinc-900/10 dark:border-white/[0.08] bg-[#eeece6] dark:bg-[#0f0f10] flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[12px] font-mono text-zinc-500 dark:text-[#85858b]">
                                <span class="w-2 h-2 rounded-full bg-[#0f766e] dark:bg-[#2dd4bf]"></span>
                                <span>Clinic portal</span>
                                <span class="opacity-50">/</span>
                                <span class="text-zinc-700 dark:text-[#a1a1a6]">Consultation overview</span>
                            </div>
                            <div class="flex items-center gap-4 text-[12px] font-mono tabular-nums text-zinc-600 dark:text-[#a1a1a6]">
                                <span>APT-2026-0418</span>
                                <span class="hidden sm:inline text-zinc-500 dark:text-[#85858b]">Slot-locked &middot; PDF Rx</span>
                            </div>
                        </div>

                        {{-- Preview Body --}}
                        <div class="p-4 sm:p-6 space-y-5">
                            {{-- 4-Stat Telemetry Strip --}}
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                <div class="bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                    <p class="text-[12px] text-zinc-500 dark:text-[#85858b]">Active specialists</p>
                                    <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">
                                        24 <span class="text-[13px] font-mono text-zinc-500 dark:text-[#85858b]">doctors</span>
                                    </p>
                                    <p class="mt-2 text-[12px] font-mono text-[#15803d] dark:text-[#4cc38a]">8 departments</p>
                                </div>

                                <div class="bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                    <p class="text-[12px] text-zinc-500 dark:text-[#85858b]">Morning shift slots</p>
                                    <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">
                                        18 <span class="text-[13px] font-mono text-zinc-500 dark:text-[#85858b]">open</span>
                                    </p>
                                    <p class="mt-2 text-[12px] font-mono text-zinc-500 dark:text-[#85858b]">30 min intervals</p>
                                </div>

                                <div class="bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                    <p class="text-[12px] text-zinc-500 dark:text-[#85858b]">Consultation fee</p>
                                    <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-[#0f766e] dark:text-[#2dd4bf] tabular-nums">
                                        ৳800<span class="text-[13px] font-mono text-zinc-500 dark:text-[#85858b]">.00</span>
                                    </p>
                                    <p class="mt-2 text-[12px] font-mono text-zinc-500 dark:text-[#85858b]">Instant invoice</p>
                                </div>

                                <div class="bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                    <p class="text-[12px] text-zinc-500 dark:text-[#85858b]">Digital Rx issued</p>
                                    <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">
                                        RX-0891
                                    </p>
                                    <p class="mt-2 text-[12px] font-mono text-[#15803d] dark:text-[#4cc38a]">PDF ready</p>
                                </div>
                            </div>

                            {{-- Bottom Split: Weekly Consultation Cadence + Active Consultations & Rx --}}
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                                {{-- Weekly Consultation Cadence --}}
                                <div class="lg:col-span-7 bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4 sm:p-5">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <p class="text-[14px] font-medium text-zinc-900 dark:text-[#ededed]">Consultation volume</p>
                                            <p class="text-[12px] text-zinc-500 dark:text-[#85858b]">7-day completed visits</p>
                                        </div>
                                        <span id="preview-bar-readout" class="text-[12px] font-mono tabular-nums text-[#0f766e] dark:text-[#2dd4bf]">Today &middot; 28 visits</span>
                                    </div>
                                    <div class="h-36 flex items-end gap-2 sm:gap-3 pt-4 border-b border-zinc-900/10 dark:border-white/[0.08] pb-2" id="preview-cadence-bars">
                                        @php
                                            $previewBars = [
                                                ['day' => 'Mon', 'h' => 58, 'visits' => 22, 'active' => false],
                                                ['day' => 'Tue', 'h' => 74, 'visits' => 26, 'active' => false],
                                                ['day' => 'Wed', 'h' => 46, 'visits' => 17, 'active' => false],
                                                ['day' => 'Thu', 'h' => 66, 'visits' => 24, 'active' => false],
                                                ['day' => 'Fri', 'h' => 38, 'visits' => 14, 'active' => false],
                                                ['day' => 'Sat', 'h' => 52, 'visits' => 19, 'active' => false],
                                                ['day' => 'Sun', 'h' => 82, 'visits' => 28, 'active' => true],
                                            ];
                                        @endphp
                                        @foreach ($previewBars as $bar)
                                            <button type="button"
                                                    data-day="{{ $bar['day'] }}"
                                                    data-visits="{{ $bar['visits'] }}"
                                                    class="preview-bar-btn flex-1 flex flex-col items-center justify-end h-full gap-1.5 cursor-pointer group focus:outline-none">
                                                <div class="w-full flex items-end justify-center flex-1">
                                                    <div class="preview-bar-fill w-full max-w-[36px] rounded-t transition-colors duration-150 {{ $bar['active'] ? 'bg-[#0f766e] dark:bg-[#14b8a6]' : 'bg-zinc-300 dark:bg-[#2a2a2e] group-hover:bg-zinc-400 dark:group-hover:bg-[#3a3a40]' }}"
                                                         style="height: {{ $bar['h'] }}%"></div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                    <div class="flex items-center gap-2 sm:gap-3 pt-2">
                                        @foreach ($previewBars as $bar)
                                            <div class="flex-1 text-center text-[11px] font-mono {{ $bar['active'] ? 'text-zinc-900 dark:text-[#ededed]' : 'text-zinc-500 dark:text-[#85858b]' }}">
                                                {{ $bar['day'] }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Recent Appointments & Prescriptions --}}
                                <div class="lg:col-span-5 bg-[#f6f5f1] dark:bg-[#141415] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4 sm:p-5 flex flex-col justify-between">
                                    <div class="flex items-center justify-between mb-3">
                                        <p class="text-[14px] font-medium text-zinc-900 dark:text-[#ededed]">Today's schedule</p>
                                        <span class="text-[12px] font-mono text-zinc-500 dark:text-[#85858b]">3 consultations</span>
                                    </div>
                                    <div class="divide-y divide-zinc-900/10 dark:divide-white/[0.08]">
                                        <div class="py-2.5 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#4cc38a] shrink-0"></span>
                                                <div class="min-w-0">
                                                    <p class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed] truncate">Dr. Nadia Rahman</p>
                                                    <p class="text-[12px] font-mono tabular-nums text-zinc-500 dark:text-[#85858b]">Cardiology &middot; 10:00 AM</p>
                                                </div>
                                            </div>
                                            <div class="text-right font-mono tabular-nums shrink-0">
                                                <p class="text-[13px] text-zinc-900 dark:text-[#ededed]">৳800.00</p>
                                                <p class="text-[11px] text-[#15803d] dark:text-[#4cc38a]">Confirmed</p>
                                            </div>
                                        </div>

                                        <div class="py-2.5 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#60a5fa] shrink-0"></span>
                                                <div class="min-w-0">
                                                    <p class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed] truncate">Dr. Farhan Ahmed</p>
                                                    <p class="text-[12px] font-mono tabular-nums text-zinc-500 dark:text-[#85858b]">Neurology &middot; 11:30 AM</p>
                                                </div>
                                            </div>
                                            <div class="text-right font-mono tabular-nums shrink-0">
                                                <p class="text-[13px] text-zinc-900 dark:text-[#ededed]">RX-0891</p>
                                                <p class="text-[11px] text-[#0f766e] dark:text-[#2dd4bf]">PDF Ready</p>
                                            </div>
                                        </div>

                                        <div class="py-2.5 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#f59e0b] shrink-0"></span>
                                                <div class="min-w-0">
                                                    <p class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed] truncate">Dr. Samira Chowdhury</p>
                                                    <p class="text-[12px] font-mono tabular-nums text-zinc-500 dark:text-[#85858b]">Pediatrics &middot; 02:00 PM</p>
                                                </div>
                                            </div>
                                            <div class="text-right font-mono tabular-nums shrink-0">
                                                <p class="text-[13px] text-zinc-900 dark:text-[#ededed]">৳650.00</p>
                                                <p class="text-[11px] text-zinc-500 dark:text-[#85858b]">Open slot</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 6-Cell Hairline Capabilities Grid --}}
            <section class="py-20 sm:py-24">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-xl mb-12">
                        <h2 class="text-[28px] sm:text-[34px] font-medium text-zinc-900 dark:text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                            Built for patients, doctors, and clinic teams
                        </h2>
                        <p class="text-[15px] text-zinc-600 dark:text-[#a1a1a6] mt-3 leading-relaxed">
                            Role-separated portals covering scheduling, fee checkout, PDF prescriptions, direct chat, and revenue reporting.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-zinc-900/10 dark:bg-white/[0.08] border border-zinc-900/10 dark:border-white/[0.08] rounded-2xl overflow-hidden">
                        <div class="bg-[#f6f5f1] dark:bg-[#141415] p-6 space-y-3">
                            <svg class="w-[18px] h-[18px] text-zinc-500 dark:text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                            <h3 class="text-[15px] font-medium text-zinc-900 dark:text-[#ededed]">Specialist Directory</h3>
                            <p class="text-[14px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">Browse verified doctors by medical department, specialization, qualification, and consultation fee.</p>
                        </div>

                        <div class="bg-[#f6f5f1] dark:bg-[#141415] p-6 space-y-3">
                            <svg class="w-[18px] h-[18px] text-zinc-500 dark:text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <h3 class="text-[15px] font-medium text-zinc-900 dark:text-[#ededed]">Slot-Locked Scheduling</h3>
                            <p class="text-[14px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">Doctors publish shift blocks that split into fixed-duration slots with transaction-safe booking and rescheduling.</p>
                        </div>

                        <div class="bg-[#f6f5f1] dark:bg-[#141415] p-6 space-y-3">
                            <svg class="w-[18px] h-[18px] text-zinc-500 dark:text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <path d="M2 10h20" />
                            </svg>
                            <h3 class="text-[15px] font-medium text-zinc-900 dark:text-[#ededed]">Checkout &amp; Invoices</h3>
                            <p class="text-[14px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">Process consultation fees in ৳ with instant itemized invoices, printable receipts, and automatic expired-slot refunds.</p>
                        </div>

                        <div class="bg-[#f6f5f1] dark:bg-[#141415] p-6 space-y-3">
                            <svg class="w-[18px] h-[18px] text-zinc-500 dark:text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6M9 13h6M9 17h4" />
                            </svg>
                            <h3 class="text-[15px] font-medium text-zinc-900 dark:text-[#ededed]">Digital PDF Prescriptions</h3>
                            <p class="text-[14px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">Doctors record symptoms, diagnosis, medicine dosages, and follow-up dates into downloadable PDF prescriptions.</p>
                        </div>

                        <div class="bg-[#f6f5f1] dark:bg-[#141415] p-6 space-y-3">
                            <svg class="w-[18px] h-[18px] text-zinc-500 dark:text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            <h3 class="text-[15px] font-medium text-zinc-900 dark:text-[#ededed]">Doctor–Patient Chat</h3>
                            <p class="text-[14px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">Message physicians directly with image and PDF attachments, typing status, and active presence indicators.</p>
                        </div>

                        <div class="bg-[#f6f5f1] dark:bg-[#141415] p-6 space-y-3">
                            <svg class="w-[18px] h-[18px] text-zinc-500 dark:text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M3 3v18h18" />
                                <path d="M7 14l4-4 4 3 5-6" />
                            </svg>
                            <h3 class="text-[15px] font-medium text-zinc-900 dark:text-[#ededed]">Revenue &amp; Audit Logs</h3>
                            <p class="text-[14px] text-zinc-600 dark:text-[#a1a1a6] leading-relaxed">Clinic administrators oversee practitioner verification, department revenue breakdowns, and system audit trails.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-zinc-900/10 dark:border-white/[0.08] bg-[#eeece6] dark:bg-[#0f0f10] py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12px] text-zinc-500 dark:text-[#85858b]">
                <div>
                    <span class="text-zinc-900 dark:text-[#ededed] font-medium">Smart Healthcare</span> &copy; {{ date('Y') }}
                </div>
                <div class="flex items-center gap-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150">Sign in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        </footer>

    </div>

    <script src="{{ asset('js/theme-toggle.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var container = document.getElementById('preview-cadence-bars');
            var readout = document.getElementById('preview-bar-readout');
            if (!container || !readout) return;

            container.addEventListener('click', function (e) {
                var btn = e.target.closest('.preview-bar-btn');
                if (!btn) return;
                container.querySelectorAll('.preview-bar-fill').forEach(function (el) {
                    el.classList.remove('bg-[#0f766e]', 'dark:bg-[#14b8a6]');
                    el.classList.add('bg-zinc-300', 'dark:bg-[#2a2a2e]');
                });
                var fill = btn.querySelector('.preview-bar-fill');
                if (fill) {
                    fill.classList.remove('bg-zinc-300', 'dark:bg-[#2a2a2e]');
                    fill.classList.add('bg-[#0f766e]', 'dark:bg-[#14b8a6]');
                }
                readout.textContent = btn.getAttribute('data-day') + ' \u00B7 ' + btn.getAttribute('data-visits') + ' visits';
            });
        });
    </script>
</body>
</html>
