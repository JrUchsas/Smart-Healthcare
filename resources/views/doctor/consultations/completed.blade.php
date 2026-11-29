@extends('layouts.dashboard-layout')

@section('title', 'Completed Consultations')
@section('page_title', 'Completed Consultations')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <span class="text-muted" style="font-size: 0.875rem;">All consultations where a prescription has been issued.</span>
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-clipboard2-pulse"></i>
                <span>Consultation History</span>
            </h6>
            <span class="badge bg-light sh-mono">
                {{ $consultations->total() }} completed
            </span>
        </div>
        <div class="card-body p-0">
            @if($consultations->isEmpty())
                <div class="text-center py-5">
                    <h6 class="fw-medium mb-1">No Completed Consultations Yet</h6>
                    <p class="text-muted mb-0" style="font-size: 0.875rem;">Consultations appear here after you issue a prescription to a patient.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Ref</th>
                                <th>Patient</th>
                                <th>Appointment Date</th>
                                <th>Fee</th>
                                <th>Prescription</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($consultations as $apt)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-light sh-mono">
                                            {{ $apt->appointment_number }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $apt->patient?->user?->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-medium sh-figure">{{ $apt->appointment_date?->format('d M Y') ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-medium sh-figure">৳{{ number_format($apt->consultation_fee, 2) }}</div>
                                        @if($apt->payment_status === 'paid')
                                            <span class="badge bg-success-subtle mt-1">Paid</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($apt->prescription)
                                            <span class="badge bg-success-subtle sh-mono">
                                                {{ $apt->prescription->prescription_number }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle">No Prescription</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        @if($apt->prescription)
                                            <div class="d-flex gap-1 justify-content-end">
                                                <a href="{{ route('doctor.prescriptions.show', $apt->prescription) }}" class="btn btn-outline-secondary btn-sm">
                                                    View Rx
                                                </a>
                                                <a href="{{ route('doctor.prescriptions.pdf', $apt->prescription) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                                    PDF
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($consultations->hasPages())
                    <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                        {{ $consultations->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

</div>
@endsection
