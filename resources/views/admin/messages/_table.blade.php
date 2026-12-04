<div class="content-card-header d-flex justify-content-between align-items-center">
    <h2 class="content-card-title mb-0">
        <i class="bi bi-inbox-fill text-primary"></i>
        <span>Messages Listing (<span class="directory-total-count">{{ $messages->total() }}</span>)</span>
    </h2>
    <span class="badge-admin badge-admin-info directory-pagination-text">
        Page {{ $messages->currentPage() }} of {{ max(1, $messages->lastPage()) }}
    </span>
</div>

<div class="content-card-body p-0">
    @if($messages->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead class="table-dark text-secondary small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">
                    <tr>
                        <th style="width: 40px;" class="text-center"></th>
                        <th style="width: 25%;">Sender</th>
                        <th style="width: 40%;">Subject &amp; Snippet</th>
                        <th style="width: 15%;">Received</th>
                        <th style="width: 20%;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="messagesTableBody">
                    @foreach($messages as $msg)
                        <tr id="message-row-{{ $msg->id }}" class="message-row-item {{ $msg->isUnread() ? 'is-unread' : 'is-read' }}" style="{{ $msg->isUnread() ? 'background-color: rgba(99, 102, 241, 0.08);' : '' }}">
                            <!-- Status Dot Indicator -->
                            <td class="text-center msg-status-dot-cell">
                                @if($msg->isUnread())
                                    <span class="d-inline-block rounded-circle bg-warning status-dot" style="width: 10px; height: 10px;" title="Unread Message"></span>
                                @else
                                    <span class="d-inline-block rounded-circle bg-secondary opacity-50 status-dot" style="width: 8px; height: 8px;" title="Read"></span>
                                @endif
                            </td>

                            <!-- Sender Details -->
                            <td>
                                <div class="fw-bold {{ $msg->isUnread() ? 'text-white' : 'text-light' }} sender-name">
                                    {{ $msg->name }}
                                </div>
                                <div class="text-secondary small font-monospace">
                                    {{ $msg->email }}
                                </div>
                            </td>

                            <!-- Subject & Message Snippet -->
                            <td>
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="text-decoration-none d-block">
                                    <div class="fw-semibold {{ $msg->isUnread() ? 'text-info' : 'text-light' }} text-truncate subject-line" style="max-width: 400px;">
                                        {{ $msg->subject }}
                                    </div>
                                    <div class="text-secondary small text-truncate" style="max-width: 420px;">
                                        {{ Str::limit($msg->message, 90) }}
                                    </div>
                                </a>
                            </td>

                            <!-- Submission Date -->
                            <td class="text-secondary small text-nowrap">
                                <div>{{ $msg->created_at->format('M d, Y') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $msg->created_at->format('h:i A') }}</div>
                            </td>

                            <!-- Actions -->
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <!-- View Detail -->
                                    <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn btn-sm btn-admin-outline" title="View Full Message">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Toggle Read/Unread Form with AJAX support -->
                                    <form method="POST" action="{{ route('admin.messages.read', $msg->id) }}" class="d-inline ajax-msg-toggle-form">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="btn btn-sm {{ $msg->isUnread() ? 'btn-outline-warning' : 'btn-admin-outline' }} btn-msg-toggle"
                                            title="{{ $msg->isUnread() ? 'Mark as Read' : 'Mark as Unread' }}"
                                        >
                                            <i class="bi {{ $msg->isUnread() ? 'bi-envelope-open' : 'bi-envelope' }}"></i>
                                        </button>
                                    </form>

                                    <!-- Delete Button -->
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete Message"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal-{{ $msg->id }}"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Delete Confirmation Modal -->
                                <div class="modal fade" id="deleteModal-{{ $msg->id }}" tabindex="-1" aria-labelledby="deleteModalLabel-{{ $msg->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content bg-dark border-secondary">
                                            <div class="modal-header border-secondary border-opacity-50">
                                                <h5 class="modal-title text-light h6" id="deleteModalLabel-{{ $msg->id }}">
                                                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Message Deletion
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start text-secondary" style="overflow-wrap: anywhere; word-break: break-word;">
                                                <p class="mb-2" style="overflow-wrap: anywhere; word-break: break-word;">
                                                    Are you sure you want to permanently delete this contact inquiry from <strong class="text-light modal-dynamic-text" style="overflow-wrap: anywhere; word-break: break-word;">{{ $msg->name }}</strong>?
                                                </p>
                                                <div class="p-2 mt-2 rounded bg-darker small border border-secondary border-opacity-25 text-light modal-message-preview" style="overflow-wrap: anywhere; word-break: break-word;">
                                                    "{{ $msg->subject }}"
                                                </div>
                                                <div class="text-danger small mt-2">This action cannot be undone.</div>
                                            </div>
                                            <div class="modal-footer border-secondary border-opacity-50">
                                                <button type="button" class="btn btn-admin-outline btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                <form method="POST" action="{{ route('admin.messages.destroy', $msg->id) }}" class="d-inline ajax-msg-delete-form" data-msg-id="{{ $msg->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete Message</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if($messages->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-25 d-flex justify-content-center ajax-pagination-wrap">
                {{ $messages->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="p-5 text-center" id="messagesEmptyState">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-darker mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-inbox fs-2 text-secondary"></i>
            </div>
            @if(!empty($search) || (!empty($status) && $status !== 'all'))
                <h3 class="h5 text-light mb-1">No Matching Messages Found</h3>
                <p class="text-secondary small mb-3">
                    No contact inquiries matched your filter or search query.
                </p>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-admin-outline btn-sm reset-filter-link">
                    Clear Filters &amp; View All
                </a>
            @else
                <h3 class="h5 text-light mb-1">Your Inbox is Clean</h3>
                <p class="text-secondary small mb-0" style="max-width: 480px; margin: 0 auto;">
                    No visitor contact inquiries have been submitted yet. When visitors fill out the form on your portfolio homepage, their messages will arrive here.
                </p>
            @endif
        </div>
    @endif
</div>

