@extends('layouts.dashboard-layout')

@section('title', 'Book Appointment')
@section('page_title', 'Select Slot & Confirm Appointment')

@section('content')
    <div class="row g-4">
        <!-- Left Column: Doctor Overview -->
        <div class="col-md-5 col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    @php
                        $displayName = \Illuminate\Support\Str::startsWith($doctor->user?->name, 'Dr.') ? $doctor->user?->name : 'Dr. '.$doctor->user?->name;
                        $initials = strtoupper(substr(trim(str_replace('Dr.', '', $doctor->user?->name ?? 'D')), 0, 2));
                    @endphp
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: var(--sh-border) !important;">
                        <div class="sh-avatar sh-avatar-lg">{{ $initials }}</div>
                        <div>
                            <h6 class="fw-semibold mb-1">{{ $displayName }}</h6>
                            <span class="badge bg-primary-subtle">{{ $doctor->department?->name ?? 'Medical Department' }}</span>
                        </div>
                    </div>

                    <dl class="row mb-0" style="font-size: 0.875rem;">
                        <dt class="col-5 text-muted fw-normal mb-2">Specialty</dt>
                        <dd class="col-7 fw-medium mb-2">{{ $doctor->specialization?->name ?? 'General Practice' }}</dd>

                        <dt class="col-5 text-muted fw-normal mb-2">Qualification</dt>
                        <dd class="col-7 fw-medium mb-2">{{ $doctor->qualification ?? 'MBBS, MD' }}</dd>

                        <dt class="col-5 text-muted fw-normal mb-2">Experience</dt>
                        <dd class="col-7 fw-medium sh-figure mb-2">{{ $doctor->experience_years }} Years</dd>

                        <dt class="col-5 text-muted fw-normal mb-0">Contact</dt>
                        <dd class="col-7 fw-medium mb-0">{{ $doctor->phone ?? 'Hospital Desk' }}</dd>
                    </dl>

                    @if($doctor->bio)
                        <div class="sh-subtle-box p-3 mt-3 text-secondary" style="font-size: 0.8125rem;">
                            <div class="fw-medium text-dark mb-1">About</div>
                            {{ $doctor->bio }}
                        </div>
                    @endif

                    <div class="mt-4 p-3 sh-subtle-box d-flex align-items-center justify-content-between">
                        <span class="text-secondary" style="font-size: 0.8125rem;">Consultation fee</span>
                        <span class="fw-semibold sh-figure" style="font-size: 1.125rem; color: var(--sh-accent);">৳{{ number_format($doctor->consultation_fee, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Slot Selection & Booking Form -->
        <div class="col-md-7 col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history"></i>
                        <span>Available Appointment Slots</span>
                    </h6>
                    <a href="{{ route('patient.doctors.search') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Back to Search
                    </a>
                </div>
                <div class="card-body p-4">
                    @if($availableSlots->isEmpty())
                        <div class="text-center py-5">
                            <h6 class="fw-medium mb-1">No Open Slots Available</h6>
                            <p class="text-muted mb-3" style="font-size: 0.875rem;">{{ $displayName }} currently has no active open appointment slots.</p>
                            <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm">Search Other Doctors</a>
                        </div>
                    @else
                        <form id="booking-form" action="{{ route('patient.appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

                            <div class="mb-4">
                                <label class="form-label fw-medium mb-2">Choose Date & Time Slot <span class="text-danger">*</span></label>

                                @foreach($availableSlots as $date => $slots)
                                    <div class="mb-3 sh-subtle-box p-3">
                                        <div class="fw-medium mb-2" style="font-size: 0.875rem;">
                                            {{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($slots as $slot)
                                                <div class="form-check form-check-inline slot-pill m-0">
                                                    <input class="btn-check slot-radio"
                                                           type="radio"
                                                           name="appointment_slot_id"
                                                           id="slot-{{ $slot->id }}"
                                                           value="{{ $slot->id }}"
                                                           data-date="{{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}"
                                                           data-time="{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}"
                                                           required>
                                                    <label class="btn btn-outline-primary btn-sm px-3 py-2 sh-mono" for="slot-{{ $slot->id }}" style="font-size: 0.78rem;">
                                                        {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-4">
                                <label for="patient_notes" class="form-label">Symptoms / Patient Notes (Optional)</label>
                                <textarea name="patient_notes" id="patient_notes" rows="3" class="form-control" placeholder="Briefly describe your symptoms or reason for visit"></textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('patient.doctors.search') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4" id="submit-booking-btn">
                                    Confirm Booking (৳{{ number_format($doctor->consultation_fee, 2) }})
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#booking-form').on('submit', function(e) {
                e.preventDefault();

                var selectedRadio = $('.slot-radio:checked');
                if (!selectedRadio.length) {
                    Swal.fire('Select a slot', 'Choose an available time slot before proceeding.', 'warning');
                    return;
                }

                var slotDate = selectedRadio.data('date');
                var slotTime = selectedRadio.data('time');
                var doctorName = "{{ \Illuminate\Support\Str::startsWith($doctor->user?->name, 'Dr.') ? $doctor->user?->name : 'Dr. '.$doctor->user?->name }}";
                var fee = "৳{{ number_format($doctor->consultation_fee, 2) }}";

                Swal.fire({
                    title: 'Confirm Appointment Booking',
                    html: `
                        <div class="text-start fs-6 p-3 bg-light rounded border">
                            <p class="mb-1"><strong>Doctor:</strong> ${doctorName}</p>
                            <p class="mb-1"><strong>Date:</strong> ${slotDate}</p>
                            <p class="mb-1"><strong>Time:</strong> ${slotTime}</p>
                            <p class="mb-0"><strong>Fee:</strong> ${fee}</p>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0f766e',
                    cancelButtonColor: '#71717a',
                    confirmButtonText: 'Confirm Booking'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var formData = $('#booking-form').serialize();

                        $.ajax({
                            url: "{{ route('patient.appointments.store') }}",
                            type: 'POST',
                            data: formData,
                            beforeSend: function() {
                                $('#submit-booking-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Booking...');
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Appointment Booked',
                                    response.message || 'Your appointment has been scheduled.',
                                    'success'
                                ).then(() => {
                                    window.location.href = response.redirect_url || "{{ route('patient.dashboard') }}";
                                });
                            },
                            error: function(xhr) {
                                $('#submit-booking-btn').prop('disabled', false).html('Confirm Booking');
                                Swal.fire(
                                    'Booking Failed',
                                    xhr.responseJSON?.message || 'Selected slot is no longer available.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
