@extends('layouts.public')

@section('content')
@php
    $websiteSetting = $websiteSetting ?? app(\App\Services\WebsiteSettingService::class)->getSettings();
    $brandName = $websiteSetting->website_name ?: 'Programmer Brijesh';
    $navBrandText = $websiteSetting->navbar_brand_text ?: 'PROGRAMMER BRIJESH';
    $navLogoUrl = $websiteSetting->navbar_logo_url ?: $profile->navbar_logo_url;
@endphp

{{-- =========================================================================
     01. MINIMAL STICKY NAVIGATION & MOBILE DRAWER
     ========================================================================= --}}
<header class="portfolio-navbar" id="siteHeader">
    <div class="container-editorial">
        <div class="navbar-inner">
            <a href="#hero" class="navbar-brand-link" aria-label="{{ $profile->full_name ?: 'Brijesh Verma' }} ({{ $navBrandText }}) Home">
                @if($navLogoUrl)
                    <img src="{{ $navLogoUrl }}" alt="{{ $profile->full_name ?: 'Brijesh Verma' }} - {{ $navBrandText }} Logo" class="brand-logo-img">
                @else
                    <span class="brand-monogram">PB</span>
                @endif
                <span class="brand-text">{{ $navBrandText }}<span class="brand-text-dot">.</span></span>
            </a>

            <nav aria-label="Primary Navigation">
                <ul class="desktop-nav-links">
                    <li><a href="#hero" class="desktop-nav-link active">Home</a></li>
                    <li><a href="#about" class="desktop-nav-link">About</a></li>
                    <li><a href="#skills" class="desktop-nav-link">Skills</a></li>
                    <li><a href="#projects" class="desktop-nav-link">Projects</a></li>
                    <li><a href="#experience" class="desktop-nav-link">Experience</a></li>
                    <li><a href="#education" class="desktop-nav-link">Education</a></li>
                    <li><a href="#terminal" class="desktop-nav-link">Terminal</a></li>
                    <li><a href="#contact" class="desktop-nav-link">Contact</a></li>
                </ul>
            </nav>

            <div class="d-flex align-items-center gap-3">
                <a href="#contact" class="btn-nav-talk d-none d-sm-inline-flex">
                    <span>Let's Talk</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileDrawer">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </div>
</header>

{{-- Mobile Offcanvas Drawer & Backdrop --}}
<div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" aria-hidden="true"></div>
<aside class="mobile-drawer" id="mobileDrawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
    <div class="mobile-drawer-header">
        <div class="d-flex align-items-center gap-2">
            @if($navLogoUrl)
                <img src="{{ $navLogoUrl }}" alt="{{ $profile->full_name ?: 'Brijesh Verma' }} Logo" class="brand-logo-img">
            @else
                <span class="brand-monogram">PB</span>
            @endif
            <span class="brand-text">{{ $navBrandText }}</span>
        </div>
        <button type="button" class="mobile-drawer-close" id="mobileDrawerClose" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="mobile-drawer-body">
        <a href="#hero" class="mobile-nav-link active"><i class="bi bi-house-door"></i><span>Home</span></a>
        <a href="#about" class="mobile-nav-link"><i class="bi bi-person"></i><span>About</span></a>
        <a href="#skills" class="mobile-nav-link"><i class="bi bi-cpu"></i><span>Skills</span></a>
        <a href="#projects" class="mobile-nav-link"><i class="bi bi-collection"></i><span>Projects</span></a>
        <a href="#experience" class="mobile-nav-link"><i class="bi bi-briefcase"></i><span>Experience</span></a>
        <a href="#education" class="mobile-nav-link"><i class="bi bi-mortarboard"></i><span>Education</span></a>
        <a href="#terminal" class="mobile-nav-link"><i class="bi bi-terminal"></i><span>Terminal</span></a>
        <a href="#contact" class="mobile-nav-link"><i class="bi bi-envelope"></i><span>Contact</span></a>
    </div>

    <div class="mobile-drawer-footer">
        <a href="#contact" class="btn-editorial-primary w-100 justify-content-center">
            <span>Let's Talk</span>
            <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>
</aside>

<main>
{{-- =========================================================================
     02. HERO SECTION — EDITORIAL ARCHITECTURE
     ========================================================================= --}}
