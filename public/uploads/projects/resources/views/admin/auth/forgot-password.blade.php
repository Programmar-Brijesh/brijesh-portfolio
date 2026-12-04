<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <title>Forgot Password - Admin Portal</title>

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
</head>
<body>
    <div class="login-page-wrapper">
        <!-- LEFT SECTION: Visual Artwork & Branding -->
        <section class="login-visual-panel" aria-label="Visual Workspace Showcase">
            <div class="visual-grid-overlay" aria-hidden="true"></div>
            <div class="visual-glow-orb glow-orb-1" aria-hidden="true"></div>
            <div class="visual-glow-orb glow-orb-2" aria-hidden="true"></div>

            <header class="visual-header">
                <a href="{{ route('home') }}" class="visual-brand" title="Return to Public Portfolio">
                    <div class="brand-glyph">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div class="brand-text-wrapper">
                        <span class="brand-text-name">PROGRAMMER BRIJESH</span>
                        <span class="brand-text-tag">Security &amp; Recovery</span>
                    </div>
                </a>
            </header>

            <div class="visual-artwork">
                <div class="dev-console-window" aria-hidden="true">
                    <div class="console-titlebar">
                        <div class="window-dots">
                            <span class="dot dot-red"></span>
                            <span class="dot dot-yellow"></span>
                            <span class="dot dot-green"></span>
                        </div>
                        <span class="console-title"><i class="bi bi-shield-shaded me-1"></i> recovery-service &mdash; auth</span>
                        <span class="badge-admin badge-admin-info" style="font-size: 0.65rem; padding: 0.15rem 0.5rem;">
                            5-Min TTL
                        </span>
                    </div>
                    <div class="console-body">
                        <div class="code-line">
                            <span class="line-num">1</span>
                            <span><span class="token-comment">// Cryptographic Admin Password Recovery</span></span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">2</span>
                            <span><span class="token-keyword">const</span> <span class="token-func">TOKEN_HASH_ALGO</span> = <span class="token-string">'SHA-256'</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">3</span>
                            <span><span class="token-keyword">const</span> <span class="token-terminal">TOKEN_EXPIRY</span> = <span class="token-string">'300_SECONDS'</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">4</span>
                            <span><span class="token-keyword">const</span> <span class="token-terminal">ENUMERATION_GUARD</span> = <span class="token-string">'ACTIVE'</span>;</span>
                        </div>
                        <div class="code-line mt-2 pt-2 border-top" style="border-color: rgba(255, 255, 255, 0.06) !important;">
                            <span class="line-num">$</span>
                            <span class="token-terminal">php artisan admin:verify-identity</span>
                        </div>
                    </div>
                </div>

                <div class="tech-pills-row" aria-hidden="true">
                    <span class="tech-pill pill-laravel">
                        <i class="bi bi-shield-check"></i> Hashed Tokens
                    </span>
                    <span class="tech-pill pill-mysql">
                        <i class="bi bi-clock-history"></i> 5-Min Expiry
                    </span>
                    <span class="tech-pill pill-bootstrap">
                        <i class="bi bi-envelope-check"></i> SMTP Delivery
                    </span>
                </div>
            </div>

            <footer class="visual-footer">
                <span class="engine-spec">Core Engine // v2.5.0-editorial</span>
                <span class="engine-hash">SYS-ID #00-BJV</span>
            </footer>
        </section>

        <!-- RIGHT SECTION: Forgot Password Form -->
        <main class="login-form-panel">
            <div class="form-panel-inner">
                <div class="form-header-area">
                    <div class="portal-badge mb-2">
                        <span class="status-pulse-dot"></span>
                        <span>ACCOUNT RECOVERY</span>
                    </div>
                    <h1 class="portal-heading">Reset Password</h1>
                    <p class="portal-subheading">
                        Enter your registered administrator email address. We will send a secure password reset link that expires in exactly 5 minutes.
                    </p>
                </div>

                <!-- Session Flash Messages -->
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss mb-3" role="alert" style="background-color: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3); color: #34d399; font-size: 0.85rem;">
                        <i class="bi bi-info-circle-fill me-2"></i> {{ session('status') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show alert-auto-dismiss mb-3" role="alert" style="background-color: rgba(244, 63, 94, 0.15); border-color: rgba(244, 63, 94, 0.3); color: #fb7185; font-size: 0.85rem;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Forgot Password Form -->
                <form method="POST" action="{{ route('admin.password.email') }}" id="forgotPasswordForm" class="ajax-form" novalidate>
                    @csrf

                    <!-- Administrator Email Field -->
                    <div class="form-group-custom">
                        <label for="email" class="form-label-custom">
                            <i class="bi bi-envelope text-primary me-1"></i> Administrator Email Address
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
                                autocomplete="email"
                            >
                            <i class="bi bi-at input-icon-left" aria-hidden="true"></i>
                        </div>
                        <div class="form-error-feedback d-none" id="email_error">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="error-text"></span>
                        </div>
                        @error('email')
                            <div class="form-error-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Security Notice -->
                    <div class="p-3 mb-4 rounded-3" style="background-color: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08);">
                        <div class="d-flex align-items-center gap-2 mb-1 text-info small fw-bold">
                            <i class="bi bi-shield-check"></i> Security Policy:
                        </div>
                        <p class="mb-0 text-secondary" style="font-size: 0.78rem; line-height: 1.6;">
                            Reset links are cryptographically hashed, single-use, and valid for <strong>5 minutes</strong>. To prevent email enumeration, identical confirmation responses are returned for all submissions.
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-actions-area">
                        <button type="submit" class="btn-submit-login" id="sendResetLinkBtn">
                            <span class="btn-text">
                                <i class="bi bi-send-fill me-1"></i> Send Reset Link
                            </span>
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('admin.login') }}" class="text-secondary small text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i> Return to Admin Login
                        </a>
                    </div>
                </form>

                <footer class="form-panel-footer">
                    <p class="footer-copyright">&copy; {{ date('Y') }} Programmer Brijesh. Restricted Area.</p>
                </footer>
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Admin Portal Core JS -->
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>

