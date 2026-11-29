@extends('layouts.dashboard-layout')

@section('title', 'Patient Dashboard')
@section('page_title', 'Patient Health Portal & Overview')

@section('content')
    <!-- Statistics Overview -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Upcoming appointments</span>
                    <span class="sh-stat-icon"><i class="bi bi-calendar2-check"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['upcoming_appointments_count'] ?? 0 }}</div>
                <div class="sh-stat-meta">Pending and confirmed</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Completed visits</span>
                    <span class="sh-stat-icon"><i class="bi bi-patch-check"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['completed_appointments_count'] ?? 0 }}</div>
                <div class="sh-stat-meta">With issued prescriptions</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Doctors visited</span>
                    <span class="sh-stat-icon"><i class="bi bi-person-badge"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['total_doctors_visited'] ?? 0 }}</div>
                <div class="sh-stat-meta">Specialists consulted</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Total spent</span>
                    <span class="sh-stat-icon"><i class="bi bi-credit-card"></i></span>
                </div>
                <div class="sh-stat-value mt-2" style="color: var(--sh-accent-text);">৳{{ number_format($stats['total_spent'] ?? 0, 2) }}</div>
                <div class="sh-stat-meta">Paid consultation fees</div>
            </div>
        </div>
    </div>

    <!-- Active Patient Modules Grid -->
    <div class="row g-4 mb-4">
        <!-- Upcoming Appointments -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-event"></i>
                        <span>My Upcoming Appointments</span>
                    </h6>
                    <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary btn-sm">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Ref</th>
                                    <th>Doctor</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($upcomingAppointments as $apt)
                                    <tr>
                                        <td class="ps-4"><span class="sh-mono fw-medium" style="font-size: 0.8125rem;">{{ $apt->appointment_number }}</span></td>
                                        <td>
                                            <div class="fw-medium">{{ \Illuminate\Support\Str::startsWith($apt->doctor?->user?->name, 'Dr.') ? $apt->doctor?->user?->name : 'Dr. '.$apt->doctor?->user?->name }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $apt->doctor?->department?->name ?? 'General Medical' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-medium sh-figure">{{ $apt->appointment_date ? $apt->appointment_date->format('d M Y') : 'N/A' }}</div>
                                            @if($apt->slot)
                                                <div class="text-muted sh-mono" style="font-size: 0.75rem;">{{ \Carbon\Carbon::parse($apt->slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($apt->slot->end_time)->format('h:i A') }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($apt->status === 'confirmed')
                                                <span class="badge bg-success-subtle">Confirmed</span>
                                            @elseif($apt->status === 'completed')
                                                <span class="badge bg-info-subtle">Completed</span>
                                            @else
                                                <span class="badge bg-warning-subtle">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($apt->payment_status === 'unpaid' && $apt->status !== 'cancelled')
                                                <a href="{{ route('patient.payments.checkout', $apt) }}" class="btn btn-primary btn-sm" title="Pay Consultation Fee">
                                                    Pay Now
                                                </a>
                                            @elseif($apt->invoice)
                                                <a href="{{ route('patient.invoices.show', $apt->invoice) }}" class="btn btn-outline-secondary btn-sm" title="View Invoice">
                                                    Invoice
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            <p class="mb-3">You have no upcoming appointments.</p>
                                            <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm">Book Appointment Now</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Profile -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-person"></i>
                        <span>Account & Profile Settings</span>
                    </h6>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: var(--sh-border) !important;">
                            <div class="sh-avatar sh-avatar-lg">
                                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h6 class="mb-1 fw-semibold text-truncate">{{ auth()->user()->name }}</h6>
                                <p class="text-muted mb-0 text-truncate" style="font-size: 0.8125rem;">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <p class="text-secondary mb-4" style="font-size: 0.875rem;">
                            Keep your contact details, blood group, and emergency contact current for attending physicians.
                        </p>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                            Edit Account Profile
                        </a>
                        <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary">
                            Find Doctor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
