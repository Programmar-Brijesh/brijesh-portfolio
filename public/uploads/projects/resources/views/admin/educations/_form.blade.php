<div class="row g-4">
    <!-- Left Column: Academic Credentials, Field & Details -->
    <div class="col-12 col-lg-8">
        <!-- 1. Institution & Qualification -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-mortarboard-fill text-primary"></i> 1. Institution & Qualification
                </h2>
                <span class="badge-admin badge-admin-info">Required</span>
            </div>
            <div class="content-card-body">
                <div class="row g-3">
                    <!-- Institution Name -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="institutionName" class="form-label-custom">
                                Institution / University Name <span class="text-danger ms-1">*</span>
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="institution_name"
                                    id="institutionName"
                                    class="form-control-custom @error('institution_name') is-invalid @enderror"
                                    placeholder="e.g. Veer Narmad South Gujarat University"
                                    value="{{ old('institution_name', $education->institution_name) }}"
                                    required
                                    maxlength="255"
                                >
                                <i class="bi bi-bank input-icon-left"></i>
                            </div>
                            @error('institution_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Degree / Qualification -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="educationDegree" class="form-label-custom">
                                Degree / Credential <span class="text-danger ms-1">*</span>
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="degree"
                                    id="educationDegree"
                                    class="form-control-custom @error('degree') is-invalid @enderror"
                                    placeholder="e.g. Bachelor of Computer Applications (BCA)"
                                    value="{{ old('degree', $education->degree) }}"
                                    required
                                    maxlength="255"
                                >
                                <i class="bi bi-award input-icon-left"></i>
                            </div>
                            @error('degree')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <!-- Field of Study -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="fieldOfStudy" class="form-label-custom">
                                Field of Study / Major <span class="text-danger ms-1">*</span>
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="field_of_study"
                                    id="fieldOfStudy"
                                    class="form-control-custom @error('field_of_study') is-invalid @enderror"
                                    placeholder="e.g. Computer Science, Information Technology"
                                    value="{{ old('field_of_study', $education->field_of_study) }}"
                                    required
                                    maxlength="255"
                                >
                                <i class="bi bi-book input-icon-left"></i>
                            </div>
                            @error('field_of_study')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Education Level -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="educationLevel" class="form-label-custom">
                                Education Level <span class="text-danger ms-1">*</span>
                            </label>
                            <select name="education_level" id="educationLevel" class="form-select form-control-custom py-2" style="padding-left: 0.85rem;" required>
                                @foreach (\App\Models\Education::EDUCATION_LEVELS as $lvl)
                                    <option value="{{ $lvl }}" {{ old('education_level', $education->education_level) === $lvl ? 'selected' : '' }}>
                                        {{ $lvl }}
                                    </option>
                                @endforeach
                            </select>
                            @error('education_level')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <!-- Location -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="educationLocation" class="form-label-custom">
                                Campus Location
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="location"
                                    id="educationLocation"
                                    class="form-control-custom"
                                    placeholder="e.g. Surat, Gujarat, India"
                                    value="{{ old('location', $education->location) }}"
                                    maxlength="255"
                                >
                                <i class="bi bi-geo-alt input-icon-left"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Grade / CGPA -->
                    <div class="col-12 col-md-6">
                        <div class="form-group-custom mb-0">
                            <label for="educationGrade" class="form-label-custom">
                                Grade / CGPA / Performance
                            </label>
                            <div class="input-container-custom">
                                <input
                                    type="text"
                                    name="grade"
                                    id="educationGrade"
                                    class="form-control-custom"
                                    placeholder="e.g. 8.4 CGPA, 82%, Distinction"
                                    value="{{ old('grade', $education->grade) }}"
                                    maxlength="100"
                                >
                                <i class="bi bi-trophy input-icon-left"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Website URL -->
                <div class="form-group-custom mt-3 mb-0">
                    <label for="institutionWebsite" class="form-label-custom">
                        Institution Website URL
                    </label>
                    <div class="input-container-custom">
                        <input
                            type="url"
                            name="institution_website"
                            id="institutionWebsite"
                            class="form-control-custom @error('institution_website') is-invalid @enderror"
                            placeholder="https://vnsgu.ac.in"
                            value="{{ old('institution_website', $education->institution_website) }}"
                            maxlength="255"
                        >
                        <i class="bi bi-globe input-icon-left"></i>
                    </div>
                    @error('institution_website')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- 2. Academic Timeline -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-calendar-range text-primary"></i> 2. Academic Timeline
                </h2>
                <span class="badge-admin badge-admin-info">Graduation & Enrollment</span>
            </div>
            <div class="content-card-body">
                <div class="row g-3">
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
                                value="{{ old('start_date', $education->start_date?->format('Y-m-d')) }}"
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
                                    Graduation / End Date
                                </label>
                                <span class="small text-muted" id="endDateHint">Leave blank if studying</span>
                            </div>
                            <input
                                type="date"
                                name="end_date"
                                id="endDate"
                                class="form-control-custom px-3 @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', $education->end_date?->format('Y-m-d')) }}"
                            >
                            @error('end_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Currently Studying Here Switch -->
                <div class="form-check form-switch mt-3 mb-0">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="isCurrentSwitch"
                        name="is_current"
                        value="1"
                        {{ old('is_current', $education->is_current) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isCurrentSwitch">
                        I am currently studying here (Ongoing Program)
                    </label>
                    <div class="small text-muted">
                        When enabled, the graduation date is automatically cleared and saved as Ongoing / Present.
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Description & Curriculum -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-card-text text-primary"></i> 3. Description & Highlights
                </h2>
            </div>
            <div class="content-card-body">
                <div class="form-group-custom mb-0">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="educationDescription" class="form-label-custom mb-0">
                            Description / Academic Highlights
                        </label>
                        <span class="small text-muted" id="descCount">0 / 1000</span>
                    </div>
                    <textarea
                        name="description"
                        id="educationDescription"
                        rows="4"
                        class="form-control-custom py-2 px-3 @error('description') is-invalid @enderror"
                        placeholder="Relevant coursework, academic projects, honors, societies, or research thesis..."
                        maxlength="1000"
                    >{{ old('description', $education->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Logo & Settings -->
    <div class="col-12 col-lg-4">
        <!-- 4. Institution Logo -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-image text-primary"></i> 4. Institution Logo
                </h2>
                <span class="badge-admin badge-admin-info">Optional</span>
            </div>
            <div class="content-card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="org-logo-preview-frame mb-0" id="logoPreviewFrame">
                        <img
                            id="logoPreviewImg"
                            src="{{ $education->institution_logo_url ?? '#' }}"
                            alt="Logo Preview"
                            class="org-logo-img {{ $education->institution_logo_path ? '' : 'd-none' }}"
                        >
                        <i class="bi bi-bank fs-1 text-muted {{ $education->institution_logo_path ? 'd-none' : '' }}" id="logoPlaceholder"></i>
                    </div>
                    <div class="small text-secondary">
                        Upload university emblem or campus logo.
                        <div class="text-muted" style="font-size: 0.75rem;">JPG, PNG, WebP (Max 2MB)</div>
                    </div>
                </div>

                <div class="form-group-custom">
                    <input
                        type="file"
                        name="institution_logo"
                        id="institutionLogoInput"
                        class="form-control form-control-custom py-2 @error('institution_logo') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        style="padding-left: 0.85rem;"
                    >
                    @error('institution_logo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                @if ($education->institution_logo_path)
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

        <!-- 5. Display Settings -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-sliders text-primary"></i> 5. Display Settings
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
                        {{ old('is_published', $education->exists ? $education->is_published : true) ? 'checked' : '' }}
                    >
                    <label class="form-check-label text-light fw-semibold" for="isPublishedSwitch">
                        Published to Portfolio
                    </label>
                    <div class="small text-muted">
                        Drafts are strictly excluded from the public education section.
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
                        value="{{ old('display_order', $education->display_order ?? 0) }}"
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
                    <button type="submit" class="btn btn-admin-primary btn-lg" id="submitEducationBtn">
                        <i class="bi bi-check2-circle"></i>
                        {{ $education->exists ? 'Save Education Changes' : 'Record Academic History' }}
                    </button>
                    <a href="{{ route('admin.educations.index') }}" class="btn btn-admin-outline">
                        Cancel & Return
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

