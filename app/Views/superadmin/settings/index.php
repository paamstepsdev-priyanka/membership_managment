<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-cog3"></i> Platform Settings & Super Admin Profile</h1>
        <p>Developer platform configurations, system environment status, and administrator security credentials.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/dashboard') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Dashboard
        </a>
    </div>
</div>

<div class="row">
    <!-- Super Admin Profile & Password -->
    <div class="col-lg-6">
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-user-lock" style="margin-right: 6px;"></i> Super Admin Account Security
                </div>
            </div>
            <div style="padding: 24px 28px;">
                <form action="<?= site_url('admin/settings/profile') ?>" method="POST" autocomplete="off">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label text-semibold">Username</label>
                                <input type="text" class="form-control" value="<?= esc($user['username']) ?>" readonly style="font-family: monospace; background: #f8fafc;">
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label text-semibold">Developer Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? $user['email']) ?>" required>
                                <?= field_error('email') ?>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label text-semibold">Contact Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="<?= esc(old('mobile') ?? $user['mobile']) ?>" placeholder="e.g. 9876543210">
                                <?= field_error('mobile') ?>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label text-semibold">New Password (optional)</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current" minlength="6">
                                <?= field_error('new_password') ?>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="control-label text-semibold">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password" minlength="6">
                                <?= field_error('confirm_password') ?>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Buttons inside the same card aligned to right -->
                    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                        <button type="submit" class="sw-btn-primary">
                            <i class="icon-check"></i> Save Profile Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Platform Environment Info -->
    <div class="col-lg-6">
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-server" style="margin-right: 6px;"></i> Organization-Based Architecture Status
                </div>
            </div>
            <div style="padding: 22px;">
                <table class="table table-bordered text-size-small no-margin">
                    <tbody>
                        <tr>
                            <td class="bg-slate-50 text-semibold" style="width: 40%;">Application Name</td>
                            <td class="text-semibold">Universal Membership SaaS (UMCMS)</td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Architecture Phase</td>
                            <td><span class="sw-pill-badge active">Phase 1: Organization-Based Multi-Entity Architecture</span></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Framework Version</td>
                            <td>CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">PHP Environment</td>
                            <td>PHP <?= phpversion() ?> (<?= PHP_SAPI ?>)</td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Database Driver</td>
                            <td>MySQLi (Database: <code>membership-management</code>)</td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Multi-Tenancy Mode</td>
                            <td><span class="text-success text-semibold"><i class="icon-check"></i> Organization Isolated</span></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Legacy sys_tenants Status</td>
                            <td><span class="text-danger text-semibold"><i class="icon-cross2"></i> Completely Removed</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
