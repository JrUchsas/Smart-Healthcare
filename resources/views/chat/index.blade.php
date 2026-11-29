@extends('layouts.dashboard-layout')

@section('title', 'Real-Time Chat & Communication')
@section('page_title', 'Messages & Consultations Chat')

@section('content')
<div class="container-fluid px-0">
    <div class="card overflow-hidden" style="min-height: 640px; height: calc(100vh - 180px);">
        <div class="row g-0 h-100">

            {{-- LEFT PANEL: ROOMS LIST --}}
            <div class="col-md-4 col-lg-3 border-end d-flex flex-column h-100" style="background-color: var(--sh-bg); border-color: var(--sh-border) !important;">
                <div class="p-3 border-bottom" style="background-color: var(--sh-surface); border-color: var(--sh-border) !important;">
                    <h6 class="fw-semibold mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-chat-dots text-muted"></i>
                        <span>Active Conversations</span>
                    </h6>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text border-end-0" style="background-color: var(--sh-surface);"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="chat-search-input" class="form-control border-start-0 ps-0" placeholder="Search conversations">
                    </div>
                </div>

                <div class="overflow-auto flex-grow-1" id="chat-rooms-container">
                    @if($rooms->isEmpty())
                        <div class="text-center py-5 px-3">
                            <h6 class="fw-medium mb-1">No Conversations Yet</h6>
                            <p class="text-muted mb-3" style="font-size: 0.8125rem;">Start a conversation from your appointments or doctor directory.</p>
                            @if(auth()->user()->hasRole('Patient'))
                                <a href="{{ route('patient.doctors.search') }}" class="btn btn-primary btn-sm">Find Doctor</a>
                            @endif
                        </div>
                    @else
                        <div class="list-group list-group-flush" id="chat-rooms-list">
                            @foreach($rooms as $room)
                                @php
                                    $isPatient = auth()->user()->hasRole('Patient') || auth()->user()->user_type === 'patient';
                                    $partnerUser = $isPatient ? $room->doctor?->user : $room->patient?->user;
                                    $partnerSubtext = $isPatient ? ($room->doctor?->department?->name ?? 'Doctor') : 'Patient';
                                    $isActive = $activeRoom && $activeRoom->id === $room->id;
                                @endphp
                                <a href="{{ route('chat.index', ['room' => $room->id]) }}"
                                   class="list-group-item list-group-item-action py-3 px-3 border-bottom chat-room-item {{ $isActive ? 'text-dark' : 'bg-white' }}"
                                   style="border-color: var(--sh-border) !important; {{ $isActive ? 'background-color: var(--sh-raised); box-shadow: inset 3px 0 0 var(--sh-accent);' : '' }}"
                                   data-name="{{ strtolower($partnerUser?->name ?? '') }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative flex-shrink-0">
                                            <div class="sh-avatar">
                                                {{ strtoupper(substr($partnerUser?->name ?? 'C', 0, 1)) }}
                                            </div>
                                            <span class="position-absolute bottom-0 end-0 border border-white rounded-circle sh-status-dot sh-status-dot-positive" style="width: 9px; height: 9px;"></span>
                                        </div>
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="d-flex justify-content-between align-items-baseline mb-1">
                                                <span class="fw-medium text-truncate me-2" style="font-size: 0.875rem;">
                                                    {{ $partnerUser?->name ?? 'Contact' }}
                                                </span>
                                                @if($room->latestMessage)
                                                    <span class="text-muted sh-mono flex-shrink-0" style="font-size: 0.7rem;">
                                                        {{ $room->latestMessage->created_at?->format('h:i A') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted text-truncate d-block me-1" style="font-size: 0.78rem;">
                                                    @if($room->latestMessage)
                                                        {{ $room->latestMessage->message ?: 'Sent an attachment' }}
                                                    @else
                                                        {{ $partnerSubtext }}
                                                    @endif
                                                </small>
                                                @if($room->unread_count > 0)
                                                    <span class="badge bg-primary sh-mono">{{ $room->unread_count }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIGHT PANEL: MAIN CHAT WINDOW --}}
            <div class="col-md-8 col-lg-9 d-flex flex-column h-100 bg-white">
                @if($activeRoom)
                    @php
                        $isPatient = auth()->user()->hasRole('Patient') || auth()->user()->user_type === 'patient';
                        $partnerUser = $isPatient ? $activeRoom->doctor?->user : $activeRoom->patient?->user;
                        $partnerSubtitle = $isPatient ? ($activeRoom->doctor?->department?->name ?? 'Specialist Doctor') : 'Patient Consultation';
                    @endphp

                    {{-- Chat Top Header --}}
                    <div class="p-3 border-bottom bg-white d-flex align-items-center justify-content-between flex-shrink-0" style="border-color: var(--sh-border) !important;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="sh-avatar">
                                {{ strtoupper(substr($partnerUser?->name ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-semibold">{{ $partnerUser?->name ?? 'User' }}</h6>
                                <small class="text-muted" id="partner-status-text" style="font-size: 0.8125rem;">
                                    <span class="sh-status-dot sh-status-dot-positive me-1"></span> {{ $partnerSubtitle }} &middot; Active Now
                                </small>
                                <span class="badge bg-warning-subtle ms-2 d-none" id="typing-indicator">
                                    Typing
                                </span>
                            </div>
                        </div>

                        @if($activeRoom->appointment)
                            <div class="text-end">
                                <div class="text-muted" style="font-size: 0.72rem;">Appointment Ref</div>
                                <span class="badge bg-light sh-mono">
                                    #{{ $activeRoom->appointment->appointment_number }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Scrollable Messages Thread Body --}}
                    <div class="p-4 flex-grow-1 overflow-auto" id="messages-container" style="scroll-behavior: smooth; background-color: var(--sh-bg);">
                        <div class="text-center my-2 mb-4">
                            <span class="badge bg-light text-muted px-3 py-2">
                                <i class="bi bi-shield-check me-1"></i> Private doctor-patient consultation chat
                            </span>
                        </div>

                        <div id="messages-list">
                            {{-- Messages dynamically populated via JavaScript polling loop --}}
                        </div>
                    </div>

                    {{-- Bottom Input Area with Attachments --}}
                    <div class="p-3 border-top bg-white flex-shrink-0" style="border-color: var(--sh-border) !important;">
                        {{-- Attachment Preview --}}
                        <div id="attachment-preview-container" class="mb-2 d-none">
                            <span class="badge bg-primary-subtle p-2 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-paperclip"></i>
                                <span id="attachment-preview-name" class="fw-medium">filename.jpg</span>
                                <button type="button" id="remove-attachment-btn" class="btn-close btn-close-xs ms-1" aria-label="Remove"></button>
                            </span>
                        </div>

                        <form id="chat-send-form" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="file" id="chat-attachment-input" name="attachment" class="d-none" accept="image/*,.pdf,.doc,.docx,.txt">

                            <button type="button" id="trigger-attachment-btn" class="btn btn-outline-secondary flex-shrink-0 d-inline-flex align-items-center justify-content-center" title="Attach Image or Document" style="width: 38px; height: 38px; padding: 0;">
                                <i class="bi bi-paperclip"></i>
                            </button>

                            <input type="text" id="chat-message-input" name="message" class="form-control" style="height: 38px;" placeholder="Write a message" autocomplete="off">

                            <button type="submit" id="chat-send-btn" class="btn btn-primary flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; padding: 0;" aria-label="Send message">
                                <i class="bi bi-send"></i>
                            </button>
                        </form>
                    </div>

                @else
                    <div class="d-flex align-items-center justify-content-center h-100 text-center p-5">
                        <div>
                            <h5 class="fw-medium mb-1">Select a Conversation</h5>
                            <p class="text-muted mb-0" style="font-size: 0.875rem;">Choose a contact from the list to begin messaging.</p>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        @if($activeRoom)
            const activeRoomId = {{ $activeRoom->id }};
            const currentUserId = {{ auth()->id() }};
            const partnerSubtitle = @json($partnerSubtitle);
            let lastMessageId = 0;
            let isPolling = false;
            let typingTimer = null;

            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            // 1. Initial Fetch & Start Polling Loop
            fetchMessages();

            /*
             * AJAX Polling Loop:
             * We poll every 3.5 seconds to fetch new messages and partner typing indicators.
             */
            setInterval(function () {
                if (!isPolling) {
                    fetchMessages();
                }
            }, 3500);

            function fetchMessages() {
                isPolling = true;
                $.ajax({
                    url: '/chat/room/' + activeRoomId + '/messages?after_id=' + lastMessageId,
                    type: 'GET',
                    success: function (response) {
                        if (response.success) {
                            if (response.messages && response.messages.length > 0) {
                                response.messages.forEach(function (msg) {
                                    renderMessage(msg);
                                    if (msg.id > lastMessageId) {
                                        lastMessageId = msg.id;
                                    }
                                });
                                scrollToBottom();
                            }

                            if (response.is_partner_typing) {
                                $('#typing-indicator').removeClass('d-none');
                            } else {
                                $('#typing-indicator').addClass('d-none');
                            }

                            if (response.partner_status_text) {
                                var dotClass = response.is_partner_online ? 'sh-status-dot-positive' : 'sh-status-dot-muted';
                                $('#partner-status-text').html(
                                    `<span class="sh-status-dot ${dotClass} me-1"></span> ${partnerSubtitle} &middot; ${response.partner_status_text}`
                                );
                            }
                        }
                    },
                    complete: function () {
                        isPolling = false;
                    }
                });
            }

            // 2. Render Single Bubble Message into DOM
            function renderMessage(msg) {
                if ($('#msg-' + msg.id).length > 0) return;

                const isMe = msg.is_me;
                const wrapperClass = isMe ? 'justify-content-end' : 'justify-content-start';

                let attachmentHtml = '';
                if (msg.attachment_url) {
                    if (msg.attachment_type === 'image') {
                        attachmentHtml = `
                            <div class="mt-2">
                                <a href="${msg.attachment_url}" target="_blank">
                                    <img src="${msg.attachment_url}" class="img-fluid rounded border" style="max-width: 260px; max-height: 200px; object-fit: cover;">
                                </a>
                            </div>`;
                    } else {
                        attachmentHtml = `
                            <div class="mt-2 p-2 rounded ${isMe ? 'bg-white bg-opacity-25 text-white' : 'bg-light border text-dark'}">
                                <a href="${msg.attachment_url}" target="_blank" class="${isMe ? 'text-white' : 'text-primary'} text-decoration-none fw-medium small">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> ${msg.attachment_name || 'Download Attachment'}
                                </a>
                            </div>`;
                    }
                }

                let seenHtml = '';
                if (isMe) {
                    seenHtml = msg.is_seen ? '<i class="bi bi-check2-all text-white-50 ms-1" title="Seen"></i>' : '<i class="bi bi-check2 text-white-50 ms-1" title="Sent"></i>';
                }

                const bubbleStyle = isMe
                    ? 'max-width: 70%; background-color: var(--sh-accent); color: #ffffff; border-radius: 12px;'
                    : 'max-width: 70%; background-color: var(--sh-surface); color: var(--sh-text); border: 1px solid var(--sh-border); border-radius: 12px;';

                const html = `
                    <div class="d-flex ${wrapperClass} mb-3" id="msg-${msg.id}">
                        <div class="p-3" style="${bubbleStyle}">
                            <div class="small fw-medium mb-1 ${isMe ? 'text-white-50' : 'text-muted'}" style="font-size: 0.75rem;">${escapeHtml(msg.sender_name)}</div>
                            ${msg.message ? `<div class="mb-0 text-break" style="font-size: 0.875rem;">${escapeHtml(msg.message)}</div>` : ''}
                            ${attachmentHtml}
                            <div class="text-end mt-1 sh-mono ${isMe ? 'text-white-50' : 'text-muted'}" style="font-size: 0.7rem;">
                                ${msg.time} ${seenHtml}
                            </div>
                        </div>
                    </div>`;

                $('#messages-list').append(html);
            }

            function scrollToBottom() {
                var container = document.getElementById('messages-container');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            }

            function escapeHtml(text) {
                return $('<div>').text(text).html();
            }

            // 3. Handle File Attachment Selection
            $('#trigger-attachment-btn').on('click', function () {
                $('#chat-attachment-input').click();
            });

            $('#chat-attachment-input').on('change', function () {
                var file = this.files[0];
                if (file) {
                    $('#attachment-preview-name').text(file.name);
                    $('#attachment-preview-container').removeClass('d-none');
                } else {
                    $('#attachment-preview-container').addClass('d-none');
                }
            });

            $('#remove-attachment-btn').on('click', function () {
                $('#chat-attachment-input').val('');
                $('#attachment-preview-container').addClass('d-none');
            });

            // 4. Handle Typing Indicator Event (Debounced)
            $('#chat-message-input').on('input', function () {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function () {
                    $.post('/chat/room/' + activeRoomId + '/typing');
                }, 300);
            });

            // 5. Submit Message & Attachments via AJAX Form Data
            $('#chat-send-form').on('submit', function (e) {
                e.preventDefault();

                var formData = new FormData(this);
                var messageText = $('#chat-message-input').val().trim();
                var hasFile = $('#chat-attachment-input')[0].files.length > 0;

                if (!messageText && !hasFile) return;

                $('#chat-send-btn').prop('disabled', true);

                $.ajax({
                    url: '/chat/room/' + activeRoomId + '/send',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success && response.message) {
                            renderMessage(response.message);
                            if (response.message.id > lastMessageId) {
                                lastMessageId = response.message.id;
                            }
                            scrollToBottom();
                            $('#chat-message-input').val('');
                            $('#chat-attachment-input').val('');
                            $('#attachment-preview-container').addClass('d-none');
                        }
                    },
                    error: function (xhr) {
                        Swal.fire('Message not sent', xhr.responseJSON?.message || 'Failed to send message.', 'error');
                    },
                    complete: function () {
                        $('#chat-send-btn').prop('disabled', false);
                    }
                });
            });

            // 6. Local Search Filter for Contact List
            $('#chat-search-input').on('keyup', function () {
                var value = $(this).val().toLowerCase();
                $('.chat-room-item').filter(function () {
                    $(this).toggle($(this).data('name').indexOf(value) > -1);
                });
            });
        @endif
    });
</script>
@endpush
