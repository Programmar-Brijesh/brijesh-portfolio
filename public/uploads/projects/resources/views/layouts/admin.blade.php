<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <title>@yield('title', 'Admin Dashboard') - PROGRAMMER BRIJESH</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Admin Dark Plain CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Mobile Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <!-- Sidebar Navigation Drawer -->
        <aside class="admin-sidebar" id="adminSidebar" role="navigation" aria-label="Admin Navigation">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    <div class="brand-icon">
                        <i class="bi bi-terminal-fill"></i>
                    </div>
                    <div>
                        <div style="line-height: 1.15; font-size: 0.95rem;">PROGRAMMER</div>
                        <div style="font-size: 0.8rem; color: #818cf8; font-weight: 800; letter-spacing: 0.05em;">BRIJESH</div>
                    </div>
                </a>

                <!-- Mobile Close Button -->
                <button type="button" class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn" aria-label="Close navigation drawer">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="sidebar-nav">
                <div class="nav-section-title">Core Management</div>
                
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.profile.edit') }}" class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Profile Settings</span>
                </a>

                <a href="{{ route('admin.seo.edit') }}" class="sidebar-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">
                    <i class="bi bi-search-heart"></i>
                    <span>SEO Management</span>
                </a>

                <a href="{{ route('admin.website-settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.website-settings.*') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i>
                    <span>Website Configuration</span>
                </a>

                <a href="{{ route('admin.mail-settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.mail-settings.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-gear"></i>
                    <span>Mail Settings</span>
                </a>

                <a href="{{ route('admin.password.change') }}" class="sidebar-link {{ request()->routeIs('admin.password.change*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                    <span>Change Password</span>
                </a>

                <div class="nav-section-title">Portfolio Modules</div>

                <a href="{{ route('admin.projects.index') }}" class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <i class="bi bi-folder-fill"></i>
                    <span>Projects</span>
                </a>

                <a href="{{ route('admin.skills.index') }}" class="sidebar-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                    <i class="bi bi-stars"></i>
                    <span>Skills & Tech</span>
                </a>

                <a href="{{ route('admin.experiences.index') }}" class="sidebar-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase-fill"></i>
                    <span>Experience</span>
                </a>

                <a href="{{ route('admin.educations.index') }}" class="sidebar-link {{ request()->routeIs('admin.educations.*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Education</span>
                </a>

                <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-fill"></i>
                    <span>Contact Inbox</span>
                </a>

                <div class="nav-section-title">External</div>

                <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Public Website</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
                        <div class="user-role">
                            <span class="role-dot"></span>
                            <span>Super Admin</span>
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-admin-outline px-2 py-1" title="Log Out" aria-label="Sign Out">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Top Navigation Bar -->
            <header class="admin-navbar">
                <div class="navbar-left">
                    <button type="button" class="sidebar-toggle-btn d-lg-none" id="sidebarToggleBtn" aria-label="Toggle Navigation" aria-expanded="false">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <nav aria-label="breadcrumb" class="navbar-breadcrumb d-none d-sm-block">
                        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary"><i class="bi bi-house-door"></i> Admin</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                    <span class="d-sm-none text-white fw-bold small">Admin Panel</span>
                </div>

                <div class="navbar-right">
                    <div class="d-none d-md-flex align-items-center me-2">
                        <span class="badge-admin badge-admin-info">
                            <i class="bi bi-cpu"></i> Laravel {{ app()->version() }}
                        </span>
                    </div>

                    <!-- User Actions Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-admin-outline dropdown-toggle d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <span class="d-none d-sm-inline" style="font-size: 0.85rem; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Auth::user()->name }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="background-color: var(--bg-surface); border: 1px solid var(--border-color); min-width: 220px; max-width: calc(100vw - 32px);">
                            <li>
                                <div class="px-3 py-2">
                                    <div class="text-muted small">Signed in as</div>
                                    <div class="text-white small fw-bold text-truncate">{{ Auth::user()->email }}</div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color: var(--border-color);"></li>
                            <li>
                                <a class="dropdown-item text-secondary py-2" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-secondary py-2" href="{{ route('admin.profile.edit') }}">
                                    <i class="bi bi-person-gear me-2"></i> Profile Settings
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-secondary py-2" href="{{ route('admin.password.change') }}">
                                    <i class="bi bi-shield-lock me-2"></i> Change Password
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-secondary py-2" href="{{ route('home') }}" target="_blank">
                                    <i class="bi bi-globe me-2"></i> View Live Site
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color: var(--border-color);"></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Body Slot -->
            <main class="admin-content">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss mb-3" role="alert" style="background-color: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3); color: #34d399; font-size: 0.85rem;">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show alert-auto-dismiss mb-3" role="alert" style="background-color: rgba(244, 63, 94, 0.15); border-color: rgba(244, 63, 94, 0.3); color: #fb7185; font-size: 0.85rem;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="admin-footer">
                <div>
                    &copy; {{ date('Y') }} <strong>PROGRAMMER BRIJESH</strong>. All rights reserved.
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-admin badge-admin-success">
                        <span class="role-dot"></span> InfinityFree Ready
                    </span>
                    <span>Admin Security v1.0</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Admin Floating Toast Notification Container -->
    <div id="adminToastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1099;"></div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Custom Admin Vanilla JS -->
    <script src="{{ asset('js/admin.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
