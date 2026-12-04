<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <title>Admin Portal - PROGRAMMER BRIJESH</title>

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

    @if(config('services.turnstile.site_key'))
        <!-- Cloudflare Turnstile API -->
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body>
    <div class="login-page-wrapper">
        <!-- =========================================================
             LEFT SECTION: Visual Artwork & Branding (~55% on desktop)
             ========================================================= -->
        <section class="login-visual-panel" aria-label="Visual Workspace Showcase">
            <!-- Decorative Background Overlays -->
            <div class="visual-grid-overlay" aria-hidden="true"></div>
            <div class="visual-glow-orb glow-orb-1" aria-hidden="true"></div>
            <div class="visual-glow-orb glow-orb-2" aria-hidden="true"></div>

            <!-- Top Branding -->
            <header class="visual-header">
                <a href="{{ route('home') }}" class="visual-brand" title="Return to Public Portfolio">
                    <div class="brand-glyph">
                        <i class="bi bi-terminal-fill"></i>
                    </div>
                    <div class="brand-text-wrapper">
                        <span class="brand-text-name">PROGRAMMER BRIJESH</span>
                        <span class="brand-text-tag">Core Developer Console</span>
                    </div>
                </a>
            </header>

            <!-- Abstract 3D-Inspired Technology Artwork / Developer Console -->
            <div class="visual-artwork">
                <!-- Developer Console Window Mockup -->
                <div class="dev-console-window" aria-hidden="true">
                    <div class="console-titlebar">
                        <div class="window-dots">
                            <span class="dot dot-red"></span>
                            <span class="dot dot-yellow"></span>
                            <span class="dot dot-green"></span>
                        </div>
                        <span class="console-title"><i class="bi bi-code-slash me-1"></i> brijesh-portfolio &mdash; zsh</span>
                        <span class="badge-admin badge-admin-success" style="font-size: 0.65rem; padding: 0.15rem 0.5rem;">
                            <span class="role-dot"></span> Live
                        </span>
                    </div>
                    <div class="console-body">
                        <div class="code-line">
                            <span class="line-num">1</span>
                            <span><span class="token-comment">// Portfolio Architecture & Deployment</span></span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">2</span>
                            <span><span class="token-keyword">namespace</span> <span class="token-func">App\CMS</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">3</span>
                            <span><span class="token-keyword">class</span> <span class="token-func">PortfolioEngine</span> <span class="token-keyword">implements</span> <span class="token-string">ProductionReady</span> {</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">4</span>
                            <span>&nbsp;&nbsp;<span class="token-keyword">public const</span> <span class="token-terminal">SECURITY_LEVEL</span> = <span class="token-string">'STRICT_SINGLE_ADMIN'</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">5</span>
                            <span>}</span>
                        </div>
                        <div class="code-line mt-2 pt-2 border-top" style="border-color: rgba(255, 255, 255, 0.06) !important;">
                            <button type="button" class="line-num console-prompt-btn" id="forgotPasswordTrigger" aria-label="Forgot Password">$</button>
                            <span class="token-terminal">php artisan portfolio:status --verified</span>
                        </div>
                    </div>
                </div>

                <!-- Abstract Tech Pills Row -->
                <div class="tech-pills-row" aria-hidden="true">
                    <span class="tech-pill pill-laravel">
                        <i class="bi bi-layers-fill"></i> Laravel 13
                    </span>
                    <span class="tech-pill pill-php">
                        <i class="bi bi-cpu-fill"></i> PHP 8.3
                    </span>
                    <span class="tech-pill pill-mysql">
                        <i class="bi bi-database-fill"></i> MySQL
                    </span>
                    <span class="tech-pill pill-bootstrap">
                        <i class="bi bi-bootstrap-fill"></i> Bootstrap 5
                    </span>
                    <span class="tech-pill pill-security">
                        <i class="bi bi-shield-lock-fill"></i> Single Admin
                    </span>
                </div>

                <!-- Headline & Value Proposition -->
                <div class="visual-caption">
                    <h1 class="visual-heading">Building Digital Experiences.</h1>
                    <p class="visual-description">
                        Secure workspace for managing my digital presence, projects and professional journey.
                    </p>
                </div>
            </div>

            <!-- Left Footer / Desktop Copyright -->
            <footer class="visual-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <span>&copy; {{ date('Y') }} <strong>PROGRAMMER BRIJESH</strong></span>
                    <span class="badge-admin badge-admin-info" style="font-size: 0.7rem;">
                        <i class="bi bi-hdd-network"></i> InfinityFree Ready
                    </span>
                </div>
            </footer>
        </section>

        <!-- =========================================================
             RIGHT SECTION: Authentication Form (~45% on desktop)
             ========================================================= -->
        <main class="login-form-panel">
            <div class="login-form-card">
                <!-- Portal Badge & Headings -->
                <div class="auth-card-header">
                    <span class="brand-badge">
                        <i class="bi bi-shield-lock-fill"></i> Admin Portal
                    </span>
                    <h2 class="auth-heading">Welcome Back</h2>
                    <p class="auth-subheading">
                        Authenticate with your master credentials to access the portfolio administration dashboard.
                    </p>
                </div>

                <!-- Session Flash Messages -->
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

                <!-- Login Form -->
                <form method="POST" action="{{ route('admin.login.store') }}" id="loginForm" novalidate>
                    @csrf

                    <!-- Administrator Email Field -->
                    <div class="form-group-custom">
                        <label for="email" class="form-label-custom">
                            <i class="bi bi-envelope text-primary me-1"></i> Administrator Email
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control-custom @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="admin@programmerbrijesh.com"
                                required
                                autofocus
                                autocomplete="username"
                                aria-describedby="emailFeedback"
                            >
                            <i class="bi bi-at input-icon-left" aria-hidden="true"></i>
                        </div>
                        @error('email')
                            <div class="form-error-feedback" id="emailFeedback" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Master Password Field -->
                    <div class="form-group-custom">
                        <label for="password" class="form-label-custom">
                            <i class="bi bi-key text-primary me-1"></i> Master Password
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control-custom has-right-btn @error('password') is-invalid @enderror"
                                placeholder="Enter your secret key"
                                required
                                autocomplete="current-password"
                                aria-describedby="passwordFeedback"
                            >
                            <i class="bi bi-lock input-icon-left" aria-hidden="true"></i>
                            <button
                                type="button"
                                class="input-btn-right"
                                id="togglePasswordBtn"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="form-error-feedback" id="passwordFeedback" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Options: Remember Me & Forgot Password -->
                    <div class="form-options-row">
                        <label class="custom-checkbox-label" for="remember">
                            <input
                                class="custom-checkbox-input"
                                type="checkbox"
                                name="remember"
                                id="remember"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <span>Keep session active</span>
                        </label>
                    </div>

                    <!-- Cloudflare Turnstile CAPTCHA Widget -->
                    @if(config('services.turnstile.site_key'))
                        <div class="form-group-custom my-3 text-center">
                            <div class="cf-turnstile d-inline-block" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="dark"></div>
                            @error('cf-turnstile-response')
                                <div class="form-error-feedback text-start mt-2" role="alert">
                                    <i class="bi bi-shield-x"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    @endif

                    <!-- Sign In Submit Action Button -->
                    <button type="submit" class="btn-submit-login" id="loginSubmitBtn">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Sign In to Admin Portal</span>
                    </button>

                    <!-- Security Notice & Public Registration Status -->
                    <div class="auth-security-notice">
                        <div>
                            <i class="bi bi-shield-lock text-primary me-1"></i>
                            <strong>Single Administrator Security Profile</strong>
                        </div>
                        <div class="mt-1">
                            Public registration is permanently disabled. Unauthorized login attempts are automatically logged and rate limited.
                        </div>
                    </div>

                    <div class="auth-mobile-footer d-lg-none">
                        &copy; {{ date('Y') }} PROGRAMMER BRIJESH &bull; All rights reserved.
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Custom Admin Vanilla JS -->
    <script src="{{ asset('js/admin.js') }}"></script>

    <!-- Forgot Password Terminal Prompt Navigation ($) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var forgotBtn = document.getElementById('forgotPasswordTrigger');
            if (forgotBtn) {
                var existingForgotPasswordUrl = @json(route('admin.password.request'));
                forgotBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    window.location.assign(existingForgotPasswordUrl);
                });
                forgotBtn.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        window.location.assign(existingForgotPasswordUrl);
                    }
                });
            }
        });
    </script>
</body>
</html>
