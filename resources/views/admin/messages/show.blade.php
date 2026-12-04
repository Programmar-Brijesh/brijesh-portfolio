@extends('layouts.admin')

@section('title', 'Message: ' . $message->subject)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.messages.index') }}" class="text-secondary">Contact Inbox</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Message #{{ $message->id }}</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-envelope-open-fill"></i> Inquiry Details
                    </span>
                    @if($message->isUnread())
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-clock-fill"></i> Unread
                        </span>
                    @else
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-check2-circle"></i> Read
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1 text-truncate" style="max-width: 720px;">
                    {{ $message->subject }}
                </h1>
                <p class="text-secondary mb-0 small">
                    Received from <strong class="text-light">{{ $message->name }}</strong> on {{ $message->created_at->format('F d, Y \a\t h:i A') }}
                </p>
            </div>

            <!-- Action Buttons Toolbar -->
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.messages.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Back to Inbox
                </a>

                <!-- Reply via Email -->
                <a
                    href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                    class="btn btn-primary d-inline-flex align-items-center gap-1"
                >
                    <i class="bi bi-reply-fill"></i> Reply via Email
                </a>

                <!-- Toggle Read / Unread Status -->
                <form method="POST" action="{{ route('admin.messages.read', $message->id) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        class="btn {{ $message->isUnread() ? 'btn-outline-warning' : 'btn-admin-outline' }} d-inline-flex align-items-center gap-1"
                    >
                        <i class="bi {{ $message->isUnread() ? 'bi-envelope-open' : 'bi-envelope' }}"></i>
                        <span>{{ $message->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}</span>
                    </button>
                </form>

                <!-- Delete Message Button -->
                <button
                    type="button"
                    class="btn btn-outline-danger d-inline-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteDetailModal"
                >
                    <i class="bi bi-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Main Message Card -->
    <div class="row g-4">
        <!-- Message Content (Left Column) -->
        <div class="col-12 col-lg-8">
            <div class="content-card mb-4">
                <div class="content-card-header d-flex justify-content-between align-items-center">
                    <h2 class="content-card-title mb-0">
                        <i class="bi bi-chat-left-quote-fill text-primary"></i> Message Body
                    </h2>
                    <span class="text-muted small">
                        {{ str_word_count($message->message) }} words
                    </span>
                </div>
                <div class="content-card-body">
                    <!-- Message Text: Safely rendered and escaped -->
                    <div class="p-3 p-md-4 rounded bg-darker border border-secondary border-opacity-25" style="line-height: 1.7; font-size: 0.975rem; color: #e2e8f0; white-space: pre-wrap; word-break: break-word;">{!! nl2br(e($message->message)) !!}</div>
                </div>
                <div class="content-card-footer p-3 border-top border-secondary border-opacity-25 bg-darker d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Content HTML-escaped against XSS.
                    </span>
                    <a
                        href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                        class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                    >
                        <i class="bi bi-reply-fill"></i> Reply to {{ $message->name }} &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Meta Sidebar (Right Column) -->
        <div class="col-12 col-lg-4">
            <!-- Sender Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-person-circle text-info"></i> Sender Information
                    </h2>
                </div>
                <div class="content-card-body">
                    <div class="mb-3">
                        <div class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Full Name</div>
                        <div class="text-light fw-bold fs-6">{{ $message->name }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Email Address</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <a href="mailto:{{ $message->email }}" class="text-info font-monospace text-break small">
                                {{ $message->email }}
                            </a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Subject</div>
                        <div class="text-light small mt-1">{{ $message->subject }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Submission Timestamp</div>
                        <div class="text-light small mt-1">
                            {{ $message->created_at->format('M d, Y \a\t h:i A') }}
                            <span class="text-muted">({{ $message->created_at->diffForHumans() }})</span>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Privacy &amp; Security</div>
                        <div class="text-muted small mt-1 font-monospace" style="font-size: 0.72rem;">
                            IP Hash: {{ $message->ip_hash ? Str::limit($message->ip_hash, 16) . '...' : 'Not recorded' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Navigation Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-lightning-charge text-warning"></i> Quick Actions
                    </h2>
                </div>
                <div class="content-card-body d-flex flex-column gap-2">
                    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="btn btn-primary btn-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-send-fill"></i> Compose Email Reply
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-admin-outline btn-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-inbox"></i> Back to Messages Listing
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteDetailModal" tabindex="-1" aria-labelledby="deleteDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-50">
                <h5 class="modal-title text-light h6" id="deleteDetailModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Message Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start text-secondary" style="overflow-wrap: anywhere; word-break: break-word;">
                <p class="mb-2" style="overflow-wrap: anywhere; word-break: break-word;">
                    Are you sure you want to permanently delete this message from <strong class="text-light modal-dynamic-text" style="overflow-wrap: anywhere; word-break: break-word;">{{ $message->name }}</strong>?
                </p>
                <div class="p-2 mt-2 rounded bg-darker small border border-secondary border-opacity-25 text-light modal-message-preview" style="overflow-wrap: anywhere; word-break: break-word;">
                    "{{ $message->subject }}"
                </div>
                <div class="text-danger small mt-2">This action cannot be undone.</div>
            </div>
            <div class="modal-footer border-secondary border-opacity-50">
                <button type="button" class="btn btn-admin-outline btn-sm" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete Message</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

