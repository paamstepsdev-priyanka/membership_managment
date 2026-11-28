<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-office"></i> <?= esc($org['organization_name']) ?></h1>
        <p>
            Organization Code: <strong style="font-family: monospace;"><?= esc($org['organization_code']) ?></strong> &bull;
            Type: <strong><?= esc($org['organization_type']) ?></strong> &bull;
            Status:
            <?php if ($org['status'] === 'active'): ?>
                <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
            <?php else: ?>
                <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
            <?php endif; ?>
        </p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to List
        </a>
        <a href="<?= site_url('admin/organizations/edit/' . $org['id']) ?>" class="sw-btn-primary">
            <i class="icon-pencil7"></i> Edit Organization
        </a>
    </div>
</div>

<div class="row">
    <!-- Left Column: Details -->
    <div class="col-lg-8">
        <!-- Overview Card -->
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-info22" style="margin-right: 6px;"></i> Organization Profile & Legal Details
                </div>
            </div>
            <div style="padding: 22px;">
                <table class="table table-bordered text-size-small no-margin">
                    <tbody>
                        <tr>
                            <td class="bg-slate-50 text-semibold" style="width: 25%;">Organization Name</td>
                            <td style="width: 75%; font-size: 14px; font-weight: 600; color: #0f172a;"><?= esc($org['organization_name']) ?></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Classification Type</td>
                            <td><span class="sw-pill-badge customer"><?= esc($org['organization_type']) ?></span></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Organization Code</td>
                            <td><span class="sw-pill-badge" style="font-family: monospace; background: #f1f5f9; color: #1e293b;"><?= esc($org['organization_code']) ?></span></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Organization ID</td>
                            <td><code>#<?= esc($org['id']) ?></code></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Registration Number</td>
                            <td><?= esc($org['registration_number'] ?: 'Not specified') ?></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">PAN Number</td>
                            <td><?= esc($org['pan_number'] ?: 'Not specified') ?></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Account Status</td>
                            <td>
                                <?php if ($org['status'] === 'active'): ?>
                                    <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
                                <?php else: ?>
                                    <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Created Date</td>
                            <td><?= date('d F Y, H:i A', strtotime($org['created_at'])) ?></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Last Updated</td>
                            <td><?= !empty($org['updated_at']) ? date('d F Y, H:i A', strtotime($org['updated_at'])) : 'N/A' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Contact & Address Card -->
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-address-book" style="margin-right: 6px;"></i> Contact & Address Information
                </div>
            </div>
            <div style="padding: 22px;">
                <table class="table table-bordered text-size-small no-margin">
                    <tbody>
                        <tr>
                            <td class="bg-slate-50 text-semibold" style="width: 25%;">Owner / Trustee / Contact</td>
                            <td style="width: 75%; font-weight: 600;"><?= esc($org['owner_name']) ?></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Mobile Number</td>
                            <td><a href="tel:<?= esc($org['mobile']) ?>"><i class="icon-phone2 position-left text-muted"></i> <?= esc($org['mobile']) ?></a></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Email Address</td>
                            <td><a href="mailto:<?= esc($org['email']) ?>"><i class="icon-mail5 position-left text-muted"></i> <?= esc($org['email']) ?></a></td>
                        </tr>
                        <tr>
                            <td class="bg-slate-50 text-semibold">Registered Address</td>
                            <td><?= nl2br(esc($org['address'])) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Logo & Admin Login Credentials -->
    <div class="col-lg-4">
        <!-- Logo Display Card -->
        <div class="sw-table-card text-center" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-image2" style="margin-right: 6px;"></i> Organization Branding
                </div>
            </div>
            <div style="padding: 25px 20px;">
                <?php if (!empty($org['logo'])): ?>
                    <img src="<?= base_url('uploads/logos/' . esc($org['logo'])) ?>" alt="Logo" style="max-width: 140px; max-height: 140px; border-radius: 8px; border: 1px solid #e2e8f0; padding: 4px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); background: #fff;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div class="img-circle bg-slate-100 text-primary text-semibold" style="display: none; width: 80px; height: 80px; line-height: 80px; font-size: 32px; margin: 0 auto; border: 2px solid #cbd5e1;">
                        <?= strtoupper(substr($org['organization_name'], 0, 1)) ?>
                    </div>
                <?php else: ?>
                    <div class="img-circle bg-slate-100 text-primary text-semibold" style="width: 80px; height: 80px; line-height: 80px; font-size: 32px; margin: 0 auto; border: 2px solid #cbd5e1;">
                        <?= strtoupper(substr($org['organization_name'], 0, 1)) ?>
                    </div>
                    <p class="text-muted text-size-small" style="margin-top: 10px;">No custom logo uploaded.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Administrative Account Card -->
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-key text-success" style="margin-right: 6px;"></i> Admin User Account
                </div>
            </div>
            <div style="padding: 22px;">
                <div class="form-group">
                    <label class="control-label text-muted text-size-mini text-uppercase">Admin Login ID</label>
                    <div class="text-semibold text-size-base" style="font-family: monospace; color: #0f172a;">
                        <i class="icon-user text-muted position-left"></i> <?= esc($org['admin_username'] ?? 'Not found') ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label text-muted text-size-mini text-uppercase">Notification Email</label>
                    <div class="text-size-small">
                        <i class="icon-mail5 text-muted position-left"></i> <?= esc($org['admin_email'] ?? $org['email']) ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label text-muted text-size-mini text-uppercase">Last Login</label>
                    <div class="text-size-small text-muted">
                        <i class="icon-history text-muted position-left"></i>
                        <?= !empty($org['last_login_at']) ? date('d M Y, H:i', strtotime($org['last_login_at'])) : 'Never logged in yet' ?>
                    </div>
                </div>

                <hr style="margin: 18px 0; border-top: 1px solid #e2e8f0;">

                <button type="button" class="sw-btn-secondary" style="width: 100%; justify-content: center; padding: 9px 16px;" data-toggle="modal" data-target="#resetViewPwModal">
                    <i class="icon-key text-warning"></i> Reset Admin Password
                </button>

                <!-- Toggle Status Button -->
                <?php if ($org['status'] === 'active'): ?>
                    <button type="button" class="btn btn-danger btn-block text-semibold" style="margin-top: 10px; border-radius: 6px; padding: 9px 16px;" data-toggle="modal" data-target="#toggleStatusViewModal">
                        <i class="icon-blocked position-left"></i> Deactivate Organization
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-success btn-block text-semibold" style="margin-top: 10px; border-radius: 6px; padding: 9px 16px;" data-toggle="modal" data-target="#toggleStatusViewModal">
                        <i class="icon-checkmark4 position-left"></i> Activate Organization
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Confirm Status Change from View page -->
<div id="toggleStatusViewModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header <?= ($org['status'] === 'active') ? 'bg-danger' : 'bg-success' ?>">
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                <h5 class="modal-title text-white">
                    <i class="<?= ($org['status'] === 'active') ? 'icon-warning22' : 'icon-checkmark4' ?> position-left"></i>
                    <?= ($org['status'] === 'active') ? 'Deactivate Organization' : 'Activate Organization' ?>
                </h5>
            </div>
            <div class="modal-body text-center" style="padding: 24px 20px;">
                <div style="width: 58px; height: 58px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 15px auto; background: <?= ($org['status'] === 'active') ? '#fee2e2' : '#dcfce7' ?>; color: <?= ($org['status'] === 'active') ? '#dc2626' : '#16a34a' ?>;">
                    <i class="<?= ($org['status'] === 'active') ? 'icon-blocked' : 'icon-checkmark4' ?>"></i>
                </div>
                <h5 class="text-semibold no-margin">
                    <?= ($org['status'] === 'active') ? 'Deactivate Organization?' : 'Activate Organization?' ?>
                </h5>
                <p class="text-size-small text-muted" style="margin-top: 10px; margin-bottom: 0; line-height: 1.5;">
                    <?php if ($org['status'] === 'active'): ?>
                        Are you sure you want to DEACTIVATE <strong><?= esc($org['organization_name']) ?></strong>?<br>
                        <span class="text-danger">Their organization users will be blocked from logging in.</span>
                    <?php else: ?>
                        Are you sure you want to ACTIVATE <strong><?= esc($org['organization_name']) ?></strong>?<br>
                        <span class="text-success">Their organization users will regain login access.</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="modal-footer" style="padding: 12px 20px; background: #f8fafc;">
                <button type="button" class="btn btn-default text-semibold" data-dismiss="modal">Cancel</button>
                <a href="<?= site_url('admin/organizations/toggle-status/' . $org['id']) ?>" class="btn <?= ($org['status'] === 'active') ? 'btn-danger' : 'btn-success' ?> text-semibold">
                    <i class="icon-check position-left"></i> Yes, <?= ($org['status'] === 'active') ? 'Deactivate' : 'Activate' ?>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Set / Manage Credentials from View page -->
