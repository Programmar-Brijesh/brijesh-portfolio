<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <title>Set New Password - Admin Portal</title>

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
                        <i class="bi bi-key-fill"></i>
                    </div>
                    <div class="brand-text-wrapper">
                        <span class="brand-text-name">PROGRAMMER BRIJESH</span>
                        <span class="brand-text-tag">Password Reset</span>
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
                        <span class="console-title"><i class="bi bi-lock me-1"></i> reset-token &mdash; verified</span>
                        <span class="badge-admin badge-admin-success" style="font-size: 0.65rem; padding: 0.15rem 0.5rem;">
                            Token Valid
                        </span>
                    </div>
                    <div class="console-body">
                        <div class="code-line">
                            <span class="line-num">1</span>
                            <span><span class="token-comment">// Single-Use Password Reset Lifecycle</span></span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">2</span>
                            <span><span class="token-keyword">admin.account</span> = <span class="token-string">'{{ $email }}'</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">3</span>
                            <span><span class="token-keyword">token.status</span> = <span class="token-terminal">'VERIFIED_WITHIN_5MIN'</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">4</span>
                            <span><span class="token-keyword">onSuccess</span> = <span class="token-func">invalidateTokenImmediately()</span>;</span>
                        </div>
                    </div>
                </div>

                <div class="tech-pills-row" aria-hidden="true">
                    <span class="tech-pill pill-laravel">
                        <i class="bi bi-shield-check"></i> Single-Use
                    </span>
                    <span class="tech-pill pill-mysql">
                        <i class="bi bi-check2-circle"></i> Instant Invalidation
                    </span>
                </div>
            </div>

            <footer class="visual-footer">
                <span class="engine-spec">Core Engine // v2.5.0-editorial</span>
                <span class="engine-hash">SYS-ID #00-BJV</span>
            </footer>
        </section>

        <!-- RIGHT SECTION: Reset Password Form -->
        <main class="login-form-panel">
            <div class="form-panel-inner">
                <div class="form-header-area">
                    <div class="portal-badge mb-2">
                        <span class="status-pulse-dot"></span>
                        <span>SET NEW PASSWORD</span>
                    </div>
                    <h1 class="portal-heading">Create New Password</h1>
                    <p class="portal-subheading">
                        Create a strong, unique password for administrator account <strong>{{ $email }}</strong>.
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

                <!-- Reset Password Form -->
                <form method="POST" action="{{ route('admin.password.update') }}" id="resetPasswordForm" class="ajax-form" novalidate>
                    @csrf

                    <!-- Hidden Token & Email -->
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">

                    <!-- New Password Field -->
                    <div class="form-group-custom mb-3">
                        <label for="password" class="form-label-custom">
                            <i class="bi bi-key text-primary me-1"></i> New Master Password
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control-custom has-right-btn @error('password') is-invalid @enderror"
                                placeholder="Enter at least 8 characters"
                                required
                                autofocus
                                autocomplete="new-password"
                            >
                            <i class="bi bi-lock input-icon-left" aria-hidden="true"></i>
                            <button
                                type="button"
                                class="input-btn-right toggle-password-visibility"
                                data-target="password"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-error-feedback d-none" id="password_error">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="error-text"></span>
                        </div>
                        @error('password')
                            <div class="form-error-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group-custom mb-4">
                        <label for="password_confirmation" class="form-label-custom">
                            <i class="bi bi-shield-check text-primary me-1"></i> Confirm New Password
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control-custom has-right-btn @error('password_confirmation') is-invalid @enderror"
                                placeholder="Repeat your new password"
                                required
                                autocomplete="new-password"
                            >
                            <i class="bi bi-lock-fill input-icon-left" aria-hidden="true"></i>
                            <button
                                type="button"
                                class="input-btn-right toggle-password-visibility"
                                data-target="password_confirmation"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-error-feedback d-none" id="password_confirmation_error">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="error-text"></span>
                        </div>
                        @error('password_confirmation')
                            <div class="form-error-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="form-actions-area">
                        <button type="submit" class="btn-submit-login" id="saveNewPasswordBtn">
                            <span class="btn-text">
                                <i class="bi bi-check2-circle me-1"></i> Save New Password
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

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-password-visibility').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const targetInput = document.getElementById(targetId);
                if (!targetInput) return;

                const icon = this.querySelector('i');
                if (targetInput.type === 'password') {
                    targetInput.type = 'text';
                    if (icon) {
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    }
                } else {
                    targetInput.type = 'password';
                    if (icon) {
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            });
        });
    });
    </script>
</body>
</html>

