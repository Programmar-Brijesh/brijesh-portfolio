@extends('layouts.admin')

@section('title', 'Mail & SMTP Configuration')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Mail Settings</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Header Banner -->
    <div class="welcome-banner mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge-admin badge-admin-info">
                        <i class="bi bi-envelope-gear"></i> Database-Driven Mail
                    </span>
                    <span class="badge-admin badge-admin-success">
                        <i class="bi bi-shield-lock"></i> Encrypted Credentials
                    </span>
                    @if($mailSetting->last_test_status === 'success')
                        <span class="badge-admin badge-admin-success">
                            <i class="bi bi-check-circle-fill"></i> Last Test Passed ({{ $mailSetting->last_tested_at?->diffForHumans() }})
                        </span>
                    @elseif($mailSetting->last_test_status === 'failed')
                        <span class="badge-admin badge-admin-danger" title="{{ $mailSetting->last_test_error }}">
                            <i class="bi bi-x-circle-fill"></i> Last Test Failed ({{ $mailSetting->last_tested_at?->diffForHumans() }})
                        </span>
                    @else
                        <span class="badge-admin badge-admin-warning">
                            <i class="bi bi-question-circle"></i> Not Tested Yet
                        </span>
                    @endif
                </div>
                <h1 class="welcome-title mb-1">Mail &amp; SMTP Configuration</h1>
                <p class="text-secondary mb-0 small" style="max-width: 720px;">
                    Manage database-driven SMTP transport parameters, sender branding, and automated contact notifications. Passwords are encrypted at rest using Laravel AES-256 and never exposed in browser markup.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" form="mailSettingsForm" class="btn btn-admin-primary btn-sm d-inline-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-save"></i> Save Mail Settings
                </button>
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4 d-flex align-items-center justify-content-between" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
                <span>{{ session('error') }}</span>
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
    <form method="POST" action="{{ route('admin.mail-settings.update') }}" id="mailSettingsForm" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: SMTP Server & Authentication -->
            <div class="col-12 col-lg-7">
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-hdd-network text-primary"></i> SMTP Server &amp; Credentials
                        </h2>
                        <span class="badge-admin badge-admin-info">Transport Layer</span>
                    </div>
                    <div class="content-card-body">
                        <!-- Mail Driver / Mailer -->
                        <div class="mb-3">
                            <label for="mail_mailer" class="form-label text-secondary small fw-bold">
                                Mail Driver / Transport <span class="text-danger">*</span>
                            </label>
                            <select
                                class="form-select form-control-dark @error('mail_mailer') is-invalid @enderror"
                                id="mail_mailer"
                                name="mail_mailer"
                                required
                            >
                                <option value="smtp" {{ old('mail_mailer', $mailSetting->mail_mailer) === 'smtp' ? 'selected' : '' }}>SMTP (Default &amp; Recommended)</option>
                                <option value="sendmail" {{ old('mail_mailer', $mailSetting->mail_mailer) === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="log" {{ old('mail_mailer', $mailSetting->mail_mailer) === 'log' ? 'selected' : '' }}>Log (Testing / Local dev)</option>
                                <option value="array" {{ old('mail_mailer', $mailSetting->mail_mailer) === 'array' ? 'selected' : '' }}>Array (Silent in-memory)</option>
                            </select>
                            <div class="input-hint">
                                Use <code>smtp</code> for Gmail, Mailgun, Amazon SES, Postmark, Brevo, or custom SMTP servers.
                            </div>
                            @error('mail_mailer')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- SMTP Host -->
                            <div class="col-12 col-md-8">
                                <label for="mail_host" class="form-label text-secondary small fw-bold">
                                    SMTP Host
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-dark @error('mail_host') is-invalid @enderror"
                                    id="mail_host"
                                    name="mail_host"
                                    value="{{ old('mail_host', $mailSetting->mail_host) }}"
                                    placeholder="smtp.gmail.com"
                                >
                                <div class="input-hint">Hostname or IP address of your mail provider.</div>
                                @error('mail_host')
                                    <div class="text-danger small mt-1">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- SMTP Port -->
                            <div class="col-12 col-md-4">
                                <label for="mail_port" class="form-label text-secondary small fw-bold">
                                    Port
                                </label>
                                <input
                                    type="number"
                                    class="form-control form-control-dark @error('mail_port') is-invalid @enderror"
                                    id="mail_port"
                                    name="mail_port"
                                    value="{{ old('mail_port', $mailSetting->mail_port) }}"
                                    placeholder="587"
                                    min="1"
                                    max="65535"
                                >
                                <div class="input-hint">Common: 587 (TLS), 465 (SSL).</div>
                                @error('mail_port')
                                    <div class="text-danger small mt-1">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- Encryption -->
                            <div class="col-12 col-md-4">
                                <label for="mail_encryption" class="form-label text-secondary small fw-bold">
                                    Encryption
                                </label>
                                <select
                                    class="form-select form-control-dark @error('mail_encryption') is-invalid @enderror"
                                    id="mail_encryption"
                                    name="mail_encryption"
                                >
                                    <option value="tls" {{ old('mail_encryption', $mailSetting->mail_encryption) === 'tls' ? 'selected' : '' }}>TLS (STARTTLS - 587)</option>
                                    <option value="ssl" {{ old('mail_encryption', $mailSetting->mail_encryption) === 'ssl' ? 'selected' : '' }}>SSL (SMTPS - 465)</option>
                                    <option value="none" {{ in_array(old('mail_encryption', $mailSetting->mail_encryption), ['none', null, ''], true) ? 'selected' : '' }}>None (Unencrypted)</option>
                                </select>
                                <div class="input-hint">Transport encryption protocol.</div>
                                @error('mail_encryption')
                                    <div class="text-danger small mt-1">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- SMTP Username -->
                            <div class="col-12 col-md-8">
                                <label for="mail_username" class="form-label text-secondary small fw-bold">
                                    SMTP Username
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-dark @error('mail_username') is-invalid @enderror"
                                    id="mail_username"
                                    name="mail_username"
                                    value="{{ old('mail_username', $mailSetting->mail_username) }}"
                                    placeholder="your-email@gmail.com"
                                    autocomplete="off"
                                >
                                <div class="input-hint">Account username or API login identifier.</div>
                                @error('mail_username')
                                    <div class="text-danger small mt-1">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- SMTP Password (Masked + Encrypted at Rest) -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="mail_password" class="form-label text-secondary small fw-bold mb-0">
                                    SMTP Password / App Password
                                </label>
                                @if($mailSetting->has_password)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0" style="font-size: 0.72rem;">
                                        <i class="bi bi-shield-check me-1"></i> Password Saved &amp; Encrypted
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-0" style="font-size: 0.72rem;">
                                        <i class="bi bi-exclamation-circle me-1"></i> No Password Set
                                    </span>
                                @endif
                            </div>
                            <div class="input-group">
                                <input
                                    type="password"
                                    class="form-control form-control-dark @error('mail_password') is-invalid @enderror"
                                    id="mail_password"
                                    name="mail_password"
                                    placeholder="{{ $mailSetting->has_password ? '•••••••••••••••• (Leave blank to keep existing password)' : 'Enter SMTP password or app-specific key' }}"
                                    autocomplete="new-password"
                                >
                                <button class="btn btn-outline-secondary" type="button" id="togglePasswordVisibility" title="Toggle Visibility" aria-label="Toggle Password Visibility">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            <div class="input-hint">
                                Leave blank to retain your existing saved password. For Gmail, generate an <strong>App Password</strong> in your Google Account security settings.
                            </div>
                            @error('mail_password')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Notifications & Automated Confirmations Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-toggles text-primary"></i> Automated Email Toggles
                        </h2>
                        <span class="badge-admin badge-admin-info">Contact Flows</span>
                    </div>
                    <div class="content-card-body">
                        <!-- Admin Notification Toggle -->
                        <div class="form-check form-switch mb-3 p-0 ps-5 position-relative">
                            <input
                                class="form-check-input ms-0 position-absolute"
                                style="left: 0; width: 2.8rem; height: 1.4rem;"
                                type="checkbox"
                                role="switch"
                                id="admin_notifications_enabled"
                                name="admin_notifications_enabled"
                                value="1"
                                {{ old('admin_notifications_enabled', $mailSetting->admin_notifications_enabled) ? 'checked' : '' }}
                            >
                            <div>
                                <label class="form-check-label text-light fw-semibold" for="admin_notifications_enabled">
                                    Admin New Message Notification
                                </label>
                                <p class="text-secondary small mb-0">
                                    Immediately dispatches a notification email to the configured Admin Notification Email whenever a visitor submits the public contact form. Reply-To is set directly to the visitor's email.
                                </p>
                            </div>
                        </div>

                        <hr class="border-secondary opacity-25 my-3">

                        <!-- Visitor Confirmation Toggle -->
                        <div class="form-check form-switch mb-2 p-0 ps-5 position-relative">
                            <input
                                class="form-check-input ms-0 position-absolute"
                                style="left: 0; width: 2.8rem; height: 1.4rem;"
                                type="checkbox"
                                role="switch"
                                id="visitor_confirmation_enabled"
                                name="visitor_confirmation_enabled"
                                value="1"
                                {{ old('visitor_confirmation_enabled', $mailSetting->visitor_confirmation_enabled) ? 'checked' : '' }}
                            >
                            <div>
                                <label class="form-check-label text-light fw-semibold" for="visitor_confirmation_enabled">
                                    Visitor Confirmation Receipt
                                </label>
                                <p class="text-secondary small mb-0">
                                    Sends an automated, branded acknowledgment email to the visitor confirming their message was delivered and is being reviewed.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sender Identity & Diagnostic SMTP Test -->
            <div class="col-12 col-lg-5">
                <!-- Sender Identity Card -->
                <div class="content-card mb-4">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-person-badge text-primary"></i> Sender Identity &amp; Routing
                        </h2>
                        <span class="badge-admin badge-admin-info">Headers</span>
                    </div>
                    <div class="content-card-body">
                        <!-- From Email Address -->
                        <div class="mb-3">
                            <label for="mail_from_address" class="form-label text-secondary small fw-bold">
                                Default Sender Email (From Address) <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                class="form-control form-control-dark @error('mail_from_address') is-invalid @enderror"
                                id="mail_from_address"
                                name="mail_from_address"
                                value="{{ old('mail_from_address', $mailSetting->mail_from_address) }}"
                                placeholder="hello@programmerbrijesh.com"
                                required
                            >
                            <div class="input-hint">The RFC From address displayed on outbound emails.</div>
                            @error('mail_from_address')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- From Name -->
                        <div class="mb-3">
                            <label for="mail_from_name" class="form-label text-secondary small fw-bold">
                                Sender Display Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark @error('mail_from_name') is-invalid @enderror"
                                id="mail_from_name"
                                name="mail_from_name"
                                value="{{ old('mail_from_name', $mailSetting->mail_from_name) }}"
                                placeholder="Programmer Brijesh"
                                required
                            >
                            <div class="input-hint">Human-readable sender name displayed in inboxes.</div>
                            @error('mail_from_name')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Admin Notification Recipient -->
                        <div class="mb-2">
                            <label for="admin_notification_email" class="form-label text-secondary small fw-bold">
                                Admin Notification Email
                            </label>
                            <input
                                type="email"
                                class="form-control form-control-dark @error('admin_notification_email') is-invalid @enderror"
                                id="admin_notification_email"
                                name="admin_notification_email"
                                value="{{ old('admin_notification_email', $mailSetting->admin_notification_email) }}"
                                placeholder="admin@programmerbrijesh.com"
                            >
                            <div class="input-hint">Destination where inbound contact alerts will be dispatched.</div>
                            @error('admin_notification_email')
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Live SMTP Testing Card -->
                <div class="content-card mb-4" id="smtpDiagnosticCard">
                    <div class="content-card-header">
                        <h2 class="content-card-title">
                            <i class="bi bi-activity text-primary"></i> Live Diagnostic Delivery Test
                        </h2>
                        <span class="badge-admin badge-admin-info">Real Connection</span>
                    </div>
                    <div class="content-card-body">
                        <p class="text-secondary small mb-3">
                            Verify your SMTP server connection by dispatching an authentic diagnostic test email. You can test your currently saved settings or test live form values before saving.
                        </p>

                        <!-- Test Recipient -->
                        <div class="mb-3">
                            <label for="test_recipient" class="form-label text-secondary small fw-bold">
                                Test Recipient Email Address <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                class="form-control form-control-dark"
                                id="test_recipient"
                                name="test_recipient"
                                value="{{ old('test_recipient', $mailSetting->admin_notification_email ?: Auth::user()->email ?? '') }}"
                                placeholder="recipient@example.com"
                            >
                            <div class="input-hint">Address that will receive the branded diagnostic email.</div>
                        </div>

                        <!-- Diagnostic Action Buttons -->
                        <div class="d-grid gap-2">
                            <button type="button" id="btnTestSaved" class="btn btn-admin-outline btn-sm d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-send-check"></i>
                                <span>Test Saved Configuration</span>
                            </button>
                            <button type="button" id="btnTestUnsaved" class="btn btn-outline-info btn-sm d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-lightning-charge"></i>
                                <span>Test Unsaved Form Values (Live)</span>
                            </button>
                        </div>

                        <!-- Live Status Display Area -->
                        <div id="testStatusArea" class="mt-3 d-none">
                            <div id="testLoadingSpinner" class="d-none alert alert-dark d-flex align-items-center gap-2 mb-0">
                                <div class="spinner-border spinner-border-sm text-info" role="status">
                                    <span class="visually-hidden">Testing...</span>
                                </div>
                                <span class="small text-light">Connecting to mail server and transmitting diagnostic test message...</span>
                            </div>
                            <div id="testSuccessAlert" class="d-none alert alert-admin-success d-flex align-items-start gap-2 mb-0">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <div>
                                    <strong class="d-block text-success small">Connection Successful!</strong>
                                    <span id="testSuccessMessage" class="small text-light"></span>
                                </div>
                            </div>
                            <div id="testErrorAlert" class="d-none alert alert-danger d-flex align-items-start gap-2 mb-0">
                                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                                <div>
                                    <strong class="d-block text-danger small">Connection Failed</strong>
                                    <span id="testErrorMessage" class="small text-light font-monospace" style="word-break: break-all;"></span>
                                </div>
                            </div>
                        </div>

                        @if($mailSetting->last_tested_at)
                            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25 small text-secondary">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Last Tested:</span>
                                    <strong class="text-light">{{ $mailSetting->last_tested_at->format('M d, Y H:i:s') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Result:</span>
                                    @if($mailSetting->last_test_status === 'success')
                                        <span class="text-success"><i class="bi bi-check-circle me-1"></i> Success</span>
                                    @else
                                        <span class="text-danger" title="{{ $mailSetting->last_test_error }}"><i class="bi bi-x-circle me-1"></i> Failed</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bottom Save Button -->
                <div class="content-card">
                    <div class="content-card-body d-flex justify-content-between align-items-center">
                        <span class="small text-secondary">Ready to update configuration?</span>
                        <button type="submit" form="mailSettingsForm" class="btn btn-admin-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-save"></i> Save Mail Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Password visibility toggle
    const toggleBtn = document.getElementById('togglePasswordVisibility');
    const passwordInput = document.getElementById('mail_password');
    const toggleIcon = document.getElementById('togglePasswordIcon');

    if (toggleBtn && passwordInput && toggleIcon) {
        toggleBtn.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    }

    // SMTP Diagnostic Test Logic
    const testUrl = "{{ route('admin.mail-settings.test') }}";
    const csrfToken = "{{ csrf_token() }}";
    const btnTestSaved = document.getElementById('btnTestSaved');
    const btnTestUnsaved = document.getElementById('btnTestUnsaved');
    const testRecipientInput = document.getElementById('test_recipient');
    const statusArea = document.getElementById('testStatusArea');
    const spinner = document.getElementById('testLoadingSpinner');
    const successAlert = document.getElementById('testSuccessAlert');
    const successMsg = document.getElementById('testSuccessMessage');
    const errorAlert = document.getElementById('testErrorAlert');
    const errorMsg = document.getElementById('testErrorMessage');

    function resetTestUI() {
        statusArea.classList.remove('d-none');
        spinner.classList.remove('d-none');
        successAlert.classList.add('d-none');
        errorAlert.classList.add('d-none');
        btnTestSaved.disabled = true;
        btnTestUnsaved.disabled = true;
    }

    function endTestUI() {
        spinner.classList.add('d-none');
        btnTestSaved.disabled = false;
        btnTestUnsaved.disabled = false;
    }

    function runTest(testUnsaved) {
        const recipient = (testRecipientInput.value || '').trim();
        if (!recipient) {
            statusArea.classList.remove('d-none');
            spinner.classList.add('d-none');
            errorAlert.classList.remove('d-none');
            errorMsg.textContent = 'Please enter a test recipient email address.';
            testRecipientInput.focus();
            return;
        }

        resetTestUI();

        const payload = {
            _token: csrfToken,
            test_recipient: recipient,
            test_unsaved: testUnsaved ? 1 : 0
        };

        if (testUnsaved) {
            payload.mail_mailer = document.getElementById('mail_mailer')?.value;
            payload.mail_host = document.getElementById('mail_host')?.value;
            payload.mail_port = document.getElementById('mail_port')?.value;
            payload.mail_encryption = document.getElementById('mail_encryption')?.value;
            payload.mail_username = document.getElementById('mail_username')?.value;
            payload.mail_password = document.getElementById('mail_password')?.value;
            payload.mail_from_address = document.getElementById('mail_from_address')?.value;
            payload.mail_from_name = document.getElementById('mail_from_name')?.value;
        }

        fetch(testUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json().then(data => ({ status: response.status, data })))
        .then(result => {
            endTestUI();
            if (result.data.success) {
                successAlert.classList.remove('d-none');
                successMsg.textContent = result.data.message || 'Diagnostic email delivered successfully.';
            } else {
                errorAlert.classList.remove('d-none');
                errorMsg.textContent = result.data.message || (result.data.error || 'Failed to deliver test email.');
            }
        })
        .catch(err => {
            endTestUI();
            errorAlert.classList.remove('d-none');
            errorMsg.textContent = 'Network or server error while executing SMTP test: ' + err.message;
        });
    }

    if (btnTestSaved) {
        btnTestSaved.addEventListener('click', () => runTest(false));
    }
    if (btnTestUnsaved) {
        btnTestUnsaved.addEventListener('click', () => runTest(true));
    }
});
</script>
@endsection

