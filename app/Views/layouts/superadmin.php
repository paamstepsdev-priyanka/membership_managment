<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Super Admin Panel') ?> - Membership SaaS</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Theme Existing CSS Only -->
    <link href="<?= base_url('assets/css/icons/icomoon/styles.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/icons/fontawesome/styles.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/bootstrap.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/core.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/components.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/colors.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/modern_theme.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/modern_theme.css') ?>" rel="stylesheet" type="text/css">

    <!-- Core Theme JS -->
    <script type="text/javascript" src="<?= base_url('assets/js/core/libraries/jquery.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/core/libraries/bootstrap.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/plugins/notifications/sweet_alert.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/plugins/forms/selects/select2.min.js') ?>"></script>
</head>

<body class="modern-theme">
    <script type="text/javascript">
        (function() {
            var t = localStorage.getItem('sw_color_theme') || 'theme-indigo';
            document.body.classList.add(t);
        })();
    </script>
    <input type="hidden" id="base_url" value="<?= base_url() ?>">

    <div class="sw-app-wrapper">
        <!-- Dark Navy Blue Sidebar -->
        <aside class="sw-sidebar" id="swSidebar">
            <!-- Brand Header -->
            <a href="<?= site_url('admin/dashboard') ?>" class="sw-sidebar-brand text-decoration-none">
                <span class="sw-brand-name"><i class="icon-shield-check" style="color: var(--sw-sidebar-brand-accent);"></i> Super<span>Admin</span></span>
            </a>

            <!-- Navigation Menu -->
            <div class="sw-sidebar-nav">
                <div class="sw-nav-section-title">Developer Super Admin</div>
                <ul class="sw-nav-list">
                    <!-- 1. Dashboard -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'dashboard') ? 'active' : '' ?>">
                        <a href="<?= site_url('admin/dashboard') ?>" class="sw-nav-link">
                            <i class="icon-meter-fast sw-nav-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- 2. Organizations -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'organizations') ? 'active' : '' ?>">
                        <a href="<?= site_url('admin/organizations') ?>" class="sw-nav-link">
                            <i class="icon-office sw-nav-icon"></i>
                            <span>Organizations</span>
                        </a>
                    </li>

                    <!-- 3. Activity Logs -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'audit_logs') ? 'active' : '' ?>">
                        <a href="<?= site_url('admin/audit-logs') ?>" class="sw-nav-link">
                            <i class="icon-history sw-nav-icon"></i>
                            <span>Activity Logs</span>
                        </a>
                    </li>

                    <!-- 4. Settings -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'settings') ? 'active' : '' ?>">
                        <a href="<?= site_url('admin/settings') ?>" class="sw-nav-link">
                            <i class="icon-cog3 sw-nav-icon"></i>
                            <span>Settings</span>
                        </a>
                    </li>

                    <!-- 5. Logout -->
                    <li class="sw-nav-item">
                        <a href="<?= site_url('admin/logout') ?>" class="sw-nav-link text-danger">
                            <i class="icon-switch sw-nav-icon"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="sw-main-wrapper">
            <!-- Modern Topbar -->
            <header class="sw-topbar">
                <div class="sw-topbar-left">
                    <button type="button" class="sw-sidebar-toggle-btn" id="sidebarToggle" title="Toggle Sidebar">
                        <i class="icon-paragraph-justify3"></i>
                    </button>
                    <div class="sw-topbar-breadcrumbs">
                        <a href="<?= site_url('admin/dashboard') ?>">Super Admin</a>
                        <span class="divider">/</span>
                        <span class="current"><?= esc($pageTitle ?? 'Dashboard') ?></span>
                    </div>
                </div>

                <div class="sw-topbar-right">
                    <!-- Color Theme Switcher Dropdown -->
                    <div class="dropdown">
                        <button type="button" class="sw-btn-secondary dropdown-toggle" data-toggle="dropdown" aria-expanded="false" title="Change Color Theme">
                            <i class="icon-color-sampler text-primary"></i> <span id="currentThemeLabel">Theme</span> <i class="icon-arrow-down5 position-right text-muted" style="font-size: 10px;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-right" style="min-width: 190px; padding: 6px 0;">
                            <li class="dropdown-header text-uppercase text-size-mini text-muted" style="font-weight: 700; padding: 6px 16px;">Color Themes</li>
                            <li>
                                <a href="#" class="theme-choice" data-theme="theme-indigo" style="display: flex; align-items: center; gap: 10px; padding: 7px 16px;">
                                    <span style="width: 12px; height: 12px; border-radius: 50%; background: #4f46e5; display: inline-block;"></span>
                                    <span>Deep Indigo (Default)</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="theme-choice" data-theme="theme-emerald" style="display: flex; align-items: center; gap: 10px; padding: 7px 16px;">
                                    <span style="width: 12px; height: 12px; border-radius: 50%; background: #059669; display: inline-block;"></span>
                                    <span>Emerald Green</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="theme-choice" data-theme="theme-purple" style="display: flex; align-items: center; gap: 10px; padding: 7px 16px;">
                                    <span style="width: 12px; height: 12px; border-radius: 50%; background: #7c3aed; display: inline-block;"></span>
                                    <span>Royal Purple</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="theme-choice" data-theme="theme-teal" style="display: flex; align-items: center; gap: 10px; padding: 7px 16px;">
                                    <span style="width: 12px; height: 12px; border-radius: 50%; background: #0d9488; display: inline-block;"></span>
                                    <span>Ocean Teal</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="theme-choice" data-theme="theme-crimson" style="display: flex; align-items: center; gap: 10px; padding: 7px 16px;">
                                    <span style="width: 12px; height: 12px; border-radius: 50%; background: #e11d48; display: inline-block;"></span>
                                    <span>Crimson Rose</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="theme-choice" data-theme="theme-amber" style="display: flex; align-items: center; gap: 10px; padding: 7px 16px;">
                                    <span style="width: 12px; height: 12px; border-radius: 50%; background: #d97706; display: inline-block;"></span>
                                    <span>Warm Amber</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <a href="<?= site_url('org/login') ?>" target="_blank" class="sw-btn-secondary" title="Open Organization Login Portal in new tab">
                        <i class="icon-enter"></i> Org Portal
                    </a>
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle text-default" data-toggle="dropdown" aria-expanded="false">
                            <span class="sw-pill-badge active position-left"><span class="sw-badge-dot"></span> Super Admin</span>
                            <strong style="margin-left: 4px;"><?= esc(session()->get('user')['username'] ?? 'Developer') ?></strong>
                            <i class="icon-arrow-down5 position-right text-muted"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li><a href="<?= site_url('admin/settings') ?>"><i class="icon-cog3 position-left"></i> Settings & Profile</a></li>
                            <li><a href="<?= site_url('admin/audit-logs') ?>"><i class="icon-history position-left"></i> Activity Logs</a></li>
                            <li class="divider"></li>
                            <li><a href="<?= site_url('admin/logout') ?>" class="text-danger"><i class="icon-switch position-left"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <div class="sw-page-container">
                <!-- Flash Alerts -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-styled-left alert-bordered">
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span><span class="sr-only">Close</span></button>
                        <span class="text-semibold">Success!</span> <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-styled-left alert-bordered">
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span><span class="sr-only">Close</span></button>
                        <span class="text-semibold">Notice:</span> <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>



                <?php if (session()->getFlashdata('info')): ?>
                    <div class="alert alert-info alert-styled-left alert-bordered">
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span><span class="sr-only">Close</span></button>
                        <?= session()->getFlashdata('info') ?>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Sidebar Toggle & Color Theme Switcher Script -->
    <script type="text/javascript">
        (function() {
            var toggleBtn = document.getElementById('sidebarToggle');
            var swSidebar = document.getElementById('swSidebar');
            if (toggleBtn && swSidebar) {
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (window.innerWidth <= 992) {
                        document.body.classList.toggle('sw-sidebar-mobile-open');
                    } else {
                        var isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                        swSidebar.classList.toggle('collapsed', isCollapsed);
                    }
                });
            }

            // Theme Switcher Handler
            var validThemes = ['theme-indigo', 'theme-emerald', 'theme-purple', 'theme-teal', 'theme-crimson', 'theme-amber'];
            var labelMap = {
                'theme-indigo': 'Indigo',
                'theme-emerald': 'Emerald',
                'theme-purple': 'Purple',
                'theme-teal': 'Teal',
                'theme-crimson': 'Crimson',
                'theme-amber': 'Amber'
            };

            function applyColorTheme(themeName) {
                validThemes.forEach(function(cls) { document.body.classList.remove(cls); });
                if (themeName && validThemes.indexOf(themeName) !== -1) {
                    document.body.classList.add(themeName);
                }
                var label = document.getElementById('currentThemeLabel');
                if (label) {
                    label.textContent = labelMap[themeName] || 'Theme';
                }
            }

            var activeSaved = localStorage.getItem('sw_color_theme') || 'theme-indigo';
            applyColorTheme(activeSaved);

            $(document).on('click', '.theme-choice', function(e) {
                e.preventDefault();
                var chosen = $(this).data('theme');
                localStorage.setItem('sw_color_theme', chosen);
                applyColorTheme(chosen);
            });

            // Global Form Validation: Text format red text below inputs instead of browser tooltip balloons
            function ensureNovalidate() {
                document.querySelectorAll('form').forEach(function(f) {
                    if (!f.hasAttribute('novalidate')) {
                        f.setAttribute('novalidate', 'novalidate');
                    }
                });
            }
            ensureNovalidate();
            document.addEventListener('DOMContentLoaded', ensureNovalidate);

            document.addEventListener('submit', function(e) {
                var form = e.target;
                if (!form || form.tagName !== 'FORM') return;
                if (form.classList.contains('sw-filter-grid') || (form.getAttribute('method') && form.getAttribute('method').toUpperCase() === 'GET')) {
                    return;
                }

                // Remove previous client validation errors
                form.querySelectorAll('.client-validation-error').forEach(function(el) {
                    el.remove();
                });

                var firstInvalid = null;
                var inputs = form.querySelectorAll('input, select, textarea');

                inputs.forEach(function(input) {
                    if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button' || input.disabled) {
                        return;
                    }

                    if (!input.checkValidity()) {
                        if (!firstInvalid) {
                            firstInvalid = input;
                        }

                        var labelText = '';
                        var formGroup = input.closest('.form-group');
                        if (formGroup) {
                            var labelEl = formGroup.querySelector('label.control-label, label');
                            if (labelEl) {
                                var clone = labelEl.cloneNode(true);
                                clone.querySelectorAll('.text-danger, span, i').forEach(function(c) { c.remove(); });
                                labelText = clone.textContent.trim().replace(/:$/, '');
                            }
                        }

                        var msg = '';
                        if (input.validity.valueMissing) {
                            msg = labelText ? (labelText + ' is required.') : 'This field is required.';
                        } else if (input.validity.tooShort) {
                            msg = labelText ? (labelText + ' must be at least ' + input.minLength + ' characters.') : input.validationMessage;
                        } else if (input.validity.typeMismatch && input.type === 'email') {
                            msg = 'Please enter a valid email address.';
                        } else {
                            msg = input.validationMessage || (labelText ? (labelText + ' is invalid.') : 'Invalid value.');
                        }

                        var errSpan = document.createElement('span');
                        errSpan.className = 'text-danger text-size-small display-block client-validation-error';
                        errSpan.style.marginTop = '5px';
                        errSpan.style.fontWeight = '500';
                        errSpan.textContent = msg;

                        if (formGroup) {
                            formGroup.appendChild(errSpan);
                        } else if (input.parentNode) {
                            input.parentNode.appendChild(errSpan);
                        }

                        var clearHandler = function() {
                            if (input.checkValidity()) {
                                errSpan.remove();
                                input.removeEventListener('input', clearHandler);
                                input.removeEventListener('change', clearHandler);
                            }
                        };
                        input.addEventListener('input', clearHandler);
                        input.addEventListener('change', clearHandler);
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    e.stopPropagation();
                    firstInvalid.focus();
                }
            }, true);
        })();
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>

