@extends('layouts.admin')

@section('title', 'Website Configuration')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Website Configuration</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-sliders"></i> Global Branding &amp; Identity
                    </span>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-check2"></i> Singleton Settings
                    </span>
                </div>
                <h1 class="welcome-title mb-1">Website Configuration</h1>
                <p class="text-secondary mb-0 small" style="max-width: 680px;">
                    Manage global site identity, brand text, navbar logo, browser favicon, and footer branding. All values persist in the database and dynamically update the public layout.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ url('/') }}" target="_blank" class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1 text-info">
                    <i class="bi bi-eye"></i> View Live Site <i class="bi bi-box-arrow-up-right small"></i>
                </a>
            </div>
        </div>
    </div>

    @if (session('status') || session('success'))
        <div class="alert alert-admin-success alert-dismissible fade show mb-4 d-flex align-items-center justify-content-between" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <span>{{ session('status') ?: session('success') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <strong>Please correct the following errors:</strong>
            </div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Configuration Form -->
    <form method="POST" action="{{ route('admin.website-settings.update') }}" enctype="multipart/form-data" id="websiteSettingsForm" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Website Identity -->
            <div class="col-12 col-lg-6">
                <!-- Website Identity Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-globe2 text-primary"></i> Website Identity
                        </h2>
                        <span class="badge-admin badge-admin-info">Primary Brand Names</span>
                    </div>
                    <div class="content-card-body">
                        <!-- Website Name -->
                        <div class="mb-3">
                            <label for="website_name" class="form-label text-secondary small fw-bold">
                                Website Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('website_name') is-invalid @enderror"
                                id="website_name"
                                name="website_name"
                                value="{{ old('website_name', $websiteSetting->website_name) }}"
                                placeholder="Programmer Brijesh"
                                required
                            >
                            <div class="input-hint">
                                Used in page titles, browser tabs, and meta descriptions.
                            </div>
                            @error('website_name')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Navbar Brand Text -->
                        <div class="mb-3">
                            <label for="navbar_brand_text" class="form-label text-secondary small fw-bold">
                                Navbar Brand Text <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('navbar_brand_text') is-invalid @enderror"
                                id="navbar_brand_text"
                                name="navbar_brand_text"
                                value="{{ old('navbar_brand_text', $websiteSetting->navbar_brand_text) }}"
                                placeholder="PROGRAMMER BRIJESH"
                                required
                            >
                            <div class="input-hint">
                                Text displayed directly beside the logo on the public navigation bar.
                            </div>
                            @error('navbar_brand_text')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Footer Brand Text -->
                        <div class="mb-0">
                            <label for="footer_brand_text" class="form-label text-secondary small fw-bold">
                                Footer Brand Text <span class="text-muted">(Optional)</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('footer_brand_text') is-invalid @enderror"
                                id="footer_brand_text"
                                name="footer_brand_text"
                                value="{{ old('footer_brand_text', $websiteSetting->footer_brand_text) }}"
                                placeholder="PROGRAMMER BRIJESH"
                            >
                            <div class="input-hint">
                                Text displayed in the footer branding section and copyright row.
                            </div>
                            @error('footer_brand_text')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Sticky Actions Card -->
                <div class="content-card mb-4">
                    <div class="content-card-body d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                        <span class="text-muted small">
                            <i class="bi bi-shield-lock me-1"></i> Authenticated Admin Action
                        </span>
                        <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline flex-fill flex-sm-grow-0">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-admin-primary flex-fill flex-sm-grow-0" id="saveSettingsBtn">
                                <i class="bi bi-check2-circle me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Logo & Favicon Settings -->
            <div class="col-12 col-lg-6">
                <!-- Navbar Logo Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-image text-warning"></i> Navbar Logo
                        </h2>
                        <span class="badge-admin badge-admin-info">Public Header</span>
                    </div>
                    <div class="content-card-body">
                        <div class="profile-preview-card mb-3 text-center">
                            <div class="profile-avatar-frame d-flex align-items-center justify-content-center p-2" style="background: rgba(255, 255, 255, 0.04); border: 1px dashed rgba(255, 255, 255, 0.2); width: 88px; height: 88px; margin: 0 auto 12px; border-radius: 8px;">
                                <img
                                    id="navbarLogoPreview"
                                    src="{{ $websiteSetting->navbar_logo_url ?? '#' }}"
                                    alt="Navbar Logo Preview"
                                    class="img-fluid {{ $websiteSetting->navbar_logo_url ? '' : 'd-none' }}"
                                    style="max-width: 100%; max-height: 100%; object-fit: contain;"
                                >
                                <div id="navbarLogoPlaceholder" class="profile-avatar-placeholder {{ $websiteSetting->navbar_logo_url ? 'd-none' : '' }}" style="font-size: 1.5rem; color: #00d2ff; font-weight: 800; font-family: monospace;">
                                    PB
                                </div>
                            </div>
                            <div class="text-white small fw-bold mb-1" id="navbarLogoStatusText">
                                {{ $websiteSetting->navbar_logo_url ? 'Active Navbar Brand Logo' : 'Default Monogram (PB) Active' }}
                            </div>
                            <p class="text-muted small mb-0">
                                Displayed in the sticky top navigation bar alongside your brand text.
                            </p>
                        </div>

                        <div class="mb-3">
                            <label for="navbar_logo" class="form-label text-secondary small fw-bold">
                                {{ $websiteSetting->navbar_logo_url ? 'Replace Navbar Logo' : 'Upload Navbar Logo' }}
                            </label>
                            <input
                                type="file"
                                class="form-control form-control-dark @error('navbar_logo') is-invalid @enderror"
                                id="navbar_logo"
                                name="navbar_logo"
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                            >
                            <div class="input-hint">
                                Supported formats: PNG, JPG, JPEG, WebP (Max 2 MB).
                            </div>
                            @error('navbar_logo')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        @if ($websiteSetting->navbar_logo_path)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_navbar_logo" id="remove_navbar_logo" value="1">
                                <label class="form-check-label text-danger small fw-medium" for="remove_navbar_logo">
                                    <i class="bi bi-trash3 me-1"></i> Remove current navbar logo (revert to monogram)
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Browser Favicon Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-app text-info"></i> Browser Favicon
                        </h2>
                        <span class="badge-admin badge-admin-info">Browser Tab Icon</span>
                    </div>
                    <div class="content-card-body">
                        <div class="profile-preview-card mb-3 text-center">
                            <div class="profile-avatar-frame d-flex align-items-center justify-content-center p-2" style="background: rgba(255, 255, 255, 0.04); border: 1px dashed rgba(255, 255, 255, 0.2); width: 64px; height: 64px; margin: 0 auto 12px; border-radius: 8px;">
                                <img
                                    id="faviconPreview"
                                    src="{{ $websiteSetting->favicon_url ?? '#' }}"
                                    alt="Favicon Preview"
                                    class="img-fluid {{ $websiteSetting->favicon_url ? '' : 'd-none' }}"
                                    style="max-width: 100%; max-height: 100%; object-fit: contain;"
                                >
                                <div id="faviconPlaceholder" class="profile-avatar-placeholder {{ $websiteSetting->favicon_url ? 'd-none' : '' }}" style="font-size: 1.25rem; color: #10b981;">
                                    <i class="bi bi-globe"></i>
                                </div>
                            </div>
                            <div class="text-white small fw-bold mb-1" id="faviconStatusText">
                                {{ $websiteSetting->favicon_url ? 'Custom Favicon Active' : 'Default Browser Icon Active' }}
                            </div>
                            <p class="text-muted small mb-0">
                                Shown in browser tabs, bookmarks, and mobile shortcut icons.
                            </p>
                        </div>

                        <div class="mb-3">
                            <label for="favicon" class="form-label text-secondary small fw-bold">
                                {{ $websiteSetting->favicon_url ? 'Replace Favicon' : 'Upload Favicon' }}
                            </label>
                            <input
                                type="file"
                                class="form-control form-control-dark @error('favicon') is-invalid @enderror"
                                id="favicon"
                                name="favicon"
                                accept=".ico,image/x-icon,image/vnd.microsoft.icon,image/png,image/webp"
                            >
                            <div class="input-hint">
                                Supported formats: ICO, PNG, WebP (Max 2 MB).
                            </div>
                            @error('favicon')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        @if ($websiteSetting->favicon_path)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_favicon" id="remove_favicon" value="1">
                                <label class="form-check-label text-danger small fw-medium" for="remove_favicon">
                                    <i class="bi bi-trash3 me-1"></i> Remove custom favicon
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Logo Card (Optional) -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-layout-sidebar-inset-reverse text-secondary"></i> Optional Footer Logo
                        </h2>
                        <span class="badge-admin badge-admin-secondary">Public Footer</span>
                    </div>
                    <div class="content-card-body">
                        <div class="profile-preview-card mb-3 text-center">
                            <div class="profile-avatar-frame d-flex align-items-center justify-content-center p-2" style="background: rgba(255, 255, 255, 0.04); border: 1px dashed rgba(255, 255, 255, 0.2); width: 88px; height: 88px; margin: 0 auto 12px; border-radius: 8px;">
                                <img
                                    id="footerLogoPreview"
                                    src="{{ $websiteSetting->footer_logo_url ?? '#' }}"
                                    alt="Footer Logo Preview"
                                    class="img-fluid {{ $websiteSetting->footer_logo_url ? '' : 'd-none' }}"
                                    style="max-width: 100%; max-height: 100%; object-fit: contain;"
                                >
                                <div id="footerLogoPlaceholder" class="profile-avatar-placeholder {{ $websiteSetting->footer_logo_url ? 'd-none' : '' }}" style="font-size: 1.5rem; color: #a855f7; font-weight: 800; font-family: monospace;">
                                    PB
                                </div>
                            </div>
                            <div class="text-white small fw-bold mb-1" id="footerLogoStatusText">
                                {{ $websiteSetting->footer_logo_url ? 'Active Footer Logo' : 'Default Monogram (PB) Active' }}
                            </div>
                            <p class="text-muted small mb-0">
                                Optional distinct logo displayed in the public footer brand title.
                            </p>
                        </div>

                        <div class="mb-3">
                            <label for="footer_logo" class="form-label text-secondary small fw-bold">
                                {{ $websiteSetting->footer_logo_url ? 'Replace Footer Logo' : 'Upload Footer Logo' }}
                            </label>
                            <input
                                type="file"
                                class="form-control form-control-dark @error('footer_logo') is-invalid @enderror"
                                id="footer_logo"
                                name="footer_logo"
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                            >
                            <div class="input-hint">
                                Supported formats: PNG, JPG, JPEG, WebP (Max 2 MB).
                            </div>
                            @error('footer_logo')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        @if ($websiteSetting->footer_logo_path)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_footer_logo" id="remove_footer_logo" value="1">
                                <label class="form-check-label text-danger small fw-medium" for="remove_footer_logo">
                                    <i class="bi bi-trash3 me-1"></i> Remove footer logo
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Live image preview helper
    function setupImagePreview(inputId, previewImgId, placeholderId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewImgId);
        const placeholder = document.getElementById(placeholderId);

        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    setupImagePreview('navbar_logo', 'navbarLogoPreview', 'navbarLogoPlaceholder');
    setupImagePreview('favicon', 'faviconPreview', 'faviconPlaceholder');
    setupImagePreview('footer_logo', 'footerLogoPreview', 'footerLogoPlaceholder');
});
</script>
@endsection

