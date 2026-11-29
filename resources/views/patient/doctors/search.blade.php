@extends('layouts.dashboard-layout')

@section('title', 'Find Doctor')
@section('page_title', 'Find Doctor & Specialists')

@section('content')
<div class="container-fluid px-0">

    {{-- Search & Filter Bar --}}
    <div class="card mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('patient.doctors.search') }}" class="row g-3 align-items-center">
                <div class="col-md-7">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text"
                               name="q"
                               id="search-query"
                               class="form-control border-start-0 ps-0"
                               placeholder="Search by doctor name, qualification, or specialty"
                               value="{{ request('q') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="department_id" id="department-filter" class="form-select" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string)request('department_id') === (string)$dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Doctor Cards Grid List --}}
    <div class="row g-4" id="doctors-grid">
        @forelse($doctors as $doctor)
            @php
                $displayName = \Illuminate\Support\Str::startsWith($doctor->user?->name, 'Dr.') ? $doctor->user?->name : 'Dr. '.$doctor->user?->name;
                $initials = strtoupper(substr(trim(str_replace('Dr.', '', $doctor->user?->name ?? 'D')), 0, 2));
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 stat-card">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="sh-avatar sh-avatar-lg">
                                    {{ $initials }}
                                </div>
                                <div class="min-width-0">
                                    <h6 class="fw-semibold mb-1 text-truncate">{{ $displayName }}</h6>
                                    <span class="badge bg-primary-subtle">
                                        {{ $doctor->department?->name ?? 'General Practice' }}
                                    </span>
                                </div>
                            </div>

                            <div class="sh-subtle-box p-3 mb-4" style="font-size: 0.8125rem;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Specialization</span>
                                    <span class="fw-medium text-end">{{ $doctor->specialization?->name ?? 'Medical Specialist' }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Qualification</span>
                                    <span class="fw-medium text-end">{{ $doctor->qualification ?? 'MBBS, MD' }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Experience</span>
                                    <span class="fw-medium sh-figure">{{ $doctor->experience_years }} Years</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3 pt-2 border-top" style="border-color: var(--sh-border) !important;">
                                <div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Consultation fee</div>
                                    <div class="fw-semibold sh-figure" style="font-size: 1.125rem;">৳{{ number_format($doctor->consultation_fee, 2) }}</div>
                                </div>
                                <span class="badge bg-success-subtle d-inline-flex align-items-center gap-1">
                                    <span class="sh-status-dot sh-status-dot-positive"></span>
                                    Available
                                </span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('patient.appointments.create', $doctor) }}" class="btn btn-primary btn-sm flex-fill">
                                    Book Slot
                                </a>
                                <a href="{{ route('chat.start', ['doctor_id' => $doctor->id]) }}" class="btn btn-outline-secondary btn-sm" title="Chat with Doctor" aria-label="Chat with Doctor">
                                    <i class="bi bi-chat-dots"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card text-center py-5">
                    <h6 class="fw-medium mb-1">No Doctors Found</h6>
                    <p class="text-muted mb-0" style="font-size: 0.875rem;">Try adjusting your search terms or clearing department filters.</p>
                </div>
            </div>
        @endforelse
    </div>

    @if($doctors->hasPages())
        <div class="mt-4" id="pagination-container">
            {{ $doctors->withQueryString()->links() }}
        </div>
    @endif

</div>
@endsection
