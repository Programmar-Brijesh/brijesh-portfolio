<!-- Bulk Action Toolbar -->
<div id="experiencesBulkToolbar" class="bulk-actions-toolbar m-3 mb-0">
    <div class="bulk-counter-pill">
        <i class="bi bi-check2-square text-primary fs-5"></i>
        <span><span id="experiencesSelectedCount" class="bulk-counter-badge">0</span> experiences selected</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="experiencesClearSelectionBtn" class="btn btn-admin-outline btn-sm">
            <i class="bi bi-x-circle me-1"></i> Clear Selection
        </button>
        <button type="button" id="experiencesBulkDeleteBtn" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#bulkDeleteExperiencesModal">
            <i class="bi bi-trash-fill"></i> Bulk Delete
        </button>
    </div>
</div>

<div class="content-card-header">
    <h2 class="content-card-title">
        <i class="bi bi-briefcase-fill text-primary"></i>
        Experience Directory (<span class="directory-total-count">{{ $experiences->total() }}</span>)
    </h2>
    <div class="d-flex align-items-center gap-2">
        <span class="text-secondary small d-none d-sm-inline directory-pagination-text">
            Showing {{ $experiences->firstItem() ?? 0 }}-{{ $experiences->lastItem() ?? 0 }} of {{ $experiences->total() }}
        </span>
    </div>
</div>

<div class="content-card-body p-0">
    @if ($experiences->isEmpty())
        <div class="empty-state py-5">
            <div class="empty-state-icon">
                <i class="bi bi-briefcase"></i>
            </div>
            <h3 class="empty-state-title">No Experience Records Found</h3>
            <p class="empty-state-desc">
                @if (!empty($filters['search']) || !empty($filters['employment_type']) || !empty($filters['work_mode']) || (isset($filters['is_current']) && $filters['is_current'] !== ''))
                    No experience records match your search or filter criteria. Try resetting your filters.
                @else
                    You haven't added any professional work experience yet. Start by recording your current or past software development roles.
                @endif
            </p>
            <div class="mt-3">
                @if (!empty($filters['search']) || !empty($filters['employment_type']) || !empty($filters['work_mode']) || (isset($filters['is_current']) && $filters['is_current'] !== ''))
                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-admin-outline btn-sm reset-filter-link">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                @else
                    <a href="{{ route('admin.experiences.create') }}" class="btn btn-admin-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add First Role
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
                            <input type="checkbox" id="experiencesSelectAll" class="bulk-select-all" aria-label="Select all experience records on this page">
                        </th>
                        <th style="width: 55px;">Logo</th>
                        <th>Role &amp; Organization</th>
                        <th>Period / Duration</th>
                        <th>Type</th>
                        <th>Mode</th>
                        <th>Visibility</th>
                        <th>Featured</th>
                        <th style="width: 70px;">Order</th>
                        <th style="width: 130px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="experiencesTableBody">
                    @foreach ($experiences as $exp)
                        <tr id="experience-row-{{ $exp->id }}">
                            <!-- Row Checkbox -->
                            <td class="text-center">
                                <input type="checkbox" class="experience-row-checkbox bulk-record-checkbox" value="{{ $exp->id }}" aria-label="Select experience {{ $exp->job_title }} at {{ $exp->company_name }}">
                            </td>

                            <!-- Logo -->
                            <td>
                                <div class="org-logo-box">
                                    @if ($exp->company_logo_url)
                                        <img src="{{ $exp->company_logo_url }}" alt="{{ $exp->company_name }}" class="org-logo-img">
                                    @else
                                        <i class="bi bi-building text-muted fs-5"></i>
                                    @endif
                                </div>
                            </td>

                            <!-- Role & Company -->
                            <td>
                                <div class="fw-bold text-light mb-0">{{ $exp->job_title }}</div>
                                <div class="small text-secondary mb-1">
                                    {{ $exp->company_name }}
                                    @if ($exp->work_location)
                                        &bull; <span class="text-muted">{{ $exp->work_location }}</span>
                                    @endif
                                </div>
                                @if (!empty($exp->technologies))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach (array_slice($exp->technologies, 0, 3) as $tech)
                                            <span class="badge bg-dark border border-secondary text-secondary py-0 px-2" style="font-size: 0.68rem;">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                        @if (count($exp->technologies) > 3)
                                            <span class="badge bg-dark border border-secondary text-muted py-0 px-1" style="font-size: 0.65rem;">
                                                +{{ count($exp->technologies) - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- Period / Duration -->
                            <td>
                                <div class="d-flex flex-column align-items-start gap-1">
                                    <span class="small font-monospace text-light">
                                        {{ $exp->duration_label }}
                                    </span>
                                    @if ($exp->is_current)
                                        <span class="badge-admin timeline-badge-current" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">
                                            <i class="bi bi-circle-fill text-success" style="font-size: 0.45rem;"></i> Current
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Employment Type -->
                            <td>
                                <span class="badge-admin {{ $exp->employment_badge_class }}">
                                    {{ $exp->employment_type }}
                                </span>
                            </td>

                            <!-- Work Mode -->
                            <td>
                                <span class="text-secondary small">
                                    {{ $exp->work_mode }}
                                </span>
                            </td>

                            <!-- Visibility -->
                            <td>
                                <button
                                    type="button"
                                    class="btn-toggle-badge border-0 bg-transparent p-0 btn-ajax-toggle"
                                    data-url="{{ route('admin.experiences.toggle-published', $exp) }}"
                                    title="Click to toggle published status"
                                >
                                    @if ($exp->is_published)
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
                                @if ($exp->is_featured)
                                    <span class="badge-admin badge-admin-warning" title="Featured Role">
                                        <i class="bi bi-star-fill text-warning"></i> Featured
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>

                            <!-- Display Order -->
                            <td>
                                <span class="badge bg-secondary bg-opacity-25 text-secondary px-2 py-1 font-monospace">
                                    #{{ $exp->display_order }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.experiences.show', $exp) }}" class="action-btn view" title="Preview Experience">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.experiences.edit', $exp) }}" class="action-btn edit" title="Edit Experience">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="action-btn delete"
                                        title="Delete Experience"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteExperienceModal"
                                        data-exp-id="{{ $exp->id }}"
                                        data-exp-title="{{ $exp->job_title }} at {{ $exp->company_name }}"
                                        data-action-url="{{ route('admin.experiences.destroy', $exp) }}"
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
        @if ($experiences->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination-wrap">
                <div class="text-secondary small">
                    Showing {{ $experiences->firstItem() }} to {{ $experiences->lastItem() }} of {{ $experiences->total() }} records
                </div>
                <div>
                    {{ $experiences->appends($filters ?? [])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>

