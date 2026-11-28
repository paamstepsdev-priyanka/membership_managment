<?php 
    $currentSessionUser = session()->get('user') ?? [];
    $currentOrg = model(\App\Models\OrganizationModel::class)->find($currentSessionUser['organization_id'] ?? 0) ?? ($org ?? []);
    $orgName = $currentOrg['organization_name'] ?? 'Organization';
    $hasLogo = !empty($currentOrg['logo']) && file_exists(FCPATH . 'uploads/logos/' . $currentOrg['logo']);
    $logoUrl = $hasLogo ? base_url('uploads/logos/' . esc($currentOrg['logo'])) . '?v=' . filemtime(FCPATH . 'uploads/logos/' . $currentOrg['logo']) : null;
    $initial = strtoupper(substr($orgName, 0, 1));

    // Dynamic Organization Brand Theme based on uploaded logo
    $orgTheme = \App\Services\BrandThemeService::getThemePaletteForOrganization($currentOrg);
    $themeCss = \App\Services\BrandThemeService::renderCssVariables($orgTheme);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Organization Portal') ?> - Membership SaaS</title>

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

    <!-- Dynamic Organization Brand Theme -->
    <style>
        :root, body.modern-theme {
            <?= $themeCss ?>
        }
    </style>

    <!-- Core Theme JS -->
    <script type="text/javascript" src="<?= base_url('assets/js/core/libraries/jquery.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/core/libraries/bootstrap.min.js') ?>"></script>
</head>

