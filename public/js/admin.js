/**
 * PROGRAMMER BRIJESH - Admin Portal Vanilla JavaScript
 * Mobile-First Responsive Interactions, Security Behaviors & Universal AJAX Operations
 * Zero external framework dependencies. Pure Vanilla JS.
 */

document.addEventListener('DOMContentLoaded', function () {
    // ---------------------------------------------------------
    // Helper: CSRF Token & Header Generator
    // ---------------------------------------------------------
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    // ---------------------------------------------------------
    // Global Toast Notification System
    // ---------------------------------------------------------
    function showAdminToast(message, type = 'success', duration = 4500) {
        let container = document.getElementById('adminToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'adminToastContainer';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '1099';
            document.body.appendChild(container);
        }

        const icons = {
            success: 'bi-check-circle-fill text-success',
            error: 'bi-exclamation-triangle-fill text-danger',
            warning: 'bi-exclamation-circle-fill text-warning',
            info: 'bi-info-circle-fill text-info'
        };

        const titles = {
            success: 'Success',
            error: 'Error',
            warning: 'Notice',
            info: 'Information'
        };

        const toastId = 'toast-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        const iconClass = icons[type] || icons.info;
        const titleText = titles[type] || 'Notice';

        const toastEl = document.createElement('div');
        toastEl.id = toastId;
        toastEl.className = `toast admin-toast toast-${type}`;
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');

        toastEl.innerHTML = `
            <div class="toast-header bg-transparent border-0 pb-0 text-light d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi ${iconClass} fs-6"></i>
                    <strong class="me-auto small text-uppercase" style="letter-spacing: 0.05em;">${titleText}</strong>
                </div>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body pt-2 text-light" style="word-break: break-word;">
                ${message}
            </div>
        `;

        container.appendChild(toastEl);

        if (window.bootstrap && typeof window.bootstrap.Toast === 'function') {
            const bsToast = new window.bootstrap.Toast(toastEl, { delay: duration, autohide: true });
            bsToast.show();
            toastEl.addEventListener('hidden.bs.toast', function () {
                toastEl.remove();
            });
        } else {
            // Fallback if bootstrap JS is not loaded
            toastEl.classList.add('show');
            setTimeout(function () {
                toastEl.style.opacity = '0';
                setTimeout(() => toastEl.remove(), 400);
            }, duration);
        }
    }
    window.showAdminToast = showAdminToast;

    // ---------------------------------------------------------
    // Mobile Off-Canvas Sidebar Drawer
    // ---------------------------------------------------------
    const sidebar = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const backdrop = document.getElementById('sidebarBackdrop');

    function openSidebar() {
        if (sidebar && backdrop) {
            sidebar.classList.add('show');
            backdrop.classList.add('show');
            document.body.classList.add('sidebar-open');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'true');
            }
        }
    }

    function closeSidebar() {
        if (sidebar && backdrop) {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
            document.body.classList.remove('sidebar-open');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'false');
            }
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (sidebar && sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            closeSidebar();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            closeSidebar();
        });
    }

    // Close on Escape key press
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });

    // Close when clicking any nav link on mobile screens (< 992px)
    if (sidebar) {
        const navLinks = sidebar.querySelectorAll('.sidebar-link');
        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    closeSidebar();
                }
            });
        });
    }

    // Window resize cleanup
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992 && sidebar && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });

    // ---------------------------------------------------------
    // Password Visibility Toggle
    // ---------------------------------------------------------
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');

    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePasswordBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            togglePasswordBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');

            const icon = togglePasswordBtn.querySelector('i');
            if (icon) {
                if (isPassword) {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            }
        });
    }

    // ---------------------------------------------------------
    // Login Form Submission Loading State
    // ---------------------------------------------------------
    const loginForm = document.getElementById('loginForm');
    const loginSubmitBtn = document.getElementById('loginSubmitBtn');

    if (loginForm && loginSubmitBtn) {
        loginForm.addEventListener('submit', function () {
            if (loginForm.checkValidity()) {
                loginSubmitBtn.disabled = true;
                const originalHtml = loginSubmitBtn.innerHTML;
                loginSubmitBtn.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    <span>Authenticating...</span>
                `;

                setTimeout(function () {
                    if (loginSubmitBtn.disabled) {
                        loginSubmitBtn.disabled = false;
                        loginSubmitBtn.innerHTML = originalHtml;
                    }
                }, 8000);
            }
        });
    }

    // ---------------------------------------------------------
    // Live Image Previews Setup
    // ---------------------------------------------------------
    function setupFilePreview(inputId, previewImgId, placeholderId, removeCheckboxId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewImgId);
        const placeholder = placeholderId ? document.getElementById(placeholderId) : null;
        const removeCb = removeCheckboxId ? document.getElementById(removeCheckboxId) : null;

        if (input) {
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (file) {
                    if (removeCb) removeCb.checked = false;
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        if (preview) {
                            preview.src = e.target.result;
                            preview.classList.remove('d-none');
                        }
                        if (placeholder) {
                            placeholder.classList.add('d-none');
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        if (removeCb) {
            removeCb.addEventListener('change', function () {
                if (this.checked && input) {
                    input.value = '';
                }
            });
        }
    }

    // Wire standard image inputs across all modules
    setupFilePreview('profile_image', 'profileImagePreview', 'profileImagePlaceholder', 'remove_profile_image');
    setupFilePreview('navbar_logo', 'navbarLogoPreview', 'navbarLogoPlaceholder', 'remove_navbar_logo');
    setupFilePreview('favicon', 'faviconPreview', null, 'remove_favicon');
    setupFilePreview('footer_logo', 'footerLogoPreview', null, 'remove_footer_logo');
    setupFilePreview('thumbnail', 'thumbnailPreview', 'thumbnailPlaceholder', 'remove_thumbnail');
    setupFilePreview('company_logo', 'companyLogoPreview', 'companyLogoPlaceholder', 'remove_company_logo');
    setupFilePreview('companyLogoInput', 'logoPreviewImg', 'logoPlaceholder', 'removeLogoCheck');
    setupFilePreview('institution_logo', 'institutionLogoPreview', 'institutionLogoPlaceholder', 'remove_institution_logo');
    setupFilePreview('institutionLogoInput', 'logoPreviewImg', 'logoPlaceholder', 'removeLogoCheck');

    // ---------------------------------------------------------
    // SEO Live Counters & SERP/Social Synchronization
    // ---------------------------------------------------------
    const pageTitleInput = document.getElementById('page_title');
    const metaDescInput = document.getElementById('meta_description');
    const ogTitleInput = document.getElementById('og_title');
    const ogDescInput = document.getElementById('og_description');
    const ogImageInput = document.getElementById('og_image');
    const removeOgCheckbox = document.getElementById('remove_og_image');
    const pageTitleCounter = document.getElementById('pageTitleCounter');
    const metaDescCounter = document.getElementById('metaDescCounter');
    const serpTitlePreview = document.getElementById('serpTitlePreview');
    const serpDescPreview = document.getElementById('serpDescPreview');
    const socialTitlePreview = document.getElementById('socialTitlePreview');
    const socialDescPreview = document.getElementById('socialDescPreview');
    const socialPreviewImg = document.getElementById('socialPreviewImg');
    const socialImageWrap = document.getElementById('socialImageWrap');
    const copyJsonLdBtn = document.getElementById('copyJsonLdBtn');
    const jsonLdCodeBlock = document.getElementById('jsonLdCodeBlock');
    const copyJsonLdIcon = document.getElementById('copyJsonLdIcon');
    const copyJsonLdText = document.getElementById('copyJsonLdText');

    function updateTitleState() {
        if (!pageTitleInput) return;
        const len = pageTitleInput.value.length;
        if (pageTitleCounter) {
            pageTitleCounter.textContent = `${len} / 60 chars (ideal)`;
            pageTitleCounter.classList.remove('ideal', 'over');
            if (len >= 50 && len <= 60) {
                pageTitleCounter.classList.add('ideal');
            } else if (len > 60) {
                pageTitleCounter.classList.add('over');
            }
        }
        const titleVal = pageTitleInput.value.trim() || 'Brijesh Verma (@Programmer Brijesh) | Official Portfolio';
        if (serpTitlePreview) serpTitlePreview.textContent = titleVal;
        if (socialTitlePreview && (!ogTitleInput || !ogTitleInput.value.trim())) {
            socialTitlePreview.textContent = titleVal;
        }
    }

    function updateDescState() {
        if (!metaDescInput) return;
        const len = metaDescInput.value.length;
        if (metaDescCounter) {
            metaDescCounter.textContent = `${len} / 160 chars (ideal)`;
            metaDescCounter.classList.remove('ideal', 'over');
            if (len >= 130 && len <= 160) {
                metaDescCounter.classList.add('ideal');
            } else if (len > 160) {
                metaDescCounter.classList.add('over');
            }
        }
        const descVal = metaDescInput.value.trim() || 'Welcome to the official website of Brijesh Verma, also known as Programmer Brijesh.';
        if (serpDescPreview) serpDescPreview.textContent = descVal;
        if (socialDescPreview && (!ogDescInput || !ogDescInput.value.trim())) {
            socialDescPreview.textContent = descVal;
        }
    }

    if (pageTitleInput) {
        pageTitleInput.addEventListener('input', updateTitleState);
        updateTitleState();
    }

    if (metaDescInput) {
        metaDescInput.addEventListener('input', updateDescState);
        updateDescState();
    }

    if (ogTitleInput) {
        ogTitleInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (socialTitlePreview) {
                socialTitlePreview.textContent = val || (pageTitleInput ? pageTitleInput.value.trim() : '') || 'Brijesh Verma (@Programmer Brijesh)';
            }
        });
    }

    if (ogDescInput) {
        ogDescInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (socialDescPreview) {
                socialDescPreview.textContent = val || (metaDescInput ? metaDescInput.value.trim() : '') || 'Welcome to the official website of Brijesh Verma...';
            }
        });
    }

    if (ogImageInput) {
        ogImageInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                if (removeOgCheckbox) removeOgCheckbox.checked = false;
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (socialPreviewImg) {
                        socialPreviewImg.src = e.target.result;
                    } else if (socialImageWrap) {
                        socialImageWrap.innerHTML = `<img src="${e.target.result}" alt="Social Share Preview" class="social-preview-img" id="socialPreviewImg">`;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (removeOgCheckbox) {
        removeOgCheckbox.addEventListener('change', function () {
            if (this.checked && ogImageInput) ogImageInput.value = '';
        });
    }

    // Copy JSON-LD to Clipboard
    if (copyJsonLdBtn && jsonLdCodeBlock) {
        copyJsonLdBtn.addEventListener('click', function () {
            const code = jsonLdCodeBlock.textContent;
            navigator.clipboard.writeText(code).then(function () {
                if (copyJsonLdIcon) copyJsonLdIcon.className = 'bi bi-check-lg text-success';
                if (copyJsonLdText) copyJsonLdText.textContent = 'Copied to Clipboard!';
                copyJsonLdBtn.classList.add('border-success');

                setTimeout(function () {
                    if (copyJsonLdIcon) copyJsonLdIcon.className = 'bi bi-clipboard';
                    if (copyJsonLdText) copyJsonLdText.textContent = 'Copy JSON-LD';
                    copyJsonLdBtn.classList.remove('border-success');
                }, 2000);
            }).catch(function () {
                const textarea = document.createElement('textarea');
                textarea.value = code;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);

                if (copyJsonLdIcon) copyJsonLdIcon.className = 'bi bi-check-lg text-success';
                if (copyJsonLdText) copyJsonLdText.textContent = 'Copied!';
                setTimeout(function () {
                    if (copyJsonLdIcon) copyJsonLdIcon.className = 'bi bi-clipboard';
                    if (copyJsonLdText) copyJsonLdText.textContent = 'Copy JSON-LD';
                }, 2000);
            });
        });
    }

    // ---------------------------------------------------------
    // Auto-dismiss Alerts
    // ---------------------------------------------------------
    const flashAlerts = document.querySelectorAll('.alert-auto-dismiss');
    flashAlerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-6px)';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 6000);
    });

    // ---------------------------------------------------------
    // AJAX Form Validation Helpers
    // ---------------------------------------------------------
    function clearFormValidation(form) {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback-ajax').forEach(el => el.remove());
    }

    function applyFormValidation(form, errors) {
        if (!errors || typeof errors !== 'object') return;
        let firstInvalid = null;

        for (const [field, messages] of Object.entries(errors)) {
            // Match name, name[], or ID
            let input = form.querySelector(`[name="${field}"]`) ||
                        form.querySelector(`[name="${field}[]"]`) ||
                        form.querySelector(`#${field}`);

            if (!input && field.includes('.')) {
                // e.g. technologies.0 -> technologies[]
                const baseField = field.split('.')[0];
                input = form.querySelector(`[name="${baseField}[]"]`) || form.querySelector(`[name="${baseField}"]`);
            }

            if (input) {
                input.classList.add('is-invalid');
                if (!firstInvalid) firstInvalid = input;

                const errDiv = document.createElement('div');
                errDiv.className = 'invalid-feedback-ajax';
                errDiv.innerHTML = `<i class="bi bi-exclamation-circle me-1"></i> ${messages[0]}`;

                const parent = input.closest('.input-group') || input.closest('.input-container-custom') || input;
                parent.parentNode.insertBefore(errDiv, parent.nextSibling);
            }
        }

        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.focus();
        }
    }

    // ---------------------------------------------------------
    // Universal AJAX Form Submitter (All Management Modules)
    // ---------------------------------------------------------
    const ajaxFormIds = [
        'profileForm',
        'seoForm',
        'websiteSettingsForm',
        'mailSettingsForm',
        'projectForm',
        'skillForm',
        'experienceForm',
        'educationForm'
    ];

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || !form.id || !ajaxFormIds.includes(form.id)) {
            return;
        }

        e.preventDefault();

        // Submit buttons state
        const submitBtns = form.querySelectorAll('button[type="submit"]');
        const originalBtnStates = [];
        submitBtns.forEach(btn => {
            originalBtnStates.push({ btn: btn, html: btn.innerHTML });
            btn.disabled = true;
            btn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                <span>Saving...</span>
            `;
        });

        function restoreButtons() {
            originalBtnStates.forEach(item => {
                item.btn.disabled = false;
                item.btn.innerHTML = item.html;
            });
        }

        clearFormValidation(form);

        // Ensure any pending comma-separated tag input is flushed into serialized tags
        const pendingTechInput = form.querySelector('#techInput');
        if (pendingTechInput && pendingTechInput.value && pendingTechInput.value.trim()) {
            const addBtn = form.querySelector('#addTechBtn');
            if (addBtn) {
                addBtn.click();
            }
        }

        const formData = new FormData(form);
        const actionUrl = form.action || window.location.href;

        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: formData
        })
        .then(response => {
            return response.json().then(data => ({
                status: response.status,
                data: data
            })).catch(() => ({
                status: response.status,
                data: { message: 'Server responded with an unexpected format.' }
            }));
        })
        .then(({ status, data }) => {
            restoreButtons();

            if (status === 200 || status === 201) {
                showAdminToast(data.message || 'Changes saved successfully.', 'success');

                // Live Preview Updates
                if (data.profile_image_url) {
                    const preview = document.getElementById('profileImagePreview');
                    const placeholder = document.getElementById('profileImagePlaceholder');
                    if (preview) {
                        preview.src = data.profile_image_url;
                        preview.classList.remove('d-none');
                    }
                    if (placeholder) placeholder.classList.add('d-none');
                }

                if (data.settings) {
                    if (data.settings.navbar_logo_url) {
                        const preview = document.getElementById('navbarLogoPreview');
                        if (preview) {
                            preview.src = data.settings.navbar_logo_url;
                            preview.classList.remove('d-none');
                        }
                    }
                    if (data.settings.favicon_url) {
                        const preview = document.getElementById('faviconPreview');
                        if (preview) preview.src = data.settings.favicon_url;
                    }
                    if (data.settings.footer_logo_url) {
                        const preview = document.getElementById('footerLogoPreview');
                        if (preview) preview.src = data.settings.footer_logo_url;
                    }
                }

                if (data.project && data.project.thumbnail_url) {
                    const preview = document.getElementById('thumbnailPreview');
                    if (preview) {
                        preview.src = data.project.thumbnail_url;
                        preview.classList.remove('d-none');
                    }
                }

                if (data.experience && data.experience.company_logo_url) {
                    const preview = document.getElementById('companyLogoPreview') || document.getElementById('logoPreviewImg');
                    const placeholder = document.getElementById('companyLogoPlaceholder') || document.getElementById('logoPlaceholder');
                    if (preview) {
                        preview.src = data.experience.company_logo_url;
                        preview.classList.remove('d-none');
                    }
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                }

                if (data.education && data.education.institution_logo_url) {
                    const preview = document.getElementById('institutionLogoPreview') || document.getElementById('logoPreviewImg');
                    const placeholder = document.getElementById('institutionLogoPlaceholder') || document.getElementById('logoPlaceholder');
                    if (preview) {
                        preview.src = data.education.institution_logo_url;
                        preview.classList.remove('d-none');
                    }
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                }

                // Clear raw file inputs after successful upload
                form.querySelectorAll('input[type="file"]').forEach(fileInp => {
                    fileInp.value = '';
                });

                // If create form provides a redirect
                if (data.redirect && (window.location.pathname.endsWith('/create') || form.action.endsWith('/store') || !form.querySelector('input[name="_method"]'))) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 400);
                }
            } else if (status === 422) {
                showAdminToast(data.message || 'Please correct the highlighted form errors.', 'error');
                applyFormValidation(form, data.errors);
            } else if (status === 419 || status === 401) {
                showAdminToast('Your session has expired. Please refresh the page and log in again.', 'warning');
            } else {
                showAdminToast(data.message || 'An error occurred while saving changes.', 'error');
            }
        })
        .catch(err => {
            restoreButtons();
            showAdminToast('A network error occurred. Please verify your connection.', 'error');
        });
    });

    // ---------------------------------------------------------
    // Universal Table AJAX Operations (Search, Filter, Pagination, Toggles, Deletions)
    // ---------------------------------------------------------
    function getActiveTableContainer() {
        return document.querySelector('[id$="TableContainer"]');
    }

    function loadTableData(url, pushState = true) {
        const container = getActiveTableContainer();
        if (!container) return;

        container.classList.add('table-loading-state');

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            container.classList.remove('table-loading-state');
            if (data.success && data.html) {
                container.innerHTML = data.html;
                if (pushState) {
                    history.pushState({ url: url }, '', url);
                }

                if (typeof data.total !== 'undefined') {
                    document.querySelectorAll('.directory-total-count').forEach(el => {
                        el.textContent = data.total;
                    });
                }

                // Re-bind bulk deletion managers if initialized
                if (typeof window.reinitModuleBulkDelete === 'function') {
                    window.reinitModuleBulkDelete();
                }
            }
        })
        .catch(err => {
            container.classList.remove('table-loading-state');
            showAdminToast('Failed to load table records.', 'error');
        });
    }
    window.loadTableData = loadTableData;

    // Browser History Navigation (Back / Forward)
    window.addEventListener('popstate', function () {
        const container = getActiveTableContainer();
        if (container) {
            loadTableData(window.location.href, false);
        }
    });

    // Search and Filter Form Interception
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.method && form.method.toUpperCase() === 'GET' && getActiveTableContainer()) {
            e.preventDefault();
            const formData = new FormData(form);
            const params = new URLSearchParams();
            for (const [key, value] of formData.entries()) {
                if (typeof value === 'string' && value.trim() !== '') {
                    params.append(key, value.trim());
                }
            }
            const action = form.action || window.location.pathname;
            const fullUrl = action + (params.toString() ? '?' + params.toString() : '');
            loadTableData(fullUrl, true);
        }
    });

    // Pagination Links Interception
    document.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.ajax-pagination-wrap a, .pagination a');
        if (pageLink && pageLink.href && !pageLink.href.startsWith('javascript:')) {
            const container = getActiveTableContainer();
            if (container) {
                e.preventDefault();
                loadTableData(pageLink.href, true);
                container.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });

    // Reset Filters / Clear Search Links Interception
    document.addEventListener('click', function (e) {
        const clearLink = e.target.closest('a[title="Clear Search"], a[title="Clear Filters"], .reset-filter-link');
        if (clearLink && clearLink.href) {
            const container = getActiveTableContainer();
            if (container) {
                e.preventDefault();
                loadTableData(clearLink.href, true);
                const filterForm = document.querySelector('form[method="GET"]');
                if (filterForm) {
                    filterForm.reset();
                    filterForm.querySelectorAll('input, select').forEach(inp => {
                        if (inp.type !== 'hidden') inp.value = '';
                    });
                }
            }
        }
    });

    // ---------------------------------------------------------
    // Status & Visibility & Featured Instant AJAX Toggles
    // ---------------------------------------------------------
    document.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest('.btn-ajax-toggle');
        if (!toggleBtn) return;

        e.preventDefault();
        const targetUrl = toggleBtn.getAttribute('data-url');
        if (!targetUrl) return;

        toggleBtn.style.pointerEvents = 'none';
        toggleBtn.style.opacity = '0.5';

        fetch(targetUrl, {
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            }
        })
        .then(res => res.json())
        .then(data => {
            toggleBtn.style.pointerEvents = '';
            toggleBtn.style.opacity = '';

            if (data.success) {
                showAdminToast(data.message, 'success');

                // Published toggle response
                if (typeof data.is_published !== 'undefined') {
                    if (data.is_published) {
                        toggleBtn.innerHTML = `
                            <span class="badge-admin badge-admin-success">
                                <i class="bi bi-eye-fill"></i> Published
                            </span>
                        `;
                    } else {
                        toggleBtn.innerHTML = `
                            <span class="badge-admin badge-admin-warning">
                                <i class="bi bi-eye-slash-fill"></i> Draft
                            </span>
                        `;
                    }
                }

                // Featured toggle response
                if (typeof data.is_featured !== 'undefined') {
                    if (data.is_featured) {
                        toggleBtn.innerHTML = `
                            <span class="badge-admin badge-admin-warning" title="Featured on home page">
                                <i class="bi bi-star-fill text-warning"></i> Featured
                            </span>
                        `;
                    } else {
                        toggleBtn.innerHTML = `<span class="text-muted small">—</span>`;
                    }
                }
            } else {
                showAdminToast(data.message || 'Toggle update failed.', 'error');
            }
        })
        .catch(err => {
            toggleBtn.style.pointerEvents = '';
            toggleBtn.style.opacity = '';
            showAdminToast('Network error while toggling status.', 'error');
        });
    });

    // ---------------------------------------------------------
    // Single Record Deletion Modals Interception
    // ---------------------------------------------------------
    // Record target row when modal opens
    document.addEventListener('show.bs.modal', function (e) {
        const modal = e.target;
        const trigger = e.relatedTarget;
        if (modal && trigger && trigger.closest('tr')) {
            modal._targetRow = trigger.closest('tr');
        }
    });

    document.addEventListener('submit', function (e) {
        const form = e.target;
        const isSingleDelete = form.id && /^delete(Project|Skill|Experience|Education)Form$/.test(form.id);
        if (!isSingleDelete) return;

        e.preventDefault();
        const modalEl = form.closest('.modal');
        const targetRow = modalEl ? modalEl._targetRow : null;
        const submitBtn = form.querySelector('button[type="submit"]');
        const origHtml = submitBtn ? submitBtn.innerHTML : '';

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> Deleting...`;
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: new FormData(form)
        })
        .then(res => res.json())
        .then(data => {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = origHtml;
            }

            if (data.success) {
                if (modalEl && window.bootstrap) {
                    const bsModal = window.bootstrap.Modal.getInstance(modalEl);
                    if (bsModal) bsModal.hide();
                }

                showAdminToast(data.message || 'Record deleted successfully.', 'success');

                if (targetRow) {
                    targetRow.classList.add('row-fade-out');
                    setTimeout(() => {
                        targetRow.remove();
                        // Check if remaining count is 0
                        const remaining = document.querySelectorAll('tbody tr');
                        if (remaining.length === 0) {
                            loadTableData(window.location.href, false);
                        }
                    }, 350);
                } else {
                    loadTableData(window.location.href, false);
                }

                // Decrement total count
                document.querySelectorAll('.directory-total-count').forEach(el => {
                    const current = parseInt(el.textContent.trim(), 10);
                    if (!isNaN(current) && current > 0) {
                        el.textContent = current - 1;
                    }
                });
            } else {
                showAdminToast(data.message || 'Deletion failed.', 'error');
            }
        })
        .catch(err => {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = origHtml;
            }
            showAdminToast('Network error while deleting record.', 'error');
        });
    });

    // ---------------------------------------------------------
    // Universal Bulk Deletion Manager with AJAX
    // ---------------------------------------------------------
    let currentBulkConfig = null;

    function initBulkDeleteManager(config) {
        currentBulkConfig = config;
        const selectAllCheckbox = document.getElementById(config.selectAllId);
        const recordCheckboxes = document.querySelectorAll('.' + config.recordCheckboxClass);
        const toolbar = document.getElementById(config.toolbarId);
        const countSpan = document.getElementById(config.countSpanId);
        const clearBtn = document.getElementById(config.clearBtnId);
        const modal = document.getElementById(config.modalId);
        const modalCountSpan = document.getElementById(config.modalCountSpanId);
        const modalForm = document.getElementById(config.modalFormId);
        const modalHiddenInputs = document.getElementById(config.modalHiddenInputsId);
        const confirmDeleteBtn = document.getElementById(config.confirmDeleteBtnId);

        if (!selectAllCheckbox && recordCheckboxes.length === 0) {
            return;
        }

        function getSelectedCheckboxes() {
            return Array.from(document.querySelectorAll('.' + config.recordCheckboxClass)).filter(cb => cb.checked);
        }

        function updateToolbar() {
            const currentBoxes = document.querySelectorAll('.' + config.recordCheckboxClass);
            const selected = getSelectedCheckboxes();
            const count = selected.length;

            if (countSpan) countSpan.textContent = count;

            if (toolbar) {
                if (count > 0) {
                    toolbar.classList.add('active');
                } else {
                    toolbar.classList.remove('active');
                }
            }

            if (selectAllCheckbox) {
                if (count === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                } else if (count === currentBoxes.length) {
                    selectAllCheckbox.checked = true;
                    selectAllCheckbox.indeterminate = false;
                } else {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = true;
                }
            }

            currentBoxes.forEach(cb => {
                const tr = cb.closest('tr');
                if (tr) {
                    if (cb.checked) {
                        tr.classList.add('row-selected');
                    } else {
                        tr.classList.remove('row-selected');
                    }
                }
            });
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.onclick = function () {
                const isChecked = selectAllCheckbox.checked;
                document.querySelectorAll('.' + config.recordCheckboxClass).forEach(cb => {
                    cb.checked = isChecked;
                });
                updateToolbar();
            };
        }

        document.querySelectorAll('.' + config.recordCheckboxClass).forEach(cb => {
            cb.onchange = updateToolbar;
        });

        if (clearBtn) {
            clearBtn.onclick = function () {
                document.querySelectorAll('.' + config.recordCheckboxClass).forEach(cb => {
                    cb.checked = false;
                });
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                }
                updateToolbar();
            };
        }

        if (modal) {
            modal.addEventListener('show.bs.modal', function () {
                const selected = getSelectedCheckboxes();
                const count = selected.length;

                if (modalCountSpan) modalCountSpan.textContent = count;

                if (modalHiddenInputs) {
                    modalHiddenInputs.innerHTML = '';
                    selected.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        modalHiddenInputs.appendChild(input);
                    });
                }
            });
        }

        if (modalForm && confirmDeleteBtn) {
            modalForm.onsubmit = function (e) {
                e.preventDefault();
                const selected = getSelectedCheckboxes();
                if (selected.length === 0) return;

                confirmDeleteBtn.disabled = true;
                const origHtml = confirmDeleteBtn.innerHTML;
                confirmDeleteBtn.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    <span>Deleting...</span>
                `;

                fetch(modalForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: new FormData(modalForm)
                })
                .then(res => res.json())
                .then(data => {
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.innerHTML = origHtml;

                    if (data.success) {
                        if (modal && window.bootstrap) {
                            const bsModal = window.bootstrap.Modal.getInstance(modal);
                            if (bsModal) bsModal.hide();
                        }

                        showAdminToast(data.message || 'Selected records deleted successfully.', 'success');

                        selected.forEach(cb => {
                            const tr = cb.closest('tr');
                            if (tr) {
                                tr.classList.add('row-fade-out');
                                setTimeout(() => tr.remove(), 350);
                            }
                        });

                        setTimeout(() => {
                            const remaining = document.querySelectorAll('.' + config.recordCheckboxClass);
                            if (remaining.length === 0) {
                                loadTableData(window.location.href, false);
                            } else {
                                updateToolbar();
                            }
                        }, 400);

                        // Decrement total count
                        document.querySelectorAll('.directory-total-count').forEach(el => {
                            const current = parseInt(el.textContent.trim(), 10);
                            if (!isNaN(current) && current >= selected.length) {
                                el.textContent = current - selected.length;
                            }
                        });
                    } else {
                        showAdminToast(data.message || 'Bulk deletion failed.', 'error');
                    }
                })
                .catch(err => {
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.innerHTML = origHtml;
                    showAdminToast('Network error while bulk deleting records.', 'error');
                });
            };
        }

        updateToolbar();
    }
    window.initBulkDeleteManager = initBulkDeleteManager;

    window.reinitModuleBulkDelete = function () {
        if (currentBulkConfig) {
            initBulkDeleteManager(currentBulkConfig);
        }
    };

    // ---------------------------------------------------------
    // Contact Messages: Read/Unread & Single Deletion via AJAX
    // ---------------------------------------------------------
    document.addEventListener('submit', function (e) {
        const toggleForm = e.target.closest('.ajax-msg-toggle-form');
        if (!toggleForm) return;

        e.preventDefault();
        const row = toggleForm.closest('tr');
        const toggleBtn = toggleForm.querySelector('.btn-msg-toggle');
        if (toggleBtn) toggleBtn.disabled = true;

        fetch(toggleForm.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: new FormData(toggleForm)
        })
        .then(res => res.json())
        .then(data => {
            if (toggleBtn) toggleBtn.disabled = false;
            if (data.success) {
                showAdminToast(data.message, 'success');

                if (row) {
                    const statusDotCell = row.querySelector('.msg-status-dot-cell');
                    const senderName = row.querySelector('.sender-name');
                    const subjectLine = row.querySelector('.subject-line');

                    if (data.is_read) {
                        row.classList.remove('is-unread');
                        row.classList.add('is-read');
                        row.style.backgroundColor = '';
                        if (statusDotCell) {
                            statusDotCell.innerHTML = `<span class="d-inline-block rounded-circle bg-secondary opacity-50 status-dot" style="width: 8px; height: 8px;" title="Read"></span>`;
                        }
                        if (senderName) senderName.className = 'fw-bold text-light sender-name';
                        if (subjectLine) subjectLine.className = 'fw-semibold text-light text-truncate subject-line';
                        if (toggleBtn) {
                            toggleBtn.className = 'btn btn-sm btn-admin-outline btn-msg-toggle';
                            toggleBtn.title = 'Mark as Unread';
                            toggleBtn.innerHTML = '<i class="bi bi-envelope"></i>';
                        }
                    } else {
                        row.classList.remove('is-read');
                        row.classList.add('is-unread');
                        row.style.backgroundColor = 'rgba(99, 102, 241, 0.08)';
                        if (statusDotCell) {
                            statusDotCell.innerHTML = `<span class="d-inline-block rounded-circle bg-warning status-dot" style="width: 10px; height: 10px;" title="Unread Message"></span>`;
                        }
                        if (senderName) senderName.className = 'fw-bold text-white sender-name';
                        if (subjectLine) subjectLine.className = 'fw-semibold text-info text-truncate subject-line';
                        if (toggleBtn) {
                            toggleBtn.className = 'btn btn-sm btn-outline-warning btn-msg-toggle';
                            toggleBtn.title = 'Mark as Read';
                            toggleBtn.innerHTML = '<i class="bi bi-envelope-open"></i>';
                        }
                    }
                }

                if (typeof data.unread_count !== 'undefined') {
                    document.querySelectorAll('.messages-unread-count').forEach(el => el.textContent = data.unread_count);
                }
            } else {
                showAdminToast(data.message || 'Failed to update message status.', 'error');
            }
        })
        .catch(err => {
            if (toggleBtn) toggleBtn.disabled = false;
            showAdminToast('Network error while updating message status.', 'error');
        });
    });

    document.addEventListener('submit', function (e) {
        const deleteMsgForm = e.target.closest('.ajax-msg-delete-form');
        if (!deleteMsgForm) return;

        e.preventDefault();
        const msgId = deleteMsgForm.dataset.msgId;
        const modalEl = document.getElementById('deleteModal-' + msgId);
        if (modalEl && window.bootstrap) {
            const bsModal = window.bootstrap.Modal.getInstance(modalEl);
            if (bsModal) bsModal.hide();
        }

        const row = document.getElementById('message-row-' + msgId);
        if (row) row.classList.add('row-fade-out');

        fetch(deleteMsgForm.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: new FormData(deleteMsgForm)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showAdminToast(data.message || 'Message permanently deleted.', 'success');
                if (row) setTimeout(() => row.remove(), 350);

                if (typeof data.total_count !== 'undefined') {
                    document.querySelectorAll('.directory-total-count').forEach(el => el.textContent = data.total_count);
                }
                if (typeof data.unread_count !== 'undefined') {
                    document.querySelectorAll('.messages-unread-count').forEach(el => el.textContent = data.unread_count);
                }

                setTimeout(() => {
                    const remaining = document.querySelectorAll('#messagesTableBody tr');
                    if (remaining.length === 0) {
                        loadTableData(window.location.href, false);
                    }
                }, 400);
            } else {
                if (row) row.classList.remove('row-fade-out');
                showAdminToast(data.message || 'Deletion failed.', 'error');
            }
        })
        .catch(err => {
            if (row) row.classList.remove('row-fade-out');
            showAdminToast('Network error while deleting message.', 'error');
        });
    });

    // ---------------------------------------------------------
    // Dashboard Live Stats Refresh via AJAX
    // ---------------------------------------------------------
    const refreshDashboardBtn = document.getElementById('refreshDashboardStatsBtn');
    if (refreshDashboardBtn) {
        refreshDashboardBtn.addEventListener('click', function () {
            refreshDashboardBtn.disabled = true;
            const origHtml = refreshDashboardBtn.innerHTML;
            refreshDashboardBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                <span>Refreshing...</span>
            `;

            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                refreshDashboardBtn.disabled = false;
                refreshDashboardBtn.innerHTML = origHtml;

                if (data.success && data.stats) {
                    showAdminToast('Dashboard statistics refreshed.', 'info');

                    const projEl = document.getElementById('dashProjectCount');
                    if (projEl) projEl.textContent = data.stats.project_count;

                    const skillEl = document.getElementById('dashSkillsCount');
                    if (skillEl) skillEl.textContent = data.stats.skills_count;

                    const expEl = document.getElementById('dashExperienceCount');
                    if (expEl) expEl.textContent = data.stats.experience_count;

                    const msgEl = document.getElementById('dashTotalMessagesCount');
                    if (msgEl) msgEl.textContent = data.stats.total_messages_count;

                    const unreadBadge = document.getElementById('dashUnreadMessagesBadge');
                    if (unreadBadge) {
                        unreadBadge.textContent = data.stats.unread_messages_count + ' unread';
                        if (data.stats.unread_messages_count > 0) {
                            unreadBadge.className = 'badge-admin badge-admin-warning';
                        } else {
                            unreadBadge.className = 'badge-admin badge-admin-success';
                        }
                    }
                }
            })
            .catch(err => {
                refreshDashboardBtn.disabled = false;
                refreshDashboardBtn.innerHTML = origHtml;
                showAdminToast('Failed to refresh dashboard stats.', 'error');
            });
        });
    }
});
