@extends('layouts.dashboard-layout')

@section('title', 'Doctor Schedules')
@section('page_title', 'My Availability & Appointment Slots')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-calendar-event"></i>
                <span>My Active Schedule Blocks</span>
            </h6>
            @if((isset($isAdmin) && $isAdmin) || (isset($isDoctor) && $isDoctor))
                <a href="{{ route('doctor.schedules.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Add Schedule Block
                </a>
            @endif
        </div>
        <div class="card-body p-4">
            @if($schedules->isEmpty())
                <div class="text-center py-5">
                    <h6 class="fw-medium mb-1">No Schedule Blocks Available</h6>
                    <p class="text-muted mb-3" style="font-size: 0.875rem;">No doctor schedules have been set up yet.</p>
                    @if((isset($isAdmin) && $isAdmin) || (isset($isDoctor) && $isDoctor))
                        <a href="{{ route('doctor.schedules.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Create First Schedule Block
                        </a>
                    @endif
                </div>
            @else
                <div class="accordion d-flex flex-column gap-3" id="schedulesAccordion">
                    @foreach($schedules as $schedule)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-{{ $schedule->id }}">
                                <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $schedule->id }}" aria-expanded="false" aria-controls="collapse-{{ $schedule->id }}">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between w-100 me-3 gap-2">
                                        <div>
                                            <div class="fw-semibold" style="font-size: 0.9375rem;">
                                                @if(isset($schedule->doctor->user))
                                                    <span class="badge bg-primary-subtle me-2">{{ \Illuminate\Support\Str::startsWith($schedule->doctor->user->name, 'Dr.') ? $schedule->doctor->user->name : 'Dr. '.$schedule->doctor->user->name }}</span>
                                                @endif
                                                <span class="sh-figure">{{ $schedule->schedule_date->format('l, d M Y') }}</span>
                                            </div>
                                            <div class="text-muted sh-mono mt-1" style="font-size: 0.75rem;">
                                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                                &middot; {{ $schedule->slot_duration_minutes }} min / slot
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light sh-mono">
                                                {{ $schedule->slots->count() }} Total
                                            </span>
                                            <span class="badge bg-success-subtle sh-mono">
                                                {{ $schedule->slots->where('is_booked', true)->count() }} Booked
                                            </span>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse-{{ $schedule->id }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $schedule->id }}" data-bs-parent="#schedulesAccordion">
                                <div class="accordion-body border-top" style="background-color: var(--sh-bg); border-color: var(--sh-border) !important;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-medium text-secondary" style="font-size: 0.8125rem;">Available Slots</span>
                                        @if((isset($isAdmin) && $isAdmin) || (isset($isDoctor) && $isDoctor))
                                            <button type="button"
                                                    data-url="{{ route('doctor.schedules.destroy', $schedule) }}"
                                                    class="btn btn-outline-danger btn-sm delete-schedule-btn">
                                                Delete Schedule Block
                                            </button>
                                        @endif
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($schedule->slots as $slot)
                                            <div class="px-3 py-2 border rounded bg-white d-flex align-items-center gap-2" style="border-color: var(--sh-border) !important; border-radius: 8px !important;">
                                                <span class="sh-mono" style="font-size: 0.78rem;">
                                                    {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                                </span>
                                                @if($slot->is_booked)
                                                    <span class="badge bg-primary-subtle">Booked</span>
                                                @else
                                                    <span class="badge bg-success-subtle">Available</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($schedules->hasPages())
                    <div class="mt-4">
                        {{ $schedules->links() }}
                    </div>
                @endif
            @endif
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

            $(document).on('click', '.delete-schedule-btn', function() {
                var deleteUrl = $(this).data('url');

                Swal.fire({
                    title: 'Delete Schedule Block',
                    text: 'This will delete this date block and all unbooked slots generated for it.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#b91c1c',
                    cancelButtonColor: '#71717a',
                    confirmButtonText: 'Delete Block'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: deleteUrl,
                            type: 'DELETE',
                            success: function(response) {
                                Swal.fire(
                                    'Schedule Deleted',
                                    response.message || 'Schedule block deleted.',
                                    'success'
                                ).then(() => {
                                    window.location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Action Failed',
                                    xhr.responseJSON?.message || 'Failed to delete schedule block.',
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
