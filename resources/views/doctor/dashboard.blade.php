@extends('layouts.dashboard-layout')

@section('title', 'Doctor Dashboard')
@section('page_title', 'Doctor Portal & Practice Overview')

@section('content')
    @if(isset($doctor) && (! $doctor->is_available || ! auth()->user()->is_active))
        <div class="alert alert-warning d-flex align-items-start gap-3 mb-4 p-3" role="alert">
            <i class="bi bi-exclamation-triangle mt-1" style="color: var(--sh-warning); font-size: 1.125rem;"></i>
            <div>
                <div class="fw-semibold mb-1">Account Pending Administrator Verification</div>
                <p class="mb-0 text-secondary" style="font-size: 0.875rem;">Your doctor account registration is currently pending verification and department assignment by the hospital administrator. You will be able to manage patient consultation slots once your credentials have been verified.</p>
            </div>
        </div>
    @endif

    <!-- Statistics Overview -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Today's appointments</span>
                    <span class="sh-stat-icon"><i class="bi bi-calendar-event"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['today_appointments_count'] ?? 0 }}</div>
                <div class="sh-stat-meta">Scheduled consultations</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Completed today</span>
                    <span class="sh-stat-icon"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['completed_appointments_count'] ?? 0 }}</div>
                <div class="sh-stat-meta">Prescriptions issued</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Total patients</span>
                    <span class="sh-stat-icon"><i class="bi bi-people"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['total_patients_treated'] ?? 0 }}</div>
                <div class="sh-stat-meta">Patients treated</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Monthly earnings</span>
                    <span class="sh-stat-icon"><i class="bi bi-wallet2"></i></span>
                </div>
                <div class="sh-stat-value mt-2" style="color: var(--sh-accent-text);">৳{{ number_format($stats['monthly_earnings'] ?? 0, 2) }}</div>
                <div class="sh-stat-meta">Paid consultations</div>
            </div>
        </div>
    </div>

    <!-- Active Doctor Modules Grid -->
    <div class="row g-4 mb-4">
        <!-- Today's Appointments -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history"></i>
                        <span>Today's Consultation Schedule</span>
                    </h6>
                    <span class="badge bg-light sh-mono">{{ now()->format('d M Y') }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Ref</th>
                                    <th>Patient Name</th>
                                    <th>Time Slot</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todayAppointments as $apt)
                                    <tr>
                                        <td class="ps-4"><span class="sh-mono fw-medium" style="font-size: 0.8125rem;">{{ $apt->appointment_number }}</span></td>
                                        <td><span class="fw-medium">{{ $apt->patient?->user?->name ?? 'Patient' }}</span></td>
                                        <td>
                                            @if($apt->slot)
                                                <span class="text-secondary sh-mono" style="font-size: 0.8125rem;">{{ \Carbon\Carbon::parse($apt->slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($apt->slot->end_time)->format('h:i A') }}</span>
                                            @else
                                                <span class="text-muted">Scheduled</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                @if($apt->status === 'confirmed')
                                                    <span class="badge bg-success-subtle">Confirmed</span>
                                                @else
                                                    <span class="badge bg-warning-subtle">Pending</span>
                                                @endif

                                                @if($apt->payment_status === 'paid')
                                                    <span class="badge bg-success-subtle">Paid</span>
                                                @else
                                                    <span class="badge bg-warning-subtle">Unpaid</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($apt->prescription)
                                                <a href="{{ route('doctor.prescriptions.show', $apt->prescription) }}" class="btn btn-outline-success btn-sm">
                                                    View Rx
                                                </a>
                                            @elseif($apt->payment_status === 'paid')
                                                <a href="{{ route('doctor.prescriptions.create', $apt) }}" class="btn btn-primary btn-sm">
                                                    Prescribe
                                                </a>
                                            @else
                                                <span class="badge bg-secondary-subtle">Awaiting Payment</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            No patient consultations scheduled for today.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Practice Shifts & Schedule Controls -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3"></i>
                        <span>Upcoming Practice Shifts</span>
                    </h6>
                    <a href="{{ route('doctor.schedules.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Add Shift
                    </a>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    @if($upcomingSchedules->isEmpty())
                        <div class="text-center py-4 my-auto">
                            <p class="text-muted mb-3" style="font-size: 0.875rem;">No upcoming schedule shifts set up.</p>
                            <a href="{{ route('doctor.schedules.create') }}" class="btn btn-outline-primary btn-sm">
                                Create Practice Shift
                            </a>
                        </div>
                    @else
                        <div class="list-group list-group-flush mb-3">
                            @foreach($upcomingSchedules as $sched)
                                <div class="list-group-item px-0 py-2.5 d-flex align-items-center justify-content-between bg-transparent" style="border-color: var(--sh-border);">
                                    <div>
                                        <div class="fw-medium sh-figure">
                                            {{ $sched->schedule_date?->format('d M Y') }}
                                        </div>
                                        <div class="text-muted sh-mono" style="font-size: 0.75rem;">
                                            {{ \Carbon\Carbon::parse($sched->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($sched->end_time)->format('h:i A') }}
                                        </div>
                                    </div>
                                    <span class="badge bg-primary-subtle sh-mono">
                                        {{ $sched->booked_slots }} / {{ $sched->total_slots }} Booked
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="border-top pt-3 mt-2 d-flex gap-2" style="border-color: var(--sh-border) !important;">
                        <a href="{{ route('doctor.schedules.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            View All Shifts
                        </a>
                        <a href="{{ route('doctor.consultations.completed') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
