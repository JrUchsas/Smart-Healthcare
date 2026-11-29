@extends('layouts.dashboard-layout')

@section('title', 'System Activity Logs')
@section('page_title', 'Audit Trail & Activity Logs')

@section('content')
<div class="container-fluid px-0">

    {{-- Header & Search Form --}}
    <div class="card mb-4">
        <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h6 class="mb-0 fw-semibold">System Audit Trail & Activity Logs</h6>
            </div>

            <div class="d-flex gap-2 ms-auto flex-wrap align-items-center">
                {{-- Search Form --}}
                <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="d-flex gap-2">
                    @if(!empty($action))
                        <input type="hidden" name="action" value="{{ $action }}">
                    @endif
                    <div class="input-group input-group-sm" style="max-width: 260px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0 ps-0" placeholder="Search event, user, description">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </form>

                {{-- Clear All Logs Form --}}
                <form method="POST" action="{{ route('admin.activity-logs.clear') }}" onsubmit="return confirm('Are you sure you want to clear ALL activity logs? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Clear All Activity Logs">
                        Clear All Logs
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Form for Bulk Deleting Selected Logs --}}
    <form method="POST" action="{{ route('admin.activity-logs.destroy-selected') }}" id="bulk-delete-form" onsubmit="return confirm('Are you sure you want to delete the selected log records?');">
        @csrf
        @method('DELETE')

        <div class="card mb-3 d-none" id="bulk-actions-bar">
            <div class="card-body py-2 px-4 d-flex align-items-center justify-content-between" style="background-color: var(--sh-raised);">
                <span class="fw-medium small" id="selected-count-label">0 logs selected</span>
                <button type="submit" class="btn btn-danger btn-sm px-3">
                    Delete Selected Logs
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                @if($logs->isEmpty())
                    <div class="text-center py-5">
                        <h6 class="fw-medium mb-1">No Activity Logs Found</h6>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">System audit events will automatically record as users book appointments, issue prescriptions, and manage settings.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3" style="width: 40px;">
                                        <input type="checkbox" id="select-all-checkbox" class="form-check-input">
                                    </th>
                                    <th style="width: 80px;">Log ID</th>
                                    <th>User & Role</th>
                                    <th>Module</th>
                                    <th>Action Event</th>
                                    <th>Detailed Description</th>
                                    <th class="text-end pe-4">Date & Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                    @php
                                        $userRole = 'System';
                                        $badgeColor = 'bg-secondary-subtle';
                                        if ($log->user) {
                                            if ($log->user->hasRole('Admin') || $log->user->user_type === 'admin') {
                                                $userRole = 'Admin';
                                                $badgeColor = 'bg-danger-subtle';
                                            } elseif ($log->user->hasRole('Doctor') || $log->user->user_type === 'doctor') {
                                                $userRole = 'Doctor';
                                                $badgeColor = 'bg-primary-subtle';
                                            } elseif ($log->user->hasRole('Patient') || $log->user->user_type === 'patient') {
                                                $userRole = 'Patient';
                                                $badgeColor = 'bg-info-subtle';
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <input type="checkbox" name="ids[]" value="{{ $log->id }}" class="form-check-input log-item-checkbox">
                                        </td>
                                        <td>
                                            <span class="badge bg-light sh-mono">#{{ $logs->firstItem() + $loop->index }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="sh-avatar" style="width: 32px; height: 32px; border-radius: 8px; font-size: 0.75rem;">
                                                    {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-medium mb-0">{{ $log->user?->name ?? 'System Process' }}</div>
                                                    <span class="badge {{ $badgeColor }}" style="font-size: 0.7rem;">
                                                        {{ $userRole }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light sh-mono">
                                                {{ $log->module ?? 'System' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary-subtle">
                                                {{ $log->action }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-secondary" style="max-width: 380px; font-size: 0.8125rem;">
                                                {{ $log->description }}
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="fw-medium sh-figure" style="font-size: 0.8125rem;">
                                                {{ $log->created_at?->format('d M Y, h:i A') }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                {{ $log->created_at?->diffForHumans() }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($logs->hasPages())
                        <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                            {{ $logs->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('select-all-checkbox');
        const checkboxes = document.querySelectorAll('.log-item-checkbox');
        const bulkBar = document.getElementById('bulk-actions-bar');
        const countLabel = document.getElementById('selected-count-label');

        function updateBulkState() {
            const checkedCount = document.querySelectorAll('.log-item-checkbox:checked').length;
            if (checkedCount > 0) {
                bulkBar.classList.remove('d-none');
                countLabel.textContent = checkedCount + ' log(s) selected';
            } else {
                bulkBar.classList.add('d-none');
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulkState();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkState);
        });
    });
</script>
@endpush
