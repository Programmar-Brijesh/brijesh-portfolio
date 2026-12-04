@extends('layouts.admin')

@section('title', 'Experience: ' . $experience->job_title . ' at ' . $experience->company_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.experiences.index') }}" class="text-secondary">Experience</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">{{ $experience->company_name }}</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-admin {{ $experience->employment_badge_class }}">
                        <i class="bi bi-briefcase"></i> {{ $experience->employment_type }}
                    </span>
                    <span class="badge-admin badge-admin-info">
                        {{ $experience->work_mode }}
                    </span>
                    @if ($experience->is_current)
                        <span class="badge-admin timeline-badge-current">
                            <i class="bi bi-circle-fill text-success" style="font-size: 0.45rem;"></i> Current Role
                        </span>
                    @endif
                    @if ($experience->is_published)
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-eye-fill"></i> Published
                        </span>
                    @else
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-eye-slash-fill"></i> Draft
                        </span>
                    @endif
                    @if ($experience->is_featured)
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-star-fill text-warning"></i> Featured
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">{{ $experience->job_title }}</h1>
                <p class="text-secondary mb-0 small">
                    <strong>{{ $experience->company_name }}</strong> &bull; {{ $experience->duration_label }}
                    @if ($experience->work_location)
                        &bull; <i class="bi bi-geo-alt"></i> {{ $experience->work_location }}
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.experiences.edit', $experience) }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Role
                </a>
                <a href="{{ route('admin.experiences.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Experience
                </a>
                <button
                    type="button"
                    class="btn btn-outline-danger d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteExperienceModal"
                >
                    <i class="bi bi-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('status'))
        <div class="alert alert-success bg-opacity-10 border-success text-success d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Column -->
        <div class="col-12 col-lg-8">
            <!-- Organization Spotlight Card -->
            <div class="content-card mb-4">
                <div class="content-card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="org-logo-box" style="width: 58px; height: 58px;">
                            @if ($experience->company_logo_url)
                                <img src="{{ $experience->company_logo_url }}" alt="{{ $experience->company_name }}" class="org-logo-img">
                            @else
                                <i class="bi bi-building fs-2 text-muted"></i>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-light fs-4 fw-bold mb-1">{{ $experience->job_title }}</h2>
                            <div class="text-secondary small">
                                {{ $experience->company_name }} &bull; {{ $experience->duration_label }}
                            </div>
                        </div>
                    </div>

                    @if ($experience->short_description)
                        <div class="p-3 rounded mb-0" style="background: rgba(99, 102, 241, 0.08); border-left: 3px solid #6366f1;">
                            <h3 class="text-primary-light small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Role Overview</h3>
                            <p class="text-light mb-0" style="line-height: 1.6;">
                                {{ $experience->short_description }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Detailed Responsibilities Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-journal-text text-primary"></i> Key Responsibilities & Achievements
                    </h2>
                </div>
                <div class="content-card-body">
                    @if ($experience->detailed_responsibilities)
                        <div class="text-light" style="line-height: 1.8; white-space: pre-line;">
                            {{ $experience->detailed_responsibilities }}
                        </div>
                    @else
                        <div class="text-muted small">
                            No detailed responsibilities or achievements logged for this role.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Technologies Used Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-stack text-primary"></i> Technologies & Tools
                    </h2>
                </div>
                <div class="content-card-body">
                    @if (!empty($experience->technologies))
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($experience->technologies as $tech)
                                <span class="badge bg-dark border border-secondary text-light px-3 py-2 fs-6">
                                    <i class="bi bi-check2 text-primary me-1"></i> {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <span class="text-muted small">No technologies specified.</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-12 col-lg-4">
            <!-- External Website Link -->
            @if ($experience->company_website)
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-link-45deg text-primary"></i> Company Link
                        </h2>
                    </div>
                    <div class="content-card-body">
                        <a href="{{ $experience->company_website }}" target="_blank" rel="noopener noreferrer" class="btn btn-admin-primary w-100 d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-globe"></i> Visit Website
                            </span>
                            <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Role Specifications Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-info-square-fill text-primary"></i> Role Details
                    </h2>
                </div>
                <div class="content-card-body p-0">
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Employment</span>
                            <span class="badge-admin {{ $experience->employment_badge_class }}">{{ $experience->employment_type }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Work Arrangement</span>
                            <span class="text-light">{{ $experience->work_mode }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Location</span>
                            <span class="text-light text-end small">{{ $experience->work_location ?: 'Not specified' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Start Date</span>
                            <span class="text-light font-monospace">{{ $experience->start_date ? $experience->start_date->format('M Y') : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">End Date</span>
                            <span class="text-light font-monospace">{{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : 'N/A') }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Display Priority</span>
                            <span class="font-monospace text-light">#{{ $experience->display_order }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Visibility</span>
                            <span class="badge-admin {{ $experience->is_published ? 'badge-admin-success' : 'badge-admin-warning' }}">
                                {{ $experience->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteExperienceModal" tabindex="-1" aria-labelledby="deleteExperienceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="deleteExperienceModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Experience Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete role <strong class="text-light">{{ $experience->job_title }} at {{ $experience->company_name }}</strong>?</p>
                <p class="small text-muted mb-0">
                    This action cannot be undone. Associated company logos will be securely erased from server storage.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash-fill"></i> Delete Experience
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

