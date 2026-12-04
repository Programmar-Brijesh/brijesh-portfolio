@extends('layouts.admin')

@section('title', 'Profile Settings')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Profile Settings</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-person-badge-fill"></i> Core Portfolio CMS
                    </span>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-check2"></i> Singleton Database Record
                    </span>
                </div>
                <h1 class="welcome-title mb-1">Portfolio Profile Settings</h1>
                <p class="text-secondary mb-0 small" style="max-width: 650px;">
                    Manage your personal biographical details, hero introduction, about narrative, profile imagery, and social channels. All content is saved directly to MySQL and served dynamically to public pages.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" id="profileForm" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Personal Info & Profile Image -->
            <div class="col-12 col-lg-5">
                <!-- Profile Image Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-image-fill text-primary"></i> Profile Image
                        </h2>
                        <span class="badge-admin badge-admin-info">Hero & About Reusable</span>
                    </div>
                    <div class="content-card-body">
                        <div class="profile-preview-card mb-3">
                            <div class="profile-avatar-frame">
                                <img
                                    id="profileImagePreview"
                                    src="{{ $profile->profile_image_url ?? '#' }}"
                                    alt="Profile Avatar"
                                    class="profile-avatar-img {{ $profile->profile_image_path ? '' : 'd-none' }}"
                                >
                                <div id="profileImagePlaceholder" class="profile-avatar-placeholder {{ $profile->profile_image_path ? 'd-none' : '' }}">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            </div>
                            <div class="text-white small fw-bold mb-1">
                                {{ $profile->profile_image_path ? 'Active Profile Picture' : 'No Image Uploaded' }}
                            </div>
                            <p class="text-muted small mb-0">
                                This single image asset will automatically render across both the Hero banner and About showcase.
                            </p>
                        </div>

                        <!-- File Input -->
                        <div class="mb-3">
                            <label for="profile_image" class="form-label text-secondary small fw-bold">
                                Upload New Image
                            </label>
                            <input
                                type="file"
                                class="form-control form-control-dark @error('profile_image') is-invalid @enderror"
                                id="profile_image"
                                name="profile_image"
                                accept="image/jpeg,image/png,image/webp,image/jpg"
                            >
                            <div class="input-hint">
                                Supported formats: JPG, JPEG, PNG, WebP (Max 2 MB).
                            </div>
                            @error('profile_image')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Remove Existing Image Option -->
                        @if ($profile->profile_image_path)
                            <div class="form-check p-2 rounded" style="background: rgba(244, 63, 94, 0.08); border: 1px solid rgba(244, 63, 94, 0.2);">
                                <input
                                    class="form-check-input ms-1 me-2"
                                    type="checkbox"
                                    name="remove_profile_image"
                                    id="remove_profile_image"
                                    value="1"
                                    {{ old('remove_profile_image') ? 'checked' : '' }}
                                >
                                <label class="form-check-label text-danger small fw-semibold" for="remove_profile_image">
                                    Remove current profile image
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Personal Information Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-person-lines-fill text-cyan"></i> Personal Information
                        </h2>
                    </div>
                    <div class="content-card-body">
                        <!-- Full Name -->
                        <div class="mb-3">
                            <label for="full_name" class="form-label text-secondary small fw-bold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('full_name') is-invalid @enderror"
                                id="full_name"
                                name="full_name"
                                value="{{ old('full_name', $profile->full_name) }}"
                                placeholder="e.g. Brijesh Kumar"
                                required
                            >
                            @error('full_name')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Professional Title -->
                        <div class="mb-3">
                            <label for="professional_title" class="form-label text-secondary small fw-bold">
                                Professional Title <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('professional_title') is-invalid @enderror"
                                id="professional_title"
                                name="professional_title"
                                value="{{ old('professional_title', $profile->professional_title) }}"
                                placeholder="e.g. Full-Stack Web Artisan & Solutions Engineer"
                                required
                            >
                            @error('professional_title')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary small fw-bold">
                                Public Contact Email <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                class="form-control form-control-dark @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email', $profile->email) }}"
                                placeholder="e.g. contact@programmerbrijesh.com"
                                required
                            >
                            @error('email')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-3">
                            <label for="phone" class="form-label text-secondary small fw-bold">
                                Phone Number <span class="text-muted">(Optional)</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('phone') is-invalid @enderror"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $profile->phone) }}"
                                placeholder="e.g. +91 9876543210"
                            >
                            @error('phone')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="mb-3">
                            <label for="location" class="form-label text-secondary small fw-bold">
                                Location <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('location') is-invalid @enderror"
                                id="location"
                                name="location"
                                value="{{ old('location', $profile->location) }}"
                                placeholder="e.g. Mumbai, India (Remote Available)"
                                required
                            >
                            @error('location')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Availability Status -->
                        <div class="mb-0">
                            <label for="availability_status" class="form-label text-secondary small fw-bold">
                                Availability Status <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('availability_status') is-invalid @enderror"
                                id="availability_status"
                                name="availability_status"
                                value="{{ old('availability_status', $profile->availability_status) }}"
                                placeholder="e.g. Available for hire & freelance contracts"
                                required
                            >
                            @error('availability_status')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Social Links Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-share-fill text-amber"></i> Social & Professional Links
                        </h2>
                        <span class="badge-admin badge-admin-warning">Optional</span>
                    </div>
                    <div class="content-card-body">
                        <!-- GitHub URL -->
                        <div class="mb-3">
                            <label for="github_url" class="form-label text-secondary small fw-bold">
                                <i class="bi bi-github me-1"></i> GitHub URL
                            </label>
                            <input
                                type="url"
                                class="form-control form-control-dark @error('github_url') is-invalid @enderror"
                                id="github_url"
                                name="github_url"
                                value="{{ old('github_url', $profile->github_url) }}"
                                placeholder="https://github.com/your-username"
                            >
                            @error('github_url')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- LinkedIn URL -->
                        <div class="mb-3">
                            <label for="linkedin_url" class="form-label text-secondary small fw-bold">
                                <i class="bi bi-linkedin me-1 text-primary"></i> LinkedIn URL
                            </label>
                            <input
                                type="url"
                                class="form-control form-control-dark @error('linkedin_url') is-invalid @enderror"
                                id="linkedin_url"
                                name="linkedin_url"
                                value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                                placeholder="https://linkedin.com/in/your-profile"
                            >
                            @error('linkedin_url')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Instagram URL -->
                        <div class="mb-3">
                            <label for="instagram_url" class="form-label text-secondary small fw-bold">
                                <i class="bi bi-instagram me-1 text-danger"></i> Instagram URL
                            </label>
                            <input
                                type="url"
                                class="form-control form-control-dark @error('instagram_url') is-invalid @enderror"
                                id="instagram_url"
                                name="instagram_url"
                                value="{{ old('instagram_url', $profile->instagram_url) }}"
                                placeholder="https://instagram.com/your-handle"
                            >
                            @error('instagram_url')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- YouTube URL -->
                        <div class="mb-3">
                            <label for="youtube_url" class="form-label text-secondary small fw-bold">
                                <i class="bi bi-youtube me-1 text-danger"></i> YouTube URL
                            </label>
                            <input
                                type="url"
                                class="form-control form-control-dark @error('youtube_url') is-invalid @enderror"
                                id="youtube_url"
                                name="youtube_url"
                                value="{{ old('youtube_url', $profile->youtube_url) }}"
                                placeholder="https://youtube.com/@your-channel"
                            >
                            @error('youtube_url')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Website URL -->
                        <div class="mb-0">
                            <label for="website_url" class="form-label text-secondary small fw-bold">
                                <i class="bi bi-globe me-1 text-info"></i> Portfolio / Other Website URL
                            </label>
                            <input
                                type="url"
                                class="form-control form-control-dark @error('website_url') is-invalid @enderror"
                                id="website_url"
                                name="website_url"
                                value="{{ old('website_url', $profile->website_url) }}"
                                placeholder="https://programmerbrijesh.com"
                            >
                            @error('website_url')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Hero Content & About Content -->
            <div class="col-12 col-lg-7">
                <!-- Hero Content Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-lightning-charge-fill text-warning"></i> Hero Section Content
                        </h2>
                    </div>
                    <div class="content-card-body">
                        <!-- Hero Heading -->
                        <div class="mb-3">
                            <label for="hero_heading" class="form-label text-secondary small fw-bold">
                                Main Hero Heading <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('hero_heading') is-invalid @enderror"
                                id="hero_heading"
                                name="hero_heading"
                                value="{{ old('hero_heading', $profile->hero_heading) }}"
                                placeholder="e.g. Building Scalable Digital Experiences"
                                required
                            >
                            @error('hero_heading')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Hero Intro -->
                        <div class="mb-3">
                            <label for="hero_intro" class="form-label text-secondary small fw-bold">
                                Short Introduction Line <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('hero_intro') is-invalid @enderror"
                                id="hero_intro"
                                name="hero_intro"
                                value="{{ old('hero_intro', $profile->hero_intro) }}"
                                placeholder="e.g. Hi, I am Programmer Brijesh"
                                required
                            >
                            @error('hero_intro')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Hero Description -->
                        <div class="mb-4">
                            <label for="hero_description" class="form-label text-secondary small fw-bold">
                                Supporting Hero Description <span class="text-muted">(Optional)</span>
                            </label>
                            <textarea
                                class="form-control form-control-dark @error('hero_description') is-invalid @enderror"
                                id="hero_description"
                                name="hero_description"
                                rows="3"
                                placeholder="Brief paragraph elaborating your focus, tech stack, and specialty..."
                            >{{ old('hero_description', $profile->hero_description) }}</textarea>
                            @error('hero_description')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <!-- Primary CTA Text -->
                            <div class="col-12 col-sm-6">
                                <label for="hero_primary_cta_text" class="form-label text-secondary small fw-bold">
                                    Primary Button Label
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-dark @error('hero_primary_cta_text') is-invalid @enderror"
                                    id="hero_primary_cta_text"
                                    name="hero_primary_cta_text"
                                    value="{{ old('hero_primary_cta_text', $profile->hero_primary_cta_text) }}"
                                    placeholder="e.g. View Projects"
                                >
                                @error('hero_primary_cta_text')
                                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Primary CTA URL -->
                            <div class="col-12 col-sm-6">
                                <label for="hero_primary_cta_url" class="form-label text-secondary small fw-bold">
                                    Primary Button Target URL / Anchor
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-dark @error('hero_primary_cta_url') is-invalid @enderror"
                                    id="hero_primary_cta_url"
                                    name="hero_primary_cta_url"
                                    value="{{ old('hero_primary_cta_url', $profile->hero_primary_cta_url) }}"
                                    placeholder="e.g. #projects or /projects"
                                >
                                @error('hero_primary_cta_url')
                                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Secondary CTA Text -->
                            <div class="col-12 col-sm-6">
                                <label for="hero_secondary_cta_text" class="form-label text-secondary small fw-bold">
                                    Secondary Button Label
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-dark @error('hero_secondary_cta_text') is-invalid @enderror"
                                    id="hero_secondary_cta_text"
                                    name="hero_secondary_cta_text"
                                    value="{{ old('hero_secondary_cta_text', $profile->hero_secondary_cta_text) }}"
                                    placeholder="e.g. Contact Me"
                                >
                                @error('hero_secondary_cta_text')
                                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Secondary CTA URL -->
                            <div class="col-12 col-sm-6">
                                <label for="hero_secondary_cta_url" class="form-label text-secondary small fw-bold">
                                    Secondary Button Target URL / Anchor
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-dark @error('hero_secondary_cta_url') is-invalid @enderror"
                                    id="hero_secondary_cta_url"
                                    name="hero_secondary_cta_url"
                                    value="{{ old('hero_secondary_cta_url', $profile->hero_secondary_cta_url) }}"
                                    placeholder="e.g. #contact or /contact"
                                >
                                @error('hero_secondary_cta_url')
                                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- About Content Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-file-earmark-person-fill text-emerald"></i> About Section Narrative
                        </h2>
                    </div>
                    <div class="content-card-body">
                        <!-- About Heading -->
                        <div class="mb-3">
                            <label for="about_heading" class="form-label text-secondary small fw-bold">
                                About Heading <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('about_heading') is-invalid @enderror"
                                id="about_heading"
                                name="about_heading"
                                value="{{ old('about_heading', $profile->about_heading) }}"
                                placeholder="e.g. Passionate Developer & Problem Solver"
                                required
                            >
                            @error('about_heading')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- About Description -->
                        <div class="mb-3">
                            <label for="about_description" class="form-label text-secondary small fw-bold">
                                Core About Description <span class="text-danger">*</span>
                            </label>
                            <textarea
                                class="form-control form-control-dark @error('about_description') is-invalid @enderror"
                                id="about_description"
                                name="about_description"
                                rows="4"
                                placeholder="Detailed overview of your journey, philosophy, core competencies..."
                                required
                            >{{ old('about_description', $profile->about_description) }}</textarea>
                            @error('about_description')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Additional Biography -->
                        <div class="mb-0">
                            <label for="about_biography" class="form-label text-secondary small fw-bold">
                                Additional Biography & Background <span class="text-muted">(Optional)</span>
                            </label>
                            <textarea
                                class="form-control form-control-dark @error('about_biography') is-invalid @enderror"
                                id="about_biography"
                                name="about_biography"
                                rows="3"
                                placeholder="Secondary narrative paragraph, work methodology, hobbies, or achievements..."
                            >{{ old('about_biography', $profile->about_biography) }}</textarea>
                            @error('about_biography')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Sticky Actions Card -->
                <div class="content-card mb-0">
                    <div class="content-card-body d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1 text-info"></i> All changes will take effect immediately on public sections.
                        </div>
                        <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline flex-fill flex-sm-grow-0">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-admin-primary flex-fill flex-sm-grow-0" id="saveProfileBtn">
                                <i class="bi bi-check2-circle me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

