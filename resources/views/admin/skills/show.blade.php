@extends('layouts.admin')

@section('title', 'Skill Details: ' . $skill->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.skills.index') }}" class="text-secondary">Skills & Tech</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">{{ $skill->name }}</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-folder-check"></i> {{ $skill->category }}
                    </span>
                    <span class="badge-admin {{ $skill->proficiency_badge_class }}">
                        {{ $skill->proficiency_level }} ({{ $skill->proficiency_percentage }}%)
                    </span>
                    @if ($skill->is_published)
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-eye-fill"></i> Published
                        </span>
                    @else
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-eye-slash-fill"></i> Draft
                        </span>
                    @endif
                    @if ($skill->is_featured)
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-star-fill text-warning"></i> Featured
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1 d-flex align-items-center gap-2">
                    <i class="{{ $skill->icon_class }} text-primary"></i> {{ $skill->name }}
                </h1>
                <p class="text-secondary mb-0 small font-monospace">
                    Display Priority: #{{ $skill->display_order }} &bull; Experience: {{ $skill->years_of_experience ? $skill->years_of_experience . ' Years' : 'Not Specified' }}
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Skill
                </a>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Skills
                </a>
                <button
                    type="button"
                    class="btn btn-outline-danger d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteSkillModal"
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
        <!-- Main Column (Visual Spotlight & Description) -->
        <div class="col-12 col-lg-8">
            <!-- Skill Showcase Card -->
            <div class="content-card mb-4">
                <div class="content-card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="skill-icon-badge" style="width: 58px; height: 58px; font-size: 1.8rem;">
                            <i class="{{ $skill->icon_class }}"></i>
                        </div>
                        <div>
                            <h2 class="text-light fs-4 fw-bold mb-1">{{ $skill->name }}</h2>
                            <div class="text-secondary small">{{ $skill->category }}</div>
                        </div>
                    </div>

                    <!-- Progress Bar & Percentage Callout -->
                    <div class="p-3 rounded mb-3" style="background: rgba(10, 15, 29, 0.7); border: 1px solid var(--border-color);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">
                                Proficiency Rating
                            </span>
                            <span class="text-light fw-bold font-monospace fs-5">
                                {{ $skill->proficiency_percentage }}%
                            </span>
                        </div>
                        <div class="skill-progress-track" style="height: 10px;">
                            <div
                                class="skill-progress-fill {{ strtolower($skill->proficiency_level) }}"
                                style="width: {{ $skill->proficiency_percentage }}%;"
                            ></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
                            <span>Level: <strong class="text-light">{{ $skill->proficiency_level }}</strong></span>
                            <span>Experience: <strong class="text-light">{{ $skill->years_of_experience ? $skill->years_of_experience . ' yrs' : 'Not specified' }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description / Architectural Note -->
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-card-text text-primary"></i> Context & Technical Notes
                    </h2>
                </div>
                <div class="content-card-body">
                    @if ($skill->short_description)
                        <div class="text-light" style="line-height: 1.8; white-space: pre-line;">
                            {{ $skill->short_description }}
                        </div>
                    @else
                        <div class="text-muted small">
                            No additional description or architectural notes provided for this skill.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column (Technical Specifications) -->
        <div class="col-12 col-lg-4">
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-info-square-fill text-primary"></i> Skill Metadata
                    </h2>
                </div>
                <div class="content-card-body p-0">
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Category</span>
                            <span class="text-light fw-semibold">{{ $skill->category }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Level</span>
                            <span class="badge-admin {{ $skill->proficiency_badge_class }}">{{ $skill->proficiency_level }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Rating</span>
                            <span class="text-light font-monospace fw-bold">{{ $skill->proficiency_percentage }}%</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Experience</span>
                            <span class="text-light">{{ $skill->years_of_experience ? $skill->years_of_experience . ' Years' : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Icon Class</span>
                            <span class="font-monospace text-light small">{{ $skill->icon_name ?: 'Default' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Visibility</span>
                            <span class="badge-admin {{ $skill->is_published ? 'badge-admin-success' : 'badge-admin-warning' }}">
                                {{ $skill->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Featured State</span>
                            <span class="text-light">{{ $skill->is_featured ? 'Yes (Featured)' : 'No' }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Display Priority</span>
                            <span class="font-monospace text-light">#{{ $skill->display_order }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Created</span>
                            <span class="text-muted small">{{ $skill->created_at->format('M d, Y') }}</span>
                        </li>
                        <li class="list-group-item bg-transparent border-secondary border-opacity-10 text-secondary d-flex justify-content-between align-items-center py-3 px-3">
                            <span class="small">Updated</span>
                            <span class="text-muted small">{{ $skill->updated_at->format('M d, Y') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteSkillModal" tabindex="-1" aria-labelledby="deleteSkillModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="deleteSkillModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Skill Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete skill <strong class="text-light">{{ $skill->name }}</strong>?</p>
                <p class="small text-muted mb-0">
                    This action will immediately remove this skill from public portfolio displays and stats.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash-fill"></i> Delete Skill
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

