@extends('layouts.dashboard-layout')

@section('title', 'Admin Dashboard')
@section('page_title', 'Admin Overview & Control Center')

@section('content')
    <!-- Statistics Section -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Total doctors</span>
                    <span class="sh-stat-icon"><i class="bi bi-person-badge"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['total_doctors'] ?? 0 }}</div>
                <div class="sh-stat-meta">Registered practitioners</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label d-inline-flex align-items-center gap-2">
                        <span>Pending approvals</span>
                        @if(($stats['pending_approvals'] ?? 0) > 0)
                            <span class="sh-status-dot sh-status-dot-warning" title="Needs review"></span>
                        @endif
                    </span>
                    <span class="sh-stat-icon"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['pending_approvals'] ?? 0 }}</div>
                <div class="sh-stat-meta">Awaiting verification</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Total patients</span>
                    <span class="sh-stat-icon"><i class="bi bi-people"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['total_patients'] ?? 0 }}</div>
                <div class="sh-stat-meta">Active patient accounts</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.reports.revenue') }}" class="text-decoration-none d-block h-100">
                <div class="card stat-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="sh-stat-label">Total revenue</span>
                        <span class="sh-stat-icon"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <div class="sh-stat-value mt-2" style="color: var(--sh-accent-text);">৳{{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
                    <div class="sh-stat-meta">View financial ledger</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Active Management Modules Grid -->
    <div class="row g-4 mb-4">
        <!-- Recent Appointments Monitor (LEFT) -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-event"></i>
                        <span>Recent Appointments Monitor</span>
                    </h6>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary btn-sm">
                        View History
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Patient</th>
                                    <th>Doctor</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Fee & Payment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAppointments as $apt)
                                    <tr>
                                        <td class="ps-4">
                                            <a href="{{ route('admin.appointments.show', $apt) }}" class="fw-medium text-decoration-none" style="color: var(--sh-text);">
                                                {{ $apt->patient?->user?->name ?? 'Patient' }}
                                            </a>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $apt->patient?->user?->email }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ \Illuminate\Support\Str::startsWith($apt->doctor?->user?->name, 'Dr.') ? $apt->doctor?->user?->name : 'Dr. '.$apt->doctor?->user?->name }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $apt->doctor?->department?->name ?? 'Specialist' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-medium sh-figure">{{ $apt->appointment_date ? \Carbon\Carbon::parse($apt->appointment_date)->format('d M Y') : '' }}</div>
                                            <div class="text-muted sh-mono" style="font-size: 0.75rem;">{{ $apt->slot?->start_time ? \Carbon\Carbon::parse($apt->slot->start_time)->format('h:i A') : 'Scheduled' }}</div>
                                        </td>
                                        <td>
                                            @if($apt->status === 'completed')
                                                <span class="badge bg-info-subtle">Completed</span>
                                            @elseif($apt->status === 'confirmed')
                                                <span class="badge bg-success-subtle">Confirmed</span>
                                            @elseif($apt->status === 'cancelled')
                                                <span class="badge bg-danger-subtle">Cancelled</span>
                                            @else
                                                <span class="badge bg-warning-subtle">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="fw-medium sh-figure">৳{{ number_format($apt->consultation_fee, 2) }}</div>
                                            @if($apt->payment_status === 'paid')
                                                <span class="badge bg-success-subtle mt-1">Paid</span>
                                            @elseif($apt->payment_status === 'refunded')
                                                <span class="badge bg-info-subtle mt-1">Refunded</span>
                                            @else
                                                <span class="badge bg-warning-subtle mt-1">Unpaid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            No recent appointments logged yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Doctor Approvals (RIGHT) -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-person-check"></i>
                        <span>Doctor Approval Queue</span>
                    </h6>
                    <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary btn-sm">Manage All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Doctor</th>
                                    <th>Qualification</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingDoctors as $doc)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-medium">{{ $doc->user?->name }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $doc->user?->email }}</div>
                                        </td>
                                        <td><span class="badge bg-light">{{ $doc->qualification ?? 'MBBS' }}</span></td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.doctors.edit', $doc) }}" class="btn btn-primary btn-sm">
                                                Review & Assign
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">
                                            All doctor profiles reviewed and active.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
