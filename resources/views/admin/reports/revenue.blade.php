@extends('layouts.dashboard-layout')

@section('title', 'Revenue & Financial Reports')
@section('page_title', 'Revenue Analytics & Financial Ledger')

@section('content')
<div class="container-fluid px-0">

    {{-- Financial Metrics Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Total gross revenue</span>
                    <span class="sh-stat-icon"><i class="bi bi-cash-stack"></i></span>
                </div>
                <div class="sh-stat-value mt-2" style="color: var(--sh-accent-text);">৳{{ number_format($stats['total_revenue'], 2) }}</div>
                <div class="sh-stat-meta">All-time collected fees</div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Monthly revenue ({{ \Carbon\Carbon::parse($month.'-01')->format('M Y') }})</span>
                    <span class="sh-stat-icon"><i class="bi bi-calendar-check"></i></span>
                </div>
                <div class="sh-stat-value mt-2">৳{{ number_format($stats['monthly_revenue'], 2) }}</div>
                <div class="sh-stat-meta">Selected reporting period</div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Today's revenue</span>
                    <span class="sh-stat-icon"><i class="bi bi-clock-history"></i></span>
                </div>
                <div class="sh-stat-value mt-2">৳{{ number_format($stats['today_revenue'], 2) }}</div>
                <div class="sh-stat-meta">Settled today</div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sh-stat-label">Total paid invoices</span>
                    <span class="sh-stat-icon"><i class="bi bi-receipt"></i></span>
                </div>
                <div class="sh-stat-value mt-2">{{ $stats['paid_invoices_count'] }}</div>
                <div class="sh-stat-meta">Verified payment receipts</div>
            </div>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="card mb-4">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('admin.reports.revenue') }}" class="row g-3 align-items-end">
                <div class="col-md-4 col-sm-6">
                    <label for="month" class="form-label">Select Report Month</label>
                    <input type="month" id="month" name="month" value="{{ $month }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label for="department_id" class="form-label">Filter by Department</label>
                    <select id="department_id" name="department_id" class="form-select form-select-sm">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string)$departmentId === (string)$dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        Apply Filters
                    </button>
                    <a href="{{ route('admin.reports.revenue') }}" class="btn btn-outline-secondary btn-sm">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Department Revenue Chart --}}
    @if($departments->isNotEmpty())
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-0 fw-semibold">Department revenue comparison</h6>
                    <div class="text-muted" style="font-size: 0.75rem;">Total vs {{ \Carbon\Carbon::parse($month.'-01')->format('F Y') }} revenue (৳)</div>
                </div>
                <span class="sh-mono" style="font-size: 0.75rem; color: var(--sh-accent-text);">৳ / dept</span>
            </div>
            <div class="card-body p-4">
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="departmentRevenueChart"></canvas>
                </div>
            </div>
        </div>
    @endif

    {{-- Department Revenue Breakdown --}}
    @php
        $maxDeptRevenue = max((float) ($departments->max('total_revenue') ?? 0), 1);
    @endphp
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-hospital"></i>
                <span>Revenue Breakdown by Department</span>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Department Name</th>
                            <th>Active Doctors</th>
                            <th>Paid Consultations</th>
                            <th>Monthly Revenue ({{ \Carbon\Carbon::parse($month.'-01')->format('M Y') }})</th>
                            <th class="text-end pe-4">Total All-Time Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            @php
                                $sharePct = min(100, round(((float) $dept->total_revenue / $maxDeptRevenue) * 100));
                            @endphp
                            <tr>
                                <td class="ps-4 fw-medium">{{ $dept->name }}</td>
                                <td><span class="badge bg-light sh-figure">{{ $dept->doctors_count }} Doctors</span></td>
                                <td><span class="badge bg-primary-subtle sh-figure">{{ $dept->paid_appointments_count }} Consultations</span></td>
                                <td class="fw-medium sh-figure">৳{{ number_format($dept->monthly_revenue, 2) }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex flex-column align-items-end gap-1" style="min-width: 120px;">
                                        <span class="fw-semibold sh-figure" style="color: var(--sh-positive);">৳{{ number_format($dept->total_revenue, 2) }}</span>
                                        <div class="sh-share-track" aria-hidden="true">
                                            <div class="sh-share-fill" style="width: {{ $sharePct }}%;"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No department revenue records available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Paid Invoices & Financial Ledger --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-receipt"></i>
                <span>Paid Invoices & Payment Ledger</span>
            </h6>
            <span class="text-muted sh-mono" style="font-size: 0.75rem;">Showing {{ $invoices->firstItem() ?? 0 }}–{{ $invoices->lastItem() ?? 0 }} of {{ $invoices->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if($invoices->isEmpty())
                <div class="text-center py-5">
                    <h6 class="fw-medium mb-1">No Invoices Found</h6>
                    <p class="text-muted mb-0" style="font-size: 0.875rem;">No paid invoices match the selected month and department filters.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Invoice</th>
                                <th>Patient</th>
                                <th>Doctor & Dept</th>
                                <th>Payment Method</th>
                                <th>Issued Date</th>
                                <th class="text-end pe-4">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $inv)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('patient.invoices.show', $inv) }}" class="sh-mono fw-medium text-decoration-none" style="color: var(--sh-accent-text); font-size: 0.8125rem;">
                                            {{ $inv->invoice_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $inv->patient?->user?->name ?? 'N/A' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $inv->patient?->user?->email }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">
                                            {{ \Illuminate\Support\Str::startsWith($inv->appointment?->doctor?->user?->name, 'Dr.') ? $inv->appointment?->doctor?->user?->name : 'Dr. '.$inv->appointment?->doctor?->user?->name }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $inv->appointment?->doctor?->department?->name ?? 'General Medical' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-capitalize">
                                            {{ str_replace('_', ' ', $inv->payment?->payment_method ?? 'Card Payment') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="sh-figure text-secondary" style="font-size: 0.8125rem;">
                                            {{ $inv->issued_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="fw-semibold sh-figure" style="color: var(--sh-positive);">৳{{ number_format($inv->total_amount, 2) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($invoices->hasPages())
                    <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                        {{ $invoices->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
@if($departments->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var canvas = document.getElementById('departmentRevenueChart');
        if (!canvas || typeof Chart === 'undefined') return;

        var deptLabels = @json($departments->pluck('name')->values());
        var totalValues = @json($departments->pluck('total_revenue')->values());
        var monthlyValues = @json($departments->pluck('monthly_revenue')->values());
        var chartInstance = null;

        function buildChart() {
            var isDark = document.documentElement.getAttribute('data-theme') !== 'light';
            var gridColor = isDark ? 'rgba(237, 237, 237, 0.06)' : 'rgba(24, 24, 27, 0.07)';
            var tickColor = isDark ? '#85858b' : '#71717a';
            var totalBarColor = isDark ? '#14b8a6' : '#0f766e';
            var monthlyBarColor = isDark ? '#2a2a2e' : '#d4d0c5';

            if (chartInstance) {
                chartInstance.destroy();
            }

            chartInstance = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: deptLabels,
                    datasets: [
                        {
                            label: 'Total Revenue (৳)',
                            data: totalValues,
                            backgroundColor: totalBarColor,
                            borderWidth: 0,
                            borderRadius: 4,
                            maxBarThickness: 28
                        },
                        {
                            label: 'Selected Month (৳)',
                            data: monthlyValues,
                            backgroundColor: monthlyBarColor,
                            borderWidth: 0,
                            borderRadius: 4,
                            maxBarThickness: 28
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                boxWidth: 10,
                                boxHeight: 10,
                                color: tickColor,
                                font: { family: "'Inter', sans-serif", size: 12 }
                            }
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#19191b' : '#ffffff',
                            borderColor: isDark ? 'rgba(237, 237, 237, 0.12)' : 'rgba(24, 24, 27, 0.12)',
                            borderWidth: 1,
                            titleColor: isDark ? '#ededed' : '#18181b',
                            bodyColor: isDark ? '#a1a1a6' : '#52525b',
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { color: gridColor },
                            ticks: { color: tickColor, font: { family: "'JetBrains Mono', monospace", size: 11 } }
                        },
                        y: {
                            grid: { color: gridColor },
                            border: { display: false },
                            beginAtZero: true,
                            ticks: { color: tickColor, font: { family: "'JetBrains Mono', monospace", size: 11 } }
                        }
                    }
                }
            });
        }

        buildChart();
        window.addEventListener('sh-theme-changed', buildChart);
    });
</script>
@endif
@endpush
