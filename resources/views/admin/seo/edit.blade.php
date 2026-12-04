@extends('layouts.admin')

@section('title', 'SEO Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">SEO Management</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-search"></i> Search &amp; Social Optimization
                    </span>
                    <span class="badge-admin {{ $seo->robots_index ? 'badge-admin-success' : 'badge-admin-warning' }}">
                        <i class="bi {{ $seo->robots_index ? 'bi-globe2' : 'bi-shield-lock' }}"></i>
                        {{ $seo->robots_index ? 'Search Indexing Active' : 'Indexation Blocked (Noindex)' }}
                    </span>
                </div>
                <h1 class="welcome-title mb-1">SEO &amp; Social Meta Management</h1>
                <p class="text-secondary mb-0 small" style="max-width: 720px;">
                    Configure search engine titles, Open Graph cards, Twitter metadata, robots directives, and live JSON-LD structured data for <strong>PROGRAMMER BRIJESH</strong>. All personal identity details seamlessly connect with your live profile.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('/robots.txt') }}" target="_blank" class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-filetype-txt"></i> robots.txt <i class="bi bi-box-arrow-up-right small"></i>
                </a>
                <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-diagram-3"></i> sitemap.xml <i class="bi bi-box-arrow-up-right small"></i>
                </a>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1 text-info">
                    <i class="bi bi-eye"></i> View Live Site <i class="bi bi-box-arrow-up-right small"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main SEO Edit Form -->
    <form method="POST" action="{{ route('admin.seo.update') }}" enctype="multipart/form-data" id="seoForm" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Form Controls -->
            <div class="col-12 col-xl-7">
                <!-- Search Engine Metadata Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-google text-primary"></i> Search Engine Metadata
                        </h2>
                        <span class="badge-admin badge-admin-info">Primary SERP Tags</span>
                    </div>
                    <div class="content-card-body">
                        <!-- SEO Page Title -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="page_title" class="form-label text-secondary small fw-bold mb-0">
                                    SEO Page Title <span class="text-danger">*</span>
                                </label>
                                <span class="char-counter-pill" id="pageTitleCounter">0 / 60 chars (ideal)</span>
                            </div>
                            <input
                                type="text"
                                class="form-control form-control-admin @error('page_title') is-invalid @enderror"
                                id="page_title"
                                name="page_title"
                                value="{{ old('page_title', $seo->page_title) }}"
                                placeholder="Brijesh Verma (@Programmer Brijesh) | Official Portfolio"
                                maxlength="100"
                                autocomplete="off"
                            >
                            @error('page_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted small">
                                The title tag shown in search engine result pages and browser tabs. Recommended length: 50–60 characters.
                            </div>
                        </div>

                        <!-- Meta Description -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="meta_description" class="form-label text-secondary small fw-bold mb-0">
                                    Meta Description <span class="text-danger">*</span>
                                </label>
                                <span class="char-counter-pill" id="metaDescCounter">0 / 160 chars (ideal)</span>
                            </div>
                            <textarea
                                class="form-control form-control-admin @error('meta_description') is-invalid @enderror"
                                id="meta_description"
                                name="meta_description"
                                rows="3"
                                placeholder="Welcome to the official website of Brijesh Verma, also known as Programmer Brijesh. Explore his profile, developer journey, skills, projects and professional work."
                                maxlength="300"
                            >{{ old('meta_description', $seo->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted small">
                                A concise summary displayed under your title in Google search. Recommended length: 140–160 characters.
                            </div>
                        </div>

                        <!-- Canonical URL (Read-only) -->
                        <div class="mb-3">
                            <label for="canonical_url" class="form-label text-secondary small fw-bold">
                                Canonical URL (Derived from APP_URL)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-secondary">
                                    <i class="bi bi-link-45deg"></i>
                                </span>
                                <input
                                    type="text"
                                    class="form-control form-control-admin bg-darker text-info"
                                    id="canonical_url"
                                    value="{{ $canonicalUrl }}"
                                    readonly
                                >
                            </div>
                            <div class="form-text text-muted small">
                                Canonical URL is generated automatically to prevent duplicate content penalties. Configured via <code>APP_URL</code> in <code>.env</code>.
                            </div>
                        </div>

                        <!-- Focus & Secondary Keywords -->
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-5">
                                <label for="focus_keyword" class="form-label text-secondary small fw-bold">
                                    Primary Focus Keyword
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-admin @error('focus_keyword') is-invalid @enderror"
                                    id="focus_keyword"
                                    name="focus_keyword"
                                    value="{{ old('focus_keyword', $seo->focus_keyword) }}"
                                    placeholder="Brijesh Verma"
                                    maxlength="100"
                                >
                                @error('focus_keyword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-7">
                                <label for="secondary_keywords" class="form-label text-secondary small fw-bold">
                                    Secondary Keywords (Comma Separated)
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-admin @error('secondary_keywords') is-invalid @enderror"
                                    id="secondary_keywords"
                                    name="secondary_keywords"
                                    value="{{ old('secondary_keywords', is_array($seo->secondary_keywords) ? implode(', ', $seo->secondary_keywords) : $seo->secondary_keywords) }}"
                                    placeholder="Programmer Brijesh, Full Stack Developer, Laravel Developer"
                                >
                                @error('secondary_keywords')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Robots Meta Directives -->
                        <div class="p-3 rounded border border-secondary border-opacity-25 bg-darker">
                            <div class="fw-bold text-light small mb-2 d-flex align-items-center gap-2">
                                <i class="bi bi-robot text-warning"></i> Search Engine Crawling & Directives
                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <div class="form-check form-switch">
                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            id="robots_index"
                                            name="robots_index"
                                            value="1"
                                            {{ old('robots_index', $seo->robots_index) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label text-light small fw-bold" for="robots_index">
                                            Allow Indexing (<code class="text-info">index</code>)
                                        </label>
                                        <div class="text-muted small">
                                            When disabled (<code class="text-warning">noindex</code>), search engines are told not to index public pages and robots.txt blocks crawling.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="form-check form-switch">
                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            id="robots_follow"
                                            name="robots_follow"
                                            value="1"
                                            {{ old('robots_follow', $seo->robots_follow) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label text-light small fw-bold" for="robots_follow">
                                            Follow Links (<code class="text-info">follow</code>)
                                        </label>
                                        <div class="text-muted small">
                                            When enabled, search spiders follow outbound links on your portfolio.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media (Open Graph & Twitter Card) Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-share-fill text-info"></i> Social Media &amp; Open Graph Cards
                        </h2>
                        <span class="badge-admin badge-admin-info">Facebook, LinkedIn & X</span>
                    </div>
                    <div class="content-card-body">
                        <p class="text-muted small mb-3">
                            These tags determine how your portfolio appears when shared on social platforms like LinkedIn, Facebook, WhatsApp, Slack, and X (Twitter). If left empty, they automatically fall back to your primary SEO Page Title, Meta Description, and Profile Avatar.
                        </p>

                        <!-- Open Graph Settings -->
                        <div class="mb-4 pb-3 border-bottom border-secondary border-opacity-25">
                            <h3 class="h6 text-light fw-bold mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-facebook text-primary"></i> Open Graph (OG) Tags
                            </h3>

                            <div class="mb-3">
                                <label for="og_title" class="form-label text-secondary small fw-bold">
                                    Open Graph Title (Optional Override)
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-admin @error('og_title') is-invalid @enderror"
                                    id="og_title"
                                    name="og_title"
                                    value="{{ old('og_title', $seo->og_title) }}"
                                    placeholder="Leave empty to use SEO Page Title"
                                    maxlength="100"
                                >
                                @error('og_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="og_description" class="form-label text-secondary small fw-bold">
                                    Open Graph Description (Optional Override)
                                </label>
                                <textarea
                                    class="form-control form-control-admin @error('og_description') is-invalid @enderror"
                                    id="og_description"
                                    name="og_description"
                                    rows="2"
                                    placeholder="Leave empty to use Meta Description"
                                    maxlength="300"
                                >{{ old('og_description', $seo->og_description) }}</textarea>
                                @error('og_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="og_image" class="form-label text-secondary small fw-bold">
                                    Open Graph Social Share Image
                                </label>
                                <input
                                    type="file"
                                    class="form-control form-control-admin @error('og_image') is-invalid @enderror"
                                    id="og_image"
                                    name="og_image"
                                    accept="image/png,image/jpeg,image/webp"
                                >
                                @error('og_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted small">
                                    PNG, JPG, or WebP up to 2MB. Recommended dimensions: <strong>1200 &times; 630 pixels</strong> (1.91:1 ratio).
                                </div>

                                @if($seo->og_image_path)
                                    <div class="mt-2 p-2 rounded bg-darker d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $seo->og_image_url }}" alt="Current OG Image" class="rounded border" style="width: 50px; height: 35px; object-fit: cover;">
                                            <span class="small text-secondary font-monospace">{{ basename($seo->og_image_path) }}</span>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input type="checkbox" class="form-check-input" id="remove_og_image" name="remove_og_image" value="1">
                                            <label class="form-check-label text-danger small" for="remove_og_image">Remove</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Twitter Card Settings -->
                        <div>
                            <h3 class="h6 text-light fw-bold mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-twitter-x text-light"></i> Twitter (X) Card Tags
                            </h3>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-5">
                                    <label for="twitter_card" class="form-label text-secondary small fw-bold">
                                        Card Format
                                    </label>
                                    <select
                                        class="form-select form-control-admin @error('twitter_card') is-invalid @enderror"
                                        id="twitter_card"
                                        name="twitter_card"
                                    >
                                        <option value="summary_large_image" {{ old('twitter_card', $seo->twitter_card) === 'summary_large_image' ? 'selected' : '' }}>
                                            summary_large_image (Recommended)
                                        </option>
                                        <option value="summary" {{ old('twitter_card', $seo->twitter_card) === 'summary' ? 'selected' : '' }}>
                                            summary (Small Square)
                                        </option>
                                    </select>
                                    @error('twitter_card')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-7">
                                    <label for="twitter_title" class="form-label text-secondary small fw-bold">
                                        Twitter Title (Optional Override)
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control form-control-admin @error('twitter_title') is-invalid @enderror"
                                        id="twitter_title"
                                        name="twitter_title"
                                        value="{{ old('twitter_title', $seo->twitter_title) }}"
                                        placeholder="Leave empty to use OG or SEO title"
                                        maxlength="100"
                                    >
                                    @error('twitter_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="twitter_description" class="form-label text-secondary small fw-bold">
                                    Twitter Description (Optional Override)
                                </label>
                                <textarea
                                    class="form-control form-control-admin @error('twitter_description') is-invalid @enderror"
                                    id="twitter_description"
                                    name="twitter_description"
                                    rows="2"
                                    placeholder="Leave empty to use OG or meta description"
                                    maxlength="300"
                                >{{ old('twitter_description', $seo->twitter_description) }}</textarea>
                                @error('twitter_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="twitter_image" class="form-label text-secondary small fw-bold">
                                    Twitter Card Custom Image (Optional Override)
                                </label>
                                <input
                                    type="file"
                                    class="form-control form-control-admin @error('twitter_image') is-invalid @enderror"
                                    id="twitter_image"
                                    name="twitter_image"
                                    accept="image/png,image/jpeg,image/webp"
                                >
                                @error('twitter_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted small">
                                    PNG, JPG, or WebP up to 2MB. If omitted, platforms fall back to Open Graph image.
                                </div>

                                @if($seo->twitter_image_path)
                                    <div class="mt-2 p-2 rounded bg-darker d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $seo->twitter_image_url }}" alt="Current Twitter Image" class="rounded border" style="width: 50px; height: 35px; object-fit: cover;">
                                            <span class="small text-secondary font-monospace">{{ basename($seo->twitter_image_path) }}</span>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input type="checkbox" class="form-check-input" id="remove_twitter_image" name="remove_twitter_image" value="1">
                                            <label class="form-check-label text-danger small" for="remove_twitter_image">Remove</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="content-card mb-4">
                    <div class="content-card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="text-muted small">
                            <i class="bi bi-info-circle text-primary me-1"></i> Changes apply immediately to public HTML headers, robots.txt, and sitemap.
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline">Cancel</a>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2" id="saveSeoBtn">
                                <i class="bi bi-check2-circle"></i> Save SEO Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Previews, Checklist, Brand SEO & Structured Data -->
            <div class="col-12 col-xl-5">
                <!-- Live Google SERP Preview Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-eye-fill text-success"></i> Google SERP Preview
                        </h2>
                        <span class="badge-admin badge-admin-success">Live Simulation</span>
                    </div>
                    <div class="content-card-body">
                        <p class="text-muted small mb-2">Simulated Google desktop search result:</p>
                        <div class="google-preview-card">
                            <div class="google-preview-site">
                                <span class="google-preview-favicon">
                                    <i class="bi bi-code-slash text-primary" style="font-size: 0.65rem;"></i>
                                </span>
                                <div>
                                    <div class="google-preview-domain" id="serpDomainPreview">{{ parse_url($canonicalUrl, PHP_URL_HOST) ?: 'programmer-brijesh.com' }}</div>
                                    <div class="google-preview-url" id="serpUrlPreview">{{ $canonicalUrl }}</div>
                                </div>
                            </div>
                            <div class="google-preview-title" id="serpTitlePreview">
                                {{ $seo->page_title ?: ($profile->full_name . ' | Portfolio') }}
                            </div>
                            <div class="google-preview-desc" id="serpDescPreview">
                                {{ $seo->meta_description ?: ($profile->about_description ?: 'Explore full stack developer profile, projects and skills.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Social Share Preview Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-card-image text-info"></i> Social Share Preview
                        </h2>
                        <span class="badge-admin badge-admin-info">LinkedIn / X / FB</span>
                    </div>
                    <div class="content-card-body">
                        <p class="text-muted small mb-2">Live social snippet preview:</p>
                        <div class="social-preview-card">
                            <div class="social-preview-image-wrap" id="socialImageWrap">
                                @php
                                    $previewImgUrl = $seo->og_image_url ?: ($profile->profile_image_url ?: null);
                                @endphp
                                @if($previewImgUrl)
                                    <img src="{{ $previewImgUrl }}" alt="Social Share Preview" class="social-preview-img" id="socialPreviewImg">
                                @else
                                    <div class="text-center text-muted p-4" id="socialNoImagePlaceholder">
                                        <i class="bi bi-image fs-1 d-block mb-1 opacity-50"></i>
                                        <span class="small">Upload an image to see share preview</span>
                                    </div>
                                @endif
                            </div>
                            <div class="social-preview-body">
                                <div class="social-preview-domain" id="socialDomainPreview">
                                    {{ parse_url($canonicalUrl, PHP_URL_HOST) ?: 'PORTFOLIO' }}
                                </div>
                                <div class="social-preview-title" id="socialTitlePreview">
                                    {{ $seo->og_title ?: ($seo->page_title ?: ($profile->full_name . ' | Portfolio')) }}
                                </div>
                                <div class="social-preview-desc" id="socialDescPreview">
                                    {{ $seo->og_description ?: ($seo->meta_description ?: ($profile->about_description ?: 'Full Stack Developer portfolio and projects.')) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Real SEO Health Checklist Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-clipboard2-pulse text-warning"></i> SEO Health Checklist
                        </h2>
                        @php
                            $passCount = count(array_filter($checklist, fn($item) => !empty($item['status'])));
                            $totalCount = count($checklist);
                        @endphp
                        <span class="badge-admin {{ $passCount === $totalCount ? 'badge-admin-success' : 'badge-admin-warning' }}">
                            {{ $passCount }}/{{ $totalCount }} Checks Passed
                        </span>
                    </div>
                    <div class="content-card-body p-0">
                        <div class="seo-checklist-card border-0">
                            @foreach($checklist as $item)
                                <div class="seo-checklist-item">
                                    <div class="seo-checklist-icon {{ $item['status'] ? 'pass' : 'warn' }}">
                                        <i class="bi {{ $item['status'] ? 'bi-check-lg' : 'bi-exclamation-triangle-fill' }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-light small">{{ $item['label'] }}</strong>
                                            <span class="badge {{ $item['status'] ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size: 0.68rem;">
                                                {{ $item['status'] ? 'Pass' : 'Attention' }}
                                            </span>
                                        </div>
                                        <p class="text-secondary small mb-0" style="font-size: 0.8rem; line-height: 1.4;">
                                            {{ $item['detail'] }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Personal Brand SEO (Read-Only Connected Data) -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-person-badge text-primary"></i> Personal Brand Connection
                        </h2>
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-sm btn-admin-outline d-inline-flex align-items-center gap-1">
                            <i class="bi bi-pencil"></i> Edit Profile
                        </a>
                    </div>
                    <div class="content-card-body">
                        <p class="text-muted small mb-3">
                            Search engines connect your website entity with your personal credentials via the <code>Person</code> Schema.org graph. These values are synchronized from your live Profile CMS:
                        </p>
                        <div class="table-responsive">
                            <table class="table table-dark table-sm table-borderless small mb-0 align-middle">
                                <tbody>
                                    <tr>
                                        <td class="text-secondary" style="width: 35%;">Person Name:</td>
                                        <td class="text-light fw-bold">{{ $profile->full_name ?: 'Not set' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Alternate Name:</td>
                                        <td class="text-info font-monospace">Programmer Brijesh</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Job Title:</td>
                                        <td class="text-light">{{ $profile->professional_title ?: 'Full Stack Developer' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Email:</td>
                                        <td class="text-light font-monospace">{{ $profile->email ?: 'Not set' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Location:</td>
                                        <td class="text-light">{{ $profile->location ?: 'Not set' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Social Profiles:</td>
                                        <td class="text-light">
                                            @php
                                                $socials = array_filter([
                                                    'GitHub' => $profile->github_url,
                                                    'LinkedIn' => $profile->linkedin_url,
                                                    'Instagram' => $profile->instagram_url,
                                                    'X' => $profile->twitter_url,
                                                ]);
                                            @endphp
                                            @if(count($socials) > 0)
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($socials as $platform => $url)
                                                        <span class="badge bg-secondary" style="font-size: 0.68rem;">{{ $platform }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-warning small">No social links set</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Indexing & Content Coverage Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-diagram-3-fill text-success"></i> Indexing &amp; Content Coverage
                        </h2>
                        <span class="badge-admin badge-admin-success">Live Metrics</span>
                    </div>
                    <div class="content-card-body">
                        <div class="row g-2 text-center mb-3">
                            <div class="col-6 col-sm-3">
                                <div class="p-2 rounded bg-darker border border-secondary border-opacity-25">
                                    <div class="fs-4 fw-bold text-light">{{ $counts['projects'] }}</div>
                                    <div class="text-secondary small" style="font-size: 0.72rem;">Projects</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-2 rounded bg-darker border border-secondary border-opacity-25">
                                    <div class="fs-4 fw-bold text-light">{{ $counts['skills'] }}</div>
                                    <div class="text-secondary small" style="font-size: 0.72rem;">Skills</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-2 rounded bg-darker border border-secondary border-opacity-25">
                                    <div class="fs-4 fw-bold text-light">{{ $counts['experiences'] }}</div>
                                    <div class="text-secondary small" style="font-size: 0.72rem;">Experience</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-2 rounded bg-darker border border-secondary border-opacity-25">
                                    <div class="fs-4 fw-bold text-light">{{ $counts['educations'] }}</div>
                                    <div class="text-secondary small" style="font-size: 0.72rem;">Education</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-secondary small fw-bold">Live robots.txt Output:</span>
                                <a href="{{ url('/robots.txt') }}" target="_blank" class="small text-info text-decoration-none">
                                    Open robots.txt <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                            <pre class="p-2 rounded bg-darker border border-secondary border-opacity-25 text-light font-monospace small mb-0" style="font-size: 0.75rem;">{{ $robotsTxt }}</pre>
                        </div>
                    </div>
                </div>

                <!-- Structured Data (JSON-LD) Preview Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-code-square text-info"></i> Structured Data (JSON-LD)
                        </h2>
                        <button type="button" class="btn btn-sm btn-admin-outline d-inline-flex align-items-center gap-1" id="copyJsonLdBtn">
                            <i class="bi bi-clipboard" id="copyJsonLdIcon"></i> <span id="copyJsonLdText">Copy JSON-LD</span>
                        </button>
                    </div>
                    <div class="content-card-body">
                        <p class="text-muted small mb-2">
                            Schema.org linked graph automatically rendered in your public page <code>&lt;head&gt;</code>:
                        </p>
                        <pre class="json-code-display" id="jsonLdCodeBlock">{{ $jsonLd }}</pre>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <a
                                href="https://validator.schema.org/#url={{ urlencode($canonicalUrl) }}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1"
                            >
                                <i class="bi bi-shield-check text-success"></i> Schema.org Validator <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                            <a
                                href="https://search.google.com/test/rich-results?url={{ urlencode($canonicalUrl) }}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-admin-outline btn-sm d-inline-flex align-items-center gap-1"
                            >
                                <i class="bi bi-google text-primary"></i> Google Rich Results Test <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
