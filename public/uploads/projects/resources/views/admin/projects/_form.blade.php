<div class="row g-4">
    <!-- Left Column (Main Content: Basic Info, Descriptions, Tech Stack) -->
    <div class="col-12 col-lg-8">
        <!-- 1. Basic Information -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-info-circle-fill text-primary"></i> 1. Basic Information
                </h2>
                <span class="badge-admin badge-admin-info">Required</span>
            </div>
            <div class="content-card-body">
                <!-- Title -->
                <div class="form-group-custom">
                    <label for="projectTitle" class="form-label-custom">
                        Project Title <span class="text-danger ms-1">*</span>
                    </label>
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="title"
                            id="projectTitle"
                            class="form-control-custom @error('title') is-invalid @enderror"
                            placeholder="e.g. Enterprise CRM & Task Manager"
                            value="{{ old('title', $project->title) }}"
                            required
                            maxlength="255"
                        >
                        <i class="bi bi-type-h1 input-icon-left"></i>
                    </div>
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Slug -->
                <div class="form-group-custom">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="projectSlug" class="form-label-custom mb-0">
                            URL Slug <span class="text-danger ms-1">*</span>
                        </label>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-info" id="regenerateSlugBtn" style="font-size: 0.775rem;">
                            <i class="bi bi-arrow-repeat"></i> Sync from Title
                        </button>
                    </div>
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="slug"
                            id="projectSlug"
                            class="form-control-custom @error('slug') is-invalid @enderror"
                            placeholder="e.g. enterprise-crm-task-manager"
                            value="{{ old('slug', $project->slug) }}"
                            required
                            maxlength="255"
                        >
                        <i class="bi bi-link-45deg input-icon-left"></i>
                    </div>
                    <div class="input-hint">Unique identifier used in URLs. Auto-generated from title, editable manually.</div>
                    @error('slug')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <!-- Category -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="projectCategory" class="form-label-custom">
                                Category <span class="text-danger ms-1">*</span>
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="category"
                                    id="projectCategory"
                                    list="categorySuggestions"
                                    class="form-control-custom @error('category') is-invalid @enderror"
                                    placeholder="e.g. Full-Stack Web App"
                                    value="{{ old('category', $project->category) }}"
                                    required
                                    maxlength="100"
                                >
                                <i class="bi bi-tags-fill input-icon-left"></i>
                                <datalist id="categorySuggestions">
                                    <option value="Full-Stack Web App">
                                    <option value="Backend & API">
                                    <option value="Frontend Development">
                                    <option value="E-Commerce">
                                    <option value="DevOps & Cloud">
                                    <option value="Mobile App">
                                    <option value="Desktop Application">
                                    @foreach ($categories as $existingCat)
                                        <option value="{{ $existingCat }}">
                                    @endforeach
                                </datalist>
                            </div>
                            @error('category')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="projectStatus" class="form-label-custom">
                                Development Status <span class="text-danger ms-1">*</span>
                            </label>
                            <select name="status" id="projectStatus" class="form-select form-control-custom py-2 @error('status') is-invalid @enderror" style="padding-left: 0.85rem;" required>
                                <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                                <option value="in_progress" {{ old('status', $project->status) === 'in_progress' ? 'selected' : '' }}>
                                    In Progress
                                </option>
                                <option value="discontinued" {{ old('status', $project->status) === 'discontinued' ? 'selected' : '' }}>
                                    Discontinued
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Descriptions -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-card-text text-primary"></i> 2. Descriptions
                </h2>
                <span class="badge-admin badge-admin-info">Card Summary & Full Narrative</span>
            </div>
            <div class="content-card-body">
                <!-- Short Description -->
                <div class="form-group-custom">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="shortDescription" class="form-label-custom mb-0">
                            Short Summary <span class="text-danger ms-1">*</span>
                        </label>
                        <span class="small text-muted" id="shortDescCount">0 / 500</span>
                    </div>
                    <textarea
                        name="short_description"
                        id="shortDescription"
                        rows="3"
                        class="form-control-custom py-2 px-3 @error('short_description') is-invalid @enderror"
                        placeholder="Brief 1-2 sentence elevator pitch of what this project accomplishes..."
                        maxlength="500"
                        required
                    >{{ old('short_description', $project->short_description) }}</textarea>
                    <div class="input-hint">Displayed on showcase cards, featured sections, and summary listings.</div>
                    @error('short_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Full Description -->
                <div class="form-group-custom mb-0">
                    <label for="fullDescription" class="form-label-custom">
                        Full In-Depth Description <span class="text-danger ms-1">*</span>
                    </label>
                    <textarea
                        name="full_description"
                        id="fullDescription"
                        rows="8"
                        class="form-control-custom py-2 px-3 @error('full_description') is-invalid @enderror"
                        placeholder="Detailed architecture, feature breakdown, database structure, technical challenges overcome, and benchmarks..."
                        required
                    >{{ old('full_description', $project->full_description) }}</textarea>
                    <div class="input-hint">Displayed on the comprehensive single-project detail view.</div>
                    @error('full_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- 3. Technology Stack -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-stack text-primary"></i> 3. Technology Stack
                </h2>
                <span class="badge-admin badge-admin-info">Dynamic Tags</span>
            </div>
            <div class="content-card-body">
                <div class="form-group-custom">
                    <label class="form-label-custom">
                        Add Technologies & Tools
                    </label>

                    <!-- Add Tech Input Row -->
                    <div class="input-group mb-2">
                        <input
                            type="text"
                            id="techInput"
                            class="form-control-custom"
                            placeholder="e.g. PHP 8.3, Laravel 13, MySQL, Bootstrap 5..."
                            style="border-top-right-radius: 0; border-bottom-right-radius: 0;"
                        >
                        <button type="button" class="btn btn-admin-primary px-3" id="addTechBtn" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                            <i class="bi bi-plus-lg"></i> Add
                        </button>
                    </div>

                    <!-- Hidden Input Serializing Array for Submission -->
                    @php
                        $currentTechs = \App\Support\TagParser::parse(old('technologies', $project->technologies ?? []));
                    @endphp
                    <input type="hidden" name="technologies" id="serializedTechnologies" value="{{ json_encode(array_values($currentTechs)) }}">

                    <!-- Active Tags Container -->
                    <div class="tech-tag-container mb-3" id="techTagsContainer">
                        <span class="text-muted small {{ empty($currentTechs) ? '' : 'd-none' }}" id="noTechsHint">
                            No technologies added yet. Type above and click Add or select quick tags below.
                        </span>
                    </div>

                    <!-- Quick Suggestions -->
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <span class="text-muted small me-1">Quick Add:</span>
                        @foreach (['PHP 8.3', 'Laravel 13', 'MySQL', 'Bootstrap 5', 'Vanilla JS', 'REST API', 'Redis', 'Docker', 'Git', 'HTML5/CSS3'] as $suggested)
                            <button type="button" class="btn btn-sm btn-admin-outline py-0 px-2 quick-tag-btn" data-tag="{{ $suggested }}" style="font-size: 0.72rem; min-height: 26px;">
                                + {{ $suggested }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Project Links -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-link-45deg text-primary"></i> 4. Project Links
                </h2>
                <span class="badge-admin badge-admin-info">Optional Outbound URLs</span>
            </div>
            <div class="content-card-body">
                <!-- Live Demo URL -->
                <div class="form-group-custom">
                    <label for="liveDemoUrl" class="form-label-custom">Live Demo URL</label>
                    <div class="input-container-custom">
                        <input
                            type="url"
                            name="live_demo_url"
                            id="liveDemoUrl"
                            class="form-control-custom @error('live_demo_url') is-invalid @enderror"
                            placeholder="https://demo.project.org"
                            value="{{ old('live_demo_url', $project->live_demo_url) }}"
                            maxlength="255"
                        >
                        <i class="bi bi-globe input-icon-left"></i>
                    </div>
                    @error('live_demo_url')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- GitHub URL -->
                <div class="form-group-custom">
                    <label for="githubUrl" class="form-label-custom">GitHub Repository URL</label>
                    <div class="input-container-custom">
                        <input
                            type="url"
                            name="github_url"
                            id="githubUrl"
                            class="form-control-custom @error('github_url') is-invalid @enderror"
                            placeholder="https://github.com/brijesh-programmer/project-repo"
                            value="{{ old('github_url', $project->github_url) }}"
                            maxlength="255"
                        >
                        <i class="bi bi-github input-icon-left"></i>
                    </div>
                    @error('github_url')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Documentation URL -->
                <div class="form-group-custom mb-0">
                    <label for="documentationUrl" class="form-label-custom">Documentation / Case Study URL</label>
                    <div class="input-container-custom">
                        <input
                            type="url"
                            name="documentation_url"
                            id="documentationUrl"
                            class="form-control-custom @error('documentation_url') is-invalid @enderror"
                            placeholder="https://docs.project.org or article link"
                            value="{{ old('documentation_url', $project->documentation_url) }}"
                            maxlength="255"
                        >
                        <i class="bi bi-journal-code input-icon-left"></i>
                    </div>
                    @error('documentation_url')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column (Sidebar: Visuals, Publication, Dates & Actions) -->
    <div class="col-12 col-lg-4">
        <!-- 5. Visuals & Thumbnail -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-image-fill text-primary"></i> 5. Thumbnail Image
                </h2>
                <span class="badge-admin badge-admin-info">16:9 Aspect</span>
            </div>
            <div class="content-card-body">
                <!-- Thumbnail Preview Frame -->
                <div class="project-preview-frame" id="projectThumbnailFrame">
                    <img
                        id="thumbnailPreviewImg"
                        src="{{ $project->thumbnail_url ?? '#' }}"
                        alt="Project Thumbnail Preview"
                        class="project-preview-img {{ $project->thumbnail_path ? '' : 'd-none' }}"
                    >
                    <div class="text-center p-3 {{ $project->thumbnail_path ? 'd-none' : '' }}" id="thumbnailPlaceholder">
                        <i class="bi bi-card-image fs-1 text-muted d-block mb-1"></i>
                        <span class="text-secondary small">No thumbnail selected</span>
                    </div>
                </div>

                <!-- File Input -->
                <div class="form-group-custom">
                    <label for="projectThumbnailInput" class="form-label-custom">
                        Upload Image File
                    </label>
                    <input
                        type="file"
                        name="thumbnail"
                        id="projectThumbnailInput"
                        class="form-control form-control-custom py-2 @error('thumbnail') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        style="padding-left: 0.85rem;"
                    >
                    <div class="input-hint">
                        Formats: JPG, PNG, WebP. Maximum size: 2MB. Stored securely in <code>public/uploads/projects</code>.
                    </div>
                    @error('thumbnail')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Image Alt Text -->
                <div class="form-group-custom">
                    <label for="imageAlt" class="form-label-custom">Image Alt Description</label>
                    <input
                        type="text"
                        name="image_alt"
                        id="imageAlt"
                        class="form-control-custom px-3"
                        placeholder="e.g. Dashboard interface screenshot of CRM"
                        value="{{ old('image_alt', $project->image_alt) }}"
                        maxlength="255"
                    >
                    <div class="input-hint">Accessible screen-reader and SEO description.</div>
                    @error('image_alt')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remove Image Checkbox (Edit Mode Only) -->
                @if ($project->thumbnail_path)
                    <div class="form-check mt-2">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remove_thumbnail"
                            value="1"
                            id="removeThumbnailCheck"
                        >
                        <label class="form-check-label text-danger small" for="removeThumbnailCheck">
                            <i class="bi bi-trash"></i> Remove current thumbnail permanently
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <!-- 6. Publication & Display Settings -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-sliders text-primary"></i> 6. Display Settings
                </h2>
            </div>
            <div class="content-card-body">
                <!-- Published Switch -->
                <div class="form-check form-switch mb-3">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="isPublishedSwitch"
                        name="is_published"
                        value="1"
                        {{ old('is_published', $project->exists ? $project->is_published : true) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isPublishedSwitch">
                        Published to Portfolio
                    </label>
                    <div class="small text-muted">
                        Unchecked projects are kept in Drafts and strictly excluded from public queries.
                    </div>
                </div>

                <!-- Featured Switch -->
                <div class="form-check form-switch mb-3">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="isFeaturedSwitch"
                        name="is_featured"
                        value="1"
                        {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isFeaturedSwitch">
                        Featured Project
                    </label>
                    <div class="small text-muted">
                        Highlighted prominently on the portfolio homepage and showcase highlights.
                    </div>
                </div>

                <!-- Display Order -->
                <div class="form-group-custom">
                    <label for="displayOrder" class="form-label-custom">Display Priority Order</label>
                    <input
                        type="number"
                        name="display_order"
                        id="displayOrder"
                        class="form-control-custom px-3"
                        min="0"
                        max="9999"
                        value="{{ old('display_order', $project->display_order ?? 0) }}"
                    >
                    <div class="input-hint">Lower numbers display first (e.g. 0, 1, 2, 3...).</div>
                    @error('display_order')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Start Date -->
                <div class="form-group-custom">
                    <label for="startDate" class="form-label-custom">Project Start Date</label>
                    <input
                        type="date"
                        name="start_date"
                        id="startDate"
                        class="form-control-custom px-3"
                        value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                    >
                </div>

                <!-- Completion Date -->
                <div class="form-group-custom mb-0">
                    <label for="completionDate" class="form-label-custom">Project Completion Date</label>
                    <input
                        type="date"
                        name="completion_date"
                        id="completionDate"
                        class="form-control-custom px-3"
                        value="{{ old('completion_date', $project->completion_date?->format('Y-m-d')) }}"
                    >
                    <div class="input-hint">Leave blank if currently in active development.</div>
                </div>
            </div>
        </div>

        <!-- Submit & Actions Card -->
        <div class="content-card mb-4">
            <div class="content-card-body">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-admin-primary btn-lg" id="submitProjectBtn">
                        <i class="bi bi-check2-circle"></i>
                        {{ $project->exists ? 'Save Project Changes' : 'Create & Publish Project' }}
                    </button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-admin-outline">
                        Cancel & Return
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

