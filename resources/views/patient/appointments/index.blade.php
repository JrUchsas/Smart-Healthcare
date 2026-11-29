@extends('layouts.dashboard-layout')

@section('title', 'My Appointments')
@section('page_title', 'My Appointments')

@section('content')
<div class="container-fluid px-0">
    @if($type === 'booked')
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                    <i class="bi bi-hourglass-split"></i>
                    <span>Booked Appointments</span>
                </h6>
                <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Book New Appointment
                </a>
            </div>
            <div class="card-body p-0">
                @if($appointments->isEmpty())
                    <div class="text-center py-5 px-4">
                        <h6 class="fw-medium mb-1">No Booked Appointments</h6>
                        <p class="text-muted mb-3" style="font-size: 0.875rem;">You have no pending or confirmed appointments. Find a doctor and book a slot to get started.</p>
                        <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm px-3">
                            Find a Doctor
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Reference</th>
                                    <th>Doctor</th>
                                    <th>Date & Time</th>
                                    <th>Fee</th>
                                    <th>Status</th>
                                    <th>Notes</th>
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
                                                    {{ \Carbon\Carbon::parse($apt->slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($apt->slot->end_time)->format('h:i A') }}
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
                                            @else
                                                <span class="badge bg-warning-subtle">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted" style="max-width:150px;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
                                                title="{{ $apt->patient_notes }}">
                                                {{ $apt->patient_notes ?: '—' }}
                                            </small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex gap-1 justify-content-end flex-wrap">
                                                @if($apt->payment_status === 'unpaid' && $apt->status !== 'cancelled')
                                                    <a href="{{ route('patient.payments.checkout', $apt) }}"
                                                        class="btn btn-primary btn-sm">
                                                        Pay Now
                                                    </a>
                                                @elseif($apt->invoice)
                                                    <a href="{{ route('patient.invoices.show', $apt->invoice) }}"
                                                        class="btn btn-outline-secondary btn-sm">
                                                        Invoice
                                                    </a>
                                                @endif
                                                <a href="{{ route('patient.appointments.edit', $apt) }}"
                                                    class="btn btn-outline-secondary btn-sm">
                                                    Edit
                                                </a>
                                                <button type="button"
                                                    class="btn btn-outline-danger btn-sm cancel-appointment-btn"
                                                    data-url="{{ route('patient.appointments.destroy', $apt) }}"
                                                    data-number="{{ $apt->appointment_number }}">
                                                    Cancel
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($appointments->hasPages())
                        <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                            {{ $appointments->appends(['type' => $type])->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                    <i class="bi bi-check2-all"></i>
                    <span>Completed Appointments</span>
                </h6>
                <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Book New Appointment
                </a>
            </div>
            <div class="card-body p-0">
                @if($appointments->isEmpty())
                    <div class="text-center py-5 px-4">
                        <h6 class="fw-medium mb-1">No Completed Visits Yet</h6>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">Appointments appear here after your doctor has issued a prescription following your consultation.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Reference</th>
                                    <th>Doctor</th>
                                    <th>Visit Date</th>
                                    <th>Fee Paid</th>
                                    <th>Prescription</th>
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
                                            <div class="fw-medium">
                                                {{ \Illuminate\Support\Str::startsWith($apt->doctor?->user?->name, 'Dr.') ? $apt->doctor?->user?->name : 'Dr. '.$apt->doctor?->user?->name }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $apt->doctor?->department?->name ?? 'General Medical' }}</div>
                                        </td>
                                        <td>
                                            <span class="fw-medium sh-figure">
                                                {{ $apt->appointment_date?->format('d M Y') ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-medium sh-figure">৳{{ number_format($apt->consultation_fee, 2) }}</div>
                                            <span class="badge bg-success-subtle mt-1">Paid</span>
                                        </td>
                                        <td>
                                            @if($apt->prescription)
                                                <span class="badge bg-success-subtle">Issued</span>
                                            @else
                                                <span class="badge bg-secondary-subtle">—</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($apt->prescription)
                                                <div class="d-flex gap-1 justify-content-end">
                                                    <a href="{{ route('patient.prescriptions.show', $apt->prescription) }}"
                                                        class="btn btn-outline-secondary btn-sm">
                                                        View Rx
                                                    </a>
                                                    <a href="{{ route('patient.prescriptions.download', $apt->prescription) }}"
                                                        class="btn btn-primary btn-sm">
                                                        PDF
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($appointments->hasPages())
                        <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                            {{ $appointments->appends(['type' => $type])->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        $(document).on('click', '.cancel-appointment-btn', function () {
            var deleteUrl = $(this).data('url');
            var aptNumber = $(this).data('number');

            Swal.fire({
                title: 'Cancel Appointment',
                text: 'Cancel appointment #' + aptNumber + '? The reserved time slot will be released for other patients.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#71717a',
                confirmButtonText: 'Cancel Appointment',
            }).then(function (result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'DELETE',
                        success: function (response) {
                            Swal.fire('Appointment Cancelled', response.message || 'Your appointment has been cancelled.', 'success')
                                .then(function () { window.location.reload(); });
                        },
                        error: function (xhr) {
                            Swal.fire('Cancellation Failed', xhr.responseJSON?.message || 'Failed to cancel appointment.', 'error');
                        },
                    });
                }
            });
        });
    });
</script>
@endpush
