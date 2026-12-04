@extends('layouts.admin')

@section('title', 'Edit Skill: ' . $skill->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.skills.index') }}" class="text-secondary">Skills & Tech</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Edit Skill</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-pencil-square"></i> Edit Skill
                    </span>
                    <span class="badge-admin {{ $skill->proficiency_badge_class }}">
                        {{ $skill->proficiency_level }}
                    </span>
                    @if ($skill->is_featured)
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-star-fill text-warning"></i> Featured
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">Edit: {{ $skill->name }}</h1>
                <p class="text-secondary mb-0 small" style="max-width: 650px;">
                    Update proficiency percentage, change technical category, adjust display priority, or modify showcase notes.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.skills.show', $skill) }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-eye"></i> Preview
                </a>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Skills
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
    <form method="POST" action="{{ route('admin.skills.update', $skill) }}" id="skillForm" novalidate>
        @csrf
        @method('PUT')
        @include('admin.skills._form')
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. Percentage Range & Number Box Synchronization
    // -------------------------------------------------------------
    const rangeInput = document.getElementById('proficiencyRange');
    const numberInput = document.getElementById('proficiencyNumber');
    const percentageDisplay = document.getElementById('percentageDisplay');
    const liveProgressBar = document.getElementById('liveProgressBar');
    const previewPercentage = document.getElementById('previewCardPercentage');
    const previewProgressFill = document.getElementById('previewCardProgressFill');

    function syncPercentage(val) {
        let numeric = parseInt(val, 10);
        if (isNaN(numeric)) numeric = 0;
        if (numeric < 0) numeric = 0;
        if (numeric > 100) numeric = 100;

        rangeInput.value = numeric;
        numberInput.value = numeric;
        percentageDisplay.textContent = `${numeric}%`;
        liveProgressBar.style.width = `${numeric}%`;

        if (previewPercentage) previewPercentage.textContent = `${numeric}%`;
        if (previewProgressFill) previewProgressFill.style.width = `${numeric}%`;
    }

    if (rangeInput && numberInput) {
        rangeInput.addEventListener('input', function () {
            syncPercentage(this.value);
        });

        numberInput.addEventListener('input', function () {
            syncPercentage(this.value);
        });
    }

    // -------------------------------------------------------------
    // 2. Proficiency Level Color Class Updates
    // -------------------------------------------------------------
    const levelSelect = document.getElementById('proficiencyLevel');
    const previewLevelBadge = document.getElementById('previewCardLevelBadge');

    const badgeClassMap = {
        'expert': 'badge-admin-success',
        'advanced': 'badge-admin-info',
        'intermediate': 'badge-admin-warning',
        'beginner': 'badge-admin-danger'
    };

    function updateLevelClasses() {
        if (!levelSelect) return;
        const levelVal = levelSelect.value.toLowerCase();

        const classesToRemove = ['expert', 'advanced', 'intermediate', 'beginner'];
        if (liveProgressBar) {
            liveProgressBar.classList.remove(...classesToRemove);
            liveProgressBar.classList.add(levelVal);
        }
        if (previewProgressFill) {
            previewProgressFill.classList.remove(...classesToRemove);
            previewProgressFill.classList.add(levelVal);
        }

        if (previewLevelBadge) {
            previewLevelBadge.textContent = levelSelect.value;
            previewLevelBadge.className = 'badge-admin ' + (badgeClassMap[levelVal] || 'badge-admin-info');
        }
    }

    if (levelSelect) {
        levelSelect.addEventListener('change', updateLevelClasses);
        updateLevelClasses();
    }

    // -------------------------------------------------------------
    // 3. Live Card Name, Category, & Experience Sync
    // -------------------------------------------------------------
    const nameInput = document.getElementById('skillName');
    const categoryInput = document.getElementById('skillCategory');
    const expInput = document.getElementById('yearsExperience');
    const previewName = document.getElementById('previewCardName');
    const previewCategory = document.getElementById('previewCardCategory');
    const previewExp = document.getElementById('previewCardExp');

    if (nameInput && previewName) {
        nameInput.addEventListener('input', function () {
            previewName.textContent = this.value.trim() || 'Skill Name';
        });
    }

    if (categoryInput && previewCategory) {
        categoryInput.addEventListener('input', function () {
            previewCategory.textContent = this.value.trim() || 'Backend Development';
        });
    }

    if (expInput && previewExp) {
        expInput.addEventListener('input', function () {
            const val = parseFloat(this.value);
            previewExp.textContent = (!isNaN(val) && val > 0) ? `${val} yrs exp` : 'Proficiency';
        });
    }

    document.querySelectorAll('.quick-category-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (categoryInput) {
                categoryInput.value = this.getAttribute('data-category');
                categoryInput.dispatchEvent(new Event('input'));
            }
        });
    });

    // -------------------------------------------------------------
    // 4. Icon Live Preview & Quick Buttons
    // -------------------------------------------------------------
    const iconInput = document.getElementById('iconNameInput');
    const iconPreview = document.getElementById('iconPreviewIcon');
    const previewCardIcon = document.getElementById('previewCardIcon');

    function updateIcon(iconName) {
        let normalized = (iconName || '').trim();
        if (!normalized) {
            normalized = 'bi bi-stars';
        } else if (normalized.startsWith('bi-')) {
            normalized = 'bi ' + normalized;
        }

        if (iconPreview) iconPreview.className = normalized;
        if (previewCardIcon) previewCardIcon.className = normalized;
    }

    if (iconInput) {
        iconInput.addEventListener('input', function () {
            updateIcon(this.value);
        });
    }

    document.querySelectorAll('.quick-icon-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const iconName = this.getAttribute('data-icon');
            if (iconInput) {
                iconInput.value = iconName;
                updateIcon(iconName);
            }
        });
    });

    // -------------------------------------------------------------
    // 5. Short Description Counter
    // -------------------------------------------------------------
    const descTextarea = document.getElementById('skillDescription');
    const descCount = document.getElementById('skillDescCount');
    if (descTextarea && descCount) {
        function updateDescCount() {
            descCount.textContent = `${descTextarea.value.length} / 500`;
        }
        descTextarea.addEventListener('input', updateDescCount);
        updateDescCount();
    }
});
</script>
@endpush

