@extends('layouts.admin')

@section('title', 'Edit Experience: ' . $experience->job_title . ' at ' . $experience->company_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.experiences.index') }}" class="text-secondary">Experience</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Edit Role</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-pencil-square"></i> Edit Role
                    </span>
                    <span class="badge-admin {{ $experience->employment_badge_class }}">
                        {{ $experience->employment_type }}
                    </span>
                    @if ($experience->is_current)
                        <span class="badge-admin timeline-badge-current">
                            <i class="bi bi-circle-fill text-success" style="font-size: 0.45rem;"></i> Current
                        </span>
                    @endif
                    @if ($experience->is_featured)
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-star-fill text-warning"></i> Featured
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">{{ $experience->job_title }}</h1>
                <p class="text-secondary mb-0 small">
                    {{ $experience->company_name }} &bull; {{ $experience->duration_label }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.experiences.show', $experience) }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-eye"></i> Preview
                </a>
                <a href="{{ route('admin.experiences.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Experience
                </a>
            </div>
        </div>
    </div>

    <!-- Error Alert Summary -->
    @if ($errors->any())
        <div class="alert alert-danger bg-opacity-10 border-danger text-danger mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2 fw-semibold">
                <i class="bi bi-exclamation-triangle-fill"></i> Please correct the errors below before updating:
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Edit Form -->
    <form method="POST" action="{{ route('admin.experiences.update', $experience) }}" enctype="multipart/form-data" id="experienceForm" novalidate>
        @csrf
        @method('PUT')
        @include('admin.experiences._form')
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. Currently Working Switch (Disable & Clear End Date)
    // -------------------------------------------------------------
    const isCurrentSwitch = document.getElementById('isCurrentSwitch');
    const endDateInput = document.getElementById('endDate');
    const endDateHint = document.getElementById('endDateHint');

    function toggleEndDate() {
        if (!isCurrentSwitch || !endDateInput) return;
        if (isCurrentSwitch.checked) {
            endDateInput.value = '';
            endDateInput.disabled = true;
            endDateInput.classList.add('bg-opacity-25');
            if (endDateHint) endDateHint.textContent = 'Cleared (Currently working here)';
        } else {
            endDateInput.disabled = false;
            endDateInput.classList.remove('bg-opacity-25');
            if (endDateHint) endDateHint.textContent = 'Leave blank if current';
        }
    }

    if (isCurrentSwitch) {
        isCurrentSwitch.addEventListener('change', toggleEndDate);
        toggleEndDate();
    }

    // -------------------------------------------------------------
    // 2. Technology Stack Dynamic Tag Manager (Multi-value Comma Split Support)
    // -------------------------------------------------------------
    const techInput = document.getElementById('techInput');
    const addTechBtn = document.getElementById('addTechBtn');
    const techTagsContainer = document.getElementById('techTagsContainer');
    const serializedInput = document.getElementById('serializedTechnologies');
    const noTechsHint = document.getElementById('noTechsHint');

    function parseTags(input) {
        if (!input) return [];
        let items = [];
        if (Array.isArray(input)) {
            items = input;
        } else if (typeof input === 'string') {
            const trimmed = input.trim();
            if (trimmed.startsWith('[') && trimmed.endsWith(']')) {
                try {
                    const parsed = JSON.parse(trimmed);
                    if (Array.isArray(parsed)) items = parsed;
                    else items = [trimmed];
                } catch (e) {
                    items = trimmed.split(',');
                }
            } else {
                items = trimmed.split(',');
            }
        }
        const result = [];
        const seen = new Set();
        items.forEach(item => {
            if (item == null) return;
            const subItems = String(item).split(',');
            subItems.forEach(sub => {
                const clean = sub.trim();
                const lower = clean.toLowerCase();
                if (clean && !seen.has(lower)) {
                    seen.add(lower);
                    result.push(clean);
                }
            });
        });
        return result;
    }

    let currentTags = [];
    try {
        currentTags = parseTags(JSON.parse(serializedInput.value || '[]'));
    } catch (e) {
        currentTags = parseTags(serializedInput ? serializedInput.value : '');
    }

    function renderTags() {
        const existingPills = techTagsContainer.querySelectorAll('.tech-tag-pill');
        existingPills.forEach(pill => pill.remove());

        if (currentTags.length === 0) {
            if (noTechsHint) noTechsHint.classList.remove('d-none');
        } else {
            if (noTechsHint) noTechsHint.classList.add('d-none');

            currentTags.forEach((tag, index) => {
                const pill = document.createElement('span');
                pill.className = 'tech-tag-pill';
                pill.innerHTML = `
                    <span>${tag}</span>
                    <button type="button" class="remove-tag-btn" data-index="${index}" aria-label="Remove ${tag}">
                        &times;
                    </button>
                `;
                techTagsContainer.appendChild(pill);
            });
        }

        serializedInput.value = JSON.stringify(currentTags);
    }

    function addTag(rawTag) {
        if (!rawTag) return;
        const newTags = parseTags(rawTag);
        let added = false;
        newTags.forEach(tag => {
            const lower = tag.toLowerCase();
            if (!currentTags.some(t => t.toLowerCase() === lower)) {
                currentTags.push(tag);
                added = true;
            }
        });
        if (added) {
            renderTags();
        }
        if (techInput) techInput.value = '';
    }

    if (addTechBtn && techInput) {
        addTechBtn.addEventListener('click', function () {
            addTag(techInput.value);
        });

        techInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(this.value);
            }
        });

        techInput.addEventListener('paste', function () {
            setTimeout(() => {
                if (this.value && this.value.includes(',')) {
                    addTag(this.value);
                }
            }, 0);
        });

        techInput.addEventListener('blur', function () {
            if (this.value && this.value.trim()) {
                addTag(this.value);
            }
        });
    }

    document.querySelectorAll('.quick-tag-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const tag = this.getAttribute('data-tag');
            if (tag) addTag(tag);
        });
    });

    if (techTagsContainer) {
        techTagsContainer.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.remove-tag-btn');
            if (removeBtn) {
                const index = parseInt(removeBtn.getAttribute('data-index'), 10);
                if (!isNaN(index) && index >= 0 && index < currentTags.length) {
                    currentTags.splice(index, 1);
                    renderTags();
                }
            }
        });
    }

    renderTags();

    // Ensure any leftover text in techInput is saved on submit
    const currentForm = techInput ? techInput.closest('form') : null;
    if (currentForm && techInput) {
        currentForm.addEventListener('submit', function () {
            if (techInput.value && techInput.value.trim()) {
                addTag(techInput.value);
            }
        });
    }

    // -------------------------------------------------------------
    // 3. Logo Live Preview & Removal Detection
    // -------------------------------------------------------------
    const logoInput = document.getElementById('companyLogoInput');
    const logoPreviewImg = document.getElementById('logoPreviewImg');
    const logoPlaceholder = document.getElementById('logoPlaceholder');
    const removeLogoCheck = document.getElementById('removeLogoCheck');

    if (logoInput && logoPreviewImg && logoPlaceholder) {
        logoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    logoPreviewImg.src = e.target.result;
                    logoPreviewImg.classList.remove('d-none');
                    logoPlaceholder.classList.add('d-none');
                    if (removeLogoCheck) removeLogoCheck.checked = false;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (removeLogoCheck && logoPreviewImg) {
        removeLogoCheck.addEventListener('change', function () {
            if (this.checked) {
                logoPreviewImg.classList.add('opacity-50');
            } else {
                logoPreviewImg.classList.remove('opacity-50');
            }
        });
    }

    // -------------------------------------------------------------
    // 4. Character Counter for Short Description
    // -------------------------------------------------------------
    const shortDesc = document.getElementById('shortDescription');
    const shortDescCount = document.getElementById('shortDescCount');
    if (shortDesc && shortDescCount) {
        function updateCount() {
            shortDescCount.textContent = `${shortDesc.value.length} / 1000`;
        }
        shortDesc.addEventListener('input', updateCount);
        updateCount();
    }
});
</script>
@endpush

