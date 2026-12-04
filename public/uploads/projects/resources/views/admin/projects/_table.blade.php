<!-- Bulk Action Toolbar -->
<div id="projectsBulkToolbar" class="bulk-actions-toolbar m-3 mb-0">
    <div class="bulk-counter-pill">
        <i class="bi bi-check2-square text-primary fs-5"></i>
        <span><span id="projectsSelectedCount" class="bulk-counter-badge">0</span> projects selected</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="projectsClearSelectionBtn" class="btn btn-admin-outline btn-sm">
            <i class="bi bi-x-circle me-1"></i> Clear Selection
        </button>
        <button type="button" id="projectsBulkDeleteBtn" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#bulkDeleteProjectsModal">
            <i class="bi bi-trash-fill"></i> Bulk Delete
        </button>
    </div>
</div>

<div class="content-card-header">
    <h2 class="content-card-title">
        <i class="bi bi-collection-fill text-primary"></i>
        Projects Directory (<span class="directory-total-count">{{ $projects->total() }}</span>)
    </h2>
    <div class="d-flex align-items-center gap-2">
        <span class="text-secondary small d-none d-sm-inline directory-pagination-text">
            Showing {{ $projects->firstItem() ?? 0 }}-{{ $projects->lastItem() ?? 0 }} of {{ $projects->total() }}
        </span>
    </div>
</div>

<div class="content-card-body p-0">
    @if ($projects->isEmpty())
        <div class="empty-state py-5">
            <div class="empty-state-icon">
                <i class="bi bi-folder-x"></i>
            </div>
            <h3 class="empty-state-title">No Projects Found</h3>
            <p class="empty-state-desc">
                @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['status']) || (isset($filters['is_published']) && $filters['is_published'] !== ''))
                    No projects match your active search or filter criteria. Try resetting your filters.
                @else
                    You haven't added any projects yet. Start by publishing your best software development work.
                @endif
            </p>
            <div class="mt-3">
                @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['status']) || (isset($filters['is_published']) && $filters['is_published'] !== ''))
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-admin-outline btn-sm reset-filter-link">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                @else
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-admin-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Create First Project
                    </a>
                @endif
            </div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-dark-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 40px;" class="text-center">
                            <input type="checkbox" id="projectsSelectAll" class="bulk-select-all" aria-label="Select all projects on this page">
                        </th>
                        <th style="width: 75px;">Thumbnail</th>
                        <th>Project Details</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Visibility</th>
                        <th>Featured</th>
                        <th style="width: 70px;">Order</th>
                        <th style="width: 130px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="projectsTableBody">
                    @foreach ($projects as $project)
                        <tr id="project-row-{{ $project->id }}">
                            <!-- Row Checkbox -->
                            <td class="text-center">
                                <input type="checkbox" class="project-row-checkbox bulk-record-checkbox" value="{{ $project->id }}" aria-label="Select project {{ $project->title }}">
                            </td>

                            <!-- Thumbnail -->
                            <td>
                                <div class="project-thumb-box">
                                    @if ($project->thumbnail_url)
                                        <img src="{{ $project->thumbnail_url }}" alt="{{ $project->image_alt ?: $project->title }}" class="project-thumb-img" loading="lazy">
                                    @else
                                        <i class="bi bi-image text-muted fs-5"></i>
                                    @endif
                                </div>
                            </td>

                            <!-- Details -->
                            <td>
                                <div class="fw-bold text-light mb-1">{{ $project->title }}</div>
                                <div class="small text-muted font-monospace d-flex align-items-center gap-1 mb-1">
                                    <i class="bi bi-link-45deg"></i> /{{ $project->slug }}
                                </div>
                                @if (!empty($project->technologies))
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @foreach (array_slice($project->technologies, 0, 3) as $tech)
                                            <span class="badge bg-dark border border-secondary text-secondary py-1 px-2" style="font-size: 0.7rem;">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                        @if (count($project->technologies) > 3)
                                            <span class="badge bg-dark border border-secondary text-muted py-1 px-1" style="font-size: 0.65rem;">
                                                +{{ count($project->technologies) - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- Category -->
                            <td>
                                <span class="badge-admin badge-admin-info">
                                    {{ $project->category }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td>
                                <span class="badge-admin {{ $project->status_badge_class }}">
                                    {{ $project->status_label }}
                                </span>
                            </td>

                            <!-- Visibility -->
                            <td>
                                <button
                                    type="button"
                                    class="btn-toggle-badge border-0 bg-transparent p-0 btn-ajax-toggle"
                                    data-url="{{ route('admin.projects.toggle-published', $project) }}"
                                    title="Click to toggle published status"
                                >
                                    @if ($project->is_published)
                                        <span class="badge-admin badge-admin-success">
                                            <i class="bi bi-eye-fill"></i> Published
                                        </span>
                                    @else
                                        <span class="badge-admin badge-admin-warning">
                                            <i class="bi bi-eye-slash-fill"></i> Draft
                                        </span>
                                    @endif
                                </button>
                            </td>

                            <!-- Featured -->
                            <td>
                                <button
                                    type="button"
                                    class="btn-toggle-badge border-0 bg-transparent p-0 btn-ajax-toggle"
                                    data-url="{{ route('admin.projects.toggle-featured', $project) }}"
                                    title="Click to toggle featured status"
                                >
                                    @if ($project->is_featured)
                                        <span class="badge-admin badge-admin-warning" title="Featured on home page">
                                            <i class="bi bi-star-fill text-warning"></i> Featured
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </button>
                            </td>

                            <!-- Display Order -->
                            <td>
                                <span class="badge bg-secondary bg-opacity-25 text-secondary px-2 py-1 font-monospace">
                                    #{{ $project->display_order }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="action-btn view" title="Preview Project Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="action-btn edit" title="Edit Project">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="action-btn delete"
                                        title="Delete Project"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteProjectModal"
                                        data-project-id="{{ $project->id }}"
                                        data-project-title="{{ $project->title }}"
                                        data-action-url="{{ route('admin.projects.destroy', $project) }}"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($projects->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination-wrap">
                <div class="text-secondary small">
                    Showing {{ $projects->firstItem() }} to {{ $projects->lastItem() }} of {{ $projects->total() }} projects
                </div>
                <div>
                    {{ $projects->appends($filters ?? [])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>

