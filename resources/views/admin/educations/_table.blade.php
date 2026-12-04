<!-- Bulk Action Toolbar -->
<div id="educationsBulkToolbar" class="bulk-actions-toolbar m-3 mb-0">
    <div class="bulk-counter-pill">
        <i class="bi bi-check2-square text-primary fs-5"></i>
        <span><span id="educationsSelectedCount" class="bulk-counter-badge">0</span> education records selected</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="educationsClearSelectionBtn" class="btn btn-admin-outline btn-sm">
            <i class="bi bi-x-circle me-1"></i> Clear Selection
        </button>
        <button type="button" id="educationsBulkDeleteBtn" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#bulkDeleteEducationsModal">
            <i class="bi bi-trash-fill"></i> Bulk Delete
        </button>
    </div>
</div>

<div class="content-card-header">
    <h2 class="content-card-title">
        <i class="bi bi-mortarboard-fill text-primary"></i>
        Education Directory (<span class="directory-total-count">{{ $educations->total() }}</span>)
    </h2>
    <div class="d-flex align-items-center gap-2">
        <span class="text-secondary small d-none d-sm-inline directory-pagination-text">
            Showing {{ $educations->firstItem() ?? 0 }}-{{ $educations->lastItem() ?? 0 }} of {{ $educations->total() }}
        </span>
    </div>
</div>

<div class="content-card-body p-0">
    @if ($educations->isEmpty())
        <div class="empty-state py-5">
            <div class="empty-state-icon">
                <i class="bi bi-mortarboard"></i>
            </div>
            <h3 class="empty-state-title">No Education Records Found</h3>
            <p class="empty-state-desc">
                @if (!empty($filters['search']) || !empty($filters['education_level']) || (isset($filters['is_current']) && $filters['is_current'] !== ''))
                    No education records match your search or filter parameters. Try clearing your filters.
                @else
                    You haven't added any academic credentials yet. Record your universities, colleges, or diplomas.
                @endif
            </p>
            <div class="mt-3">
                @if (!empty($filters['search']) || !empty($filters['education_level']) || (isset($filters['is_current']) && $filters['is_current'] !== ''))
                    <a href="{{ route('admin.educations.index') }}" class="btn btn-admin-outline btn-sm reset-filter-link">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                @else
                    <a href="{{ route('admin.educations.create') }}" class="btn btn-admin-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add First Degree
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
                            <input type="checkbox" id="educationsSelectAll" class="bulk-select-all" aria-label="Select all education records on this page">
                        </th>
                        <th style="width: 55px;">Logo</th>
                        <th>Qualification &amp; Field</th>
                        <th>Institution</th>
                        <th>Level</th>
                        <th>Period / Duration</th>
                        <th>Grade / CGPA</th>
                        <th>Visibility</th>
                        <th style="width: 70px;">Order</th>
                        <th style="width: 130px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="educationsTableBody">
                    @foreach ($educations as $edu)
                        <tr id="education-row-{{ $edu->id }}">
                            <!-- Row Checkbox -->
                            <td class="text-center">
                                <input type="checkbox" class="education-row-checkbox bulk-record-checkbox" value="{{ $edu->id }}" aria-label="Select qualification {{ $edu->degree }} at {{ $edu->institution_name }}">
                            </td>

                            <!-- Logo -->
                            <td>
                                <div class="org-logo-box">
                                    @if ($edu->institution_logo_url)
                                        <img src="{{ $edu->institution_logo_url }}" alt="{{ $edu->institution_name }}" class="org-logo-img">
                                    @else
                                        <i class="bi bi-bank text-muted fs-5"></i>
                                    @endif
                                </div>
                            </td>

                            <!-- Degree & Field -->
                            <td>
                                <div class="fw-bold text-light mb-0">{{ $edu->degree }}</div>
                                <div class="small text-secondary">{{ $edu->field_of_study }}</div>
                            </td>

                            <!-- Institution -->
                            <td>
                                <div class="text-light small fw-semibold">{{ $edu->institution_name }}</div>
                                @if ($edu->location)
                                    <div class="text-muted small"><i class="bi bi-geo-alt"></i> {{ $edu->location }}</div>
                                @endif
                            </td>

                            <!-- Level -->
                            <td>
                                <span class="badge-admin badge-admin-info">
                                    {{ $edu->education_level }}
                                </span>
                            </td>

                            <!-- Period / Duration -->
                            <td>
                                <div class="d-flex flex-column align-items-start gap-1">
                                    <span class="small font-monospace text-light">
                                        {{ $edu->duration_label }}
                                    </span>
                                    @if ($edu->is_current)
                                        <span class="badge-admin timeline-badge-current" style="font-size: 0.7rem; padding: 0.15rem 0.5rem;">
                                            <i class="bi bi-circle-fill text-success" style="font-size: 0.45rem;"></i> Ongoing
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Grade / CGPA -->
                            <td>
                                @if ($edu->grade)
                                    <span class="badge bg-secondary bg-opacity-25 text-light px-2 py-1 font-monospace" style="font-size: 0.75rem;">
                                        {{ $edu->grade }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>

                            <!-- Visibility -->
                            <td>
                                <button
                                    type="button"
                                    class="btn-toggle-badge border-0 bg-transparent p-0 btn-ajax-toggle"
                                    data-url="{{ route('admin.educations.toggle-published', $edu) }}"
                                    title="Click to toggle published status"
                                >
                                    @if ($edu->is_published)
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

                            <!-- Display Order -->
                            <td>
                                <span class="badge bg-secondary bg-opacity-25 text-secondary px-2 py-1 font-monospace">
                                    #{{ $edu->display_order }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.educations.show', $edu) }}" class="action-btn view" title="Preview Education">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.educations.edit', $edu) }}" class="action-btn edit" title="Edit Education">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="action-btn delete"
                                        title="Delete Education"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteEducationModal"
                                        data-edu-id="{{ $edu->id }}"
                                        data-edu-title="{{ $edu->degree }} at {{ $edu->institution_name }}"
                                        data-action-url="{{ route('admin.educations.destroy', $edu) }}"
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
        @if ($educations->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination-wrap">
                <div class="text-secondary small">
                    Showing {{ $educations->firstItem() }} to {{ $educations->lastItem() }} of {{ $educations->total() }} records
                </div>
                <div>
                    {{ $educations->appends($filters ?? [])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>

