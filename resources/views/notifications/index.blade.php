@extends('layouts.dashboard-layout')

@section('title', 'My Notifications')
@section('page_title', 'System Notifications & Alerts')

@section('content')
<div class="container-fluid px-0">
    <div class="card mb-4">
        <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h6 class="mb-0 fw-semibold">Notifications & System Alerts</h6>
                <div class="text-muted" style="font-size: 0.8125rem;">Updates regarding appointments, refunds, and prescriptions</div>
            </div>

            @if($notifications->isNotEmpty())
                <form method="POST" action="{{ route('notifications.clear') }}" onsubmit="return confirm('Clear all notifications?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        Clear All Notifications
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($notifications->isEmpty())
                <div class="text-center py-5">
                    <h6 class="fw-medium mb-1">No Notifications Found</h6>
                    <p class="text-muted mb-0" style="font-size: 0.875rem;">You will receive alerts here when appointments are booked, updated, or refunded.</p>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach($notifications as $item)
                        @php
                            $dotClass = 'sh-status-dot';
                            if ($item->type === 'refund') {
                                $dotClass = 'sh-status-dot sh-status-dot-positive';
                            } elseif ($item->type === 'appointment_expired' || $item->type === 'warning') {
                                $dotClass = 'sh-status-dot sh-status-dot-warning';
                            }
                        @endphp
                        <div class="list-group-item p-4" style="border-color: var(--sh-border); color: var(--sh-text); {{ $item->is_read ? 'background-color: var(--sh-surface);' : 'background-color: var(--sh-raised); box-shadow: inset 3px 0 0 var(--sh-accent);' }}">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="{{ $dotClass }} mt-2 flex-shrink-0"></span>
                                    <div>
                                        <h6 class="fw-semibold mb-1">{{ $item->title }}</h6>
                                        <p class="mb-2 text-secondary" style="font-size: 0.875rem;">{{ $item->message }}</p>
                                        <div class="text-muted sh-figure" style="font-size: 0.75rem;">
                                            {{ $item->created_at?->format('d M Y, h:i A') }} ({{ $item->created_at?->diffForHumans() }})
                                        </div>
                                    </div>
                                </div>
                                @if($item->type === 'chat')
                                    <a href="{{ route('chat.index') }}" class="btn btn-sm btn-outline-secondary text-nowrap">
                                        Open Chat
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($notifications->hasPages())
                    <div class="px-4 py-3 border-top" style="border-color: var(--sh-border) !important;">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
