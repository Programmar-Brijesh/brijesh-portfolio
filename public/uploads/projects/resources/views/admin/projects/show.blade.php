@extends('layouts.admin')

@section('title', 'Project Preview: ' . $project->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}" class="text-secondary">Projects</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">{{ $project->title }}</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-folder-check"></i> {{ $project->category }}
                    </span>
                    <span class="badge-admin {{ $project->status_badge_class }}">
                        {{ $project->status_label }}
                    </span>
                    @if ($project->is_published)
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-eye-fill"></i> Published
                        </span>
                    @else
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-eye-slash-fill"></i> Draft
                        </span>
                    @endif
                    @if ($project->is_featured)
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-star-fill text-warning"></i> Featured
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">{{ $project->title }}</h1>
                <p class="text-secondary mb-0 small font-monospace">
                    <i class="bi bi-link-45deg"></i> Slug: /{{ $project->slug }} &bull; Display Order: #{{ $project->display_order }}
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Project
                </a>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Projects
                </a>
                <button
                    type="button"
                    class="btn btn-outline-danger d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteProjectModal"
                >
                    <i class="bi bi-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Status -->
    @if (session('status'))
        <div class="alert alert-success bg-opacity-10 border-success text-success d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Column (Visuals, Descriptions, Architecture) -->
        <div class="col-12 col-lg-8">
            <!-- Thumbnail Showcase Card -->
            <div class="content-card mb-4">
                <div class="content-card-body p-0">
                    @if ($project->thumbnail_url)
                        <div class="position-relative" style="max-height: 440px; overflow: hidden; background: #070a12;">
                            <img
                                src="{{ $project->thumbnail_url }}"
                                alt="{{ $project->image_alt ?: $project->title }}"
                                class="w-100 h-100"
                                style="object-fit: cover; max-height: 440px; display: block;"
                            >
                            @if ($project->image_alt)
                                <div class="position-absolute bottom-0 start-0 end-0 p-2 bg-dark bg-opacity-75 text-secondary small text-center">
                                    <i class="bi bi-info-circle me-1"></i> {{ $project->image_alt }}
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-card-image fs-1 d-block mb-2"></i>
                            <span>No cover image uploaded for this project</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Overview & Narrative Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-text-paragraph text-primary"></i> Project Overview
                    </h2>
                </div>
                <div class="content-card-body">
                    <!-- Short Description -->
                    <div class="p-3 rounded mb-4" style="background: rgba(99, 102, 241, 0.08); border-left: 3px solid #6366f1;">
                        <h3 class="text-primary-light small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Short Summary</h3>
                        <p class="text-light mb-0 fs-6" style="line-height: 1.6;">
                            {{ $project->short_description }}
                        </p>
                    </div>

                    <!-- Full In-Depth Narrative -->
                    <h3 class="text-light fs-6 fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-journal-text text-secondary"></i> Detailed Description & Architecture
                    </h3>
                    <div class="text-secondary" style="line-height: 1.8; white-space: pre-line;">
                        {{ $project->full_description }}
                    </div>
                </div>
            </div>

            <!-- Technology Stack Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-stack text-primary"></i> Technologies & Tools Used
                    </h2>
                </div>
                <div class="content-card-body">
                    @if (!empty($project->technologies))
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($project->technologies as $tech)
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

        <!-- Right Column (Links, Metadata, Status) -->
        <div class="col-12 col-lg-4">
            <!-- External Links Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-link-45deg text-primary"></i> Project Links
                    </h2>
                </div>
                <div class="content-card-body">
                    <div class="d-grid gap-2">
                        @if ($project->live_demo_url)
                            <a href="{{ $project->live_demo_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-admin-primary d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="bi bi-globe"></i> Live Application Demo
                                </span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        @else
                            <button class="btn btn-admin-outline text-muted text-start" disabled>
                                <i class="bi bi-globe me-2"></i> No Live Demo Link
                            </button>
                        @endif

                        @if ($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-admin-outline text-light d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="bi bi-github"></i> Source Code Repository
                                </span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        @else
                            <button class="btn btn-admin-outline text-muted text-start" disabled>
                                <i class="bi bi-github me-2"></i> No GitHub Link
                            </button>
                        @endif

                        @if ($project->documentation_url)
                            <a href="{{ $project->documentation_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-admin-outline text-light d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="bi bi-journal-code"></i> Project Documentation
                                </span>
                                <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Project Details Card -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-info-square-fill text-primary"></i> Project Details
                    </h2>
                </div>
                <div class="content-card-body p-0">
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Category</span>
                            <span class="text-light fw-semibold">{{ $project->category }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Development Status</span>
                            <span class="badge-admin {{ $project->status_badge_class }}">{{ $project->status_label }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Visibility</span>
                            <span class="badge-admin {{ $project->is_published ? 'badge-admin-success' : 'badge-admin-warning' }}">
                                {{ $project->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Featured Priority</span>
                            <span class="text-light">{{ $project->is_featured ? 'Yes (Featured)' : 'No' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Display Order</span>
                            <span class="font-monospace text-light">#{{ $project->display_order }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Timeline</span>
                            <span class="text-light small text-end">
                                {{ $project->start_date ? $project->start_date->format('M Y') : 'N/A' }}
                                &rarr;
                                {{ $project->completion_date ? $project->completion_date->format('M Y') : 'Present' }}
                            </span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Created At</span>
                            <span class="text-muted small">{{ $project->created_at->format('M d, Y H:i') }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Last Updated</span>
                            <span class="text-muted small">{{ $project->updated_at->format('M d, Y H:i') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteProjectModal" tabindex="-1" aria-labelledby="deleteProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="deleteProjectModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Project Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete project <strong class="text-light">{{ $project->title }}</strong>?</p>
                <p class="small text-muted mb-0">
                    This action cannot be undone. Associated thumbnail images will be securely erased from server storage.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash-fill"></i> Delete Project
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

