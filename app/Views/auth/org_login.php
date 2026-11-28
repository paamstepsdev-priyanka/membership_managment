<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Organization Portal Login - Universal Membership SaaS</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Theme Stylesheets -->
    <link href="<?= base_url('assets/css/icons/icomoon/styles.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/icons/fontawesome/styles.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/bootstrap.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/core.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/components.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/minified/colors.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('assets/css/modern_theme.css') ?>" rel="stylesheet" type="text/css">

    <!-- Theme JS -->
    <script type="text/javascript" src="<?= base_url('assets/js/core/libraries/jquery.min.js') ?>"></script>
    <script type="text/javascript" src="<?= base_url('assets/js/core/libraries/bootstrap.min.js') ?>"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: radial-gradient(circle at 10% 15%, rgba(5, 150, 105, 0.08) 0%, transparent 45%),
                        radial-gradient(circle at 90% 85%, rgba(15, 23, 42, 0.08) 0%, transparent 45%),
                        linear-gradient(135deg, #f8fafc 0%, #eef2f6 50%, #e2e8f0 100%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px 16px;
        }
        .auth-container {
            width: 100%;
            max-width: 440px;
            margin: auto;
        }
        .auth-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.1), 0 0 0 1px rgba(15, 23, 42, 0.02);
            padding: 38px 34px 30px 34px;
            transition: all 0.25s ease-in-out;
        }
        @media (max-width: 480px) {
            .auth-card {
                padding: 28px 20px 24px 20px;
                border-radius: 14px;
            }
        }
        .brand-emblem-org {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px -4px rgba(5, 150, 105, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.15) inset;
            margin-bottom: 14px;
        }
        .brand-emblem-org svg {
            width: 32px;
            height: 32px;
        }
        .brand-name {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 3px 0;
            letter-spacing: -0.5px;
        }
        .portal-badge-org {
            display: inline-block;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 3px 12px;
            margin-top: 4px;
        }
        .auth-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .auth-input-wrapper {
            position: relative;
            margin-bottom: 18px;
        }
        .auth-input {
            height: 46px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 14px !important;
            padding-left: 44px !important;
            padding-right: 44px !important;
            background-color: #f8fafc !important;
            color: #0f172a !important;
            width: 100%;
            transition: all 0.2s ease-in-out !important;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02) !important;
        }
        .auth-input:focus {
            background-color: #ffffff !important;
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15) !important;
            outline: none !important;
        }
        .auth-input-icon {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s;
        }
        .auth-input-wrapper:focus-within .auth-input-icon {
            color: #059669;
        }
        .auth-password-toggle {
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            cursor: pointer;
            border: none;
            background: transparent;
            font-size: 16px;
            transition: color 0.2s;
            outline: none;
            padding: 0;
        }
        .auth-password-toggle:hover {
            color: #0f172a;
        }
        .btn-auth-submit-org {
            background: linear-gradient(135deg, #064e3b 0%, #059669 100%) !important;
            border: none !important;
            color: #ffffff !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            height: 48px !important;
            line-height: 48px !important;
            padding: 0 24px !important;
            border-radius: 10px !important;
            letter-spacing: 0.3px !important;
            box-shadow: 0 6px 18px rgba(5, 150, 105, 0.25) !important;
            transition: all 0.2s ease-in-out !important;
            display: block !important;
            width: 100% !important;
            margin-top: 22px !important;
        }
        .btn-auth-submit-org:hover, .btn-auth-submit-org:focus {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%) !important;
            box-shadow: 0 8px 22px rgba(5, 150, 105, 0.35) !important;
            transform: translateY(-1px);
            color: #ffffff !important;
        }
        .auth-alert {
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .auth-alert-danger {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .auth-alert-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .auth-alert .close {
            margin-left: auto;
            color: inherit;
            opacity: 0.6;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }
        .auth-alert .close:hover {
            opacity: 1;
        }
        .auth-footer {
            margin-top: 22px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
        .auth-footer a {
            color: #059669;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <!-- Header with Organization Logo or Generic Emblem -->
            <div class="text-center" style="margin-bottom: 24px;">
                <?php 
                    $targetHasLogo = !empty($targetOrg['logo']) && file_exists(FCPATH . 'uploads/logos/' . $targetOrg['logo']);
                    $targetLogoUrl = $targetHasLogo ? base_url('uploads/logos/' . esc($targetOrg['logo'])) . '?v=' . filemtime(FCPATH . 'uploads/logos/' . $targetOrg['logo']) : null;
                    $targetInitial = !empty($targetOrg['organization_name']) ? strtoupper(substr($targetOrg['organization_name'], 0, 1)) : 'O';
                ?>
                <?php if ($targetHasLogo): ?>
                    <img src="<?= $targetLogoUrl ?>" alt="<?= esc($targetOrg['organization_name']) ?>" style="width: 64px; height: 64px; object-fit: contain; border-radius: 12px; border: 1px solid #e2e8f0; padding: 4px; background: #ffffff; margin-bottom: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.06);">
                    <h2 class="brand-name" style="font-size: 20px; color: #0f172a; margin: 0; font-weight: 700;"><?= esc($targetOrg['organization_name']) ?></h2>
                    <p class="text-muted text-size-small" style="margin-top: 4px; margin-bottom: 0;">
                        Organization Portal &bull; <?= esc($targetOrg['organization_type'] ?? 'Organization') ?>
                    </p>
                <?php elseif (!empty($targetOrg)): ?>
                    <div class="img-circle bg-slate-100 text-success text-semibold text-center" style="width: 64px; height: 64px; line-height: 64px; font-size: 24px; border: 2px solid #a7f3d0; margin: 0 auto 12px auto; box-shadow: 0 4px 10px rgba(0,0,0,0.06);">
                        <?= $targetInitial ?>
                    </div>
                    <h2 class="brand-name" style="font-size: 20px; color: #0f172a; margin: 0; font-weight: 700;"><?= esc($targetOrg['organization_name']) ?></h2>
                    <p class="text-muted text-size-small" style="margin-top: 4px; margin-bottom: 0;">
                        Organization Portal &bull; <?= esc($targetOrg['organization_type'] ?? 'Organization') ?>
                    </p>
                <?php else: ?>
                    <div class="brand-emblem-org">
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 34V10L20 4L34 10V34H6Z" stroke="#34d399" stroke-width="2.5" stroke-linejoin="round"/>
                            <rect x="11" y="14" width="4" height="4" rx="1" fill="#a7f3d0"/>
                            <rect x="18" y="14" width="4" height="4" rx="1" fill="#a7f3d0"/>
                            <rect x="25" y="14" width="4" height="4" rx="1" fill="#a7f3d0"/>
                            <rect x="11" y="21" width="4" height="4" rx="1" fill="#a7f3d0"/>
                            <rect x="18" y="21" width="4" height="4" rx="1" fill="#a7f3d0"/>
                            <rect x="25" y="21" width="4" height="4" rx="1" fill="#a7f3d0"/>
                            <path d="M17 34V28H23V34" fill="#34d399"/>
                        </svg>
                    </div>
                    <h2 class="brand-name">Organization <span style="color: #059669;">Portal</span></h2>
                    <p class="text-muted text-size-small" style="margin-top: 6px; margin-bottom: 0;">
                        Sign in to access your organization dashboard
                    </p>
                <?php endif; ?>
            </div>

            <!-- Flash Alerts -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert auth-alert auth-alert-danger fade in" role="alert">
                    <i class="icon-warning2" style="font-size: 16px;"></i>
                    <div style="flex: 1;"><?= session()->getFlashdata('error') ?></div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert auth-alert auth-alert-success fade in" role="alert">
                    <i class="icon-checkmark-circle" style="font-size: 16px;"></i>
                    <div style="flex: 1;"><?= session()->getFlashdata('success') ?></div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="<?= site_url('org/login') ?>" method="POST" autocomplete="off">
                <?= csrf_field() ?>

                <!-- Organization Login ID, Email, or Org Code -->
                <div>
                    <label class="auth-label" for="orgLogin">Organization Login ID, Email, or Org Code</label>
                    <div class="auth-input-wrapper">
                        <input type="text" name="login" id="orgLogin" class="auth-input" placeholder="e.g. Association, aima_admin, ASSC-2026-0006, or email" value="<?= esc(old('login') ?? '') ?>" required autofocus>
                        <div class="auth-input-icon">
                            <i class="icon-user"></i>
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="auth-label" for="orgPasswordInput">Password</label>
                    <div class="auth-input-wrapper">
                        <input type="password" name="password" id="orgPasswordInput" class="auth-input" placeholder="Enter organization password" required>
                        <div class="auth-input-icon">
                            <i class="icon-lock2"></i>
                        </div>
                        <button type="button" class="auth-password-toggle" id="toggleOrgPasswordBtn" title="Show or hide password">
                            <i class="icon-eye-blocked" id="toggleOrgEyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-auth-submit-org">
                    <i class="icon-enter position-left"></i> Sign In to Organization Portal
                </button>
            </form>

            <!-- Want to Register Organization Section -->
            <div class="auth-footer" style="padding-top: 16px; border-top: 1px solid #f1f5f9; margin-top: 20px;">
                <div style="color: #475569; font-size: 12.5px; margin-bottom: 6px;">
                    Want to register your Organization?
                </div>
                <a href="#registerInquiryModal" data-toggle="modal" style="font-weight: 700; color: #059669; font-size: 13px;">
                    <i class="icon-user-plus position-left"></i> Register Organization / Contact Admin &rarr;
                </a>
            </div>
        </div>

        <div class="text-center text-muted" style="font-size: 11.5px; margin-top: 18px;">
            &copy; <?= date('Y') ?> Universal Membership Management SaaS &bull; Enterprise Tenancy
        </div>
    </div>

    <!-- Modal: Register Organization Information / Contact -->
    <div id="registerInquiryModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 480px; margin: 40px auto;">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);">
                <div class="modal-header" style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%); color: #ffffff; padding: 18px 22px;">
                    <button type="button" class="close text-white" data-dismiss="modal" style="opacity: 0.8; font-size: 22px;">&times;</button>
                    <h5 class="modal-title text-white" style="font-weight: 700; font-size: 16px; margin: 0;">
                        <i class="icon-office position-left" style="color: #a7f3d0; margin-right: 8px;"></i> Register Your Organization
                    </h5>
                </div>
                <div class="modal-body" style="padding: 24px 22px;">
                    <div class="text-center" style="margin-bottom: 18px;">
                        <div style="width: 56px; height: 56px; border-radius: 14px; background: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; border: 1px solid #a7f3d0; margin: 0 auto;">
                            <i class="icon-user-plus"></i>
                        </div>
                        <h5 class="text-semibold" style="margin-top: 12px; margin-bottom: 6px; color: #0f172a;">
                            Onboard Your Organization
                        </h5>
                        <p class="text-size-small text-muted no-margin">
                            We provide isolated, secure SaaS tenancy for non-profits, trusts, and community groups.
                        </p>
                    </div>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin-bottom: 18px;">
                        <div class="text-size-mini text-muted text-uppercase text-semibold" style="margin-bottom: 8px; letter-spacing: 0.5px;">Supported Organization Types</div>
                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                            <span class="portal-badge-org" style="font-size: 10.5px; padding: 2px 8px;">Trusts</span>
                            <span class="portal-badge-org" style="font-size: 10.5px; padding: 2px 8px;">Mandals</span>
                            <span class="portal-badge-org" style="font-size: 10.5px; padding: 2px 8px;">Societies</span>
                            <span class="portal-badge-org" style="font-size: 10.5px; padding: 2px 8px;">Associations</span>
                            <span class="portal-badge-org" style="font-size: 10.5px; padding: 2px 8px;">Federations</span>
                            <span class="portal-badge-org" style="font-size: 10.5px; padding: 2px 8px;">Sports Clubs</span>
                        </div>
                    </div>

                    <div style="border-left: 3px solid #059669; padding-left: 12px; margin-bottom: 15px;">
                        <div class="text-semibold text-size-small" style="color: #0f172a;">How to get your organization registered:</div>
                        <p class="text-size-small text-muted" style="margin-top: 4px; margin-bottom: 0;">
                            New organization accounts and administrative credentials are provisioned by the platform management team. Please contact the Super Admin to set up your organization:
                        </p>
                    </div>

                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <div class="text-size-mini text-muted text-uppercase text-semibold">Support & Onboarding Email</div>
                            <div class="text-semibold text-success" style="font-size: 13.5px;">superadmin@devcompany.com</div>
                        </div>
                        <a href="mailto:superadmin@devcompany.com?subject=New%20Organization%20Registration%20Inquiry" class="btn btn-success btn-xs text-semibold" style="border-radius: 6px; padding: 6px 12px;">
                            <i class="icon-mail5 position-left"></i> Send Inquiry
                        </a>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-default text-semibold" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script type="text/javascript">
        $(document).ready(function() {
            // Dismiss alert on cross icon click
            $(document).on('click', '.auth-alert [data-dismiss="alert"], .alert [data-dismiss="alert"]', function(e) {
                e.preventDefault();
                $(this).closest('.auth-alert, .alert').fadeOut(200, function() {
                    $(this).remove();
                });
            });

            $('#toggleOrgPasswordBtn').on('click', function(e) {
                e.preventDefault();
                var input = $('#orgPasswordInput');
                var icon = $('#toggleOrgEyeIcon');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('icon-eye-blocked').addClass('icon-eye');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('icon-eye').addClass('icon-eye-blocked');
                }
            });
        });
    </script>
</body>
</html>