<section class="hero-section cinematic-section" id="hero">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-hero.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-hero.webp') }}" class="cinematic-bg-img" alt="" fetchpriority="high" loading="eager" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay hero-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        {{-- Subtle Technical Metadata Bar --}}
        <div class="hero-editorial-meta">
            <div>
                <span class="text-white fw-bold">{{ strtoupper($profile->full_name ?: 'BRIJESH VERMA') }}</span> // {{ strtoupper($profile->professional_title ?: 'FULL STACK DEVELOPER') }}
            </div>
            @if($profile->availability_status)
                <div class="status-badge-live">
                    <span class="pulse-indicator"></span>
                    <span>{{ $profile->availability_status }}</span>
                </div>
            @endif
            @if($profile->location)
                <div><i class="bi bi-geo-alt"></i> BASED IN {{ strtoupper($profile->location) }}</div>
            @endif
        </div>

        <div class="hero-grid">
            <div class="hero-content">
                <div class="section-kicker">
                    <span class="section-kicker-dot"></span>
                    <span class="hero-intro-text">{{ $profile->hero_intro ?: 'Hi, I am Brijesh Verma' }}</span>
                    <span class="text-muted ms-1">(@Programmer Brijesh)</span>
                </div>

                <h1 class="hero-editorial-headline">
                    I Build Digital<br>
                    <span class="hero-editorial-italic">Experiences</span> That Scale.
                </h1>

                @if($profile->hero_heading)
                    <p class="hero-db-lead hero-heading">{{ $profile->hero_heading }}</p>
                @endif

                @if($profile->professional_title)
                    <div class="hero-role-pill hero-title-badge">
                        <i class="bi bi-braces"></i>
                        <span>{{ $profile->professional_title }} &bull; PROGRAMMER BRIJESH</span>
                    </div>
                @endif

                <p class="hero-description">
                    {{ $profile->hero_description ?? 'Dedicated Full Stack Developer specializing in robust Laravel architectures, performant MySQL databases, clean vanilla JavaScript, and mobile-first responsive interfaces.' }}
                </p>

                <div class="hero-actions">
                    <a href="{{ $profile->hero_primary_cta_url ?: '#projects' }}" class="btn-editorial-primary">
                        <span>{{ $profile->hero_primary_cta_text ?: 'Explore My Work' }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ $profile->hero_secondary_cta_url ?: '#contact' }}" class="btn-editorial-secondary">
                        <span>{{ $profile->hero_secondary_cta_text ?: "Let's Talk" }}</span>
                        <i class="bi bi-chat-text"></i>
                    </a>
                </div>

                <div class="hero-tech-strip">
                    <span class="hero-tech-label">CORE STACK:</span>
                    <span class="hero-tech-tag">PHP 8.3+</span>
                    <span class="hero-tech-tag">Laravel 13</span>
                    <span class="hero-tech-tag">MySQL</span>
                    <span class="hero-tech-tag">Vanilla JS</span>
                    <span class="hero-tech-tag">Bootstrap 5</span>
                    <span class="hero-tech-tag">RESTful APIs</span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="architectural-portrait-frame portrait-frame-wrapper">
                    <span class="portrait-corner-marker top-left">+</span>
                    <span class="portrait-corner-marker top-right">+</span>
                    <span class="portrait-corner-marker bottom-left">+</span>
                    <span class="portrait-corner-marker bottom-right">+</span>

                    <div class="portrait-inner-canvas">
                        @if($profile->profile_image_url)
                            <img src="{{ $profile->profile_image_url }}" alt="Brijesh Verma - Full Stack Developer (@Programmer Brijesh)" class="portrait-photo" loading="eager">
                        @else
                            <div class="portrait-fallback-editorial">
                                <div class="portrait-fallback-monogram">PB</div>
                                <div class="font-mono text-uppercase small text-white fw-bold">{{ $profile->full_name }}</div>
                                <div class="font-mono text-muted" style="font-size: 0.75rem;">{{ $brandName }} &bull; {{ $profile->professional_title ?: 'Full Stack Developer' }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="portrait-caption-strip">
                        <span>[DEV IDENT: {{ $profile->full_name }} // {{ strtoupper($brandName) }}]</span>
                        <span class="portrait-ident-tag">VERIFIED</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     03. ABOUT SECTION — TWO-COLUMN EDITORIAL
     ========================================================================= --}}
