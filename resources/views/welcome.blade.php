<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Smart Healthcare Management & Online Doctor Appointment System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/clinical.css') }}" rel="stylesheet">

    <style>
        .sh-landing-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--sh-bg);
            color: var(--sh-text);
        }

        .sh-landing-nav {
            border-bottom: 1px solid var(--sh-border);
            background-color: var(--sh-bg);
        }

        .sh-hero-section {
            flex: 1 1 auto;
            display: flex;
            align-items: center;
            padding: 3rem 0;
        }

        .sh-hero-title {
            font-size: clamp(2.25rem, 4.2vw, 3.5rem);
            line-height: 1.06;
            font-weight: 500;
            letter-spacing: -0.025em;
            color: var(--sh-text);
            margin-bottom: 1.25rem;
        }

        .sh-hero-subhead {
            font-size: 1.125rem;
            line-height: 1.65rem;
            font-weight: 400;
            color: var(--sh-text-secondary);
            max-width: 34rem;
            margin-bottom: 2rem;
        }

        .sh-hero-meta {
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--sh-border);
            display: flex;
            flex-wrap: wrap;
            gap: 1.25rem 2rem;
            font-size: 0.875rem;
            color: var(--sh-text-secondary);
        }

        .sh-preview-frame {
            background-color: var(--sh-raised);
            border: 1px solid var(--sh-border);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 12px 32px rgba(24, 24, 27, 0.06);
        }

        .sh-preview-card {
            background-color: var(--sh-surface);
            border: 1px solid var(--sh-border);
            border-radius: 10px;
            overflow: hidden;
        }

        .sh-slot-chip {
            font-family: var(--sh-font-mono);
            font-size: 0.75rem;
            padding: 0.45rem 0.65rem;
            border-radius: 6px;
            border: 1px solid var(--sh-border-strong);
            background-color: var(--sh-surface);
            color: var(--sh-text-secondary);
            text-align: center;
        }

        .sh-slot-chip.is-selected {
            background-color: var(--sh-accent);
            border-color: var(--sh-accent);
            color: #ffffff;
            font-weight: 500;
        }

        .sh-landing-footer {
            border-top: 1px solid var(--sh-border);
            padding: 1.25rem 0;
            font-size: 0.8125rem;
            color: var(--sh-text-muted);
        }

        @keyframes shFadeRise {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sh-enter {
            animation: shFadeRise 380ms var(--sh-ease) both;
        }

        .sh-enter-delayed {
            animation: shFadeRise 420ms var(--sh-ease) 60ms both;
        }
    </style>
</head>
<body>
    <div class="sh-landing-shell">
        {{-- Top Navbar Header --}}
        <nav class="navbar navbar-expand-lg sh-landing-nav py-3">
            <div class="container" style="max-width: 1200px;">
                <a class="sh-sidebar-brand" href="{{ url('/') }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect width="24" height="24" rx="6" fill="#0f766e" />
                        <path d="M12 6.5V17.5M6.5 12H17.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span>Smart Healthcare</span>
                </a>

                <button class="navbar-toggler border" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="ms-auto d-flex align-items-center gap-3 mt-3 mt-lg-0">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-decoration-none fw-medium px-2 py-1" style="color: var(--sh-text-secondary); font-size: 0.875rem;">
                                    Sign in
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        {{-- Hero Body Content --}}
        <main class="sh-hero-section">
            <div class="container" style="max-width: 1200px;">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 sh-enter">
                        <h1 class="sh-hero-title">
                            Specialist appointments and digital prescriptions in one clinic
                        </h1>

                        <p class="sh-hero-subhead">
                            Connect with verified specialists, reserve open consultation slots, complete fee checkout with itemized invoices, receive PDF prescriptions, and message your physician directly.
                        </p>

                        <div class="d-flex flex-wrap align-items-center gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg">
                                    Go to Dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                                        Book appointment
                                    </a>
                                @endif
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">
                                        Sign in to portal
                                    </a>
                                @endif
                            @endauth
                        </div>

                        <div class="sh-hero-meta">
                            <span class="d-inline-flex align-items-center gap-2">
                                <span class="sh-status-dot sh-status-dot-positive"></span>
                                Verified specialist directory
                            </span>
                            <span class="d-inline-flex align-items-center gap-2">
                                <i class="bi bi-calendar-check text-muted"></i>
                                Slot-locked scheduling
                            </span>
                            <span class="d-inline-flex align-items-center gap-2">
                                <i class="bi bi-file-medical text-muted"></i>
                                Downloadable PDF prescriptions
                            </span>
                        </div>
                    </div>

                    {{-- Coded Clinical Preview --}}
                    <div class="col-lg-6 sh-enter-delayed">
                        <div class="sh-preview-frame" aria-label="Clinical booking and prescription preview">
                            <div class="sh-preview-card">
                                {{-- Preview Window Top Bar --}}
                                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="border-color: var(--sh-border) !important;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="sh-status-dot"></span>
                                        <span class="fw-medium" style="font-size: 0.8125rem;">Consultation booking</span>
                                    </div>
                                    <span class="sh-mono text-muted" style="font-size: 0.75rem;">APT-2026-0418</span>
                                </div>

                                <div class="p-4">
                                    {{-- Doctor Summary --}}
                                    <div class="d-flex align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom" style="border-color: var(--sh-border) !important;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="sh-avatar">NR</div>
                                            <div>
                                                <div class="fw-semibold" style="font-size: 0.9375rem;">Dr. Nadia Rahman</div>
                                                <div class="text-muted" style="font-size: 0.8125rem;">Cardiology &middot; MBBS, MD</div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-muted" style="font-size: 0.75rem;">Consultation fee</div>
                                            <div class="fw-semibold sh-figure" style="font-size: 0.9375rem;">৳800.00</div>
                                        </div>
                                    </div>

                                    {{-- Slot Selection Row --}}
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span style="font-size: 0.8125rem; font-weight: 500;">Morning clinic slots</span>
                                            <span class="text-muted sh-mono" style="font-size: 0.75rem;">09:00 – 12:00</span>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <div class="sh-slot-chip">09:30 AM</div>
                                            </div>
                                            <div class="col-4">
                                                <div class="sh-slot-chip is-selected">10:00 AM</div>
                                            </div>
                                            <div class="col-4">
                                                <div class="sh-slot-chip">10:30 AM</div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Prescription Pad Preview --}}
                                    <div class="sh-subtle-box p-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-medium" style="font-size: 0.8125rem;">Digital prescription</span>
                                            <span class="badge bg-success-subtle">Issued &middot; RX-0891</span>
                                        </div>
                                        <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--sh-border) !important; font-size: 0.8125rem;">
                                            <div>
                                                <div class="fw-medium">Amlodipine 5mg</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">1 tablet once daily after breakfast</div>
                                            </div>
                                            <span class="sh-mono text-muted align-self-center" style="font-size: 0.75rem;">30 days</span>
                                        </div>
                                        <div class="d-flex justify-content-between pt-2" style="font-size: 0.8125rem;">
                                            <div>
                                                <div class="fw-medium">Atorvastatin 10mg</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">1 tablet nightly before sleep</div>
                                            </div>
                                            <span class="sh-mono text-muted align-self-center" style="font-size: 0.75rem;">30 days</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- Quiet Footer --}}
        <footer class="sh-landing-footer">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width: 1200px;">
                <span>Smart Healthcare &middot; Patient scheduling, physician consultations, and clinic administration</span>
                <span class="sh-mono" style="font-size: 0.75rem;">Patient &middot; Doctor &middot; Admin</span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
