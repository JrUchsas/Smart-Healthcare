@extends('layouts.dashboard-layout')

@section('title', 'Checkout - Pay Consultation Fee')
@section('page_title', 'Checkout & Payment Processing')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-credit-card"></i>
                        <span>Pay Consultation Fee</span>
                    </h6>
                    <span class="badge bg-light">Secure Checkout</span>
                </div>
                <div class="card-body p-4">
                    <!-- Order Summary Card -->
                    <div class="sh-subtle-box p-4 mb-4">
                        <div class="fw-medium mb-3" style="font-size: 0.875rem;">Appointment Order Summary</div>
                        <div class="row g-3" style="font-size: 0.875rem;">
                            <div class="col-sm-6">
                                <div class="text-muted" style="font-size: 0.75rem;">Doctor</div>
                                <div class="fw-medium">{{ \Illuminate\Support\Str::startsWith($appointment->doctor?->user?->name, 'Dr.') ? $appointment->doctor?->user?->name : 'Dr. '.$appointment->doctor?->user?->name }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $appointment->doctor?->department?->name ?? 'General Medical' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted" style="font-size: 0.75rem;">Date & Time</div>
                                <div class="fw-medium sh-figure">{{ $appointment->appointment_date ? $appointment->appointment_date->format('M j, Y') : 'N/A' }}</div>
                                @if($appointment->slot)
                                    <div class="text-muted sh-mono" style="font-size: 0.75rem;">{{ \Carbon\Carbon::parse($appointment->slot->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($appointment->slot->end_time)->format('h:i A') }}</div>
                                @endif
                            </div>
                        </div>
                        <hr class="my-3" style="border-color: var(--sh-border);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-medium">Total Consultation Fee Due</span>
                            <span class="fw-semibold sh-figure" style="font-size: 1.25rem; color: var(--sh-accent);">৳{{ number_format($appointment->consultation_fee, 2) }}</span>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <form action="{{ route('patient.payments.process') }}" method="POST" id="payment-form">
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                        <div class="mb-4">
                            <label class="form-label fw-medium">Select Payment Method</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_card" value="credit_card" checked>
                                    <label class="btn btn-outline-primary w-100 p-3 text-start" for="pay_card">
                                        <i class="bi bi-credit-card-2-front d-block mb-1" style="font-size: 1.125rem;"></i>
                                        <span class="fw-medium">Credit / Debit Card</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_paypal" value="paypal">
                                    <label class="btn btn-outline-primary w-100 p-3 text-start" for="pay_paypal">
                                        <i class="bi bi-paypal d-block mb-1" style="font-size: 1.125rem;"></i>
                                        <span class="fw-medium">PayPal Express</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Credit Card Input Section -->
                        <div id="credit-card-fields">
                            <div class="mb-3">
                                <label for="card_holder_name" class="form-label">Cardholder Name</label>
                                <input type="text" name="card_holder_name" id="card_holder_name" class="form-control @error('card_holder_name') is-invalid @enderror" value="{{ old('card_holder_name', auth()->user()->name) }}" placeholder="Cardholder full name">
                                @error('card_holder_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="card_number" class="form-label">Card Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-credit-card text-muted"></i></span>
                                    <input type="text" name="card_number" id="card_number" class="form-control sh-mono @error('card_number') is-invalid @enderror" value="{{ old('card_number', '4242 4242 4242 4242') }}" placeholder="4242 4242 4242 4242" maxlength="19">
                                </div>
                                @error('card_number') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="card_expiry" class="form-label">Expiry Date (MM/YY)</label>
                                    <input type="text" name="card_expiry" id="card_expiry" class="form-control sh-mono @error('card_expiry') is-invalid @enderror" value="{{ old('card_expiry', '12/28') }}" placeholder="MM/YY" maxlength="7">
                                    @error('card_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="card_cvv" class="form-label">CVV / CVC Code</label>
                                    <input type="password" name="card_cvv" id="card_cvv" class="form-control sh-mono @error('card_cvv') is-invalid @enderror" value="{{ old('card_cvv', '123') }}" placeholder="123" maxlength="4">
                                    @error('card_cvv') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Back to Appointments
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-4" id="submit-pay-btn">
                                Pay ৳{{ number_format($appointment->consultation_fee, 2) }} Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
