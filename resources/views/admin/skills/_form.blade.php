<div class="row g-4">
    <!-- Left Column (Core Skill Attributes & Details) -->
    <div class="col-12 col-lg-8">
        <!-- 1. Primary Skill Information -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-info-circle-fill text-primary"></i> 1. Skill Information
                </h2>
                <span class="badge-admin badge-admin-info">Required Fields</span>
            </div>
            <div class="content-card-body">
                <!-- Skill Name -->
                <div class="form-group-custom">
                    <label for="skillName" class="form-label-custom">
                        Skill Name <span class="text-danger ms-1">*</span>
                    </label>
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="name"
                            id="skillName"
                            class="form-control-custom @error('name') is-invalid @enderror"
                            placeholder="e.g. PHP 8.3, Laravel, Docker, PostgreSQL"
                            value="{{ old('name', $skill->name) }}"
                            required
                            maxlength="255"
                        >
                        <i class="bi bi-stars input-icon-left"></i>
                    </div>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category (with custom category support & suggestions) -->
                <div class="form-group-custom">
                    <label for="skillCategory" class="form-label-custom">
                        Category <span class="text-danger ms-1">*</span>
                    </label>
                    <div class="input-container-custom">
                        <input
                            type="text"
                            name="category"
                            id="skillCategory"
                            list="categoryList"
                            class="form-control-custom @error('category') is-invalid @enderror"
                            placeholder="Select a category or type a custom one..."
                            value="{{ old('category', $skill->category ?? 'Backend Development') }}"
                            required
                            maxlength="100"
                        >
                        <i class="bi bi-folder2-open input-icon-left"></i>
                        <datalist id="categoryList">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div class="input-hint">Type any custom category name, or click a suggestion below:</div>
                    <div class="d-flex align-items-center gap-1 flex-wrap mt-2">
                        @foreach (\App\Models\Skill::DEFAULT_CATEGORIES as $defaultCat)
                            <button type="button" class="btn btn-sm btn-admin-outline py-0 px-2 quick-category-btn" data-category="{{ $defaultCat }}" style="font-size: 0.72rem; min-height: 26px;">
                                {{ $defaultCat }}
                            </button>
                        @endforeach
                    </div>
                    @error('category')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <!-- Proficiency Level -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="proficiencyLevel" class="form-label-custom">
                                Proficiency Level <span class="text-danger ms-1">*</span>
                            </label>
                            <select name="proficiency_level" id="proficiencyLevel" class="form-select form-control-custom py-2 @error('proficiency_level') is-invalid @enderror" style="padding-left: 0.85rem;" required>
                                @foreach (\App\Models\Skill::PROFICIENCY_LEVELS as $lvl)
                                    <option value="{{ $lvl }}" {{ old('proficiency_level', $skill->proficiency_level ?? 'Intermediate') === $lvl ? 'selected' : '' }}>
                                        {{ $lvl }}
                                    </option>
                                @endforeach
                            </select>
                            @error('proficiency_level')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Years of Experience -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="yearsExperience" class="form-label-custom">
                                Experience (Years)
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="number"
                                    step="0.5"
                                    min="0"
                                    max="50"
                                    name="years_of_experience"
                                    id="yearsExperience"
                                    class="form-control-custom @error('years_of_experience') is-invalid @enderror"
                                    placeholder="e.g. 4.5"
                                    value="{{ old('years_of_experience', $skill->years_of_experience) }}"
                                >
                                <i class="bi bi-clock-history input-icon-left"></i>
                            </div>
                            @error('years_of_experience')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Proficiency Percentage (Range Slider & Number Box Synchronized) -->
                <div class="form-group-custom mt-3 mb-0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="proficiencyRange" class="form-label-custom mb-0">
                            Proficiency Percentage: <span class="text-light fw-bold fs-6 ms-1" id="percentageDisplay">{{ old('proficiency_percentage', $skill->proficiency_percentage ?? 80) }}%</span>
                            <span class="text-danger ms-1">*</span>
                        </label>
                        <div style="width: 90px;">
                            <input
                                type="number"
                                name="proficiency_percentage"
                                id="proficiencyNumber"
                                class="form-control-custom text-center py-1 px-2 @error('proficiency_percentage') is-invalid @enderror"
                                min="0"
                                max="100"
                                value="{{ old('proficiency_percentage', $skill->proficiency_percentage ?? 80) }}"
                                required
                                style="min-height: 34px; font-size: 0.85rem;"
                            >
                        </div>
                    </div>

                    <input
                        type="range"
                        class="form-range-custom"
                        id="proficiencyRange"
                        min="0"
                        max="100"
                        value="{{ old('proficiency_percentage', $skill->proficiency_percentage ?? 80) }}"
                    >

                    <!-- Live Progress preview -->
                    <div class="skill-progress-track mt-2">
                        <div
                            id="liveProgressBar"
                            class="skill-progress-fill {{ strtolower(old('proficiency_level', $skill->proficiency_level ?? 'intermediate')) }}"
                            style="width: {{ old('proficiency_percentage', $skill->proficiency_percentage ?? 80) }}%;"
                        ></div>
                    </div>
                    @error('proficiency_percentage')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- 2. Visual Icon & Description -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-brush text-primary"></i> 2. Visuals & Context
                </h2>
                <span class="badge-admin badge-admin-info">Optional Details</span>
            </div>
            <div class="content-card-body">
                <!-- Icon Name -->
                <div class="form-group-custom">
                    <label for="iconNameInput" class="form-label-custom">
                        Icon Class or Identifier
                    </label>
                    <div class="d-flex align-items-center gap-3">
                        <div class="skill-icon-badge" id="iconPreviewBadge" style="width: 48px; height: 48px;">
                            <i id="iconPreviewIcon" class="{{ $skill->icon_class }}"></i>
                        </div>
                        <div class="input-container-custom flex-grow-1">
                            <input
                                type="text"
                                name="icon_name"
                                id="iconNameInput"
                                class="form-control-custom @error('icon_name') is-invalid @enderror"
                                placeholder="e.g. bi-code-slash, bi-database, bi-server"
                                value="{{ old('icon_name', $skill->icon_name) }}"
                                maxlength="100"
                            >
                            <i class="bi bi-app input-icon-left"></i>
                        </div>
                    </div>
                    <div class="input-hint">
                        Supports <a href="https://icons.getbootstrap.com/" target="_blank" rel="noopener noreferrer" class="text-info">Bootstrap Icons</a> (e.g. <code>bi-server</code>, <code>bi-filetype-php</code>) or custom font icons.
                    </div>
                    <!-- Quick Icon Chips -->
                    <div class="d-flex align-items-center gap-1 flex-wrap mt-2">
                        <span class="text-muted small me-1">Quick Icons:</span>
                        @foreach (['bi-code-slash', 'bi-server', 'bi-database', 'bi-filetype-php', 'bi-cpu', 'bi-boxes', 'bi-terminal', 'bi-git', 'bi-cloud-arrow-up', 'bi-shield-check'] as $iconSample)
                            <button type="button" class="btn btn-sm btn-admin-outline py-0 px-2 quick-icon-btn" data-icon="{{ $iconSample }}" style="font-size: 0.72rem; min-height: 26px;">
                                <i class="bi {{ $iconSample }}"></i> {{ $iconSample }}
                            </button>
                        @endforeach
                    </div>
                    @error('icon_name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Short Description / Note -->
                <div class="form-group-custom mb-0">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="skillDescription" class="form-label-custom mb-0">
                            Short Description / Architecture Note
                        </label>
                        <span class="small text-muted" id="skillDescCount">0 / 500</span>
                    </div>
                    <textarea
                        name="short_description"
                        id="skillDescription"
                        rows="3"
                        class="form-control-custom py-2 px-3 @error('short_description') is-invalid @enderror"
                        placeholder="Brief summary of how you use this technology or specialized focus area..."
                        maxlength="500"
                    >{{ old('short_description', $skill->short_description) }}</textarea>
                    <div class="input-hint">Optional context shown on skill popovers, details cards, and portfolio highlights.</div>
                    @error('short_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column (Sidebar: Visibility, Preview, Actions) -->
    <div class="col-12 col-lg-4">
        <!-- Live Skill Card Preview -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-eye-fill text-primary"></i> Live Preview
                </h2>
                <span class="badge-admin badge-admin-info">Interactive</span>
            </div>
            <div class="content-card-body">
                <div class="skill-card-preview" id="liveSkillCard">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="skill-icon-badge" id="previewCardIconBadge">
                            <i id="previewCardIcon" class="{{ $skill->icon_class }}"></i>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-bold text-light text-truncate" id="previewCardName">
                                {{ $skill->name ?: 'Skill Name' }}
                            </div>
                            <div class="small text-muted text-truncate" id="previewCardCategory">
                                {{ $skill->category ?: 'Backend Development' }}
                            </div>
                        </div>
                        <span class="badge-admin" id="previewCardLevelBadge">
                            {{ $skill->proficiency_level ?: 'Intermediate' }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <span class="text-secondary" id="previewCardExp">
                            {{ $skill->years_of_experience ? $skill->years_of_experience . ' yrs exp' : 'Proficiency' }}
                        </span>
                        <span class="text-light fw-bold font-monospace" id="previewCardPercentage">
                            {{ $skill->proficiency_percentage ?? 80 }}%
                        </span>
                    </div>

                    <div class="skill-progress-track">
                        <div
                            id="previewCardProgressFill"
                            class="skill-progress-fill {{ strtolower($skill->proficiency_level ?: 'intermediate') }}"
                            style="width: {{ $skill->proficiency_percentage ?? 80 }}%;"
                        ></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Display & Publication Settings -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-sliders text-primary"></i> 3. Visibility Settings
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
                        {{ old('is_published', $skill->exists ? $skill->is_published : true) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isPublishedSwitch">
                        Published to Portfolio
                    </label>
                    <div class="small text-muted">
                        Unpublished skills are treated as drafts and strictly excluded from public queries.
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
                        {{ old('is_featured', $skill->is_featured) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isFeaturedSwitch">
                        Featured Skill
                    </label>
                    <div class="small text-muted">
                        Highlighted on home page hero badges and key qualifications section.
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
                        value="{{ old('display_order', $skill->display_order ?? 0) }}"
                    >
                    <div class="input-hint">Lower numbers display first (e.g. 0, 1, 2, 3...).</div>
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
                    <button type="submit" class="btn btn-admin-primary btn-lg" id="submitSkillBtn">
                        <i class="bi bi-check2-circle"></i>
                        {{ $skill->exists ? 'Save Skill Changes' : 'Add Skill to Portfolio' }}
                    </button>
                    <a href="{{ route('admin.skills.index') }}" class="btn btn-admin-outline">
                        Cancel & Return
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

