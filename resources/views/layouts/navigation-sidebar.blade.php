@php
    $user = auth()->user();
    $isAdmin = $user?->hasRole('Admin') || $user?->user_type === 'admin';
    $isDoctor = $user?->hasRole('Doctor') || $user?->user_type === 'doctor';
    $isPatient = $user?->hasRole('Patient') || $user?->user_type === 'patient';
@endphp

{{-- Admin Sidebar Menu --}}
@if($isAdmin)
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
    </li>

    {{-- Departments & Specializations Dropdown --}}
    <li class="nav-item">
        <a class="nav-link justify-content-between {{ request()->routeIs('admin.departments.*') || request()->routeIs('admin.specializations.*') ? 'active' : '' }}"
           href="#departmentsSubmenu"
           data-bs-toggle="collapse"
           role="button"
           aria-expanded="{{ request()->routeIs('admin.departments.*') || request()->routeIs('admin.specializations.*') ? 'true' : 'false' }}">
            <span class="d-flex align-items-center gap-2"><i class="bi bi-hospital"></i><span>Departments</span></span>
            <i class="bi bi-chevron-down" style="font-size: 0.75rem;"></i>
        </a>
        <div class="collapse {{ request()->routeIs('admin.departments.*') || request()->routeIs('admin.specializations.*') ? 'show' : '' }}" id="departmentsSubmenu">
            <ul class="nav flex-column sh-submenu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}" href="{{ route('admin.departments.index') }}">
                        <i class="bi bi-list-task"></i>
                        <span>All Departments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.specializations.*') ? 'active' : '' }}" href="{{ route('admin.specializations.index') }}">
                        <i class="bi bi-patch-check"></i>
                        <span>Specializations</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>

    {{-- Doctors Dropdown --}}
    <li class="nav-item">
        <a class="nav-link justify-content-between {{ request()->routeIs('admin.doctors.*') || request()->routeIs('doctor.schedules.*') ? 'active' : '' }}"
           href="#doctorsSubmenu"
           data-bs-toggle="collapse"
           role="button"
           aria-expanded="{{ request()->routeIs('admin.doctors.*') || request()->routeIs('doctor.schedules.*') ? 'true' : 'false' }}">
            <span class="d-flex align-items-center gap-2"><i class="bi bi-person-badge"></i><span>Doctors</span></span>
            <i class="bi bi-chevron-down" style="font-size: 0.75rem;"></i>
        </a>
        <div class="collapse {{ request()->routeIs('admin.doctors.*') || request()->routeIs('doctor.schedules.*') ? 'show' : '' }}" id="doctorsSubmenu">
            <ul class="nav flex-column sh-submenu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}" href="{{ route('admin.doctors.index') }}">
                        <i class="bi bi-people"></i>
                        <span>All Doctors</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('doctor.schedules.*') ? 'active' : '' }}" href="{{ route('doctor.schedules.index') }}">
                        <i class="bi bi-calendar-range"></i>
                        <span>Doctor Schedules</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="sh-sidebar-section-label">Operations</li>

    {{-- Appointment History --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}">
            <i class="bi bi-clock-history"></i>
            <span>Appointment History</span>
        </a>
    </li>

    {{-- Revenue Reports --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.reports.revenue') ? 'active' : '' }}" href="{{ route('admin.reports.revenue') }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Revenue Reports</span>
        </a>
    </li>

    {{-- Activity Logs --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}" href="{{ route('admin.activity-logs.index') }}">
            <i class="bi bi-journal-text"></i>
            <span>Activity Logs</span>
        </a>
    </li>

    {{-- System Settings --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
            <i class="bi bi-gear"></i>
            <span>System Settings</span>
        </a>
    </li>
@endif

{{-- Doctor Sidebar Menu --}}
@if($isDoctor)
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}" href="{{ route('doctor.dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.schedules.*') ? 'active' : '' }}" href="{{ route('doctor.schedules.index') }}">
            <i class="bi bi-calendar-range"></i>
            <span>Schedules & Availability</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('doctor.consultations.completed') ? 'active' : '' }}" href="{{ route('doctor.consultations.completed') }}">
            <i class="bi bi-check2-all"></i>
            <span>Completed Consultations</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}" href="{{ route('chat.index') }}">
            <i class="bi bi-chat-dots"></i>
            <span>Messages & Chat</span>
        </a>
    </li>
@endif

{{-- Patient Sidebar Menu --}}
@if($isPatient)
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}" href="{{ route('patient.dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('patient.doctors.*') || request()->routeIs('patient.appointments.create') ? 'active' : '' }}" href="{{ route('patient.doctors.search') }}">
            <i class="bi bi-search"></i>
            <span>Find Doctor</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link justify-content-between {{ request()->routeIs('patient.appointments.*') ? 'active' : '' }}"
           href="#appointmentsSubmenu"
           data-bs-toggle="collapse"
           role="button"
           aria-expanded="{{ request()->routeIs('patient.appointments.*') ? 'true' : 'false' }}">
            <span class="d-flex align-items-center gap-2"><i class="bi bi-calendar2-check"></i><span>My Appointments</span></span>
            <i class="bi bi-chevron-down" style="font-size: 0.75rem;"></i>
        </a>
        <div class="collapse {{ request()->routeIs('patient.appointments.*') ? 'show' : '' }}" id="appointmentsSubmenu">
            <ul class="nav flex-column sh-submenu">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('patient.appointments.index') && request('type', 'booked') === 'booked' ? 'active' : '' }}"
                       href="{{ route('patient.appointments.index', ['type' => 'booked']) }}">
                        <i class="bi bi-hourglass-split"></i>
                        <span>Booked Appointments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('patient.appointments.index') && request('type') === 'completed' ? 'active' : '' }}"
                       href="{{ route('patient.appointments.index', ['type' => 'completed']) }}">
                        <i class="bi bi-check2-all"></i>
                        <span>Completed Appointments</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('patient.prescriptions.*') ? 'active' : '' }}" href="{{ route('patient.prescriptions.index') }}">
            <i class="bi bi-file-medical"></i>
            <span>My Prescriptions</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}" href="{{ route('chat.index') }}">
            <i class="bi bi-chat-dots"></i>
            <span>Messages & Chat</span>
        </a>
    </li>
@endif

@hasSection('sidebar_menu')
    @yield('sidebar_menu')
@endif
