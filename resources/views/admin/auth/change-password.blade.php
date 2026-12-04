@extends('layouts.admin')

@section('title', 'Change Master Password')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
    <li class="breadcrumb-item active text-light" aria-current="page">Change Password</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <!-- Header Card -->
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge-admin badge-admin-primary">
                        <i class="bi bi-shield-lock-fill"></i> Security Settings
                    </span>
                </div>
                <h1 class="welcome-title mb-1">Change Master Password</h1>
                <p class="text-secondary mb-0 small" style="max-width: 600px;">
                    Update your administrator master password. For security, you must provide your current password and your new password cannot be the same as the current one.
                </p>
            </div>
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-admin-outline btn-sm">
                <i class="bi bi-person-gear me-1"></i> Profile Settings
            </a>
        </div>

        <!-- Change Password Form Card -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    <i class="bi bi-key-fill text-primary"></i> Administrator Credentials
                </h2>
                <span class="badge-admin badge-admin-info">Encrypted Hashing</span>
            </div>
            <div class="content-card-body">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss mb-4" role="alert" style="background-color: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3); color: #34d399; font-size: 0.85rem;">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.password.change.update') }}" method="POST" id="changePasswordForm" class="ajax-form" novalidate>
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div class="form-group-custom mb-4">
                        <label for="current_password" class="form-label-custom">
                            Current Password <span class="text-danger ms-1">*</span>
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                class="form-control-custom has-right-btn @error('current_password') is-invalid @enderror"
                                placeholder="Enter current master password"
                                required
                                autocomplete="current-password"
                            >
                            <i class="bi bi-lock-fill input-icon-left"></i>
                            <button type="button" class="input-btn-right toggle-password-visibility" data-target="current_password" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-error-feedback d-none" id="current_password_error">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="error-text"></span>
                        </div>
                        @error('current_password')
                            <div class="form-error-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.08);">

                    <!-- New Password -->
                    <div class="form-group-custom mb-3">
                        <label for="new_password" class="form-label-custom">
                            New Password <span class="text-danger ms-1">*</span>
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="password"
                                name="new_password"
                                id="new_password"
                                class="form-control-custom has-right-btn @error('new_password') is-invalid @enderror"
                                placeholder="Enter new strong password"
                                required
                                autocomplete="new-password"
                            >
                            <i class="bi bi-key-fill input-icon-left"></i>
                            <button type="button" class="input-btn-right toggle-password-visibility" data-target="new_password" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-error-feedback d-none" id="new_password_error">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="error-text"></span>
                        </div>
                        @error('new_password')
                            <div class="form-error-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Confirm New Password -->
                    <div class="form-group-custom mb-4">
                        <label for="new_password_confirmation" class="form-label-custom">
                            Confirm New Password <span class="text-danger ms-1">*</span>
                        </label>
                        <div class="input-container-custom">
                            <input
                                type="password"
                                name="new_password_confirmation"
                                id="new_password_confirmation"
                                class="form-control-custom has-right-btn @error('new_password_confirmation') is-invalid @enderror"
                                placeholder="Repeat new password"
                                required
                                autocomplete="new-password"
                            >
                            <i class="bi bi-shield-check input-icon-left"></i>
                            <button type="button" class="input-btn-right toggle-password-visibility" data-target="new_password_confirmation" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-error-feedback d-none" id="new_password_confirmation_error">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="error-text"></span>
                        </div>
                        @error('new_password_confirmation')
                            <div class="form-error-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Security Requirements Callout -->
                    <div class="p-3 mb-4 rounded-3" style="background-color: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08);">
                        <div class="d-flex align-items-center gap-2 mb-2 text-info small fw-bold">
                            <i class="bi bi-info-circle-fill"></i> Password Security Requirements:
                        </div>
                        <ul class="mb-0 ps-3 text-secondary small" style="line-height: 1.7;">
                            <li>Minimum 8 characters in length.</li>
                            <li>Must not be identical to your current password.</li>
                            <li>Both password fields must match exactly.</li>
                            <li>You will remain securely logged in after the change.</li>
                        </ul>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-outline">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-admin-primary px-4" id="savePasswordBtn">
                            <i class="bi bi-check2-circle me-1"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle password visibility helpers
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

    // Form submit clear and reset after success
    const changeForm = document.getElementById('changePasswordForm');
    if (changeForm) {
        changeForm.addEventListener('ajax:success', function () {
            changeForm.reset();
        });
    }
});
</script>
@endsection

