<!-- Bulk Action Toolbar -->
<div id="skillsBulkToolbar" class="bulk-actions-toolbar m-3 mb-0">
    <div class="bulk-counter-pill">
        <i class="bi bi-check2-square text-primary fs-5"></i>
        <span><span id="skillsSelectedCount" class="bulk-counter-badge">0</span> skills selected</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="skillsClearSelectionBtn" class="btn btn-admin-outline btn-sm">
            <i class="bi bi-x-circle me-1"></i> Clear Selection
        </button>
        <button type="button" id="skillsBulkDeleteBtn" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#bulkDeleteSkillsModal">
            <i class="bi bi-trash-fill"></i> Bulk Delete
        </button>
    </div>
</div>

<div class="content-card-header">
    <h2 class="content-card-title">
        <i class="bi bi-stars text-primary"></i>
        Skills Directory (<span class="directory-total-count">{{ $skills->total() }}</span>)
    </h2>
    <div class="d-flex align-items-center gap-2">
        <span class="text-secondary small d-none d-sm-inline directory-pagination-text">
            Showing {{ $skills->firstItem() ?? 0 }}-{{ $skills->lastItem() ?? 0 }} of {{ $skills->total() }}
        </span>
    </div>
</div>

<div class="content-card-body p-0">
    @if ($skills->isEmpty())
        <div class="empty-state py-5">
            <div class="empty-state-icon">
                <i class="bi bi-stars"></i>
            </div>
            <h3 class="empty-state-title">No Skills Found</h3>
            <p class="empty-state-desc">
                @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['proficiency_level']) || (isset($filters['is_published']) && $filters['is_published'] !== ''))
                    No technical skills match your search or filter parameters. Try clearing your filters.
                @else
                    No skills have been registered yet. Add programming languages, frameworks, or database tools to populate your portfolio.
                @endif
            </p>
            <div class="mt-3">
                @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['proficiency_level']) || (isset($filters['is_published']) && $filters['is_published'] !== ''))
                    <a href="{{ route('admin.skills.index') }}" class="btn btn-admin-outline btn-sm reset-filter-link">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                @else
                    <a href="{{ route('admin.skills.create') }}" class="btn btn-admin-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add First Skill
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
                            <input type="checkbox" id="skillsSelectAll" class="bulk-select-all" aria-label="Select all skills on this page">
                        </th>
                        <th style="width: 55px;">Icon</th>
                        <th>Skill Name</th>
                        <th>Category</th>
                        <th>Proficiency</th>
                        <th style="min-width: 140px;">Percentage</th>
                        <th>Experience</th>
                        <th>Visibility</th>
                        <th>Featured</th>
                        <th style="width: 70px;">Order</th>
                        <th style="width: 130px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="skillsTableBody">
                    @foreach ($skills as $skill)
                        <tr id="skill-row-{{ $skill->id }}">
                            <!-- Row Checkbox -->
                            <td class="text-center">
                                <input type="checkbox" class="skill-row-checkbox bulk-record-checkbox" value="{{ $skill->id }}" aria-label="Select skill {{ $skill->name }}">
                            </td>

                            <!-- Icon -->
                            <td>
                                <div class="skill-icon-badge" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                    <i class="{{ $skill->icon_class }}"></i>
                                </div>
                            </td>

                            <!-- Name -->
                            <td>
                                <div class="fw-bold text-light mb-0">{{ $skill->name }}</div>
                                @if ($skill->short_description)
                                    <div class="small text-muted text-truncate" style="max-width: 250px;">
                                        {{ $skill->short_description }}
                                    </div>
                                @endif
                            </td>

                            <!-- Category -->
                            <td>
                                <span class="badge-admin badge-admin-info">
                                    {{ $skill->category }}
                                </span>
                            </td>

                            <!-- Proficiency Level -->
                            <td>
                                <span class="badge-admin {{ $skill->proficiency_badge_class }}">
                                    {{ $skill->proficiency_level }}
                                </span>
                            </td>

                            <!-- Proficiency Percentage & Progress -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="skill-progress-track" style="flex: 1; min-width: 60px;">
                                        <div
                                            class="skill-progress-fill {{ strtolower($skill->proficiency_level) }}"
                                            style="width: {{ $skill->proficiency_percentage }}%;"
                                        ></div>
                                    </div>
                                    <span class="small font-monospace text-light fw-bold" style="width: 38px; text-align: right;">
                                        {{ $skill->proficiency_percentage }}%
                                    </span>
                                </div>
                            </td>

                            <!-- Experience -->
                            <td>
                                @if ($skill->years_of_experience)
                                    <span class="text-light small">
                                        {{ $skill->years_of_experience }} {{ $skill->years_of_experience == 1 ? 'yr' : 'yrs' }}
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
                                    data-url="{{ route('admin.skills.toggle-published', $skill) }}"
                                    title="Click to toggle published status"
                                >
                                    @if ($skill->is_published)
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
                                    data-url="{{ route('admin.skills.toggle-featured', $skill) }}"
                                    title="Click to toggle featured status"
                                >
                                    @if ($skill->is_featured)
                                        <span class="badge-admin badge-admin-warning" title="Featured Skill">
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
                                    #{{ $skill->display_order }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.skills.show', $skill) }}" class="action-btn view" title="Preview Skill">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.skills.edit', $skill) }}" class="action-btn edit" title="Edit Skill">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="action-btn delete"
                                        title="Delete Skill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteSkillModal"
                                        data-skill-id="{{ $skill->id }}"
                                        data-skill-name="{{ $skill->name }}"
                                        data-action-url="{{ route('admin.skills.destroy', $skill) }}"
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
        @if ($skills->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center flex-wrap gap-2 ajax-pagination-wrap">
                <div class="text-secondary small">
                    Showing {{ $skills->firstItem() }} to {{ $skills->lastItem() }} of {{ $skills->total() }} skills
                </div>
                <div>
                    {{ $skills->appends($filters ?? [])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    @endif
</div>

