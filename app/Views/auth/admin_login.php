<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Super Admin Portal - Universal Membership SaaS</title>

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
            background: radial-gradient(circle at 10% 15%, rgba(37, 99, 235, 0.08) 0%, transparent 45%),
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
        /* Modern SaaS Brand Emblem */
        .brand-emblem {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px -4px rgba(30, 58, 138, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.15) inset;
            margin-bottom: 14px;
        }
        .brand-emblem svg {
            width: 32px;
            height: 32px;
        }
        .portal-badge {
            display: inline-block;
            background: var(--sw-primary-subtle);
            color: var(--sw-primary);
            border: 1px solid var(--sw-primary-border);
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
            border-color: var(--sw-primary) !important;
            box-shadow: 0 0 0 3px var(--sw-primary-border) !important;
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
            color: var(--sw-primary);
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
        .btn-auth-submit {
            background: linear-gradient(135deg, var(--sw-sidebar-bg) 0%, var(--sw-primary) 100%) !important;
            border: none !important;
            color: #ffffff !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            height: 48px !important;
            line-height: 48px !important;
            padding: 0 24px !important;
            border-radius: 10px !important;
            letter-spacing: 0.3px !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2) !important;
            transition: all 0.2s ease-in-out !important;
            display: block !important;
            width: 100% !important;
            margin-top: 22px !important;
        }
        .btn-auth-submit:hover, .btn-auth-submit:focus {
            background: linear-gradient(135deg, var(--sw-sidebar-hover-bg) 0%, var(--sw-primary-hover) 100%) !important;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.28) !important;
            transform: translateY(-1px);
            color: #ffffff !important;
        }
        .btn-auth-submit:active {
            transform: translateY(0);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.2) !important;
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
        .auth-alert-info {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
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
            color: #2563eb;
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
            <!-- Header with New Modern SaaS Emblem Logo -->
            <div class="text-center" style="margin-bottom: 24px;">
                <div class="brand-emblem">
                    <!-- Modern SaaS Organization-Based Platform Logo -->
                    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 4L7 9.5V19C7 27.2 12.5 34.8 20 37C27.5 34.8 33 27.2 33 19V9.5L20 4Z" fill="url(#shield_grad)" fill-opacity="0.2" stroke="url(#shield_stroke)" stroke-width="2.5" stroke-linejoin="round"/>
                        <circle cx="20" cy="18" r="4.5" fill="#38bdf8"/>
                        <path d="M14 26C14 23.5 16.5 21.5 20 21.5C23.5 21.5 26 23.5 26 26" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="12" cy="12" r="1.5" fill="#60a5fa"/>
                        <circle cx="28" cy="12" r="1.5" fill="#60a5fa"/>
                        <circle cx="20" cy="30" r="1.5" fill="#38bdf8"/>
                        <defs>
                            <linearGradient id="shield_grad" x1="7" y1="4" x2="33" y2="37" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#38bdf8"/>
                                <stop offset="1" stop-color="#2563eb"/>
                            </linearGradient>
                            <linearGradient id="shield_stroke" x1="7" y1="4" x2="33" y2="37" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#38bdf8"/>
                                <stop offset="1" stop-color="#60a5fa"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div>
                    <span class="portal-badge"><i class="icon-shield-check position-left"></i> Super Admin Portal</span>
                </div>
             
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

            <?php if (session()->getFlashdata('info')): ?>
                <div class="alert auth-alert auth-alert-info fade in" role="alert">
                    <i class="icon-info22" style="font-size: 16px;"></i>
                    <div style="flex: 1;"><?= session()->getFlashdata('info') ?></div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="<?= site_url('admin/login') ?>" method="POST" autocomplete="off" id="adminLoginForm">
                <?= csrf_field() ?>

                <!-- Username or Email -->
                <div>
                    <label class="auth-label" for="login">Username or Email</label>
                    <div class="auth-input-wrapper">
                        <input type="text" name="login" id="login" class="auth-input" placeholder="e.g. admin or superadmin" value="<?= esc(old('login') ?? '') ?>" required autofocus>
                        <div class="auth-input-icon">
                            <i class="icon-user"></i>
                        </div>
                    </div>
                </div>

                <!-- Password with Show/Hide Toggle -->
                <div>
                    <label class="auth-label" for="adminPasswordInput">Password</label>
                    <div class="auth-input-wrapper">
                        <input type="password" name="password" id="adminPasswordInput" class="auth-input" placeholder="Enter password" required>
                        <div class="auth-input-icon">
                            <i class="icon-lock2"></i>
                        </div>
                        <button type="button" class="auth-password-toggle" id="togglePasswordBtn" title="Show or hide password">
                            <i class="icon-eye-blocked" id="toggleEyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px; margin-bottom: 6px;">
                    <label class="checkbox-inline text-muted" style="font-size: 12.5px; padding-left: 0; margin-bottom: 0; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" style="margin-top: 2px;">
                        Remember Me
                    </label>
                    <a href="#forgotModal" data-toggle="modal" class="text-primary text-semibold" style="font-size: 12px; text-decoration: none;">
                        Forgot Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-auth-submit">
                    <i class="icon-enter position-left"></i> Sign In to Super Admin
                </button>
            </form>

            <!-- Portal Switch Link -->
            <div class="auth-footer" style="padding-top: 16px; border-top: 1px solid #f1f5f9; margin-top: 18px;">
                <span>Organization Member?</span>
                <a href="<?= site_url('org/login') ?>">Go to Organization Portal &rarr;</a>
            </div>
        </div>

        <div class="text-center text-muted" style="font-size: 11.5px; margin-top: 18px;">
            &copy; <?= date('Y') ?> Universal Membership Management SaaS &bull; Enterprise Tenancy
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div id="forgotModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <div class="modal-header bg-slate-800 text-white" style="padding: 16px 20px;">
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    <h5 class="modal-title text-semibold"><i class="icon-lock position-left"></i> Password Recovery</h5>
                </div>
                <form action="<?= site_url('forgot-password') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-body" style="padding: 20px;">
                        <p class="text-muted text-size-small" style="line-height: 1.5; margin-bottom: 15px;">
                            Enter your registered email address. Password recovery instructions will be sent securely.
                        </p>
                        <div class="form-group has-feedback has-feedback-left" style="margin-bottom: 0;">
                            <input type="email" name="email" class="form-control input-lg" placeholder="superadmin@devcompany.com" required style="border-radius: 8px;">
                            <div class="form-control-feedback">
                                <i class="icon-mail5 text-muted"></i>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 6px;">Cancel</button>
                        <button type="submit" class="btn btn-primary text-semibold" style="border-radius: 6px;"><i class="icon-paperplane position-left"></i> Send Reset Link</button>
                    </div>
                </form>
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

            $('#togglePasswordBtn').on('click', function(e) {
                e.preventDefault();
                var input = $('#adminPasswordInput');
                var icon = $('#toggleEyeIcon');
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
