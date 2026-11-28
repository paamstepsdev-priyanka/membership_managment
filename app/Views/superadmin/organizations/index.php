<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-office"></i> Organization Management</h1>
        <p>Create, monitor, configure, and manage organizations (Trusts, Mandals, Societies, Associations).</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/organizations/create') ?>" class="sw-btn-primary">
            <i class="icon-plus3"></i> Add New Organization
        </a>
    </div>
</div>

<!-- Modern Filter Toolbar Card -->
<div class="sw-filter-card">
    <form action="<?= site_url('admin/organizations') ?>" method="GET" class="sw-filter-grid" id="filterForm">
        <div class="sw-search-group">
            <input type="text" name="search" class="sw-input" placeholder="Search by name, code, email, mobile..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>

        <div>
            <select name="type" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Types --</option>
                <?php foreach (($types ?? \App\Models\OrganizationModel::getOrganizationTypes()) as $t): ?>
                    <option value="<?= esc($t) ?>" <?= (($filters['type'] ?? '') === $t) ? 'selected' : '' ?>><?= esc($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="status" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Status --</option>
                <option value="active" <?= (($filters['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= (($filters['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

        <button type="submit" class="sw-btn-primary"><i class="icon-filter3"></i> Filter</button>
        <?php if (!empty($filters['search']) || !empty($filters['type']) || !empty($filters['status'])): ?>
            <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary"><i class="icon-reset"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Modern Organizations Data Table Card -->
<div class="sw-table-card">
    <div class="sw-table-header">
        <div class="sw-table-title">
            <i class="icon-table2" style="margin-right: 6px;"></i> Registered Organizations
        </div>
        <div class="sw-table-info">
            Total filtered: <strong><?= count($organizations) ?></strong>
        </div>
    </div>

    <div class="sw-table-responsive">
        <table class="sw-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">Logo</th>
                    <th style="width: 150px; white-space: nowrap;">Org Code</th>
                    <th>Organization Details</th>
                    <th>Type</th>
                    <th>Owner / Contact</th>
                    <th style="width: 110px;">Status</th>
                    <th class="text-center" style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($organizations)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding: 40px;">
                            <i class="icon-office icon-3x display-block" style="margin-bottom: 10px;"></i>
                            <h6 class="no-margin text-semibold">No Organizations Found</h6>
                            <p class="text-size-small" style="margin-top: 5px;">Try adjusting your search criteria or register a new organization.</p>
                            <a href="<?= site_url('admin/organizations/create') ?>" class="sw-btn-primary" style="margin-top: 10px;">
                                <i class="icon-plus3"></i> Register First Organization
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($organizations as $org): ?>
                        <tr>
                            <!-- Logo / Avatar -->
                            <td class="text-center">
                                <?php if (!empty($org['logo'])): ?>
                                    <img src="<?= base_url('uploads/logos/' . esc($org['logo'])) ?>" alt="Logo" style="width: 38px; height: 38px; object-fit: contain; border-radius: 6px; border: 1px solid #e2e8f0; background: #fff;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='block';">
                                    <div class="img-circle bg-slate-100 text-primary text-semibold" style="display: none; width: 38px; height: 38px; line-height: 38px; text-align: center; border: 1px solid #cbd5e1; font-size: 14px; margin: 0 auto;">
                                        <?= strtoupper(substr($org['organization_name'], 0, 1)) ?>
                                    </div>
                                <?php else: ?>
                                    <div class="img-circle bg-slate-100 text-primary text-semibold" style="width: 38px; height: 38px; line-height: 38px; text-align: center; border: 1px solid #cbd5e1; font-size: 14px; margin: 0 auto;">
                                        <?= strtoupper(substr($org['organization_name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- Org Code -->
                            <td style="white-space: nowrap;">
                                <span class="sw-pill-badge" style="font-family: monospace; font-size: 11px; background: #f1f5f9; color: #1e293b; border: 1px solid #e2e8f0; white-space: nowrap;">
                                    <?= esc($org['organization_code']) ?>
                                </span>
                            </td>

                            <!-- Organization Name -->
                            <td>
                                <a href="<?= site_url('admin/organizations/view/' . $org['id']) ?>" class="text-semibold text-default" style="font-size: 13.5px;">
                                    <?= esc($org['organization_name']) ?>
                                </a>
                                <div class="text-muted text-size-mini" style="margin-top: 2px;">
                                    <i class="icon-location4 text-size-mini"></i> <?= esc(substr($org['address'], 0, 45)) ?><?= (strlen($org['address']) > 45) ? '...' : '' ?>
                                </div>
                            </td>

                            <!-- Type -->
                            <td>
                                <span class="sw-pill-badge customer"><?= esc($org['organization_type']) ?></span>
                            </td>

                            <!-- Owner & Contact -->
                            <td>
                                <div class="text-semibold"><?= esc($org['owner_name']) ?></div>
                                <div class="text-muted text-size-mini">
                                    <i class="icon-phone2 text-size-mini"></i> <?= esc($org['mobile']) ?>
                                </div>
                                <div class="text-muted text-size-mini">
                                    <i class="icon-mail5 text-size-mini"></i> <?= esc($org['email']) ?>
                                </div>
                            </td>

                            <!-- Status -->
                            <td>
                                <?php if ($org['status'] === 'active'): ?>
                                    <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
                                <?php else: ?>
                                    <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                                <?php endif; ?>
                            </td>

                            <!-- Modern Action Icon Buttons -->
                            <td class="text-center">
                                <div class="sw-action-buttons">
                                    <!-- View Details -->
                                    <a href="<?= site_url('admin/organizations/view/' . $org['id']) ?>" class="sw-icon-btn" title="View Full Details">
                                        <i class="icon-eye"></i>
                                    </a>

                                    <!-- Edit -->
                                    <a href="<?= site_url('admin/organizations/edit/' . $org['id']) ?>" class="sw-icon-btn edit" title="Edit Organization">
                                        <i class="icon-pencil7"></i>
                                    </a>

                                    <!-- Reset Password -->
                                    <button type="button" class="sw-icon-btn wastage btn-reset-pw" data-id="<?= $org['id'] ?>" data-name="<?= esc($org['organization_name']) ?>" data-user="<?= esc($org['admin_username'] ?? '') ?>" title="Reset Admin Password">
                                        <i class="icon-key"></i>
                                    </button>

                                    <!-- Toggle Status (Activate / Deactivate) -->
                                    <?php if ($org['status'] === 'active'): ?>
                                        <a href="<?= site_url('admin/organizations/toggle-status/' . $org['id']) ?>" class="sw-icon-btn toggle-deactivate btn-toggle-status" data-name="<?= esc($org['organization_name']) ?>" data-action="deactivate" title="Deactivate Organization">
                                            <i class="icon-cross2"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= site_url('admin/organizations/toggle-status/' . $org['id']) ?>" class="sw-icon-btn toggle-activate btn-toggle-status" data-name="<?= esc($org['organization_name']) ?>" data-action="activate" title="Activate Organization">
                                            <i class="icon-checkmark4"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modern Table Footer & Pagination -->
    <div class="sw-table-footer">
        <div class="sw-table-info">
            Showing registered organization records
        </div>
        <div>
            <?= $pager->links('orgs', 'default_full') ?>
        </div>
    </div>
</div>

<!-- Modal: Set / Manage Organization Admin Credentials -->
<div id="resetPasswordModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 480px; margin: 50px auto;">
        <div class="modal-content" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
            <div class="modal-header bg-slate-800 text-white" style="padding: 16px 22px;">
                <button type="button" class="close text-white" data-dismiss="modal" style="opacity: 0.8; font-size: 22px;">&times;</button>
                <h5 class="modal-title text-white" style="font-weight: 600; font-size: 15.5px; margin: 0;">
                    <i class="icon-key position-left" style="color: #f59e0b; margin-right: 6px;"></i> Set Admin Login ID & Password
                </h5>
            </div>
            <form id="resetPasswordForm" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body" style="padding: 22px;">
                    <!-- Organization Summary Box -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px;">
                        <div class="text-size-mini text-muted text-uppercase" style="letter-spacing: 0.5px; font-weight: 600; margin-bottom: 2px;">Organization</div>
                        <div class="text-semibold text-primary" style="font-size: 14px; word-break: break-word;" id="resetOrgName">Organization Name</div>
                    </div>

                    <!-- Admin Login ID / Username Input -->
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="control-label text-semibold" style="font-size: 13px;">Organization Login ID / Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-user"></i></span>
                            <input type="text" name="admin_username" id="resetAdminUserInput" class="form-control" placeholder="e.g. Association or aima_admin" required minlength="3" maxlength="100">
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="control-label text-semibold" style="font-size: 13px;">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-lock2"></i></span>
                            <input type="password" name="new_password" id="resetNewPwInput" class="form-control" placeholder="Minimum 6 characters" required minlength="6">
                            <span class="input-group-btn">
                                <button class="btn btn-default toggle-pw-btn" type="button" data-target="#resetNewPwInput" title="Show / Hide Password">
                                    <i class="icon-eye text-muted"></i>
                                </button>
                            </span>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label text-semibold" style="font-size: 13px;">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-shield-check"></i></span>
                            <input type="password" name="confirm_password" id="resetConfirmPwInput" class="form-control" placeholder="Re-enter new password" required minlength="6">
                            <span class="input-group-btn">
                                <button class="btn btn-default toggle-pw-btn" type="button" data-target="#resetConfirmPwInput" title="Show / Hide Password">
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
<!-- Modal: Confirm Activate / Deactivate Organization -->
<div id="toggleStatusModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header" id="toggleModalHeader">
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                <h5 class="modal-title text-white">
                    <i id="toggleModalTitleIcon" class="icon-warning22 position-left"></i>
                    <span id="toggleModalTitleText">Confirm Action</span>
                </h5>
            </div>
            <div class="modal-body text-center" style="padding: 24px 20px;">
                <div id="toggleModalIconCircle" style="width: 58px; height: 58px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 15px auto;">
                    <i id="toggleModalBigIcon" class="icon-blocked"></i>
                </div>
                <h5 class="text-semibold no-margin" id="toggleModalHeading">Deactivate Organization?</h5>
                <p class="text-size-small text-muted" id="toggleModalMessage" style="margin-top: 10px; margin-bottom: 0; line-height: 1.5;">
                    Are you sure you want to change this organization's status?
                </p>
            </div>
            <div class="modal-footer" style="padding: 12px 20px; background: #f8fafc;">
                <button type="button" class="btn btn-default text-semibold" data-dismiss="modal">Cancel</button>
                <a href="#" id="toggleModalConfirmBtn" class="btn text-semibold">
                    <i class="icon-check position-left"></i> <span id="toggleModalBtnText">Confirm</span>
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
$(document).ready(function() {
    // Reset / Set Credentials Modal Trigger
    $('.btn-reset-pw').on('click', function() {
        var orgId = $(this).data('id');
        var orgName = $(this).data('name');
        var adminUser = $(this).data('user') || '';

        $('#resetOrgName').text(orgName);
        $('#resetAdminUserInput').val(adminUser);
        $('#resetPasswordForm').attr('action', '<?= site_url('admin/organizations/reset-password') ?>/' + orgId);
        $('#resetNewPwInput').val('');
        $('#resetConfirmPwInput').val('');
        $('#resetPasswordModal').modal('show');
    });

    // Toggle Show / Hide Password in Modals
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

    // Modern Modal Confirmation for Activate / Deactivate
    $('.btn-toggle-status').on('click', function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        var action = $(this).data('action');
        var name = $(this).data('name');

        if (action === 'deactivate') {
            $('#toggleModalHeader').removeClass('bg-success').addClass('bg-danger');
            $('#toggleModalTitleIcon').removeClass('icon-checkmark4').addClass('icon-warning22');
            $('#toggleModalTitleText').text('Deactivate Organization');
            $('#toggleModalIconCircle').css({ 'background': '#fee2e2', 'color': '#dc2626' });
            $('#toggleModalBigIcon').removeClass('icon-checkmark4').addClass('icon-blocked');
            $('#toggleModalHeading').text('Deactivate Organization?');
            $('#toggleModalMessage').html("Are you sure you want to DEACTIVATE <strong>" + name + "</strong>?<br><span class='text-danger'>Their organization users will be blocked from logging in.</span>");
            $('#toggleModalConfirmBtn').removeClass('btn-success').addClass('btn-danger').attr('href', href);
            $('#toggleModalBtnText').text('Yes, Deactivate');
        } else {
            $('#toggleModalHeader').removeClass('bg-danger').addClass('bg-success');
            $('#toggleModalTitleIcon').removeClass('icon-warning22').addClass('icon-checkmark4');
            $('#toggleModalTitleText').text('Activate Organization');
            $('#toggleModalIconCircle').css({ 'background': '#dcfce7', 'color': '#16a34a' });
            $('#toggleModalBigIcon').removeClass('icon-blocked').addClass('icon-checkmark4');
            $('#toggleModalHeading').text('Activate Organization?');
            $('#toggleModalMessage').html("Are you sure you want to ACTIVATE <strong>" + name + "</strong>?<br><span class='text-success'>Their organization users will regain login access.</span>");
            $('#toggleModalConfirmBtn').removeClass('btn-danger').addClass('btn-success').attr('href', href);
            $('#toggleModalBtnText').text('Yes, Activate');
        }

        $('#toggleStatusModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>

