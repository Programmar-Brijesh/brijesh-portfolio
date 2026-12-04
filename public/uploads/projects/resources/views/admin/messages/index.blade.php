@extends('layouts.admin')

@section('title', 'Contact Messages Inbox')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Contact Inbox</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-envelope-fill"></i> Inbound Communication
                    </span>
                    @if($unreadCount > 0)
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-bell-fill"></i> {{ $unreadCount }} Unread {{ Str::plural('Inquiry', $unreadCount) }}
                        </span>
                    @else
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-check2-all"></i> All Caught Up
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">Contact Messages Inbox</h1>
                <p class="text-secondary mb-0 small" style="max-width: 680px;">
                    Review, search, filter and manage client inquiries and messages submitted through your public portfolio.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('home') }}#contact" target="_blank" class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1 text-info">
                    <i class="bi bi-box-arrow-up-right"></i> View Public Form
                </a>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="content-card mb-4">
        <div class="content-card-body p-3">
            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center justify-content-between gap-3">
                <!-- Status Filter Pills -->
                <div class="d-flex flex-wrap gap-2">
                    <a
                        href="{{ route('admin.messages.index', array_filter(['q' => $search])) }}"
                        class="btn btn-sm {{ empty($status) || $status === 'all' ? 'btn-primary' : 'btn-admin-outline' }} d-inline-flex align-items-center gap-1"
                    >
                        <span>All</span>
                        <span class="badge {{ empty($status) || $status === 'all' ? 'bg-light text-dark' : 'bg-secondary' }}" style="font-size: 0.7rem;">
                            {{ $totalCount }}
                        </span>
                    </a>
                    <a
                        href="{{ route('admin.messages.index', array_filter(['status' => 'unread', 'q' => $search])) }}"
                        class="btn btn-sm {{ $status === 'unread' ? 'btn-warning text-dark fw-bold' : 'btn-admin-outline' }} d-inline-flex align-items-center gap-1"
                    >
                        <span>Unread</span>
                        <span class="badge {{ $status === 'unread' ? 'bg-dark text-warning' : 'bg-warning text-dark' }}" style="font-size: 0.7rem;">
                            {{ $unreadCount }}
                        </span>
                    </a>
                    <a
                        href="{{ route('admin.messages.index', array_filter(['status' => 'read', 'q' => $search])) }}"
                        class="btn btn-sm {{ $status === 'read' ? 'btn-primary' : 'btn-admin-outline' }} d-inline-flex align-items-center gap-1"
                    >
                        <span>Read</span>
                        <span class="badge {{ $status === 'read' ? 'bg-light text-dark' : 'bg-secondary' }}" style="font-size: 0.7rem;">
                            {{ max(0, $totalCount - $unreadCount) }}
                        </span>
                    </a>
                </div>

                <!-- Search Input Form -->
                <form method="GET" action="{{ route('admin.messages.index') }}" class="d-flex align-items-center gap-2">
                    @if(!empty($status) && $status !== 'all')
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <div class="input-group input-group-sm" style="min-width: 260px; max-width: 360px;">
                        <span class="input-group-text bg-darker border-secondary border-opacity-25 text-secondary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Search name, email, subject..."
                            class="form-control form-control-admin bg-darker text-light"
                            aria-label="Search messages"
                        >
                        @if(!empty($search))
                            <a href="{{ route('admin.messages.index', array_filter(['status' => $status])) }}" class="btn btn-outline-secondary btn-sm" title="Clear Search">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-primary btn-sm">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Messages Table Card -->
    <div class="content-card" id="messagesCardContainer">
        <div id="messagesTableContainer">
            @include('admin.messages._table')
        </div>
    </div>
</div>
@endsection

