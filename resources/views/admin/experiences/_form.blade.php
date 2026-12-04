<div class="row g-4">
    <!-- Left Column: Core Role, Narrative, and Tech Stack -->
    <div class="col-12 col-lg-8">
        <!-- 1. Position & Organization -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-briefcase-fill text-primary"></i> 1. Position & Company
                </h2>
                <span class="badge-admin badge-admin-info">Required</span>
            </div>
            <div class="content-card-body">
                <div class="row g-3">
                    <!-- Job Title -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="jobTitle" class="form-label-custom">
                                Job Title / Role <span class="text-danger ms-1">*</span>
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="job_title"
                                    id="jobTitle"
                                    class="form-control-custom @error('job_title') is-invalid @enderror"
                                    placeholder="e.g. Senior Backend Engineer"
                                    value="{{ old('job_title', $experience->job_title) }}"
                                    required
                                    maxlength="255"
                                >
                                <i class="bi bi-person-workspace input-icon-left"></i>
                            </div>
                            @error('job_title')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Company Name -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="companyName" class="form-label-custom">
                                Company / Organization <span class="text-danger ms-1">*</span>
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="company_name"
                                    id="companyName"
                                    class="form-control-custom @error('company_name') is-invalid @enderror"
                                    placeholder="e.g. TechCorp Solutions"
                                    value="{{ old('company_name', $experience->company_name) }}"
                                    required
                                    maxlength="255"
                                >
                                <i class="bi bi-building input-icon-left"></i>
                            </div>
                            @error('company_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Company Website URL -->
                <div class="form-group-custom mt-3 mb-0">
                    <label for="companyWebsite" class="form-label-custom">
                        Company Website URL
                    </label>
                    <div class="input-container-custom">
                        <input
                            type="url"
                            name="company_website"
                            id="companyWebsite"
                            class="form-control-custom @error('company_website') is-invalid @enderror"
                            placeholder="https://company.org"
                            value="{{ old('company_website', $experience->company_website) }}"
                            maxlength="255"
                        >
                        <i class="bi bi-globe input-icon-left"></i>
                    </div>
                    @error('company_website')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- 2. Employment Details & Timeline -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-calendar-range text-primary"></i> 2. Employment & Timeline
                </h2>
                <span class="badge-admin badge-admin-info">Active / Historical Dates</span>
            </div>
            <div class="content-card-body">
                <div class="row g-3">
                    <!-- Employment Type -->
                    <div class="col-12 col-md-4">
                        <div class="form-group-custom mb-0">
                            <label for="employmentType" class="form-label-custom">
                                Employment Type <span class="text-danger ms-1">*</span>
                            </label>
                            <select name="employment_type" id="employmentType" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" required>
                                @foreach (\App\Models\Experience::EMPLOYMENT_TYPES as $type)
                                    <option value="{{ $type }}" {{ old('employment_type', $experience->employment_type) === $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Work Mode -->
                    <div class="col-12 col-md-4">
                        <div class="form-group-custom mb-0">
                            <label for="workMode" class="form-label-custom">
                                Work Mode <span class="text-danger ms-1">*</span>
                            </label>
                            <select name="work_mode" id="workMode" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" required>
                                @foreach (\App\Models\Experience::WORK_MODES as $mode)
                                    <option value="{{ $mode }}" {{ old('work_mode', $experience->work_mode) === $mode ? 'selected' : '' }}>
                                        {{ $mode }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="col-12 col-md-4">
                        <div class="form-group-custom mb-0">
                            <label for="workLocation" class="form-label-custom">
                                Work Location
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="work_location"
                                    id="workLocation"
                                    class="form-control-custom"
                                    placeholder="e.g. Surat, Gujarat, India"
                                    value="{{ old('work_location', $experience->work_location) }}"
                                    maxlength="255"
                                >
                                <i class="bi bi-geo-alt input-icon-left"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <!-- Start Date -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="startDate" class="form-label-custom">
                                Start Date <span class="text-danger ms-1">*</span>
                            </label>
                            <input
                                type="date"
                                name="start_date"
                                id="startDate"
                                class="form-control-custom px-3 @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $experience->start_date?->format('Y-m-d')) }}"
                                required
                            >
                            @error('start_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- End Date -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="endDate" class="form-label-custom mb-0">
                                    End Date
                                </label>
                                <span class="small text-muted" id="endDateHint">Leave blank if current</span>
                            </div>
                            <input
                                type="date"
                                name="end_date"
                                id="endDate"
                                class="form-control-custom px-3 @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}"
                            >
                            @error('end_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Currently Working Here Switch -->
                <div class="form-check form-switch mt-3 mb-0">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="isCurrentSwitch"
                        name="is_current"
                        value="1"
                        {{ old('is_current', $experience->is_current) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isCurrentSwitch">
                        I am currently working in this role
                    </label>
                    <div class="small text-muted">
                        When enabled, the end date is automatically cleared and saved as Ongoing / Present.
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Descriptions & Responsibilities -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-card-text text-primary"></i> 3. Role Narrative & Key Responsibilities
                </h2>
            </div>
            <div class="content-card-body">
                <!-- Short Description -->
                <div class="form-group-custom">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="shortDescription" class="form-label-custom mb-0">
                            Short Role Summary
                        </label>
                        <span class="small text-muted" id="shortDescCount">0 / 1000</span>
                    </div>
                    <textarea
                        name="short_description"
                        id="shortDescription"
                        rows="3"
                        class="form-control-custom py-2 px-3 @error('short_description') is-invalid @enderror"
                        placeholder="Concise overview of your primary mandate and business impact in this organization..."
                        maxlength="1000"
                    >{{ old('short_description', $experience->short_description) }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Detailed Responsibilities -->
                <div class="form-group-custom mb-0">
                    <label for="detailedResponsibilities" class="form-label-custom">
                        Detailed Responsibilities & Key Achievements
                    </label>
                    <textarea
                        name="detailed_responsibilities"
                        id="detailedResponsibilities"
                        rows="6"
                        class="form-control-custom py-2 px-3 @error('detailed_responsibilities') is-invalid @enderror"
                        placeholder="Bullet points or detailed paragraphs of engineering accomplishments, architecture design, and systems developed..."
                    >{{ old('detailed_responsibilities', $experience->detailed_responsibilities) }}</textarea>
                    <div class="input-hint">Displayed on the comprehensive experience modal or single details view.</div>
                    @error('detailed_responsibilities')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- 4. Technologies Stack -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-stack text-primary"></i> 4. Technologies & Tools Used
                </h2>
                <span class="badge-admin badge-admin-info">Dynamic Stack</span>
            </div>
            <div class="content-card-body">
                <div class="form-group-custom">
                    <div class="input-group mb-2">
                        <input
                            type="text"
                            id="techInput"
                            class="form-control-custom"
                            placeholder="e.g. PHP 8.3, Laravel, MySQL, Docker..."
                            style="border-top-right-radius: 0; border-bottom-right-radius: 0;"
                        >
                        <button type="button" class="btn btn-admin-primary px-3" id="addTechBtn" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                            <i class="bi bi-plus-lg"></i> Add
                        </button>
                    </div>

                    @php
                        $currentTechs = \App\Support\TagParser::parse(old('technologies', $experience->technologies ?? []));
                    @endphp
                    <input type="hidden" name="technologies" id="serializedTechnologies" value="{{ json_encode(array_values($currentTechs)) }}">

                    <div class="tech-tag-container mb-3" id="techTagsContainer">
                        <span class="text-muted small {{ empty($currentTechs) ? '' : 'd-none' }}" id="noTechsHint">
                            No technologies added yet. Type a technology name above and click Add or select quick tags below.
                        </span>
                    </div>

                    <!-- Quick suggestions -->
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <span class="text-muted small me-1">Quick Add:</span>
                        @foreach (['PHP 8.3', 'Laravel', 'MySQL', 'JavaScript', 'Bootstrap 5', 'REST API', 'Docker', 'Git', 'Linux'] as $suggested)
                            <button type="button" class="btn btn-sm btn-admin-outline py-0 px-2 quick-tag-btn" data-tag="{{ $suggested }}" style="font-size: 0.72rem; min-height: 26px;">
                                + {{ $suggested }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Logo & Settings -->
    <div class="col-12 col-lg-4">
        <!-- 5. Company Logo -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-image text-primary"></i> 5. Company Logo
                </h2>
                <span class="badge-admin badge-admin-info">Optional</span>
            </div>
            <div class="content-card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="org-logo-preview-frame mb-0" id="logoPreviewFrame">
                        <img
                            id="logoPreviewImg"
                            src="{{ $experience->company_logo_url ?? '#' }}"
                            alt="Logo Preview"
                            class="org-logo-img {{ $experience->company_logo_path ? '' : 'd-none' }}"
                        >
                        <i class="bi bi-building fs-1 text-muted {{ $experience->company_logo_path ? 'd-none' : '' }}" id="logoPlaceholder"></i>
                    </div>
                    <div class="small text-secondary">
                        Upload company brand mark or logo.
                        <div class="text-muted" style="font-size: 0.75rem;">JPG, PNG, WebP (Max 2MB)</div>
                    </div>
                </div>

                <div class="form-group-custom">
                    <input
                        type="file"
                        name="company_logo"
                        id="companyLogoInput"
                        class="form-control form-control-custom py-2 @error('company_logo') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        style="padding-left: 0.85rem;"
                    >
                    @error('company_logo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                @if ($experience->company_logo_path)
                    <div class="form-check mt-2">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remove_logo"
                            value="1"
                            id="removeLogoCheck"
                        >
                        <label class="form-check-label text-danger small" for="removeLogoCheck">
                            <i class="bi bi-trash"></i> Remove current logo
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <!-- 6. Display Settings -->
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
                        {{ old('is_published', $experience->exists ? $experience->is_published : true) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isPublishedSwitch">
                        Published to Portfolio
                    </label>
                    <div class="small text-muted">
                        Drafts are strictly excluded from the public timeline.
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
                        {{ old('is_featured', $experience->is_featured) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isFeaturedSwitch">
                        Featured Position
                    </label>
                    <div class="small text-muted">
                        Highlighted prominently in career highlights.
                    </div>
                </div>

                <!-- Display Order -->
                <div class="form-group-custom mb-0">
                    <label for="displayOrder" class="form-label-custom">Display Priority Order</label>
                    <input
                        type="number"
                        name="display_order"
                        id="displayOrder"
                        class="form-control-custom px-3"
                        min="0"
                        max="9999"
                        value="{{ old('display_order', $experience->display_order ?? 0) }}"
                    >
                    <div class="input-hint">Lower numbers display first (e.g. 0, 1, 2...).</div>
                    @error('display_order')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div class="content-card mb-4">
            <div class="content-card-body">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-admin-primary btn-lg" id="submitExperienceBtn">
                        <i class="bi bi-check2-circle"></i>
                        {{ $experience->exists ? 'Save Experience Changes' : 'Record Work Experience' }}
                    </button>
                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-admin-outline">
                        Cancel & Return
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

