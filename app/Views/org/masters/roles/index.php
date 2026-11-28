<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-shield-check"></i> User Role Master</h1>
        <p>Define custom organizational roles and access designations for your committee, staff, and users.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/masters/roles/create') ?>" class="sw-btn-primary">
            <i class="icon-plus3"></i> Create Role
        </a>
    </div>
</div>

<!-- Modern Filter Toolbar Card -->
<div class="sw-filter-card">
    <form action="<?= site_url('org/masters/roles') ?>" method="GET" class="sw-filter-grid">
        <div class="sw-search-group">
            <input type="text" name="search" class="sw-input" placeholder="Search roles by title (e.g. Manager, Secretary)..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>

        <div>
            <select name="status" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Status --</option>
                <option value="active" <?= (($filters['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active Only</option>
                <option value="inactive" <?= (($filters['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive Only</option>
            </select>
        </div>

        <button type="submit" class="sw-btn-primary"><i class="icon-filter3"></i> Filter</button>
        <?php if (!empty($filters['search']) || !empty($filters['status'])): ?>
            <a href="<?= site_url('org/masters/roles') ?>" class="sw-btn-secondary"><i class="icon-reset"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Modern Data Table Card -->
<div class="sw-table-card">
    <div class="sw-table-header">
        <div class="sw-table-title">
            <i class="icon-table2" style="margin-right: 6px;"></i> Roles Directory
        </div>
        <div class="sw-table-info">
            Total records: <strong><?= count($roles) ?></strong>
        </div>
    </div>

    <div class="sw-table-responsive">
        <table class="sw-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">#</th>
                    <th style="width: 220px;">Role Designation</th>
                    <th>Description</th>
                    <th style="width: 140px; text-align: center;">Assigned Users</th>
                    <th style="width: 120px;">Status</th>
                    <th class="text-center" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($roles)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: 40px;">
                            <i class="icon-shield-check icon-3x display-block" style="margin-bottom: 10px;"></i>
                            <h6 class="no-margin text-semibold">No Roles Found</h6>
                            <p class="text-size-small" style="margin-top: 5px;">Create custom roles to assign to your organization members and staff.</p>
                            <a href="<?= site_url('org/masters/roles/create') ?>" class="sw-btn-primary" style="margin-top: 10px;">
                                <i class="icon-plus3"></i> Create First Role
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $idx = 1; foreach ($roles as $item): ?>
                        <tr>
                            <!-- Row Index -->
                            <td class="text-center text-muted" style="font-weight: 500;"><?= $idx++ ?></td>

                            <!-- Role Name -->
                            <td>
                                <a href="<?= site_url('org/masters/roles/edit/' . $item['id']) ?>" class="text-semibold text-default" style="font-size: 14px; text-decoration: none;">
                                    <?= esc($item['role_name']) ?>
                                </a>
                            </td>

                            <!-- Description -->
                            <td>
                                <span class="text-muted" style="font-size: 13px;">
                                    <?= !empty($item['description']) ? esc($item['description']) : '<em class="text-muted">No description provided</em>' ?>
                                </span>
                            </td>

                            <!-- Assigned Users -->
                            <td class="text-center">
                                <span style="background: transparent; color: #475569; padding: 4px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #e2e8f0; display: inline-flex; align-items: center;">
                                    <i class="icon-user position-left text-muted" style="font-size: 11px;"></i>
                                    <?= (int)($item['users_count'] ?? 0) ?> User(s)
                                </span>
                            </td>

                            <!-- Status -->
                            <td>
                                <?php if ($item['status'] === 'active'): ?>
                                    <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
                                <?php else: ?>
                                    <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <div class="sw-action-buttons">
                                    <!-- Edit Link to dedicated page -->
                                    <a href="<?= site_url('org/masters/roles/edit/' . $item['id']) ?>" 
                                       class="sw-icon-btn edit" 
                                       title="Edit Role">
                                        <i class="icon-pencil7"></i>
                                    </a>

                                    <!-- Toggle Status -->
                                    <?php if ($item['status'] === 'active'): ?>
                                        <a href="<?= site_url('org/masters/roles/toggle-status/' . $item['id']) ?>" 
                                           class="sw-icon-btn wastage btn-toggle-status" 
                                           data-action="deactivate"
                                           data-name="<?= esc($item['role_name']) ?>"
                                           title="Deactivate Role">
                                            <i class="icon-blocked"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= site_url('org/masters/roles/toggle-status/' . $item['id']) ?>" 
                                           class="sw-icon-btn customer btn-toggle-status" 
                                           data-action="activate"
                                           data-name="<?= esc($item['role_name']) ?>"
                                           title="Activate Role">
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
                <h5 class="text-semibold no-margin" id="toggleModalHeading">Deactivate Role?</h5>
                <p class="text-size-small text-muted" id="toggleModalMessage" style="margin-top: 10px; margin-bottom: 0; line-height: 1.5;">
                    Are you sure you want to deactivate this role?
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
            $('#toggleModalTitleText').text('Deactivate Role');
            $('#toggleModalIconCircle').css({ 'background': '#fee2e2', 'color': '#dc2626' });
            $('#toggleModalBigIcon').removeClass('icon-checkmark4').addClass('icon-blocked');
            $('#toggleModalHeading').text('Deactivate Role?');
            $('#toggleModalMessage').html("Are you sure you want to DEACTIVATE <strong>" + name + "</strong>?<br><span class='text-danger'>Users with this role may have restricted system permissions.</span>");
            $('#toggleModalConfirmBtn').removeClass('btn-success').addClass('btn-danger').attr('href', href);
            $('#toggleModalBtnText').text('Yes, Deactivate');
        } else {
            $('#toggleModalHeader').removeClass('bg-danger').addClass('bg-success');
            $('#toggleModalTitleIcon').removeClass('icon-warning22').addClass('icon-checkmark4');
            $('#toggleModalTitleText').text('Activate Role');
            $('#toggleModalIconCircle').css({ 'background': '#dcfce7', 'color': '#16a34a' });
            $('#toggleModalBigIcon').removeClass('icon-blocked').addClass('icon-checkmark4');
            $('#toggleModalHeading').text('Activate Role?');
            $('#toggleModalMessage').html("Are you sure you want to ACTIVATE <strong>" + name + "</strong>?<br><span class='text-success'>This role will become available for assignment to users.</span>");
            $('#toggleModalConfirmBtn').removeClass('btn-danger').addClass('btn-success').attr('href', href);
            $('#toggleModalBtnText').text('Yes, Activate');
        }

        $('#toggleStatusModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>
