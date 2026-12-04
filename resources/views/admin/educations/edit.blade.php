@extends('layouts.admin')

@section('title', 'Edit Education: ' . $education->degree . ' at ' . $education->institution_name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.educations.index') }}" class="text-secondary">Education</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Edit Credential</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-pencil-square"></i> Edit Credential
                    </span>
                    <span class="badge-admin badge-admin-info">
                        {{ $education->education_level }}
                    </span>
                    @if ($education->is_current)
                        <span class="badge-admin timeline-badge-current">
                            <i class="bi bi-circle-fill text-success" style="font-size: 0.45rem;"></i> Ongoing
                        </span>
                    @endif
                    @if ($education->is_published)
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-eye-fill"></i> Published
                        </span>
                    @else
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-eye-slash-fill"></i> Draft
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">{{ $education->degree }}</h1>
                <p class="text-secondary mb-0 small">
                    {{ $education->institution_name }} &bull; {{ $education->field_of_study }} ({{ $education->duration_label }})
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.educations.show', $education) }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-eye"></i> Preview
                </a>
                <a href="{{ route('admin.educations.index') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> All Education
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
    <form method="POST" action="{{ route('admin.educations.update', $education) }}" enctype="multipart/form-data" id="educationForm" novalidate>
        @csrf
        @method('PUT')
        @include('admin.educations._form')
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. Currently Studying Switch (Disable & Clear End Date)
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
            if (endDateHint) endDateHint.textContent = 'Cleared (Currently studying)';
        } else {
            endDateInput.disabled = false;
            endDateInput.classList.remove('bg-opacity-25');
            if (endDateHint) endDateHint.textContent = 'Leave blank if studying';
        }
    }

    if (isCurrentSwitch) {
        isCurrentSwitch.addEventListener('change', toggleEndDate);
        toggleEndDate();
    }

    // -------------------------------------------------------------
    // 2. Logo Live Preview & Removal Detection
    // -------------------------------------------------------------
    const logoInput = document.getElementById('institutionLogoInput');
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
    // 3. Description Counter
    // -------------------------------------------------------------
    const descTextarea = document.getElementById('educationDescription');
    const descCount = document.getElementById('descCount');
    if (descTextarea && descCount) {
        function updateDescCount() {
            descCount.textContent = `${descTextarea.value.length} / 1000`;
        }
        descTextarea.addEventListener('input', updateDescCount);
        updateDescCount();
    }
});
</script>
@endpush

