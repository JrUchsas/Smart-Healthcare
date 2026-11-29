@extends('layouts.dashboard-layout')

@section('title', 'Prescription Builder')
@section('page_title', 'Prescription Builder')

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="text-muted" style="font-size: 0.875rem;">
            Patient: <strong class="text-dark">{{ $appointment->patient?->user?->name ?? 'N/A' }}</strong>
            &middot; Appointment: <span class="sh-mono text-dark">{{ $appointment->appointment_number }}</span>
            &middot; Date: <span class="sh-figure text-dark">{{ $appointment->appointment_date?->format('d M Y') }}</span>
        </div>
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('doctor.prescriptions.store') }}" method="POST" id="prescriptionForm">
        @csrf
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

        <div class="row g-4">

            {{-- Left Column: Clinical Details --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                            <i class="bi bi-clipboard2-pulse"></i>
                            <span>Clinical Details</span>
                        </h6>
                    </div>
                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label for="symptoms" class="form-label">Symptoms</label>
                            <textarea id="symptoms" name="symptoms" rows="3" class="form-control @error('symptoms') is-invalid @enderror"
                                placeholder="Fever, headache, body ache for 3 days">{{ old('symptoms') }}</textarea>
                            @error('symptoms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Diagnosis</label>
                            <textarea id="diagnosis" name="diagnosis" rows="3" class="form-control @error('diagnosis') is-invalid @enderror"
                                placeholder="Viral fever with upper respiratory tract infection">{{ old('diagnosis') }}</textarea>
                            @error('diagnosis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="advice" class="form-label">Advice / Instructions</label>
                            <textarea id="advice" name="advice" rows="3" class="form-control @error('advice') is-invalid @enderror"
                                placeholder="Rest, hydration, avoid cold beverages">{{ old('advice') }}</textarea>
                            @error('advice') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="follow_up_date" class="form-label">Follow-Up Date</label>
                            <input type="date" id="follow_up_date" name="follow_up_date"
                                class="form-control @error('follow_up_date') is-invalid @enderror"
                                value="{{ old('follow_up_date') }}" min="{{ date('Y-m-d') }}">
                            @error('follow_up_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-0">
                            <label for="doctor_signature" class="form-label">Doctor Signature (Name)</label>
                            <input type="text" id="doctor_signature" name="doctor_signature"
                                class="form-control @error('doctor_signature') is-invalid @enderror"
                                value="{{ old('doctor_signature', auth()->user()->name) }}"
                                placeholder="Dr. Full Name">
                            @error('doctor_signature') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Right Column: Medicines Table --}}
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                            <i class="bi bi-capsule"></i>
                            <span>Medicines</span>
                        </h6>
                        <button type="button" id="addMedicineRow" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add Medicine
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0" id="medicinesTable">
                                <thead>
                                    <tr>
                                        <th class="ps-3" style="min-width:170px">Medicine Name <span class="text-danger">*</span></th>
                                        <th style="min-width:130px">Dosage <span class="text-danger">*</span></th>
                                        <th style="min-width:120px">Duration <span class="text-danger">*</span></th>
                                        <th style="min-width:140px">Instructions</th>
                                        <th style="width:44px"></th>
                                    </tr>
                                </thead>
                                <tbody id="medicineRows">
                                    {{-- First row is always present --}}
                                    <tr class="medicine-row">
                                        <td class="ps-3"><input type="text" name="medicines[0][medicine_name]" class="form-control form-control-sm" placeholder="Paracetamol 500mg" required></td>
                                        <td><input type="text" name="medicines[0][dosage]" class="form-control form-control-sm" placeholder="1 tablet" required></td>
                                        <td><input type="text" name="medicines[0][duration]" class="form-control form-control-sm" placeholder="5 days" required></td>
                                        <td><input type="text" name="medicines[0][instructions]" class="form-control form-control-sm" placeholder="After meals"></td>
                                        <td class="text-center align-middle pe-3">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove" style="display:none">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('doctor.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        Issue Prescription
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let rowIndex = 1;

    document.getElementById('addMedicineRow').addEventListener('click', function () {
        const tbody = document.getElementById('medicineRows');

        const row = document.createElement('tr');
        row.className = 'medicine-row';
        row.innerHTML = `
            <td class="ps-3"><input type="text" name="medicines[${rowIndex}][medicine_name]" class="form-control form-control-sm" placeholder="Amoxicillin 250mg" required></td>
            <td><input type="text" name="medicines[${rowIndex}][dosage]" class="form-control form-control-sm" placeholder="2 tablets" required></td>
            <td><input type="text" name="medicines[${rowIndex}][duration]" class="form-control form-control-sm" placeholder="7 days" required></td>
            <td><input type="text" name="medicines[${rowIndex}][instructions]" class="form-control form-control-sm" placeholder="Before meals"></td>
            <td class="text-center align-middle pe-3">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Remove">
                    <i class="bi bi-trash3"></i>
                </button>
            </td>`;

        tbody.appendChild(row);
        rowIndex++;

        syncRemoveButtons();
    });

    document.getElementById('medicineRows').addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-row');
        if (!btn) return;

        btn.closest('tr').remove();
        syncRemoveButtons();
    });

    function syncRemoveButtons() {
        const rows = document.querySelectorAll('.medicine-row');
        rows.forEach(function (row) {
            const btn = row.querySelector('.remove-row');
            btn.style.display = rows.length > 1 ? 'inline-flex' : 'none';
        });
    }
</script>
@endpush
