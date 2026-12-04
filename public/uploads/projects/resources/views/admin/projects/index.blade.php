@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Projects</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-folder2-open"></i> Portfolio Showcase
                    </span>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-database-check"></i> Dynamic MySQL CMS
                    </span>
                </div>
                <h1 class="welcome-title mb-1">Projects Management</h1>
                <p class="text-secondary mb-0 small" style="max-width: 650px;">
                    Create, edit, organize, and publish showcase items for your portfolio. Manage tech stacks, live links, and featured flags.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.projects.create') }}" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle-fill"></i> Add New Project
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
            <form method="GET" action="{{ route('admin.projects.index') }}" class="row g-2 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-md-4">
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="search"
                            class="form-control-custom"
                            placeholder="Search by title, description, or tech..."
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

                <!-- Status Filter -->
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Status">
                        <option value="">All Statuses</option>
                        <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="in_progress" {{ ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="discontinued" {{ ($filters['status'] ?? '') === 'discontinued' ? 'selected' : '' }}>Discontinued</option>
                    </select>
                </div>

                <!-- Published / Draft Filter -->
                <div class="col-6 col-md-2">
                    <select name="is_published" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" aria-label="Filter by Visibility">
                        <option value="">All Visibility</option>
                        <option value="1" {{ ($filters['is_published'] ?? '') === '1' ? 'selected' : '' }}>Published Only</option>
                        <option value="0" {{ ($filters['is_published'] ?? '') === '0' ? 'selected' : '' }}>Drafts Only</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary flex-grow-1" title="Filter Projects">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['status']) || isset($filters['is_published']) && $filters['is_published'] !== '')
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-admin-outline" title="Clear Filters">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Projects Table Card -->
    <div class="content-card" id="projectsCardContainer">
        <div id="projectsTableContainer">
            @include('admin.projects._table')
        </div>
    </div>
</div>

<!-- Single Delete Confirmation Modal -->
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
                <p>Are you sure you want to permanently delete project <strong class="text-light" id="deleteModalProjectTitle"></strong>?</p>
                <p class="small text-muted mb-0">
                    This action cannot be undone. Associated thumbnail images will be securely erased from server storage.
                </p>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteProjectForm" method="POST" action="">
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

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" id="bulkDeleteProjectsModal" tabindex="-1" aria-labelledby="bulkDeleteProjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title text-light" id="bulkDeleteProjectsModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Confirm Bulk Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                <p>Are you sure you want to permanently delete <strong class="text-light"><span id="bulkDeleteProjectsCount">0</span> selected projects</strong>?</p>
                <div class="alert alert-danger bg-opacity-10 border-danger text-danger small py-2 mb-0">
                    <i class="bi bi-exclamation-octagon-fill me-1"></i>
                    <strong>Warning:</strong> This action is permanent and cannot be undone. Associated thumbnails and gallery images will be securely removed. Unselected projects will remain preserved.
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-admin-outline" data-bs-dismiss="modal">Cancel</button>
                <form id="bulkDeleteProjectsForm" method="POST" action="{{ route('admin.projects.bulk-destroy') }}">
                    @csrf
                    <div id="bulkDeleteProjectsHiddenInputs"></div>
                    <button type="submit" id="confirmBulkDeleteProjectsBtn" class="btn btn-danger">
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
        const deleteModal = document.getElementById('deleteProjectModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const title = button.getAttribute('data-project-title');
                const actionUrl = button.getAttribute('data-action-url');

                const modalTitleSpan = deleteModal.querySelector('#deleteModalProjectTitle');
                const modalForm = deleteModal.querySelector('#deleteProjectForm');

                if (modalTitleSpan) modalTitleSpan.textContent = title;
                if (modalForm) modalForm.action = actionUrl;
            });
        }

        // Initialize bulk delete manager
        if (typeof window.initBulkDeleteManager === 'function') {
            window.initBulkDeleteManager({
                selectAllId: 'projectsSelectAll',
                recordCheckboxClass: 'project-row-checkbox',
                toolbarId: 'projectsBulkToolbar',
                countSpanId: 'projectsSelectedCount',
                clearBtnId: 'projectsClearSelectionBtn',
                triggerModalBtnId: 'projectsBulkDeleteBtn',
                modalId: 'bulkDeleteProjectsModal',
                modalCountSpanId: 'bulkDeleteProjectsCount',
                modalFormId: 'bulkDeleteProjectsForm',
                modalHiddenInputsId: 'bulkDeleteProjectsHiddenInputs',
                confirmDeleteBtnId: 'confirmBulkDeleteProjectsBtn'
            });
        }
    });
</script>
@endpush

