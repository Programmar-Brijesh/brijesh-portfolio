<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="noindex, nofollow, noarchive">

    <title>Link Expired - Admin Portal</title>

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
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="brand-text-wrapper">
                        <span class="brand-text-name">PROGRAMMER BRIJESH</span>
                        <span class="brand-text-tag">Token Lifecycle</span>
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
                        <span class="console-title"><i class="bi bi-exclamation-octagon me-1"></i> token-guard &mdash; status</span>
                        <span class="badge-admin badge-admin-danger" style="font-size: 0.65rem; padding: 0.15rem 0.5rem;">
                            Expired / Invalid
                        </span>
                    </div>
                    <div class="console-body">
                        <div class="code-line">
                            <span class="line-num">1</span>
                            <span><span class="token-comment">// Security Enforcement: Strict 5-Minute Window</span></span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">2</span>
                            <span><span class="token-keyword">token.ttl</span> = <span class="token-string">'300_SECONDS'</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">3</span>
                            <span><span class="token-keyword">token.valid</span> = <span class="token-terminal">false</span>;</span>
                        </div>
                        <div class="code-line">
                            <span class="line-num">4</span>
                            <span><span class="token-func">purgeExpiredTokens()</span>;</span>
                        </div>
                    </div>
                </div>

                <div class="tech-pills-row" aria-hidden="true">
                    <span class="tech-pill pill-laravel">
                        <i class="bi bi-shield-x"></i> Invalidated
                    </span>
                    <span class="tech-pill pill-mysql">
                        <i class="bi bi-arrow-repeat"></i> Re-requestable
                    </span>
                </div>
            </div>

            <footer class="visual-footer">
                <span class="engine-spec">Core Engine // v2.5.0-editorial</span>
                <span class="engine-hash">SYS-ID #00-BJV</span>
            </footer>
        </section>

        <!-- RIGHT SECTION: Expired Notice -->
        <main class="login-form-panel">
            <div class="form-panel-inner">
                <div class="form-header-area text-center">
                    <div class="mb-3 d-inline-flex p-3 rounded-circle" style="background-color: rgba(244, 63, 94, 0.15); border: 1px solid rgba(244, 63, 94, 0.3);">
                        <i class="bi bi-clock-history fs-1 text-danger"></i>
                    </div>
                    <div class="portal-badge mb-2 mx-auto">
                        <span class="status-pulse-dot" style="background-color: #f43f5e;"></span>
                        <span>LINK EXPIRED</span>
                    </div>
                    <h1 class="portal-heading">Link Expired</h1>
                    <p class="portal-subheading text-secondary mt-2 mb-4">
                        {{ $message ?? 'This password reset link has expired. Please request a new password reset link.' }}
                    </p>
                </div>

                <div class="p-3 mb-4 rounded-3 text-start" style="background-color: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08);">
                    <div class="d-flex align-items-center gap-2 mb-1 text-warning small fw-bold">
                        <i class="bi bi-shield-lock-fill"></i> Why did this happen?
                    </div>
                    <p class="mb-0 text-secondary" style="font-size: 0.78rem; line-height: 1.6;">
                        For your security, administrator password reset links expire in exactly <strong>5 minutes</strong> and can only be used once. If you request a new link, any previous link is automatically invalidated.
                    </p>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.password.request') }}" class="btn btn-admin-primary py-2 text-center text-decoration-none">
                        <i class="bi bi-arrow-repeat me-1"></i> Request New Reset Link
                    </a>
                    <a href="{{ route('admin.login') }}" class="btn btn-admin-outline py-2 text-center text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i> Return to Admin Login
                    </a>
                </div>

                <footer class="form-panel-footer">
                    <p class="footer-copyright">&copy; {{ date('Y') }} Programmer Brijesh. Restricted Area.</p>
                </footer>
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

