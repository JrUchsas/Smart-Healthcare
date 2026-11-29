<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Smart Healthcare') }}</title>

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

    <!-- Fonts & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="{{ asset('css/clinical.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <div class="d-flex min-vh-100">
        <!-- Sidebar Navigation -->
        <nav class="sh-sidebar p-3 d-flex flex-column" id="sidebarMenu" aria-label="Primary navigation">
            <div class="d-flex align-items-center justify-content-between px-2 py-2 mb-3">
                <a href="{{ url('/dashboard') }}" class="sh-sidebar-brand">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect width="24" height="24" rx="6" fill="#0f766e" />
                        <path d="M12 6.5V17.5M6.5 12H17.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span>Smart Healthcare</span>
                </a>
                <button class="btn btn-sm btn-outline-secondary d-md-none" id="closeSidebarBtn" type="button" aria-label="Close navigation">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="sh-sidebar-section-label mt-1">Workspace</div>
            <ul class="nav flex-column flex-grow-1">
                @include('layouts.navigation-sidebar')
            </ul>

            <div class="mt-auto pt-3 border-top" style="border-color: var(--sh-border) !important;">
                <div class="px-2 py-1 d-flex align-items-center gap-2 text-muted" style="font-size: 0.75rem;">
                    <span class="sh-status-dot sh-status-dot-positive"></span>
                    <span class="text-capitalize">{{ auth()->user()->user_type ?? 'Member' }} portal</span>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="sh-main">
            <div class="sh-main-inner">
                <!-- Mobile Navigation Bar -->
                <div class="d-flex d-md-none align-items-center justify-content-between mb-3 px-3 py-2 border rounded-3" style="background-color: var(--sh-surface); border-color: var(--sh-border) !important;">
                    <a href="{{ url('/dashboard') }}" class="sh-sidebar-brand">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect width="24" height="24" rx="6" fill="#0f766e" />
                            <path d="M12 6.5V17.5M6.5 12H17.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <span>Smart Healthcare</span>
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="sh-theme-btn" style="width: 34px; height: 34px; padding: 0;" data-theme-toggle aria-label="Toggle theme">
                            <i class="bi bi-sun" data-theme-icon="sun" style="display: none;"></i>
                            <i class="bi bi-moon" data-theme-icon="moon"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1" id="toggleSidebarBtn" type="button">
                            <i class="bi bi-list"></i>
                            <span>Menu</span>
                        </button>
                    </div>
                </div>

                <!-- Top Header Navbar -->
                <header class="sh-topbar d-flex justify-content-between align-items-center gap-3">
                    <div class="min-w-0">
                        <h4 class="mb-0 fw-semibold" style="font-size: 1.375rem; letter-spacing: -0.015em;">@yield('page_title', 'Dashboard')</h4>
                        <div class="text-muted d-none d-sm-block" style="font-size: 0.8125rem; margin-top: 2px;">
                            {{ now()->format('l, d M Y') }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <button type="button" class="sh-theme-btn d-none d-md-inline-flex" data-theme-toggle aria-label="Toggle theme">
                            <i class="bi bi-sun" data-theme-icon="sun" style="display: none;"></i>
                            <i class="bi bi-moon" data-theme-icon="moon"></i>
                            <span data-theme-label>Dark</span>
                        </button>

                        @if(!auth()->user()->hasRole('Admin') && auth()->user()->user_type !== 'admin')
                            @php
                                $unreadNotificationsCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                            @endphp
                            <a href="{{ route('notifications.index') }}"
                               class="btn btn-outline-secondary position-relative d-inline-flex align-items-center justify-content-center"
                               style="width: 36px; height: 36px; padding: 0;"
                               title="View Notifications"
                               aria-label="View Notifications">
                                <i class="bi bi-bell" style="font-size: 1rem;"></i>
                                @if($unreadNotificationsCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger sh-mono" style="font-size: 0.65rem;">
                                        {{ $unreadNotificationsCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2"
                                    style="height: 36px; padding: 0 0.75rem;"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <span class="sh-avatar" style="width: 22px; height: 22px; border-radius: 5px; font-size: 0.7rem;">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </span>
                                <span class="fw-medium">{{ auth()->user()->name }}</span>
                                <span class="text-muted d-none d-sm-inline text-capitalize" style="font-size: 0.75rem;">{{ auth()->user()->user_type }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end mt-2">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person text-muted"></i>
                                        <span>Profile Settings</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </header>

                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-check-circle"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Page Main Section -->
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts: jQuery, Bootstrap 5, Chart.js, DataTables, SweetAlert2, Flatpickr -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="{{ asset('js/theme-toggle.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            flatpickr('input[type="date"]', {
                dateFormat: 'Y-m-d',
                allowInput: true,
                disableMobile: false,
            });

            const sidebar = document.getElementById('sidebarMenu');
            const overlay = document.getElementById('mobileOverlay');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('show');
                if (overlay) overlay.classList.add('show');
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (overlay) overlay.classList.remove('show');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
        });
    </script>

    @stack('scripts')
</body>
</html>
