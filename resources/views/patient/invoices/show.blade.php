@extends('layouts.dashboard-layout')

@section('title', 'Official Invoice - '.$invoice->invoice_number)
@section('page_title', 'Payment Receipt & Official Invoice')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card mb-4" id="printable-invoice">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect width="24" height="24" rx="6" fill="#0f766e" />
                            <path d="M12 6.5V17.5M6.5 12H17.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <h6 class="mb-0 fw-semibold">Smart Healthcare Clinic</h6>
                    </div>
                    <span class="badge bg-success-subtle px-3 py-2">Paid</span>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <div class="text-muted mb-1" style="font-size: 0.75rem;">Billed To</div>
                            <h5 class="fw-semibold mb-1">{{ $invoice->patient?->user?->name ?? 'Patient' }}</h5>
                            <p class="text-muted mb-0" style="font-size: 0.875rem;">{{ $invoice->patient?->user?->email }}</p>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0" style="font-size: 0.875rem;">
                            <div class="text-muted mb-1" style="font-size: 0.75rem;">Invoice Details</div>
                            <p class="mb-1"><span class="text-muted">Invoice:</span> <span class="sh-mono fw-semibold" style="color: var(--sh-accent);">{{ $invoice->invoice_number }}</span></p>
                            <p class="mb-1"><span class="text-muted">Payment Date:</span> <span class="sh-figure">{{ $invoice->issued_at ? $invoice->issued_at->format('d M Y, h:i A') : now()->format('d M Y') }}</span></p>
                            <p class="mb-0"><span class="text-muted">Method:</span> <span class="text-capitalize">{{ str_replace('_', ' ', $invoice->payment?->payment_method ?? 'credit_card') }}</span></p>
                        </div>
                    </div>

                    <!-- Appointment Summary Box -->
                    <div class="sh-subtle-box p-3 mb-4">
                        <div class="fw-medium mb-2" style="font-size: 0.875rem;">Consultation Service Details</div>
                        <div class="row text-secondary" style="font-size: 0.8125rem;">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Attending Doctor:</strong> {{ \Illuminate\Support\Str::startsWith($invoice->appointment?->doctor?->user?->name, 'Dr.') ? $invoice->appointment?->doctor?->user?->name : 'Dr. '.$invoice->appointment?->doctor?->user?->name }}</p>
                                <p class="mb-0"><strong>Department:</strong> {{ $invoice->appointment?->doctor?->department?->name ?? 'General Medical' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Appointment Reference:</strong> <span class="sh-mono">#{{ $invoice->appointment?->appointment_number }}</span></p>
                                <p class="mb-0"><strong>Scheduled Date:</strong> <span class="sh-figure">{{ $invoice->appointment?->appointment_date ? $invoice->appointment?->appointment_date->format('d M Y') : 'N/A' }}</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Itemized Invoice Table -->
                    <div class="table-responsive mb-4">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="fw-medium">Medical Consultation Fee</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">Specialist doctor consultation and time slot reservation</div>
                                    </td>
                                    <td class="text-end fw-medium sh-figure">৳{{ number_format($invoice->subtotal_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end text-muted">Subtotal</td>
                                    <td class="text-end fw-medium sh-figure">৳{{ number_format($invoice->subtotal_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end text-muted">Tax & Service Charges</td>
                                    <td class="text-end fw-medium sh-figure">৳{{ number_format($invoice->tax_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end fw-semibold" style="font-size: 1rem;">Total Amount Paid</td>
                                    <td class="text-end fw-semibold sh-figure" style="font-size: 1.125rem; color: var(--sh-accent);">৳{{ number_format($invoice->total_amount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center d-print-none pt-3 border-top" style="border-color: var(--sh-border) !important;">
                        <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Back to Appointments
                        </a>
                        <div class="d-flex gap-2">
                            <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
                                <i class="bi bi-printer me-1"></i> Print Invoice
                            </button>
                            <a href="{{ route('patient.dashboard') }}" class="btn btn-primary">
                                Go to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if(session('payment_success'))
        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Payment Successful',
                    text: "{{ session('payment_success') }}",
                    icon: 'success',
                    confirmButtonText: 'View Invoice & Receipt',
                    confirmButtonColor: '#0f766e'
                });
            });
        </script>
    @endif
@endpush
