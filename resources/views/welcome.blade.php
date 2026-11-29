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

                    {{-- Rising Product Preview Window (Mirrors Actual Application) --}}
                    <div class="mt-12 sm:mt-16 rounded-t-2xl border border-b-0 border-zinc-900/10 dark:border-white/[0.08] bg-white dark:bg-[#19191b] shadow-[0_20px_56px_rgba(24,24,27,0.08)] dark:shadow-[0_24px_64px_rgba(0,0,0,0.6)] overflow-hidden">
                        {{-- Window Chrome + Portal Switcher --}}
                        <div class="min-h-11 px-4 sm:px-5 py-2 border-b border-zinc-900/10 dark:border-white/[0.08] bg-[#eeece6] dark:bg-[#0f0f10] flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2 text-[12px] font-mono text-zinc-500 dark:text-[#85858b]">
                                <span class="w-2 h-2 rounded-full bg-[#0f766e] dark:bg-[#2dd4bf]"></span>
                                <span>Smart Healthcare</span>
                                <span class="opacity-50">/</span>
                                <span id="preview-breadcrumb" class="text-zinc-700 dark:text-[#a1a1a6]">Patient portal</span>
                            </div>

                            <div class="inline-flex items-center p-0.5 rounded-lg bg-[#e8e5dd] dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08]" role="tablist" aria-label="Preview portal view">
                                <button type="button" data-portal-tab="patient" class="preview-portal-tab px-2.5 py-1 rounded-md text-[12px] font-medium bg-white dark:bg-[#232325] text-zinc-900 dark:text-[#ededed] transition-colors duration-150 cursor-pointer">
                                    Patient
                                </button>
                                <button type="button" data-portal-tab="doctor" class="preview-portal-tab px-2.5 py-1 rounded-md text-[12px] font-medium text-zinc-600 dark:text-[#85858b] hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150 cursor-pointer">
                                    Doctor
                                </button>
                                <button type="button" data-portal-tab="admin" class="preview-portal-tab px-2.5 py-1 rounded-md text-[12px] font-medium text-zinc-600 dark:text-[#85858b] hover:text-zinc-900 dark:hover:text-[#ededed] transition-colors duration-150 cursor-pointer">
                                    Admin
                                </button>
                            </div>
                        </div>

                        {{-- App Shell Replica: Left Sidebar + Main Workspace --}}
                        <div class="flex flex-col lg:flex-row bg-[#f6f5f1] dark:bg-[#141415]">

                            {{-- Actual Sidebar Replica --}}
                            <aside class="hidden lg:flex lg:w-56 shrink-0 flex-col justify-between bg-[#eeece6] dark:bg-[#0f0f10] border-r border-zinc-900/10 dark:border-white/[0.08] p-3.5">
                                <div>
                                    <div class="px-2 py-1.5 mb-2 flex items-center gap-2 text-[13px] font-medium text-zinc-900 dark:text-[#ededed]">
                                        <svg width="16" height="16" class="w-4 h-4 text-[#0f766e] dark:text-[#2dd4bf] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 12h4l2.5-6 4 12 2.5-6h5" />
                                        </svg>
                                        <span>Smart Healthcare</span>
                                    </div>
                                    <div class="px-2 mt-3 mb-1.5 text-[11px] font-medium text-zinc-500 dark:text-[#85858b]">Workspace</div>

                                    {{-- Patient Nav --}}
                                    <ul class="space-y-0.5 text-[12px]" data-portal-nav="patient">
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md bg-[#e8e5dd] dark:bg-[#232325] border border-zinc-900/10 dark:border-white/[0.08] text-zinc-900 dark:text-[#ededed] font-medium">
                                            <i class="bi bi-speedometer2 text-[#0f766e] dark:text-[#2dd4bf]"></i><span>Dashboard</span>
                                        </li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-search"></i><span>Find Doctor</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-calendar2-check"></i><span>My Appointments</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-file-medical"></i><span>My Prescriptions</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-chat-dots"></i><span>Messages &amp; Chat</span></li>
                                    </ul>

                                    {{-- Doctor Nav --}}
                                    <ul class="hidden space-y-0.5 text-[12px]" data-portal-nav="doctor">
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md bg-[#e8e5dd] dark:bg-[#232325] border border-zinc-900/10 dark:border-white/[0.08] text-zinc-900 dark:text-[#ededed] font-medium">
                                            <i class="bi bi-speedometer2 text-[#0f766e] dark:text-[#2dd4bf]"></i><span>Dashboard</span>
                                        </li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-calendar-range"></i><span>Schedules &amp; Availability</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-check2-all"></i><span>Completed Consultations</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-chat-dots"></i><span>Messages &amp; Chat</span></li>
                                    </ul>

                                    {{-- Admin Nav --}}
                                    <ul class="hidden space-y-0.5 text-[12px]" data-portal-nav="admin">
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md bg-[#e8e5dd] dark:bg-[#232325] border border-zinc-900/10 dark:border-white/[0.08] text-zinc-900 dark:text-[#ededed] font-medium">
                                            <i class="bi bi-speedometer2 text-[#0f766e] dark:text-[#2dd4bf]"></i><span>Dashboard</span>
                                        </li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-hospital"></i><span>Departments</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-person-badge"></i><span>Doctors</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-clock-history"></i><span>Appointment History</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-graph-up-arrow"></i><span>Revenue Reports</span></li>
                                        <li class="flex items-center gap-2 px-2.5 py-1.5 rounded-md text-zinc-600 dark:text-[#85858b]"><i class="bi bi-journal-text"></i><span>Activity Logs</span></li>
                                    </ul>
                                </div>

                                <div class="pt-3 border-t border-zinc-900/10 dark:border-white/[0.08] px-2 flex items-center gap-2 text-[11px] text-zinc-500 dark:text-[#85858b]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#4cc38a]"></span>
                                    <span id="preview-sidebar-role">Patient portal</span>
                                </div>
                            </aside>

                            {{-- Actual Main Workspace Replica --}}
                            <div class="flex-1 p-4 sm:p-6 space-y-5 min-w-0">

                                {{-- Top Header Inside App --}}
                                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-zinc-900/10 dark:border-white/[0.08]">
                                    <div>
                                        <h2 id="preview-page-title" class="text-[17px] sm:text-[19px] font-medium text-zinc-900 dark:text-[#ededed] tracking-[-0.015em]">
                                            Patient Health Portal &amp; Overview
                                        </h2>
                                        <p class="text-[12px] text-zinc-500 dark:text-[#85858b] mt-0.5 font-mono">
                                            {{ now()->format('l, d M Y') }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] text-zinc-600 dark:text-[#a1a1a6] relative">
                                            <i class="bi bi-bell text-[13px]"></i>
                                            <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-[#e5484d] text-white text-[9px] font-mono flex items-center justify-center">2</span>
                                        </span>
                                        <span class="inline-flex items-center gap-2 h-8 px-2.5 rounded-lg bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] text-[12px] text-zinc-800 dark:text-[#ededed]">
                                            <span id="preview-user-avatar" class="w-5 h-5 rounded bg-[#e8e5dd] dark:bg-[#232325] text-[10px] font-mono flex items-center justify-center">T</span>
                                            <span id="preview-user-name" class="font-medium">Tariqul Islam</span>
                                            <span id="preview-user-role" class="text-zinc-500 dark:text-[#85858b] hidden sm:inline">Patient</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- ═══ PANEL 1: PATIENT DASHBOARD (Actual patient/dashboard.blade.php) ═══ --}}
                                <div class="space-y-5" data-portal-panel="patient">
                                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Upcoming appointments</span>
                                                <i class="bi bi-calendar2-check text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">2</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Pending and confirmed</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Completed visits</span>
                                                <i class="bi bi-patch-check text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">4</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">With issued prescriptions</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Doctors visited</span>
                                                <i class="bi bi-person-badge text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">3</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Specialists consulted</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Total spent</span>
                                                <i class="bi bi-credit-card text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-[#0f766e] dark:text-[#2dd4bf] tabular-nums">৳3,250.00</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Paid consultation fees</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                                        <div class="lg:col-span-7 bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl overflow-hidden">
                                            <div class="px-4 py-3 border-b border-zinc-900/10 dark:border-white/[0.08] flex items-center justify-between">
                                                <span class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed]">My Upcoming Appointments</span>
                                                <span class="text-[11px] font-medium px-2.5 py-1 rounded border border-zinc-900/10 dark:border-white/[0.08] text-zinc-600 dark:text-[#a1a1a6]">View All</span>
                                            </div>
                                            <div class="divide-y divide-zinc-900/10 dark:divide-white/[0.08] text-[12px]">
                                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-mono text-[11px] text-zinc-500 dark:text-[#85858b]">APT-2026-0418</span>
                                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-[#4cc38a]/15 text-[#15803d] dark:text-[#4cc38a]">Confirmed</span>
                                                        </div>
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed] mt-1 truncate">Dr. Nadia Rahman &middot; Cardiology</p>
                                                        <p class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">02 Dec 2026 &middot; 10:00 AM – 10:30 AM</p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded border border-zinc-900/15 dark:border-white/[0.08] text-[11px] font-medium text-zinc-700 dark:text-[#ededed] shrink-0">Invoice</span>
                                                </div>
                                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-mono text-[11px] text-zinc-500 dark:text-[#85858b]">APT-2026-0421</span>
                                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-[#f59e0b]/15 text-[#a16207] dark:text-[#f59e0b]">Pending</span>
                                                        </div>
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed] mt-1 truncate">Dr. Farhan Ahmed &middot; Neurology</p>
                                                        <p class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">04 Dec 2026 &middot; 03:30 PM – 04:00 PM</p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded bg-[#18181b] dark:bg-[#ededed] text-white dark:text-[#141415] text-[11px] font-medium shrink-0">Pay Now</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="lg:col-span-5 bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4 flex flex-col justify-between gap-4">
                                            <div>
                                                <div class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed] pb-3 border-b border-zinc-900/10 dark:border-white/[0.08]">Account &amp; Profile Settings</div>
                                                <div class="flex items-center gap-3 pt-3">
                                                    <div class="w-10 h-10 rounded-lg bg-[#e8e5dd] dark:bg-[#232325] border border-zinc-900/10 dark:border-white/[0.08] font-mono text-[13px] flex items-center justify-center text-zinc-900 dark:text-[#ededed]">T</div>
                                                    <div class="min-w-0">
                                                        <p class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed] truncate">Tariqul Islam</p>
                                                        <p class="text-[12px] text-zinc-500 dark:text-[#85858b] truncate">tariqul@example.com</p>
                                                    </div>
                                                </div>
                                                <p class="text-[12px] text-zinc-600 dark:text-[#a1a1a6] mt-3 leading-relaxed">
                                                    Keep your contact details, blood group, and emergency contact current for attending physicians.
                                                </p>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <span class="text-center py-1.5 rounded-lg border border-zinc-900/15 dark:border-white/[0.08] text-[12px] font-medium text-zinc-700 dark:text-[#ededed]">Edit Profile</span>
                                                <span class="text-center py-1.5 rounded-lg bg-[#18181b] dark:bg-[#ededed] text-white dark:text-[#141415] text-[12px] font-medium">Find Doctor</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- ═══ PANEL 2: DOCTOR DASHBOARD (Actual doctor/dashboard.blade.php) ═══ --}}
                                <div class="hidden space-y-5" data-portal-panel="doctor">
                                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Today's appointments</span>
                                                <i class="bi bi-calendar-event text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">5</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Scheduled consultations</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Completed today</span>
                                                <i class="bi bi-check2-circle text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">3</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Prescriptions issued</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Total patients</span>
                                                <i class="bi bi-people text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">48</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Patients treated</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Monthly earnings</span>
                                                <i class="bi bi-wallet2 text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-[#0f766e] dark:text-[#2dd4bf] tabular-nums">৳38,400.00</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Paid consultations</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                                        <div class="lg:col-span-7 bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl overflow-hidden">
                                            <div class="px-4 py-3 border-b border-zinc-900/10 dark:border-white/[0.08] flex items-center justify-between">
                                                <span class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed]">Today's Consultation Schedule</span>
                                                <span class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">{{ now()->format('d M Y') }}</span>
                                            </div>
                                            <div class="divide-y divide-zinc-900/10 dark:divide-white/[0.08] text-[12px]">
                                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-mono text-[11px] text-zinc-500 dark:text-[#85858b]">APT-2026-0415</span>
                                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-[#4cc38a]/15 text-[#15803d] dark:text-[#4cc38a]">Paid</span>
                                                        </div>
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed] mt-1">Anika Tabassum</p>
                                                        <p class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">09:30 AM – 10:00 AM</p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded border border-[#4cc38a]/30 text-[#15803d] dark:text-[#4cc38a] text-[11px] font-medium shrink-0">View Rx</span>
                                                </div>
                                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-mono text-[11px] text-zinc-500 dark:text-[#85858b]">APT-2026-0418</span>
                                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-[#4cc38a]/15 text-[#15803d] dark:text-[#4cc38a]">Paid</span>
                                                        </div>
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed] mt-1">Tariqul Islam</p>
                                                        <p class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">10:00 AM – 10:30 AM</p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded bg-[#18181b] dark:bg-[#ededed] text-white dark:text-[#141415] text-[11px] font-medium shrink-0">Prescribe</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="lg:col-span-5 bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4 flex flex-col justify-between gap-4">
                                            <div>
                                                <div class="flex items-center justify-between pb-3 border-b border-zinc-900/10 dark:border-white/[0.08]">
                                                    <span class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed]">Upcoming Practice Shifts</span>
                                                    <span class="px-2 py-0.5 rounded bg-[#18181b] dark:bg-[#ededed] text-white dark:text-[#141415] text-[11px] font-medium">+ Add Shift</span>
                                                </div>
                                                <div class="divide-y divide-zinc-900/10 dark:divide-white/[0.08] text-[12px]">
                                                    <div class="py-2.5 flex items-center justify-between">
                                                        <div>
                                                            <p class="font-medium text-zinc-900 dark:text-[#ededed]">02 Dec 2026</p>
                                                            <p class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">09:00 AM – 01:00 PM</p>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded font-mono text-[11px] bg-[#0f766e]/10 text-[#0f766e] dark:text-[#2dd4bf]">6 / 8 Booked</span>
                                                    </div>
                                                    <div class="py-2.5 flex items-center justify-between">
                                                        <div>
                                                            <p class="font-medium text-zinc-900 dark:text-[#ededed]">03 Dec 2026</p>
                                                            <p class="text-[11px] font-mono text-zinc-500 dark:text-[#85858b]">04:00 PM – 08:00 PM</p>
                                                        </div>
                                                        <span class="px-2 py-0.5 rounded font-mono text-[11px] bg-[#0f766e]/10 text-[#0f766e] dark:text-[#2dd4bf]">3 / 8 Booked</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <span class="text-center py-1.5 rounded-lg border border-zinc-900/15 dark:border-white/[0.08] text-[12px] font-medium text-zinc-700 dark:text-[#ededed]">View All Shifts</span>
                                                <span class="text-center py-1.5 rounded-lg border border-zinc-900/15 dark:border-white/[0.08] text-[12px] font-medium text-zinc-700 dark:text-[#ededed]">History</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- ═══ PANEL 3: ADMIN DASHBOARD (Actual admin/dashboard.blade.php) ═══ --}}
                                <div class="hidden space-y-5" data-portal-panel="admin">
                                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Total doctors</span>
                                                <i class="bi bi-person-badge text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">18</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Registered practitioners</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6] inline-flex items-center gap-1.5">Pending approvals <span class="w-1.5 h-1.5 rounded-full bg-[#f59e0b]"></span></span>
                                                <i class="bi bi-hourglass-split text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">2</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Awaiting verification</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Total patients</span>
                                                <i class="bi bi-people text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-zinc-900 dark:text-[#ededed] tabular-nums">214</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">Active patient accounts</p>
                                        </div>
                                        <div class="bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl p-4">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[12px] text-zinc-600 dark:text-[#a1a1a6]">Total revenue</span>
                                                <i class="bi bi-arrow-up-right text-[13px] text-zinc-400 dark:text-[#85858b]"></i>
                                            </div>
                                            <p class="mt-2 text-[24px] font-medium leading-none text-[#0f766e] dark:text-[#2dd4bf] tabular-nums">৳148,200.00</p>
                                            <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-[#85858b]">View financial ledger</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                                        <div class="lg:col-span-7 bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl overflow-hidden">
                                            <div class="px-4 py-3 border-b border-zinc-900/10 dark:border-white/[0.08] flex items-center justify-between">
                                                <span class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed]">Recent Appointments Monitor</span>
                                                <span class="text-[11px] font-medium px-2.5 py-1 rounded border border-zinc-900/10 dark:border-white/[0.08] text-zinc-600 dark:text-[#a1a1a6]">View History</span>
                                            </div>
                                            <div class="divide-y divide-zinc-900/10 dark:divide-white/[0.08] text-[12px]">
                                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                                    <div>
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed]">Tariqul Islam</p>
                                                        <p class="text-[11px] text-zinc-500 dark:text-[#85858b]">Dr. Nadia Rahman &middot; Cardiology</p>
                                                    </div>
                                                    <div class="text-right font-mono tabular-nums">
                                                        <p class="text-zinc-900 dark:text-[#ededed]">৳800.00</p>
                                                        <span class="text-[10px] text-[#15803d] dark:text-[#4cc38a]">Confirmed &middot; Paid</span>
                                                    </div>
                                                </div>
                                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                                    <div>
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed]">Mehedi Hasan</p>
                                                        <p class="text-[11px] text-zinc-500 dark:text-[#85858b]">Dr. Samira Chowdhury &middot; Pediatrics</p>
                                                    </div>
                                                    <div class="text-right font-mono tabular-nums">
                                                        <p class="text-zinc-900 dark:text-[#ededed]">৳650.00</p>
                                                        <span class="text-[10px] text-[#0284c7] dark:text-[#60a5fa]">Completed &middot; Paid</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="lg:col-span-5 bg-white dark:bg-[#19191b] border border-zinc-900/10 dark:border-white/[0.08] rounded-xl overflow-hidden">
                                            <div class="px-4 py-3 border-b border-zinc-900/10 dark:border-white/[0.08] flex items-center justify-between">
                                                <span class="text-[13px] font-medium text-zinc-900 dark:text-[#ededed]">Doctor Approval Queue</span>
                                                <span class="text-[11px] font-medium px-2.5 py-1 rounded border border-zinc-900/10 dark:border-white/[0.08] text-zinc-600 dark:text-[#a1a1a6]">Manage All</span>
                                            </div>
                                            <div class="divide-y divide-zinc-900/10 dark:divide-white/[0.08] text-[12px]">
                                                <div class="px-4 py-3 flex items-center justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed] truncate">Dr. Mahbub Karim</p>
                                                        <p class="text-[11px] text-zinc-500 dark:text-[#85858b] font-mono">MBBS, FCPS</p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded bg-[#18181b] dark:bg-[#ededed] text-white dark:text-[#141415] text-[11px] font-medium shrink-0">Review &amp; Assign</span>
                                                </div>
                                                <div class="px-4 py-3 flex items-center justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <p class="font-medium text-zinc-900 dark:text-[#ededed] truncate">Dr. Nusrat Jahan</p>
                                                        <p class="text-[11px] text-zinc-500 dark:text-[#85858b] font-mono">MBBS, MD</p>
                                                    </div>
                                                    <span class="px-2.5 py-1 rounded bg-[#18181b] dark:bg-[#ededed] text-white dark:text-[#141415] text-[11px] font-medium shrink-0">Review &amp; Assign</span>
                                                </div>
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
            var meta = {
                patient: {
                    breadcrumb: 'Patient portal',
                    sidebarRole: 'Patient portal',
                    title: 'Patient Health Portal & Overview',
                    avatar: 'T',
                    name: 'Tariqul Islam',
                    role: 'Patient'
                },
                doctor: {
                    breadcrumb: 'Doctor portal',
                    sidebarRole: 'Doctor portal',
                    title: 'Doctor Portal & Practice Overview',
                    avatar: 'N',
                    name: 'Dr. Nadia Rahman',
                    role: 'Doctor'
                },
                admin: {
                    breadcrumb: 'Admin portal',
                    sidebarRole: 'Admin portal',
                    title: 'Admin Overview & Control Center',
                    avatar: 'A',
                    name: 'Clinic Admin',
                    role: 'Admin'
                }
            };

            document.querySelectorAll('[data-portal-tab]').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var target = tab.getAttribute('data-portal-tab');
                    var info = meta[target];
                    if (!info) return;

                    document.querySelectorAll('[data-portal-tab]').forEach(function (btn) {
                        var isActive = btn.getAttribute('data-portal-tab') === target;
                        btn.classList.toggle('bg-white', isActive);
                        btn.classList.toggle('dark:bg-[#232325]', isActive);
                        btn.classList.toggle('text-zinc-900', isActive);
                        btn.classList.toggle('dark:text-[#ededed]', isActive);
                        btn.classList.toggle('text-zinc-600', !isActive);
                        btn.classList.toggle('dark:text-[#85858b]', !isActive);
                    });

                    document.querySelectorAll('[data-portal-nav]').forEach(function (nav) {
                        nav.classList.toggle('hidden', nav.getAttribute('data-portal-nav') !== target);
                    });

                    document.querySelectorAll('[data-portal-panel]').forEach(function (panel) {
                        panel.classList.toggle('hidden', panel.getAttribute('data-portal-panel') !== target);
                    });

                    document.getElementById('preview-breadcrumb').textContent = info.breadcrumb;
                    document.getElementById('preview-sidebar-role').textContent = info.sidebarRole;
                    document.getElementById('preview-page-title').textContent = info.title;
                    document.getElementById('preview-user-avatar').textContent = info.avatar;
                    document.getElementById('preview-user-name').textContent = info.name;
                    document.getElementById('preview-user-role').textContent = info.role;
                });
            });
        });
    </script>
</body>
</html>
