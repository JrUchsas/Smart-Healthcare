@extends('layouts.dashboard-layout')

@section('title', 'Appointment Details - ' . $appointment->appointment_number)
@section('page_title', 'Appointment Record #' . $appointment->appointment_number)

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="text-muted" style="font-size: 0.875rem;">
            Reference <span class="sh-mono fw-semibold text-dark">{{ $appointment->appointment_number }}</span>
        </div>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to History
        </a>
    </div>

    <div class="row g-4">

        {{-- Column 1: Appointment & Payment Status --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle"></i>
                        <span>Appointment Status & Schedule</span>
                    </h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0" style="font-size: 0.875rem;">
                        <dt class="col-sm-5 text-muted fw-normal mb-2">Reference Number</dt>
                        <dd class="col-sm-7 mb-2"><span class="badge bg-light sh-mono">{{ $appointment->appointment_number }}</span></dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Appointment Date</dt>
                        <dd class="col-sm-7 fw-medium sh-figure mb-2">{{ $appointment->appointment_date?->format('d M Y') ?? 'N/A' }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Time Slot</dt>
                        <dd class="col-sm-7 sh-mono mb-2">
                            @if($appointment->slot)
                                {{ \Carbon\Carbon::parse($appointment->slot->start_time)->format('h:i A') }}
                                –
                                {{ \Carbon\Carbon::parse($appointment->slot->end_time)->format('h:i A') }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Appointment Status</dt>
                        <dd class="col-sm-7 mb-2">
                            @if($appointment->status === 'confirmed')
                                <span class="badge bg-success-subtle">Confirmed</span>
                            @elseif($appointment->status === 'completed')
                                <span class="badge bg-info-subtle">Completed</span>
                            @elseif($appointment->status === 'cancelled')
                                <span class="badge bg-danger-subtle">Cancelled</span>
                            @else
                                <span class="badge bg-warning-subtle">Pending</span>
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Consultation Fee</dt>
                        <dd class="col-sm-7 fw-semibold sh-figure mb-2" style="color: var(--sh-accent);">৳{{ number_format($appointment->consultation_fee, 2) }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Payment Status</dt>
                        <dd class="col-sm-7 mb-2">
                            @if($appointment->payment_status === 'paid')
                                <span class="badge bg-success-subtle">Paid</span>
                            @else
                                <span class="badge bg-warning-subtle">Unpaid</span>
                            @endif
                        </dd>

                        @if($appointment->invoice)
                            <dt class="col-sm-5 text-muted fw-normal mb-2">Invoice Ref</dt>
                            <dd class="col-sm-7 mb-2">
                                <span class="sh-mono fw-medium" style="color: var(--sh-accent);">{{ $appointment->invoice->invoice_number }}</span>
                            </dd>
                        @endif

                        <dt class="col-sm-5 text-muted fw-normal mb-0">Patient Notes</dt>
                        <dd class="col-sm-7 text-secondary mb-0">{{ $appointment->patient_notes ?: 'No notes provided' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Column 2: Doctor Information --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge"></i>
                        <span>Doctor Information</span>
                    </h6>
                </div>
                <div class="card-body p-4">
                    @php
                        $docName = \Illuminate\Support\Str::startsWith($appointment->doctor?->user?->name, 'Dr.') ? $appointment->doctor?->user?->name : 'Dr. '.$appointment->doctor?->user?->name;
                        $docInitials = strtoupper(substr(trim(str_replace('Dr.', '', $appointment->doctor?->user?->name ?? 'D')), 0, 2));
                    @endphp
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: var(--sh-border) !important;">
                        <div class="sh-avatar sh-avatar-lg">{{ $docInitials }}</div>
                        <div>
                            <h6 class="mb-0 fw-semibold">{{ $docName }}</h6>
                            <div class="text-muted" style="font-size: 0.8125rem;">{{ $appointment->doctor?->department?->name ?? 'General Medical' }}</div>
                        </div>
                    </div>
                    <dl class="row mb-0" style="font-size: 0.875rem;">
                        <dt class="col-sm-4 text-muted fw-normal mb-2">Email</dt>
                        <dd class="col-sm-8 mb-2">{{ $appointment->doctor?->user?->email }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal mb-2">Specialization</dt>
                        <dd class="col-sm-8 mb-2">{{ $appointment->doctor?->specialization?->name ?? 'N/A' }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal mb-0">Experience</dt>
                        <dd class="col-sm-8 sh-figure mb-0">{{ $appointment->doctor?->experience_years ? $appointment->doctor->experience_years.' Years' : 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
