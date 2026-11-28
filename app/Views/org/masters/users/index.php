<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-users"></i> Organization Users Master</h1>
        <p>Manage accounts for organization administrators, staff, committee members, and assign custom roles.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/masters/users/create') ?>" class="sw-btn-primary">
            <i class="icon-user-plus"></i> Add User
        </a>
    </div>
</div>

<!-- Modern Filter Toolbar Card -->
<div class="sw-filter-card">
    <form action="<?= site_url('org/masters/users') ?>" method="GET" class="sw-filter-grid">
        <div class="sw-search-group">
            <input type="text" name="search" class="sw-input" placeholder="Search by name, username, email or mobile..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>

        <div>
            <select name="role_id" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Roles --</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ((int)($filters['role_id'] ?? 0) === (int)$r['id']) ? 'selected' : '' ?>>
                        <?= esc($r['role_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="status" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Status --</option>
                <option value="active" <?= (($filters['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active Only</option>
                <option value="inactive" <?= (($filters['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive Only</option>
            </select>
        </div>

        <button type="submit" class="sw-btn-primary"><i class="icon-filter3"></i> Filter</button>
        <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['role_id'])): ?>
            <a href="<?= site_url('org/masters/users') ?>" class="sw-btn-secondary"><i class="icon-reset"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Modern Data Table Card -->
<div class="sw-table-card">
    <div class="sw-table-header">
        <div class="sw-table-title">
            <i class="icon-table2" style="margin-right: 6px;"></i> Users Directory
        </div>
        <div class="sw-table-info">
            Total records: <strong><?= count($users) ?></strong>
        </div>
    </div>

    <div class="sw-table-responsive">
        <table class="sw-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">#</th>
                    <th style="width: 240px;">User & Login ID</th>
                    <th>Contact Information</th>
                    <th style="width: 170px;">Assigned Role</th>
                    <th style="width: 120px;">Blood Group</th>
                    <th style="width: 110px;">Status</th>
                    <th class="text-center" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding: 40px;">
                            <i class="icon-users icon-3x display-block" style="margin-bottom: 10px;"></i>
                            <h6 class="no-margin text-semibold">No Users Found</h6>
                            <p class="text-size-small" style="margin-top: 5px;">Register staff and committee members for your organization.</p>
                            <a href="<?= site_url('org/masters/users/create') ?>" class="sw-btn-primary" style="margin-top: 10px;">
                                <i class="icon-user-plus"></i> Add First User
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $idx = 1; foreach ($users as $u): ?>
                        <tr>
                            <!-- Row Index -->
                            <td class="text-center text-muted" style="font-weight: 500;"><?= $idx++ ?></td>

                            <!-- User Name & Username -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                        <?= strtoupper(substr($u['full_name'] ?: $u['username'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div>
                                            <a href="<?= site_url('org/masters/users/edit/' . $u['id']) ?>" class="text-semibold text-default" style="font-size: 13.5px; text-decoration: none;">
                                                <?= esc($u['full_name'] ?: $u['username']) ?>
                                            </a>
                                            <?php if ((int)$u['id'] === (int)($user['id'] ?? 0)): ?>
                                                <span class="label label-primary" style="font-size: 10px; padding: 1px 6px; margin-left: 4px; vertical-align: middle;">You</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 12px; margin-top: 2px;">
                                            <i class="icon-user-check text-muted" style="font-size: 11px;"></i> <?= esc($u['username']) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact Info -->
                            <td>
                                <div style="font-size: 12.5px;">
                                    <div><i class="icon-mail5 text-muted" style="font-size: 11px; margin-right: 4px;"></i> <?= esc($u['email']) ?></div>
                                    <?php if (!empty($u['mobile'])): ?>
                                        <div class="text-muted" style="margin-top: 2px;"><i class="icon-phone text-muted" style="font-size: 11px; margin-right: 4px;"></i> <?= esc($u['mobile']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Role -->
                            <td>
                                <?php if (!empty($u['role_name'])): ?>
                                    <span class="label bg-indigo-50 text-indigo-700" style="font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 6px; border: 1px solid #c7d2fe;">
                                        <i class="icon-shield-check position-left" style="font-size: 11px;"></i>
                                        <?= esc($u['role_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="label label-default" style="font-size: 11px; padding: 3px 8px;">
                                        <?= esc(ucfirst(str_replace('_', ' ', $u['role']))) ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Blood Group -->
                            <td>
                                <?php if (!empty($u['blood_group_name'])): ?>
                                    <span class="label bg-rose-50 text-danger" style="font-size: 12px; font-weight: 600; padding: 4px 8px; border-radius: 6px; border: 1px solid #fecdd3;">
                                        <i class="icon-droplet position-left" style="font-size: 11px;"></i>
                                        <?= esc($u['blood_group_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted" style="font-size: 12px;">--</span>
                                <?php endif; ?>
                            </td>

                            <!-- Status -->
                            <td>
                                <?php if ($u['status'] === 'active'): ?>
                                    <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
                                <?php else: ?>
                                    <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <div class="sw-action-buttons">
                                    <!-- Edit Link to dedicated edit page -->
                                    <a href="<?= site_url('org/masters/users/edit/' . $u['id']) ?>" 
                                       class="sw-icon-btn edit" 
                                       title="Edit User">
                                        <i class="icon-pencil7"></i>
                                    </a>

                                    <!-- Toggle Status (Disabled for self) -->
                                    <?php if ((int)$u['id'] !== (int)($user['id'] ?? 0)): ?>
                                        <?php if ($u['status'] === 'active'): ?>
                                            <a href="<?= site_url('org/masters/users/toggle-status/' . $u['id']) ?>" 
                                               class="sw-icon-btn wastage btn-toggle-status" 
                                               data-action="deactivate"
                                               data-name="<?= esc($u['username']) ?>"
                                               title="Deactivate User">
                                                <i class="icon-blocked"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= site_url('org/masters/users/toggle-status/' . $u['id']) ?>" 
                                               class="sw-icon-btn customer btn-toggle-status" 
                                               data-action="activate"
                                               data-name="<?= esc($u['username']) ?>"
                                               title="Activate User">
                                                <i class="icon-checkmark4"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Confirm Status Change -->
<div id="toggleStatusModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <div class="modal-header" id="toggleModalHeader" style="padding: 16px 20px;">
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                <h5 class="modal-title text-white" style="font-weight: 600; font-size: 15.5px; margin: 0;">
                    <i id="toggleModalTitleIcon" class="icon-warning22 position-left"></i>
                    <span id="toggleModalTitleText">Confirm Action</span>
                </h5>
            </div>
            <div class="modal-body text-center" style="padding: 24px 20px;">
                <div id="toggleModalIconCircle" style="width: 58px; height: 58px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 15px auto;">
                    <i id="toggleModalBigIcon" class="icon-blocked"></i>
                </div>
                <h5 class="text-semibold no-margin" id="toggleModalHeading">Deactivate User Account?</h5>
                <p class="text-size-small text-muted" id="toggleModalMessage" style="margin-top: 10px; margin-bottom: 0; line-height: 1.5;">
                    Are you sure you want to deactivate this user account?
                </p>
            </div>
            <div class="modal-footer" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px;">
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
    $('.btn-toggle-status').on('click', function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        var action = $(this).data('action');
        var name = $(this).data('name');

        if (action === 'deactivate') {
            $('#toggleModalHeader').removeClass('bg-success').addClass('bg-danger');
            $('#toggleModalTitleIcon').removeClass('icon-checkmark4').addClass('icon-warning22');
            $('#toggleModalTitleText').text('Deactivate User');
            $('#toggleModalIconCircle').css({ 'background': '#fee2e2', 'color': '#dc2626' });
            $('#toggleModalBigIcon').removeClass('icon-checkmark4').addClass('icon-blocked');
            $('#toggleModalHeading').text('Deactivate User?');
            $('#toggleModalMessage').html("Are you sure you want to DEACTIVATE <strong>" + name + "</strong>?<br><span class='text-danger'>The user will immediately be blocked from logging in.</span>");
            $('#toggleModalConfirmBtn').removeClass('btn-success').addClass('btn-danger').attr('href', href);
            $('#toggleModalBtnText').text('Yes, Deactivate');
        } else {
            $('#toggleModalHeader').removeClass('bg-danger').addClass('bg-success');
            $('#toggleModalTitleIcon').removeClass('icon-warning22').addClass('icon-checkmark4');
            $('#toggleModalTitleText').text('Activate User');
            $('#toggleModalIconCircle').css({ 'background': '#dcfce7', 'color': '#16a34a' });
            $('#toggleModalBigIcon').removeClass('icon-blocked').addClass('icon-checkmark4');
            $('#toggleModalHeading').text('Activate User?');
            $('#toggleModalMessage').html("Are you sure you want to ACTIVATE <strong>" + name + "</strong>?<br><span class='text-success'>The user will be able to log in to the portal.</span>");
            $('#toggleModalConfirmBtn').removeClass('btn-danger').addClass('btn-success').attr('href', href);
            $('#toggleModalBtnText').text('Yes, Activate');
        }

        $('#toggleStatusModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>
