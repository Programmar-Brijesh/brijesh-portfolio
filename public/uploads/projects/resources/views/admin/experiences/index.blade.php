@extends('layouts.admin')

@section('title', 'Professional Experience')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Experience</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-briefcase-fill"></i> Career Timeline
                    </span>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-database-check"></i> Database-Driven
                    </span>
                </div>
                <h1 class="welcome-title mb-1">Professional Experience</h1>
                <p class="text-secondary mb-0 small" style="max-width: 650px;">
                    Manage your employment history, roles, key achievements, tech stack utilized, and ongoing career positions.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.experiences.create') }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle-fill"></i> Add Experience
                </a>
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

    @if (session('error'))
        <div class="alert alert-danger bg-opacity-10 border-danger text-danger d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <!-- Filters & Search Toolbar -->
    <div class="content-card mb-4">
        <div class="content-card-body p-3">
            <form method="GET" action="{{ route('admin.experiences.index') }}" class="row g-2 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-md-4">
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="search"
                            class="form-control-custom"
                            placeholder="Search by role, company, or tech..."
                            value="{{ $filters['search'] ?? '' }}"
                        >
                        <i class="bi bi-search input-icon-left"></i>
                    </div>
                </div>

                <!-- Employment Type Filter -->
                <div class="col-6 col-md-2">
                    <select name="employment_type" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Type">
                        <option value="">All Types</option>
                        @foreach (\App\Models\Experience::EMPLOYMENT_TYPES as $type)
                            <option value="{{ $type }}" {{ ($filters['employment_type'] ?? '') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Work Mode Filter -->
                <div class="col-6 col-md-2">
                    <select name="work_mode" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Mode">
                        <option value="">All Modes</option>
                        @foreach (\App\Models\Experience::WORK_MODES as $mode)
                            <option value="{{ $mode }}" {{ ($filters['work_mode'] ?? '') === $mode ? 'selected' : '' }}>
                                {{ $mode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Current Role Filter -->
                <div class="col-6 col-md-2">
                    <select name="is_current" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Status">
                        <option value="">All Roles</option>
                        <option value="1" {{ ($filters['is_current'] ?? '') === '1' ? 'selected' : '' }}>Current Roles Only</option>
                        <option value="0" {{ ($filters['is_current'] ?? '') === '0' ? 'selected' : '' }}>Past Roles Only</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary flex-grow-1" title="Filter Experience">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    @if (!empty($filters['search']) || !empty($filters['employment_type']) || !empty($filters['work_mode']) || (isset($filters['is_current']) && $filters['is_current'] !== '') || (isset($filters['is_published']) && $filters['is_published'] !== ''))
                        <a href="{{ route('admin.experiences.index') }}" class="btn btn-admin-outline" title="Clear Filters">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Experiences Table Card -->
    <div class="content-card" id="experiencesCardContainer">
        <div id="experiencesTableContainer">
            @include('admin.experiences._table')
        </div>
    </div>
</div>

<!-- Single Delete Confirmation Modal -->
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
                <p>Are you sure you want to permanently delete <strong class="text-light" id="deleteModalExpTitle"></strong>?</p>
                <p class="small text-muted mb-0">
                    This action cannot be undone. Associated company logos will be securely erased from server storage.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteExperienceForm" method="POST" action="">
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

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" id="bulkDeleteExperiencesModal" tabindex="-1" aria-labelledby="bulkDeleteExperiencesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="bulkDeleteExperiencesModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Bulk Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete <strong class="text-light"><span id="bulkDeleteExperiencesCount">0</span> selected experiences</strong>?</p>
                <div class="alert alert-danger bg-opacity-10 border-danger text-danger small py-2 mb-0">
                    <i class="bi bi-exclamation-octagon-fill me-1"></i>
                    <strong>Warning:</strong> This action is permanent and cannot be undone. Associated company logos will be securely removed. Unselected records will remain preserved.
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form id="bulkDeleteExperiencesForm" method="POST" action="{{ route('admin.experiences.bulk-destroy') }}">
                    @csrf
                    <div id="bulkDeleteExperiencesHiddenInputs"></div>
                    <button type="submit" id="confirmBulkDeleteExperiencesBtn" class="btn btn-danger">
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
        const deleteModal = document.getElementById('deleteExperienceModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const title = button.getAttribute('data-exp-title');
                const actionUrl = button.getAttribute('data-action-url');

                const modalTitleSpan = deleteModal.querySelector('#deleteModalExpTitle');
                const modalForm = deleteModal.querySelector('#deleteExperienceForm');

                if (modalTitleSpan) modalTitleSpan.textContent = title;
                if (modalForm) modalForm.action = actionUrl;
            });
        }

        // Initialize bulk delete manager
        if (typeof window.initBulkDeleteManager === 'function') {
            window.initBulkDeleteManager({
                selectAllId: 'experiencesSelectAll',
                recordCheckboxClass: 'experience-row-checkbox',
                toolbarId: 'experiencesBulkToolbar',
                countSpanId: 'experiencesSelectedCount',
                clearBtnId: 'experiencesClearSelectionBtn',
                triggerModalBtnId: 'experiencesBulkDeleteBtn',
                modalId: 'bulkDeleteExperiencesModal',
                modalCountSpanId: 'bulkDeleteExperiencesCount',
                modalFormId: 'bulkDeleteExperiencesForm',
                modalHiddenInputsId: 'bulkDeleteExperiencesHiddenInputs',
                confirmDeleteBtnId: 'confirmBulkDeleteExperiencesBtn'
            });
        }
    });
</script>
@endpush

