@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active text-light" aria-current="page">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Welcome Banner Section -->
    <div class="welcome-banner">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="min-w-0">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-success">
                        <span class="role-dot"></span> Active Administrator Session
                    </span>
                    <span class="text-muted small">
                        <i class="bi bi-clock me-1"></i> {{ now()->format('l, F j, Y') }}
                    </span>
                </div>
                <h1 class="welcome-title mb-1">
                    Welcome back, {{ $admin->name }}!
                </h1>
                <p class="text-secondary mb-0 small" style="max-width: 600px;">
                    Portfolio control center for <strong>PROGRAMMER BRIJESH</strong>. Single-administrator environment configured.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 w-100 w-md-auto mt-2 mt-md-0">
                <button type="button" id="refreshDashboardStatsBtn" class="btn btn-admin-outline flex-fill flex-md-grow-0 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-arrow-clockwise"></i> <span>Refresh Stats</span>
                </button>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-admin-outline flex-fill flex-md-grow-0 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-eye"></i> View Public Site
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline flex-fill flex-md-grow-0">
                    @csrf
                    <button type="submit" class="btn btn-admin-outline text-danger w-100 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistics Overview Cards (Real Database Queries) -->
    <div class="row g-3 mb-4">
        <!-- Projects Count -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-card-header">
                        <div class="stat-icon primary">
                            <i class="bi bi-folder-check"></i>
                        </div>
                        <span class="badge-admin {{ $hasProjectsTable ? 'badge-admin-info' : 'badge-admin-warning' }}">
                            {{ $hasProjectsTable ? 'Live Table' : 'Table Pending' }}
                        </span>
                    </div>
                    <div class="stat-label">Total Projects</div>
                    <div class="stat-value" id="dashProjectCount">{{ $projectCount }}</div>
                </div>
                <div class="stat-meta">
                    @if($hasProjectsTable)
                        <i class="bi bi-check2-circle text-success"></i> Queried from `projects`
                    @else
                        <i class="bi bi-hourglass-split text-warning"></i> Module awaiting migration
                    @endif
                </div>
            </div>
        </div>

        <!-- Skills Count -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-card-header">
                        <div class="stat-icon cyan">
                            <i class="bi bi-stars"></i>
                        </div>
                        <span class="badge-admin {{ $hasSkillsTable ? 'badge-admin-info' : 'badge-admin-warning' }}">
                            {{ $hasSkillsTable ? 'Live Table' : 'Table Pending' }}
                        </span>
                    </div>
                    <div class="stat-label">Total Skills</div>
                    <div class="stat-value" id="dashSkillsCount">{{ $skillsCount }}</div>
                </div>
                <div class="stat-meta">
                    @if($hasSkillsTable)
                        <i class="bi bi-check2-circle text-success"></i> Active Skills queried from `skills`
                    @else
                        <i class="bi bi-hourglass-split text-warning"></i> Active Skills awaiting migration
                    @endif
                </div>
            </div>
        </div>

        <!-- Experience Count -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-card-header">
                        <div class="stat-icon emerald">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <span class="badge-admin {{ $hasExperiencesTable ? 'badge-admin-info' : 'badge-admin-warning' }}">
                            {{ $hasExperiencesTable ? 'Live Table' : 'Table Pending' }}
                        </span>
                    </div>
                    <div class="stat-label">Experience Entries</div>
                    <div class="stat-value" id="dashExperienceCount">{{ $experienceCount }}</div>
                </div>
                <div class="stat-meta">
                    @if($hasExperiencesTable)
                        <i class="bi bi-check2-circle text-success"></i> Experience Records in `experiences`
                    @else
                        <i class="bi bi-hourglass-split text-warning"></i> Experience Records awaiting migration
                    @endif
                </div>
            </div>
        </div>

        <!-- Contact Messages Count -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-card-header">
                        <div class="stat-icon amber">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <a href="{{ route('admin.messages.index') }}" class="text-decoration-none">
                            <span class="badge-admin {{ $hasMessagesTable ? ($unreadMessagesCount > 0 ? 'badge-admin-warning' : 'badge-admin-success') : 'badge-admin-warning' }}" id="dashUnreadMessagesBadge">
                                {{ $hasMessagesTable ? ($unreadMessagesCount . ' unread') : 'Table Pending' }}
                            </span>
                        </a>
                    </div>
                    <div class="stat-label">Contact Inquiries</div>
                    <div class="stat-value" id="dashTotalMessagesCount">{{ $totalMessagesCount }}</div>
                </div>
                <div class="stat-meta d-flex justify-content-between align-items-center">
                    @if($hasMessagesTable)
                        <span><i class="bi bi-check2-circle text-success"></i> {{ $unreadMessagesCount }} unread inquiries</span>
                        <a href="{{ route('admin.messages.index') }}" class="small text-info text-decoration-none">Inbox &rarr;</a>
                    @else
                        <span><i class="bi bi-hourglass-split text-warning"></i> Contact Inquiries awaiting migration</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Profile Completion & Contact Messages -->
    <div class="row g-3 g-lg-4">
        <!-- Profile Completion Overview -->
        <div class="col-12 col-lg-5">
            <div class="content-card h-100">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-person-badge-fill text-primary"></i> Profile Completion
                    </h2>
                    <span class="badge-admin badge-admin-success">{{ $profileCompletionPercentage }}% Complete</span>
                </div>
                <div class="content-card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small fw-medium">Administrator Profile Readiness</span>
                            <span class="text-white small fw-bold">{{ $profileCompletionPercentage }}% Complete</span>
                        </div>
                        <div class="progress-dark">
                            <div class="progress-bar" role="progressbar" style="width: {{ $profileCompletionPercentage }}%;" aria-valuenow="{{ $profileCompletionPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <div class="checklist-group">
                        @foreach ($profileChecks as $check)
                            <div class="checklist-item">
                                <div class="d-flex align-items-start min-w-0 me-2">
                                    <span class="check-icon {{ $check['completed'] ? 'done' : 'pending' }}">
                                        <i class="bi {{ $check['completed'] ? 'bi-check' : 'bi-dash' }}"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-white small fw-medium text-break">{{ $check['title'] }}</div>
                                        <div class="text-muted text-break" style="font-size: 0.75rem;">{{ $check['detail'] }}</div>
                                    </div>
                                </div>
                                <span class="badge-admin {{ $check['completed'] ? 'badge-admin-success' : 'badge-admin-warning' }} flex-shrink-0" style="font-size: 0.7rem;">
                                    {{ $check['completed'] ? 'Verified' : 'Action Needed' }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-3 border-top" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                            <div class="min-w-0">
                                <div class="text-secondary small">Authenticated As:</div>
                                <div class="text-white small fw-bold text-truncate">{{ $admin->email }}</div>
                            </div>
                            <span class="badge-admin badge-admin-info flex-shrink-0">
                                <i class="bi bi-shield-lock"></i> Single Admin Mode
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Contact Messages -->
        <div class="col-12 col-lg-7">
            <div class="content-card h-100">
                <div class="content-card-header d-flex justify-content-between align-items-center">
                    <h2 class="content-card-title mb-0">
                        <i class="bi bi-chat-left-text-fill text-warning"></i> Recent Contact Messages
                    </h2>
                    <div class="d-flex align-items-center gap-2">
                        @if($hasMessagesTable)
                            <span class="badge-admin badge-admin-info">{{ $recentMessages->count() }} of {{ $totalMessagesCount }}</span>
                            <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-admin-outline py-0 px-2" style="font-size: 0.75rem;">
                                View All &rarr;
                            </a>
                        @else
                            <span class="badge-admin badge-admin-warning">Awaiting Contact Table</span>
                        @endif
                    </div>
                </div>
                <div class="content-card-body p-0">
                    @if ($hasMessagesTable && $recentMessages->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-dark-custom mb-0">
                                <thead>
                                    <tr>
                                        <th>Sender</th>
                                        <th>Subject</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentMessages as $msg)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="text-decoration-none">
                                                    <div class="fw-medium text-white text-truncate" style="max-width: 140px;">{{ $msg->name ?? 'Anonymous' }}</div>
                                                    <div class="text-muted small text-truncate" style="max-width: 140px;">{{ $msg->email ?? 'No email' }}</div>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="text-decoration-none">
                                                    <div class="text-secondary text-truncate" style="max-width: 180px;">
                                                        {{ $msg->subject ?? $msg->message ?? 'No subject' }}
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="text-muted small text-nowrap">
                                                {{ isset($msg->created_at) ? \Carbon\Carbon::parse($msg->created_at)->format('M d, H:i') : 'N/A' }}
                                            </td>
                                            <td>
                                                @if ((isset($msg->status) && $msg->status === 'unread') || (isset($msg->is_read) && !$msg->is_read))
                                                    <span class="badge-admin badge-admin-warning">Unread</span>
                                                @else
                                                    <span class="badge-admin badge-admin-info">Read</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="bi bi-inbox"></i>
                            </div>
                            <div class="empty-state-title">
                                @if($hasMessagesTable)
                                    No contact inquiries yet
                                @else
                                    Contact inquiries table not yet created
                                @endif
                            </div>
                            <div class="empty-state-desc">
                                @if($hasMessagesTable)
                                    When visitors send messages through your portfolio contact form, they will appear right here in real time.
                                @else
                                    Queries are wired to real database tables (`contact_messages` or `messages`). Real data will automatically populate once the contact table is migrated in the upcoming module.
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Infrastructure & Hosting Environment Details (InfinityFree Compatibility) -->
    <div class="row g-3 mt-2">
        <div class="col-12">
            <div class="content-card mb-0">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-hdd-network-fill text-info"></i> Environment & Hosting Target
                    </h2>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-check2"></i> InfinityFree Compatible
                    </span>
                </div>
                <div class="content-card-body">
                    <div class="row g-3 text-secondary small">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="text-muted">Hosting Target</div>
                            <div class="text-white fw-bold text-break">InfinityFree (Apache / cPanel)</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="text-muted">PHP Engine</div>
                            <div class="text-white fw-bold text-break">PHP {{ PHP_VERSION }}</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="text-muted">Database Engine</div>
                            <div class="text-white fw-bold text-break">MySQL ({{ config('database.connections.mysql.database') }})</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="text-muted">Assets Strategy</div>
                            <div class="text-white fw-bold text-break">Bootstrap 5 CDN + Plain CSS</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
