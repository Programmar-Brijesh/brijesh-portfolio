@extends('layouts.admin')

@section('title', 'Skills & Technologies')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Skills & Tech</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-stars"></i> Technical Competencies
                    </span>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-database-check"></i> Database-Driven
                    </span>
                </div>
                <h1 class="welcome-title mb-1">Skills & Technologies</h1>
                <p class="text-secondary mb-0 small" style="max-width: 650px;">
                    Manage technical abilities, frameworks, databases, and development tooling. Set proficiency levels, custom categories, and showcase highlights.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.skills.create') }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle-fill"></i> Add New Skill
                </a>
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

    @if (session('error'))
        <div class="alert alert-danger bg-opacity-10 border-danger text-danger d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <!-- Filters & Search Toolbar -->
    <div class="content-card mb-4">
        <div class="content-card-body p-3">
            <form method="GET" action="{{ route('admin.skills.index') }}" class="row g-2 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-md-4">
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="search"
                            class="form-control-custom"
                            placeholder="Search skills by name, category, or note..."
                            value="{{ $filters['search'] ?? '' }}"
                        >
                        <i class="bi bi-search input-icon-left"></i>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="col-6 col-md-2">
                    <select name="category" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Category">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" {{ ($filters['category'] ?? '') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Proficiency Filter -->
                <div class="col-6 col-md-2">
                    <select name="proficiency_level" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Level">
                        <option value="">All Levels</option>
                        <option value="Beginner" {{ ($filters['proficiency_level'] ?? '') === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="Intermediate" {{ ($filters['proficiency_level'] ?? '') === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="Advanced" {{ ($filters['proficiency_level'] ?? '') === 'Advanced' ? 'selected' : '' }}>Advanced</option>
                        <option value="Expert" {{ ($filters['proficiency_level'] ?? '') === 'Expert' ? 'selected' : '' }}>Expert</option>
                    </select>
                </div>

                <!-- Visibility Filter -->
                <div class="col-6 col-md-2">
                    <select name="is_published" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Visibility">
                        <option value="">All Visibility</option>
                        <option value="1" {{ ($filters['is_published'] ?? '') === '1' ? 'selected' : '' }}>Published Only</option>
                        <option value="0" {{ ($filters['is_published'] ?? '') === '0' ? 'selected' : '' }}>Drafts Only</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary flex-grow-1" title="Filter Skills">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['proficiency_level']) || (isset($filters['is_published']) && $filters['is_published'] !== ''))
                        <a href="{{ route('admin.skills.index') }}" class="btn btn-admin-outline" title="Clear Filters">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Skills Table Card -->
    <div class="content-card" id="skillsCardContainer">
        <div id="skillsTableContainer">
            @include('admin.skills._table')
        </div>
    </div>
</div>

<!-- Single Delete Confirmation Modal -->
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
                <p>Are you sure you want to permanently delete skill <strong class="text-light" id="deleteModalSkillName"></strong>?</p>
                <p class="small text-muted mb-0">
                    This action will remove the skill from all public portfolio displays and metrics immediately.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteSkillForm" method="POST" action="">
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

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" id="bulkDeleteSkillsModal" tabindex="-1" aria-labelledby="bulkDeleteSkillsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="bulkDeleteSkillsModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Bulk Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete <strong class="text-light"><span id="bulkDeleteSkillsCount">0</span> selected skills</strong>?</p>
                <div class="alert alert-danger bg-opacity-10 border-danger text-danger small py-2 mb-0">
                    <i class="bi bi-exclamation-octagon-fill me-1"></i>
                    <strong>Warning:</strong> This action is permanent and cannot be undone. Unselected skills will remain preserved.
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form id="bulkDeleteSkillsForm" method="POST" action="{{ route('admin.skills.bulk-destroy') }}">
                    @csrf
                    <div id="bulkDeleteSkillsHiddenInputs"></div>
                    <button type="submit" id="confirmBulkDeleteSkillsBtn" class="btn btn-danger">
                        <i class="bi bi-trash-fill me-1"></i> Delete Selected
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Single delete modal handler
        const deleteModal = document.getElementById('deleteSkillModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const name = button.getAttribute('data-skill-name');
                const actionUrl = button.getAttribute('data-action-url');

                const modalTitleSpan = deleteModal.querySelector('#deleteModalSkillName');
                const modalForm = deleteModal.querySelector('#deleteSkillForm');

                if (modalTitleSpan) modalTitleSpan.textContent = name;
                if (modalForm) modalForm.action = actionUrl;
            });
        }

        // Initialize bulk delete manager
        if (typeof window.initBulkDeleteManager === 'function') {
            window.initBulkDeleteManager({
                selectAllId: 'skillsSelectAll',
                recordCheckboxClass: 'skill-row-checkbox',
                toolbarId: 'skillsBulkToolbar',
                countSpanId: 'skillsSelectedCount',
                clearBtnId: 'skillsClearSelectionBtn',
                triggerModalBtnId: 'skillsBulkDeleteBtn',
                modalId: 'bulkDeleteSkillsModal',
                modalCountSpanId: 'bulkDeleteSkillsCount',
                modalFormId: 'bulkDeleteSkillsForm',
                modalHiddenInputsId: 'bulkDeleteSkillsHiddenInputs',
                confirmDeleteBtnId: 'confirmBulkDeleteSkillsBtn'
            });
        }
    });
</script>
@endpush

