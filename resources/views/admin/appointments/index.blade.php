@extends('layouts.dashboard-layout')

@section('title', 'Appointment History')
@section('page_title', 'Appointment History & System Records')

@section('content')
<div class="container-fluid px-0">

    {{-- Filter Controls --}}
    <div class="card mb-4">
        <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.appointments.index') }}"
                   class="btn btn-sm {{ empty($status) ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All <span class="ms-1 sh-mono opacity-75">{{ $stats['total'] }}</span>
                </a>
                <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}"
                   class="btn btn-sm {{ $status === 'pending' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Pending <span class="ms-1 sh-mono opacity-75">{{ $stats['pending'] }}</span>
                </a>
                <a href="{{ route('admin.appointments.index', ['status' => 'confirmed']) }}"
                   class="btn btn-sm {{ $status === 'confirmed' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Confirmed <span class="ms-1 sh-mono opacity-75">{{ $stats['confirmed'] }}</span>
                </a>
                <a href="{{ route('admin.appointments.index', ['status' => 'completed']) }}"
                   class="btn btn-sm {{ $status === 'completed' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Completed <span class="ms-1 sh-mono opacity-75">{{ $stats['completed'] }}</span>
                </a>
                <a href="{{ route('admin.appointments.index', ['status' => 'cancelled']) }}"
                   class="btn btn-sm {{ $status === 'cancelled' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Cancelled <span class="ms-1 sh-mono opacity-75">{{ $stats['cancelled'] }}</span>
                </a>
            </div>

            {{-- Search Form --}}
            <form method="GET" action="{{ route('admin.appointments.index') }}" class="d-flex gap-2 ms-auto">
                @if(!empty($status))
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div class="input-group input-group-sm" style="max-width: 260px;">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search ref, patient, doctor">
                    <button class="btn btn-outline-secondary" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
                </div>
                @if(!empty($search))
                    <a href="{{ route('admin.appointments.index', array_filter(['status' => $status])) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-clock-history"></i>
                <span>All System Appointments</span>
            </h6>
            <span class="text-muted sh-mono" style="font-size: 0.75rem;">Showing {{ $appointments->firstItem() ?? 0 }}–{{ $appointments->lastItem() ?? 0 }} of {{ $appointments->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if($appointments->isEmpty())
                <div class="text-center py-5">
                    <h6 class="fw-medium mb-1">No Appointments Found</h6>
                    <p class="text-muted mb-0" style="font-size: 0.875rem;">No appointment records match the selected criteria.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Reference</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Fee & Payment</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $apt)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-light sh-mono">
                                            {{ $apt->appointment_number }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $apt->patient?->user?->name ?? 'N/A' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $apt->patient?->user?->email }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">
                                            {{ \Illuminate\Support\Str::startsWith($apt->doctor?->user?->name, 'Dr.') ? $apt->doctor?->user?->name : 'Dr. '.$apt->doctor?->user?->name }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $apt->doctor?->department?->name ?? 'General Medical' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium sh-figure">
                                            {{ $apt->appointment_date?->format('d M Y') ?? 'N/A' }}
                                        </div>
                                        @if($apt->slot)
                                            <div class="text-muted sh-mono" style="font-size: 0.75rem;">
                                                {{ \Carbon\Carbon::parse($apt->slot->start_time)->format('h:i A') }}
                                                –
                                                {{ \Carbon\Carbon::parse($apt->slot->end_time)->format('h:i A') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-medium sh-figure">৳{{ number_format($apt->consultation_fee, 2) }}</div>
                                        @if($apt->payment_status === 'paid')
                                            <span class="badge bg-success-subtle mt-1">Paid</span>
                                        @else
                                            <span class="badge bg-warning-subtle mt-1">Unpaid</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($apt->status === 'confirmed')
                                            <span class="badge bg-success-subtle">Confirmed</span>
                                        @elseif($apt->status === 'completed')
                                            <span class="badge bg-info-subtle">Completed</span>
                                        @elseif($apt->status === 'cancelled')
                                            <span class="badge bg-danger-subtle">Cancelled</span>
                                        @else
                                            <span class="badge bg-warning-subtle">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.appointments.show', $apt) }}" class="btn btn-outline-secondary btn-sm">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($appointments->hasPages())
                    <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                        {{ $appointments->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

</div>
@endsection
