@extends('layouts.dashboard-layout')

@section('title', 'Prescription – ' . $prescription->prescription_number)
@section('page_title', 'Prescription Details')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <span class="text-muted" style="font-size: 0.875rem;">Reference <span class="sh-mono fw-semibold text-dark">{{ $prescription->prescription_number }}</span></span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('patient.prescriptions.pdf', $prescription) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-pdf me-1"></i> Open PDF
            </a>
            <a href="{{ route('patient.prescriptions.download', $prescription) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-download me-1"></i> Download PDF
            </a>
            <a href="{{ route('patient.prescriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> My Prescriptions
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- Clinical Summary --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-clipboard2-pulse"></i>
                        <span>Clinical Summary</span>
                    </h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0" style="font-size: 0.875rem;">
                        <dt class="col-sm-5 text-muted fw-normal mb-2">Issued By</dt>
                        <dd class="col-sm-7 fw-medium mb-2">Dr. {{ $prescription->doctor?->user?->name ?? 'N/A' }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Appointment</dt>
                        <dd class="col-sm-7 sh-mono mb-2">{{ $prescription->appointment?->appointment_number ?? 'N/A' }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Date Issued</dt>
                        <dd class="col-sm-7 sh-figure mb-2">{{ $prescription->created_at->format('d M Y, h:i A') }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Symptoms</dt>
                        <dd class="col-sm-7 mb-2">{{ $prescription->symptoms ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Diagnosis</dt>
                        <dd class="col-sm-7 fw-medium mb-2">{{ $prescription->diagnosis ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-2">Advice</dt>
                        <dd class="col-sm-7 mb-2">{{ $prescription->advice ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted fw-normal mb-0">Follow-Up Date</dt>
                        <dd class="col-sm-7 mb-0">
                            @if($prescription->follow_up_date)
                                <span class="badge bg-warning-subtle sh-figure">
                                    {{ $prescription->follow_up_date->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Medicines List --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-capsule"></i>
                        <span>Medicines Prescribed</span>
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Medicine</th>
                                    <th>Dosage</th>
                                    <th>Duration</th>
                                    <th class="pe-4">Instructions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($prescription->items as $i => $item)
                                    <tr>
                                        <td class="ps-4 text-muted sh-mono">{{ $i + 1 }}</td>
                                        <td class="fw-medium">{{ $item->medicine_name }}</td>
                                        <td>{{ $item->dosage }}</td>
                                        <td class="sh-figure">{{ $item->duration }}</td>
                                        <td class="pe-4 text-muted">{{ $item->instructions ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No medicines recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Download CTA at bottom --}}
                <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3 px-4">
                    <a href="{{ route('patient.prescriptions.pdf', $prescription) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                        Open PDF in Browser
                    </a>
                    <a href="{{ route('patient.prescriptions.download', $prescription) }}" class="btn btn-primary btn-sm">
                        Download PDF
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