<body class="modern-theme" style="<?= $themeCss ?>">
    <input type="hidden" id="base_url" value="<?= base_url() ?>">

    <div class="sw-app-wrapper">
        <!-- Modern Sidebar -->
        <aside class="sw-sidebar" id="swSidebar">
            <!-- Brand Header -->
            <a href="<?= site_url('org/dashboard') ?>" class="sw-sidebar-brand text-decoration-none" title="<?= esc($orgName) ?>" style="justify-content: center; padding: 6px 16px; min-height: 72px; height: 72px;">
                <?php if ($hasLogo): ?>
                    <img src="<?= $logoUrl ?>" alt="<?= esc($orgName) ?>" style="height: 62px; max-height: 64px; max-width: 220px; width: auto; object-fit: contain; display: block; background: transparent; border: none; box-shadow: none;">
                <?php else: ?>
                    <div class="img-circle text-semibold text-center" style="width: 34px; height: 34px; line-height: 34px; font-size: 14px; background: rgba(255,255,255,0.12); color: var(--sw-sidebar-brand-accent); border: 1px solid var(--sw-sidebar-border); margin-right: 10px; flex-shrink: 0;">
                        <?= $initial ?>
                    </div>
                    <span class="sw-brand-name" style="font-size: 14px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 170px;">
                        <span><?= esc($orgName) ?></span>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Navigation Menu -->
            <div class="sw-sidebar-nav">
                <div class="sw-nav-section-title">Home</div>
                <ul class="sw-nav-list">
                    <!-- 1. Dashboard -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'dashboard') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/dashboard') ?>" class="sw-nav-link">
                            <i class="icon-meter-fast sw-nav-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- 2. Members Management -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'members') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/members') ?>" class="sw-nav-link">
                            <i class="icon-users2 sw-nav-icon"></i>
                            <span>Members</span>
                        </a>
                    </li>

                    <!-- 3. Events Management -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'events') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/events') ?>" class="sw-nav-link">
                            <i class="icon-calendar3 sw-nav-icon"></i>
                            <span>Events</span>
                        </a>
                    </li>
                </ul>

                <div class="sw-nav-section-title" style="margin-top: 20px;">Masters</div>
                <ul class="sw-nav-list">
                    <!-- 2. Users Master -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'users') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/masters/users') ?>" class="sw-nav-link">
                            <i class="icon-users sw-nav-icon"></i>
                            <span>Users</span>
                        </a>
                    </li>

                    <!-- 3. User Roles -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'roles') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/masters/roles') ?>" class="sw-nav-link">
                            <i class="icon-shield-check sw-nav-icon"></i>
                            <span>User Roles</span>
                        </a>
                    </li>

                    <!-- 4. Blood Groups -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'blood_groups') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/masters/blood-groups') ?>" class="sw-nav-link">
                            <i class="icon-droplet sw-nav-icon"></i>
                            <span>Blood Groups</span>
                        </a>
                    </li>

                    <!-- 5. Qualifications -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'qualifications') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/masters/qualifications') ?>" class="sw-nav-link">
                            <i class="icon-graduation2 sw-nav-icon"></i>
                            <span>Qualifications</span>
                        </a>
                    </li>

                    <!-- 6. Occupations -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'occupations') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/masters/occupations') ?>" class="sw-nav-link">
                            <i class="icon-briefcase sw-nav-icon"></i>
                            <span>Occupations</span>
                        </a>
                    </li>

                    <!-- 7. Relationships -->
                    <li class="sw-nav-item <?= (($activeMenu ?? '') === 'relationships') ? 'active' : '' ?>">
                        <a href="<?= site_url('org/masters/relationships') ?>" class="sw-nav-link">
                            <i class="icon-users4 sw-nav-icon"></i>
                            <span>Relationships</span>
                        </a>
                    </li>
                </ul>

                <div class="sw-nav-section-title" style="margin-top: 20px;">Account</div>
                <ul class="sw-nav-list">
                    <li class="sw-nav-item">
                        <a href="<?= site_url('org/logout') ?>" class="sw-nav-link text-danger">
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
                        <a href="<?= site_url('org/dashboard') ?>"><?= esc($currentOrg['organization_name'] ?? 'Organization') ?></a>
                        <span class="divider">/</span>
                        <span class="current"><?= esc($pageTitle ?? 'Portal') ?></span>
                        <?php if (!empty($currentOrg['organization_type'])): ?>
                            <span class="sw-pill-badge customer" style="margin-left: 6px;"><?= esc($currentOrg['organization_type']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sw-topbar-right">
                    <span class="sw-pill-badge active" style="margin-right: 12px;">
                        <span class="sw-badge-dot"></span> Online
                    </span>

                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 13.5px;">
                            <?php if ($hasLogo): ?>
                                <img src="<?= $logoUrl ?>" alt="Logo" style="width: 32px; height: 32px; object-fit: contain; border-radius: 50%; background: #ffffff; border: 1px solid #cbd5e1; padding: 2px;">
                            <?php else: ?>
                                <div class="img-circle bg-slate-100 text-primary text-semibold" style="width: 32px; height: 32px; line-height: 32px; text-align: center; border: 1px solid #cbd5e1; font-size: 13px;">
                                    <?= $initial ?>
                                </div>
                            <?php endif; ?>
                            <span><?= esc($currentSessionUser['username'] ?? 'Admin') ?></span>
                            <i class="caret"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right" style="border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); padding: 8px 0; min-width: 220px;">
                            <li style="padding: 10px 16px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #f1f5f9; margin-bottom: 6px;">
                                <?php if ($hasLogo): ?>
                                    <img src="<?= $logoUrl ?>" alt="Logo" style="width: 38px; height: 38px; object-fit: contain; border-radius: 6px; border: 1px solid #e2e8f0; padding: 2px; background: #ffffff;">
                                <?php else: ?>
                                    <div class="img-circle bg-slate-100 text-primary text-semibold text-center" style="width: 38px; height: 38px; line-height: 38px; font-size: 15px; border: 1px solid #cbd5e1;">
                                        <?= $initial ?>
                                    </div>
                                <?php endif; ?>
                                <div style="overflow: hidden;">
                                    <div class="text-semibold text-truncate" style="font-size: 13px; color: #0f172a; max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= esc($orgName) ?></div>
                                    <div class="text-muted text-size-mini"><?= esc($currentOrg['organization_type'] ?? 'Organization') ?></div>
                                </div>
                            </li>
                            <li><a href="<?= site_url('org/dashboard') ?>"><i class="icon-meter-fast position-left"></i> Dashboard</a></li>
                            <li class="divider" style="margin: 6px 0;"></li>
                            <li><a href="<?= site_url('org/logout') ?>" class="text-danger"><i class="icon-switch position-left"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Body Container -->
            <div class="sw-page-container">
                <!-- Global Flash Alerts -->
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

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Layout JS Scripts -->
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

