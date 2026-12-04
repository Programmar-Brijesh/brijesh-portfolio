@extends('layouts.admin')

@section('title', 'Education: ' . $education->degree . ' at ' . $education->institution_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.educations.index') }}" class="text-secondary">Education</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">{{ $education->degree }}</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-mortarboard"></i> {{ $education->education_level }}
                    </span>
                    @if ($education->is_current)
                        <span class="badge-admin timeline-badge-current">
                            <i class="bi bi-circle-fill text-success" style="font-size: 0.45rem;"></i> Ongoing Studies
                        </span>
                    @endif
                    @if ($education->is_published)
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-eye-fill"></i> Published
                        </span>
                    @else
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-eye-slash-fill"></i> Draft
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">{{ $education->degree }}</h1>
                <p class="text-secondary mb-0 small">
                    <strong>{{ $education->institution_name }}</strong> &bull; {{ $education->field_of_study }} ({{ $education->duration_label }})
                    @if ($education->location)
                        &bull; <i class="bi bi-geo-alt"></i> {{ $education->location }}
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.educations.edit', $education) }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Qualification
                </a>
                <a href="{{ route('admin.educations.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Education
                </a>
                <button
                    type="button"
                    class="btn btn-outline-danger d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteEducationModal"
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
            <!-- Institution Spotlight Card -->
            <div class="content-card mb-4">
                <div class="content-card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="org-logo-box" style="width: 58px; height: 58px;">
                            @if ($education->institution_logo_url)
                                <img src="{{ $education->institution_logo_url }}" alt="{{ $education->institution_name }}" class="org-logo-img">
                            @else
                                <i class="bi bi-bank fs-2 text-muted"></i>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-light fs-4 fw-bold mb-1">{{ $education->degree }}</h2>
                            <div class="text-secondary small">
                                {{ $education->institution_name }} &bull; {{ $education->field_of_study }}
                            </div>
                        </div>
                    </div>

                    @if ($education->grade)
                        <div class="p-3 rounded mb-0" style="background: rgba(99, 102, 241, 0.08); border-left: 3px solid #6366f1;">
                            <h3 class="text-primary-light small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Academic Performance / Honor</h3>
                            <div class="text-light fw-bold font-monospace fs-6">
                                {{ $education->grade }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description / Highlights Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-journal-text text-primary"></i> Academic Overview & Curriculum
                    </h2>
                </div>
                <div class="content-card-body">
                    @if ($education->description)
                        <div class="text-light" style="line-height: 1.8; white-space: pre-line;">
                            {{ $education->description }}
                        </div>
                    @else
                        <div class="text-muted small">
                            No additional description or coursework details recorded for this credential.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-12 col-lg-4">
            <!-- External Website Link -->
            @if ($education->institution_website)
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-link-45deg text-primary"></i> Institution Website
                        </h2>
                    </div>
                    <div class="content-card-body">
                        <a href="{{ $education->institution_website }}" target="_blank" rel="noopener noreferrer" class="btn btn-admin-primary w-100 d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-globe"></i> Visit Campus Website
                            </span>
                            <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Credential Details Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-info-square-fill text-primary"></i> Credential Details
                    </h2>
                </div>
                <div class="content-card-body p-0">
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Level</span>
                            <span class="badge-admin badge-admin-info">{{ $education->education_level }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Major / Discipline</span>
                            <span class="text-light text-end small">{{ $education->field_of_study }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Location</span>
                            <span class="text-light text-end small">{{ $education->location ?: 'Not specified' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Start Date</span>
                            <span class="text-light font-monospace">{{ $education->start_date ? $education->start_date->format('M Y') : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Graduation Date</span>
                            <span class="text-light font-monospace">{{ $education->is_current ? 'Ongoing / Present' : ($education->end_date ? $education->end_date->format('M Y') : 'N/A') }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Grade / Score</span>
                            <span class="text-light font-monospace">{{ $education->grade ?: 'Not logged' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Display Priority</span>
                            <span class="font-monospace text-light">#{{ $education->display_order }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Visibility</span>
                            <span class="badge-admin {{ $education->is_published ? 'badge-admin-success' : 'badge-admin-warning' }}">
                                {{ $education->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteEducationModal" tabindex="-1" aria-labelledby="deleteEducationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="deleteEducationModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Education Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete qualification <strong class="text-light">{{ $education->degree }} at {{ $education->institution_name }}</strong>?</p>
                <p class="small text-muted mb-0">
                    This action cannot be undone. Associated institution logos will be securely erased from server storage.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.educations.destroy', $education) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash-fill"></i> Delete Education
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