<div id="resetViewPwModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px; margin: 50px auto;">
        <div class="modal-content" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
            <div class="modal-header bg-slate-800 text-white" style="padding: 16px 22px;">
                <button type="button" class="close text-white" data-dismiss="modal" style="opacity: 0.8; font-size: 22px;">&times;</button>
                <h5 class="modal-title text-white" style="font-weight: 600; font-size: 15.5px; margin: 0;">
                    <i class="icon-key position-left" style="color: #f59e0b; margin-right: 6px;"></i> Set Admin Login ID & Password
                </h5>
            </div>
            <form action="<?= site_url('admin/organizations/reset-password/' . $org['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body" style="padding: 22px;">
                    <!-- Organization Summary Box -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px;">
                        <div class="text-size-mini text-muted text-uppercase" style="letter-spacing: 0.5px; font-weight: 600; margin-bottom: 2px;">Organization</div>
                        <div class="text-semibold text-primary" style="font-size: 14px; word-break: break-word;"><?= esc($org['organization_name']) ?></div>
                    </div>

                    <!-- Admin Login ID / Username Input -->
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="control-label text-semibold" style="font-size: 13px;">Organization Login ID / Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-user"></i></span>
                            <input type="text" name="admin_username" class="form-control" value="<?= esc($org['admin_username'] ?? '') ?>" placeholder="e.g. Association or aima_admin" required minlength="3" maxlength="100">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="control-label text-semibold" style="font-size: 13px;">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-lock2"></i></span>
                            <input type="password" name="new_password" id="viewNewPwInput" class="form-control" placeholder="Minimum 6 characters" required minlength="6">
                            <span class="input-group-btn">
                                <button class="btn btn-default toggle-pw-btn" type="button" data-target="#viewNewPwInput" title="Show / Hide Password">
                                    <i class="icon-eye text-muted"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label text-semibold" style="font-size: 13px;">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-shield-check"></i></span>
                            <input type="password" name="confirm_password" id="viewConfirmPwInput" class="form-control" placeholder="Re-enter new password" required minlength="6">
                            <span class="input-group-btn">
                                <button class="btn btn-default toggle-pw-btn" type="button" data-target="#viewConfirmPwInput" title="Show / Hide Password">
                                    <i class="icon-eye text-muted"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 12px 22px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button" class="btn btn-default text-semibold" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="sw-btn-primary" style="font-weight: 600;"><i class="icon-check"></i> Save Credentials</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
$(document).ready(function() {
    $('.toggle-pw-btn').on('click', function() {
        var targetId = $(this).data('target');
        var input = $(targetId);
        var icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('icon-eye').addClass('icon-eye-blocked');
        } else {
            input.attr('type', 'password');
            icon.removeClass('icon-eye-blocked').addClass('icon-eye');
        }
    });
});
</script>
<?= $this->endSection() ?>

