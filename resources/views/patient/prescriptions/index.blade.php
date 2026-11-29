@extends('layouts.dashboard-layout')

@section('title', 'My Prescriptions')
@section('page_title', 'My Prescriptions')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <span class="text-muted" style="font-size: 0.875rem;">All prescriptions issued to you by your doctors.</span>
    </div>

    @if($prescriptions->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <h6 class="fw-medium mb-1">No Prescriptions Yet</h6>
                <p class="text-muted mb-3" style="font-size: 0.875rem;">Prescriptions will appear here after your doctor issues them following a confirmed consultation.</p>
                <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm">
                    Find a Doctor
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($prescriptions as $prescription)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <span class="fw-semibold sh-mono" style="color: var(--sh-accent); font-size: 0.875rem;">{{ $prescription->prescription_number }}</span>
                            <span class="badge bg-success-subtle">Issued</span>
                        </div>
                        <div class="card-body p-4">
                            <dl class="row mb-0" style="font-size: 0.8125rem;">
                                <dt class="col-5 text-muted fw-normal mb-2">Doctor</dt>
                                <dd class="col-7 fw-medium mb-2">Dr. {{ $prescription->doctor?->user?->name ?? 'N/A' }}</dd>

                                <dt class="col-5 text-muted fw-normal mb-2">Appointment</dt>
                                <dd class="col-7 sh-mono mb-2">{{ $prescription->appointment?->appointment_number ?? 'N/A' }}</dd>

                                <dt class="col-5 text-muted fw-normal mb-2">Diagnosis</dt>
                                <dd class="col-7 mb-2">{{ Str::limit($prescription->diagnosis, 50) ?? '—' }}</dd>

                                <dt class="col-5 text-muted fw-normal mb-2">Medicines</dt>
                                <dd class="col-7 mb-2">
                                    <span class="badge bg-primary-subtle sh-figure">
                                        {{ $prescription->items->count() }} item(s)
                                    </span>
                                </dd>

                                <dt class="col-5 text-muted fw-normal mb-2">Follow-Up</dt>
                                <dd class="col-7 sh-figure mb-2">{{ $prescription->follow_up_date?->format('d M Y') ?? '—' }}</dd>

                                <dt class="col-5 text-muted fw-normal mb-0">Issued On</dt>
                                <dd class="col-7 text-muted sh-figure mb-0">{{ $prescription->created_at->format('d M Y') }}</dd>
                            </dl>
                        </div>
                        <div class="card-footer bg-transparent pt-3 pb-3 px-4 d-flex gap-2">
                            <a href="{{ route('patient.prescriptions.show', $prescription) }}" class="btn btn-outline-secondary btn-sm flex-fill">
                                View
                            </a>
                            <a href="{{ route('patient.prescriptions.pdf', $prescription) }}" target="_blank" class="btn btn-outline-secondary btn-sm flex-fill">
                                Open PDF
                            </a>
                            <a href="{{ route('patient.prescriptions.download', $prescription) }}" class="btn btn-primary btn-sm flex-fill">
                                Download
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