<section class="portfolio-section section-divider cinematic-section" id="about">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-about.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-about.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay about-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <div class="section-kicker">
            <span class="section-kicker-dot"></span>
            <span>02 // PHILOSOPHY &amp; BIOGRAPHY</span>
        </div>
        <h2 class="section-title">Who is Brijesh Verma?</h2>
        @if($profile->about_heading)
            <p class="section-subtitle">{{ $profile->about_heading }}</p>
        @endif

        <div class="about-grid mt-4">
            <div>
                <blockquote class="about-statement">
                    "Great software is not merely functional—it is robust at the core, intuitive on the surface, and engineered for resilience."
                </blockquote>

                <div class="about-narrative">
                    <p class="lead fw-semibold text-white">
                        {{ $profile->about_description ?: 'I am Brijesh Verma, a Full Stack Developer and software engineer known across the web as Programmer Brijesh.' }}
                    </p>
                    @if($profile->about_biography)
                        <p>{{ $profile->about_biography }}</p>
                    @endif
                    <p>
                        As a developer dedicated to modern software engineering, I specialize in architecting robust Laravel backends, modeling performant MySQL relational databases, writing clean vanilla JavaScript, and building accessible, mobile-first web applications.
                    </p>
                </div>
            </div>

            <div>
                <div class="about-meta-panel">
                    @if($profile->location)
                        <div class="about-meta-row">
                            <span class="about-meta-label">Location</span>
                            <span class="about-meta-val">{{ $profile->location }}</span>
                        </div>
                    @endif

                    @if($profile->email)
                        <div class="about-meta-row">
                            <span class="about-meta-label">Direct Email</span>
                            <span class="about-meta-val">
                                <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                            </span>
                        </div>
                    @endif

                    @if($profile->phone)
                        <div class="about-meta-row">
                            <span class="about-meta-label">Phone</span>
                            <span class="about-meta-val">
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $profile->phone) }}">{{ $profile->phone }}</a>
                            </span>
                        </div>
                    @endif

                    @if($profile->availability_status)
                        <div class="about-meta-row">
                            <span class="about-meta-label">Availability</span>
                            <span class="about-meta-val text-success">{{ $profile->availability_status }}</span>
                        </div>
                    @endif

                    @if($profile->professional_title)
                        <div class="about-meta-row">
                            <span class="about-meta-label">Specialization</span>
                            <span class="about-meta-val font-mono small">{{ $profile->professional_title }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     04. SKILLS SECTION — MINIMAL COMPACT TECHNOLOGY LAYOUT
     ========================================================================= --}}
<section class="portfolio-section section-divider cinematic-section" id="skills">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-skills.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-skills.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay skills-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <!-- Two-part Section Header -->
        <div class="skills-header-compact">
            <div class="section-kicker">
                <span class="section-kicker-dot"></span>
                <span>TECH STACK</span>
            </div>
            <h2 class="section-title">Tools &amp; Technologies</h2>
            <p class="section-subtitle">
                Technical Expertise across modern frameworks, scalable database architectures, and engineering toolchains leveraged to build resilient systems.
            </p>
        </div>

        @if($allSkills->isNotEmpty())
            @php
                $formatCategoryTab = function (?string $cat) {
                    $trimmed = trim($cat ?? '');
                    return match ($trimmed) {
                        'Backend Development' => 'Backend',
                        'Frontend Development' => 'Frontend',
                        'Tools & Technologies' => 'Tools',
                        default => $trimmed ?: 'General',
                    };
                };
            @endphp

            <!-- Compact Category Tabs (Horizontally Scrollable on Mobile) -->
            <div class="tech-tabs-wrapper" role="tablist" aria-label="Technology Stack Categories">
                <button type="button" class="tech-tab-btn active" data-filter="all" role="tab" aria-selected="true">
                    <span>All</span>
                    <span class="tech-tab-count">{{ $allSkills->count() }}</span>
                </button>
                @foreach($skillsGrouped as $category => $categorySkills)
                    <button type="button"
                            class="tech-tab-btn"
                            data-filter="{{ Str::slug($category ?: 'other') }}"
                            role="tab"
                            aria-selected="false"
                            title="{{ $category }}">
                        <span>{{ $formatCategoryTab($category) }}</span>
                        <span class="tech-tab-count">{{ $categorySkills->count() }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Compact Technology Grid -->
            <div class="tech-compact-grid" id="techGrid">
                @foreach($allSkills as $skill)
                    <div class="tech-tile {{ $skill->is_featured ? 'is-featured' : '' }}"
                         data-category="{{ Str::slug($skill->category ?: 'other') }}"
                         title="{{ $skill->name }}{{ $skill->proficiency_level ? ' • ' . $skill->proficiency_level : '' }}{{ $skill->years_of_experience ? ' (' . $skill->years_of_experience . ' yrs exp)' : '' }}">
                        <div class="tech-tile-icon-box" aria-hidden="true">
                            <i class="{{ $skill->icon_class }}"></i>
                        </div>
                        <div class="tech-tile-info">
                            <span class="tech-tile-name">{{ $skill->name }}</span>
                        </div>
                        @if($skill->is_featured)
                            <span class="tech-tile-featured-badge" title="Featured Technology" aria-label="Featured"></span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-code-slash fs-1 text-muted d-block mb-3"></i>
                <p>Skills catalog is currently being updated.</p>
            </div>
        @endif
    </div>
</section>

{{-- =========================================================================
     05. PROJECTS SECTION — ASYMMETRIC EDITORIAL SHOWCASE
     ========================================================================= --}}
<section class="portfolio-section section-divider cinematic-section" id="projects">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-projects.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-projects.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay projects-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <div class="section-kicker">
            <span class="section-kicker-dot"></span>
            <span>04 // SELECTED PROJECTS</span>
        </div>
        <h2 class="section-title">Selected Projects</h2>
        <p class="section-subtitle">Selected Works — production web applications, full-stack systems, and open-source contributions engineered by Brijesh Verma.</p>

        @if($projects->isNotEmpty())
            <div class="projects-compact-grid projects-editorial-grid">
                @foreach($projects as $project)
                    <article class="project-card-compact project-card-editorial {{ $project->is_featured ? 'is-featured' : '' }}">
                        <!-- 16:9 Project Thumbnail -->
                        <div class="project-thumb-container project-preview-wrap">
                            @if($project->thumbnail_url)
                                <img src="{{ $project->thumbnail_url }}"
                                     alt="{{ $project->image_alt ?: ($project->title . ' - Project by Brijesh Verma (@Programmer Brijesh)') }}"
                                     class="project-thumb-img project-preview-img"
                                     loading="lazy"
                                     onerror="this.style.display='none'; if(this.nextElementSibling){this.nextElementSibling.style.display='flex';}">
                                <div class="project-thumb-fallback project-fallback-art" style="display: none;">
                                    <i class="bi bi-terminal-split project-fallback-icon project-fallback-code-icon"></i>
                                    <div class="project-fallback-title">{{ $project->title }}</div>
                                    <div class="project-fallback-cat">{{ $project->category }}</div>
                                </div>
                            @else
                                <div class="project-thumb-fallback project-fallback-art">
                                    <i class="bi bi-terminal-split project-fallback-icon project-fallback-code-icon"></i>
                                    <div class="project-fallback-title">{{ $project->title }}</div>
                                    <div class="project-fallback-cat">{{ $project->category }}</div>
                                </div>
                            @endif

                            <!-- Badges Overlay -->
                            <div class="project-thumb-badges project-badge-strip">
                                @if($project->is_featured)
                                    <span class="project-badge-featured badge-featured-editorial">
                                        <i class="bi bi-star-fill text-warning me-1"></i> Featured
                                    </span>
                                @else
                                    <span></span>
                                @endif
                                <span class="project-badge-category badge-category-editorial">{{ $project->category }}</span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="project-card-body project-content-block">
                            <!-- Project Title (Not Truncated) -->
                            <h3 class="project-card-title project-heading">{{ $project->title }}</h3>

                            <!-- Description (Clamped to 2-3 lines) -->
                            <p class="project-card-description project-summary-text">{{ $project->short_description }}</p>

                            <!-- Compact Technologies List (Max 3-4 + N more) -->
                            @php
                                $allTech = $project->technologies ?? [];
                                $techCount = count($allTech);
                                $displayLimit = $techCount > 4 ? 3 : 4;
                                $displayedTech = array_slice($allTech, 0, $displayLimit);
                                $remainingCount = $techCount - $displayLimit;
                            @endphp
                            @if($techCount > 0)
                                <div class="project-card-tech-stack project-tech-tags-list">
                                    @foreach($displayedTech as $tech)
                                        <span class="project-tech-chip project-tag-pill">{{ $tech }}</span>
                                    @endforeach
                                    @if($remainingCount > 0)
                                        <span class="project-tech-chip project-tag-pill project-tech-chip-more project-tag-more"
                                              title="{{ implode(', ', array_slice($allTech, $displayLimit)) }}">
                                            +{{ $remainingCount }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <!-- Compact Action Links -->
                            <div class="project-card-actions project-action-links">
                                <div class="project-actions-left">
                                    @if($project->live_demo_url)
                                        <a href="{{ $project->live_demo_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="project-action-link project-link-action primary"
                                           title="Open Live Demonstration">
                                            <span>Live Demo</span>
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    @endif
                                </div>
                                <div class="project-actions-right">
                                    @if($project->documentation_url)
                                        <a href="{{ $project->documentation_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="project-action-link project-link-action"
                                           title="Documentation">
                                            <i class="bi bi-file-earmark-text"></i>
                                            <span>Docs</span>
                                        </a>
                                    @endif
                                    @if($project->github_url)
                                        <a href="{{ $project->github_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="project-action-link project-link-action"
                                           title="Source Code">
                                            <i class="bi bi-github"></i>
                                            <span>Code</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-kanban fs-1 text-muted d-block mb-3"></i>
                <p>Projects showcase is being populated.</p>
            </div>
        @endif
    </div>
</section>

{{-- =========================================================================
     06. PROFESSIONAL EXPERIENCE SECTION
     ========================================================================= --}}
<section class="portfolio-section section-divider cinematic-section" id="experience">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-experience.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-experience.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay experience-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <div class="section-kicker">
            <span class="section-kicker-dot"></span>
            <span>05 // CAREER &amp; TIMELINE</span>
        </div>
        <h2 class="section-title">Professional Journey</h2>
        <p class="section-subtitle">Professional experience and chronological record of roles, technical leadership, and engineering impact in Brijesh Verma's developer career.</p>

        @if($experiences->isNotEmpty())
            <div class="editorial-timeline">
                @foreach($experiences as $exp)
                    <div class="editorial-timeline-item">
                        <div class="timeline-period-col">
                            <div class="timeline-period-date">
                                {{ $exp->start_date ? $exp->start_date->format('M Y') : 'N/A' }} — {{ $exp->is_current ? 'PRESENT' : ($exp->end_date ? $exp->end_date->format('M Y') : '') }}
                            </div>
                            @if($exp->is_current)
                                <div class="timeline-period-badge-curr">
                                    <i class="bi bi-circle-fill" style="font-size: 6px;"></i>
                                    <span>CURRENT ROLE</span>
                                </div>
                            @endif
                            @if($exp->company_logo_url)
                                <div class="experience-company-logo-wrap">
                                    <img src="{{ $exp->company_logo_url }}" alt="{{ $exp->company_name }}" class="experience-company-logo-img" loading="lazy">
                                </div>
                            @endif
                        </div>

                        <div class="timeline-details-col">
                            <h3 class="timeline-role-name">{{ $exp->job_title }}</h3>
                            <div class="timeline-company-line">
                                @if($exp->company_website)
                                    <a href="{{ $exp->company_website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $exp->company_name }} <i class="bi bi-arrow-up-right small"></i>
                                    </a>
                                @else
                                    {{ $exp->company_name }}
                                @endif
                            </div>

                            <div class="timeline-badges-strip">
                                <span class="timeline-sub-tag"><i class="bi bi-person-badge"></i> {{ $exp->employment_type }}</span>
                                <span class="timeline-sub-tag"><i class="bi bi-laptop"></i> {{ $exp->work_mode }}</span>
                                @if($exp->work_location)
                                    <span class="timeline-sub-tag"><i class="bi bi-geo-alt"></i> {{ $exp->work_location }}</span>
                                @endif
                            </div>

                            @if($exp->short_description)
                                <p class="timeline-narrative-text">{{ $exp->short_description }}</p>
                            @endif

                            @if($exp->detailed_responsibilities)
                                <div class="text-secondary small mb-3">
                                    {!! nl2br(e($exp->detailed_responsibilities)) !!}
                                </div>
                            @endif

                            @if(!empty($exp->technologies))
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    @foreach($exp->technologies as $tech)
                                        <span class="project-tag-pill">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-briefcase fs-1 text-muted d-block mb-3"></i>
                <p>Career history entries are being updated.</p>
            </div>
        @endif
    </div>
</section>

{{-- =========================================================================
     07. ACADEMIC & EDUCATION SECTION
     ========================================================================= --}}
<section class="portfolio-section section-divider cinematic-section" id="education">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-education.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-education.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay education-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <div class="section-kicker">
            <span class="section-kicker-dot"></span>
            <span>06 // ACADEMIA & FOUNDATIONS</span>
        </div>
        <h2 class="section-title">Education &amp; Qualifications</h2>
        <p class="section-subtitle">Academic foundations and formal computer science education underpinning Brijesh Verma's software engineering background.</p>

        @if($educations->isNotEmpty())
            <div class="editorial-timeline">
                @foreach($educations as $edu)
                    <div class="editorial-timeline-item">
                        <div class="timeline-period-col">
                            <div class="timeline-period-date">
                                {{ $edu->start_date ? $edu->start_date->format('Y') : '' }} — {{ $edu->is_current ? 'PRESENT' : ($edu->end_date ? $edu->end_date->format('Y') : '') }}
                            </div>
                            @if($edu->institution_logo_url)
                                <div class="education-institution-logo-wrap">
                                    <img src="{{ $edu->institution_logo_url }}" alt="{{ $edu->institution_name }}" class="education-institution-logo-img" loading="lazy">
                                </div>
                            @endif
                        </div>

                        <div class="timeline-details-col">
                            <h3 class="timeline-role-name">{{ $edu->degree }}</h3>
                            <div class="timeline-company-line">
                                @if($edu->institution_website)
                                    <a href="{{ $edu->institution_website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $edu->institution_name }} <i class="bi bi-arrow-up-right small"></i>
                                    </a>
                                @else
                                    {{ $edu->institution_name }}
                                @endif
                            </div>

                            <div class="timeline-badges-strip">
                                <span class="timeline-sub-tag"><i class="bi bi-book"></i> {{ $edu->field_of_study }}</span>
                                <span class="timeline-sub-tag"><i class="bi bi-award"></i> {{ $edu->education_level }}</span>
                                @if($edu->location)
                                    <span class="timeline-sub-tag"><i class="bi bi-geo-alt"></i> {{ $edu->location }}</span>
                                @endif
                                @if($edu->grade)
                                    <span class="timeline-sub-tag text-white fw-bold border-cyan"><i class="bi bi-star-fill text-warning"></i> {{ $edu->grade }}</span>
                                @endif
                            </div>

                            @if($edu->description)
                                <p class="timeline-narrative-text mb-0">{{ $edu->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-mortarboard fs-1 text-muted d-block mb-3"></i>
                <p>Academic profile is being updated.</p>
            </div>
        @endif
    </div>
</section>

{{-- =========================================================================
     08. DEVELOPER TERMINAL — REFINED WORKSPACE
     ========================================================================= --}}
<section class="portfolio-section section-divider cinematic-section" id="terminal">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-terminal.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-terminal.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay terminal-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <div class="section-kicker">
            <span class="section-kicker-dot"></span>
            <span>07 // WORKSPACE</span>
        </div>
        <h2 class="section-title">Developer Terminal</h2>
        <p class="section-subtitle">Interact with my live portfolio data through an in-browser UNIX terminal simulator.</p>

        <div class="terminal-window-editorial">
            <div class="terminal-header-strip">
                <div class="terminal-window-dots">
                    <span class="term-dot close"></span>
                    <span class="term-dot min"></span>
                    <span class="term-dot max"></span>
                </div>
                <div class="term-title-text">brijesh@programmer-brijesh:~</div>
                <div class="term-quick-actions-bar d-none d-sm-flex">
                    <button type="button" class="btn-term-quick" data-cmd="help">help</button>
                    <button type="button" class="btn-term-quick" data-cmd="skills">skills</button>
                    <button type="button" class="btn-term-quick" data-cmd="projects">projects</button>
                    <button type="button" class="btn-term-quick" data-cmd="clear">clear</button>
                </div>
            </div>

            <div class="terminal-body" tabindex="0" role="region" aria-label="Interactive Terminal Output">
                <div class="terminal-welcome">
                    <div>Brijesh Verma // PROGRAMMER BRIJESH (v2.5.0-editorial)</div>
                    <div>Type <strong class="text-white">help</strong> for a list of available portfolio commands.</div>
                </div>

                <div class="terminal-output-log" id="termOutputLog">
                    {{-- Dynamically populated entries --}}
                </div>

                <div class="terminal-input-row">
                    <span class="terminal-input-prompt">brijesh@portfolio:~$</span>
                    <input type="text" class="terminal-cli-input" id="termCliInput" autocomplete="off" spellcheck="false" placeholder="type a command (e.g. help, about, skills, projects)..." aria-label="Terminal Command Input">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     09. DIRECT CONTACT SECTION — EDITORIAL FINALE
     ========================================================================= --}}
<section class="contact-section-editorial cinematic-section" id="contact">
    <div class="cinematic-bg-container" aria-hidden="true">
        <picture>
            <source srcset="{{ asset('images/cinematic/bg-contact.webp') }}" type="image/webp">
            <img src="{{ asset('images/cinematic/bg-contact.webp') }}" class="cinematic-bg-img" alt="" loading="lazy" width="2560" height="1440">
        </picture>
        <div class="cinematic-gradient-overlay contact-gradient-overlay"></div>
    </div>
    <div class="container-editorial cinematic-content-layer">
        <div class="contact-editorial-panel">
            <div class="section-kicker justify-content-center">
                <span class="section-kicker-dot"></span>
                <span>08 // CONTACT &amp; COLLABORATION</span>
            </div>
            <h2 class="contact-headline-editorial">Let's Build Something Great Together</h2>
            <p class="contact-editorial-msg">
                Have an ambitious web engineering project, a high-impact technical opening, or want to discuss modern scalable architectures with Brijesh Verma? Send a message directly or connect via email.
            </p>
        </div>

        <!-- Contact Dual Grid: Direct Channels & Interactive Form (Balanced 2-Column Desktop Grid) -->
        <div class="contact-dual-grid">
            <!-- Left Column: Direct Channels & Professional Details -->
            <div class="contact-col-left d-flex flex-column">
                <div class="contact-info-card-editorial h-100 w-100 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="contact-info-title">Direct Communication</h3>
                        <p class="contact-info-desc">
                            Prefer direct channels? Reach out using the verified endpoints below or connect on professional networks.
                        </p>

                        <div class="contact-channels-list">
                            @if($profile->email)
                                <a href="mailto:{{ $profile->email }}" class="contact-channel-item">
                                    <span class="contact-channel-icon">
                                        <i class="bi bi-envelope-at-fill"></i>
                                    </span>
                                    <span class="contact-channel-meta">
                                        <span class="contact-channel-label">Official Email</span>
                                        <span class="contact-channel-val">{{ $profile->email }}</span>
                                    </span>
                                </a>
                            @endif

                            @if($profile->phone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $profile->phone) }}" class="contact-channel-item">
                                    <span class="contact-channel-icon">
                                        <i class="bi bi-telephone-fill"></i>
                                    </span>
                                    <span class="contact-channel-meta">
                                        <span class="contact-channel-label">Direct Phone</span>
                                        <span class="contact-channel-val">{{ $profile->phone }}</span>
                                    </span>
                                </a>
                            @endif

                            @if($profile->location)
                                <div class="contact-channel-item">
                                    <span class="contact-channel-icon">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </span>
                                    <span class="contact-channel-meta">
                                        <span class="contact-channel-label">Location</span>
                                        <span class="contact-channel-val">{{ $profile->location }}</span>
                                    </span>
                                </div>
                            @endif

                            @if($profile->availability_status)
                                <div class="contact-channel-item">
                                    <span class="contact-channel-icon" style="background-color: rgba(16, 185, 129, 0.15); color: #10b981;">
                                        <i class="bi bi-broadcast"></i>
                                    </span>
                                    <span class="contact-channel-meta">
                                        <span class="contact-channel-label">Current Status</span>
                                        <span class="contact-channel-val text-success">{{ $profile->availability_status }}</span>
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="contact-social-pills-row justify-content-start pt-3">
                        @if($profile->github_url)
                            <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer" class="editorial-social-btn">
                                <i class="bi bi-github"></i>
                                <span>GitHub</span>
                            </a>
                        @endif
                        @if($profile->linkedin_url)
                            <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="editorial-social-btn">
                                <i class="bi bi-linkedin"></i>
                                <span>LinkedIn</span>
                            </a>
                        @endif
                        @if($profile->instagram_url)
                            <a href="{{ $profile->instagram_url }}" target="_blank" rel="noopener noreferrer" class="editorial-social-btn">
                                <i class="bi bi-instagram"></i>
                                <span>Instagram</span>
                            </a>
                        @endif
                        @if($profile->youtube_url)
                            <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer" class="editorial-social-btn">
                                <i class="bi bi-youtube"></i>
                                <span>YouTube</span>
                            </a>
                        @endif
                        @if($profile->website_url)
                            <a href="{{ $profile->website_url }}" target="_blank" rel="noopener noreferrer" class="editorial-social-btn">
                                <i class="bi bi-globe"></i>
                                <span>Website</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Functional Message Submission Form -->
            <div class="contact-col-right">
                <div class="contact-form-card-editorial h-100 w-100">
                    <!-- Success Alert -->
                    @if(session('contact_success'))
                        <div class="editorial-alert-success" role="alert">
                            <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                            <div>
                                <strong>Message Sent!</strong> {{ session('contact_success') }}
                            </div>
                        </div>
                    @endif

                    <!-- General Failure Alert -->
                    @if(session('contact_error'))
                        <div class="editorial-alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                            <div>
                                <strong>Delivery Notice:</strong> {{ session('contact_error') }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" id="publicContactForm" novalidate>
                        @csrf

                        <!-- Anti-Spam Honeypot Field (Invisible to Real Users) -->
                        <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true">
                            <label for="_hp_website">Do not fill this field</label>
                            <input type="text" name="_hp_website" id="_hp_website" tabindex="-1" autocomplete="off" value="">
                        </div>

                        <div class="editorial-form-grid">
                            <!-- Name & Email Row -->
                            <div class="editorial-form-row-2">
                                <div class="editorial-form-group mb-0">
                                    <label for="contact_name" class="editorial-form-label">
                                        <span>Your Name <span class="req">*</span></span>
                                    </label>
                                    <input
                                        type="text"
                                        name="name"
                                        id="contact_name"
                                        value="{{ old('name') }}"
                                        required
                                        maxlength="100"
                                        placeholder="Jane Doe"
                                        autocomplete="name"
                                        class="form-control editorial-input @error('name') is-invalid @enderror"
                                        aria-required="true"
                                        @error('name') aria-invalid="true" aria-describedby="contact_name_error" @enderror
                                    >
                                    @error('name')
                                        <div class="editorial-invalid-feedback" id="contact_name_error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="editorial-form-group mb-0">
                                    <label for="contact_email" class="editorial-form-label">
                                        <span>Email Address <span class="req">*</span></span>
                                    </label>
                                    <input
                                        type="email"
                                        name="email"
                                        id="contact_email"
                                        value="{{ old('email') }}"
                                        required
                                        maxlength="255"
                                        placeholder="jane@mail.com"
                                        autocomplete="email"
                                        class="form-control editorial-input @error('email') is-invalid @enderror"
                                        aria-required="true"
                                        @error('email') aria-invalid="true" aria-describedby="contact_email_error" @enderror
                                    >
                                    @error('email')
                                        <div class="editorial-invalid-feedback" id="contact_email_error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Subject -->
                            <div class="editorial-form-group">
                                <label for="contact_subject" class="editorial-form-label">
                                    <span>Subject <span class="req">*</span></span>
                                </label>
                                <input
                                    type="text"
                                    name="subject"
                                    id="contact_subject"
                                    value="{{ old('subject') }}"
                                    required
                                    maxlength="200"
                                    placeholder="Project Inquiry / Engineering Role"
                                    autocomplete="off"
                                    class="form-control editorial-input @error('subject') is-invalid @enderror"
                                    aria-required="true"
                                    @error('subject') aria-invalid="true" aria-describedby="contact_subject_error" @enderror
                                >
                                @error('subject')
                                    <div class="editorial-invalid-feedback" id="contact_subject_error">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Message -->
                            <div class="editorial-form-group">
                                <label for="contact_message" class="editorial-form-label">
                                    <span>Your Message <span class="req">*</span></span>
                                </label>
                                <textarea
                                    name="message"
                                    id="contact_message"
                                    rows="3"
                                    required
                                    maxlength="5000"
                                    placeholder="Tell me about your project, timeline, or engineering opportunity..."
                                    class="form-control editorial-input @error('message') is-invalid @enderror"
                                    aria-required="true"
                                    @error('message') aria-invalid="true" aria-describedby="contact_message_error" @enderror
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="editorial-invalid-feedback" id="contact_message_error">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Cloudflare Turnstile CAPTCHA Widget -->
                            @if(config('services.turnstile.site_key'))
                                <div class="editorial-form-group my-2">
                                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
                                    @error('cf-turnstile-response')
                                        <div class="editorial-invalid-feedback" role="alert">
                                            <i class="bi bi-shield-x me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endif

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button type="submit" id="contactSubmitBtn" class="btn btn-submit-contact w-100">
                                    <span id="contactSubmitText">Send Message</span>
                                    <i class="bi bi-send-fill" id="contactSubmitIcon"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

{{-- =========================================================================
     10. FOOTER — 3-COLUMN COMPACT CINEMATIC LAYOUT
     ========================================================================= --}}
<footer class="portfolio-footer portfolio-footer-editorial">
    <div class="container-editorial">
        <div class="footer-grid-3col">
            <!-- Column 1 — Brand & Copyright -->
            <div class="footer-col-brand">
                <div>
                    <div class="footer-brand-title d-flex align-items-center gap-2 mb-2">
                        @if($websiteSetting->footer_logo_url)
                            <img src="{{ $websiteSetting->footer_logo_url }}" alt="{{ $websiteSetting->footer_brand_text ?: $brandName }} Logo" class="brand-logo-img" style="width:24px;height:24px;object-fit:contain;">
                        @else
                            <span class="brand-monogram" style="width:24px;height:24px;font-size:0.75rem;">PB</span>
                        @endif
                        <span class="footer-brand-name">{{ strtoupper($profile->full_name ?: 'BRIJESH VERMA') }} @if($websiteSetting->footer_brand_text)<span class="text-muted fw-normal" style="font-size: 0.85em;">({{ '@' . strtoupper($websiteSetting->footer_brand_text) }})</span>@endif</span>
                    </div>
                    <p class="footer-bio-blurb mb-0">
                        {{ $profile->about_description ?: ($profile->full_name . ' (' . $brandName . ') is a Full Stack Developer dedicated to building high-performance, maintainable web systems.') }}
                    </p>
                </div>
                <div class="footer-copyright-text">
                    &copy; {{ date('Y') }} <strong>{{ $profile->full_name ?: 'Brijesh Verma' }}</strong>. All rights reserved.
                </div>
            </div>

            <!-- Column 2 — Navigation (Explore & More) -->
            <div class="footer-col-nav">
                <div class="footer-nav-group">
                    <span class="footer-nav-title">Explore</span>
                    <ul class="footer-nav-links">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#skills">Skills</a></li>
                        <li><a href="#projects">Projects</a></li>
                    </ul>
                </div>
                <div class="footer-nav-group">
                    <span class="footer-nav-title">More</span>
                    <ul class="footer-nav-links">
                        <li><a href="#experience">Experience</a></li>
                        <li><a href="#education">Education</a></li>
                        <li><a href="#terminal">Terminal</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
            </div>

            <!-- Column 3 — Social & Actions -->
            <div class="footer-col-actions">
                <div class="footer-social-links">
                    @if($profile->github_url)
                        <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer" title="GitHub Profile" aria-label="GitHub">
                            <i class="bi bi-github"></i>
                        </a>
                    @endif
                    @if($profile->linkedin_url)
                        <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" title="LinkedIn Profile" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif
                    @if($profile->website_url)
                        <a href="{{ $profile->website_url }}" target="_blank" rel="noopener noreferrer" title="Personal Website" aria-label="Website">
                            <i class="bi bi-globe"></i>
                        </a>
                    @endif
                    @if($profile->email)
                        <a href="mailto:{{ $profile->email }}" title="Direct Email" aria-label="Email">
                            <i class="bi bi-envelope-fill"></i>
                        </a>
                    @endif
                    @if($profile->instagram_url)
                        <a href="{{ $profile->instagram_url }}" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if($profile->youtube_url)
                        <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif
                </div>

                <div class="footer-actions-bottom">
                    <a href="#hero" class="btn-top-editorial" id="backToTopBtn" aria-label="Back to Top">
                        <span>Back to Top</span>
                        <i class="bi bi-arrow-up"></i>
                    </a>
                    <a href="{{ route('admin.login') }}" class="footer-admin-subtle-link" title="Admin Portal">
                        <i class="bi bi-shield-lock"></i> Admin Portal
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- Embedded Sanitized Terminal Data --}}
<script type="application/json" id="portfolio-terminal-data">
{!! json_encode($terminalData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}
</script>

@endsection
