<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-pencil7"></i> Edit User: <?= esc($targetUser['full_name'] ?: $targetUser['username']) ?></h1>
        <p>Update account details, change role assignment, or update password credentials.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/masters/users') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Users Directory
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('org/masters/users/update/' . $targetUser['id']) ?>" method="POST" autocomplete="off" novalidate>
            <?= csrf_field() ?>

            <!-- Row 1: Full Name | Username -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="<?= esc(old('full_name') ?? $targetUser['full_name']) ?>" required minlength="2" maxlength="150">
                        <?= field_error('full_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Login ID / Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="<?= esc(old('username') ?? $targetUser['username']) ?>" required minlength="3" maxlength="100">
                        <?= field_error('username') ?>
                    </div>
                </div>
            </div>

            <!-- Row 2: Email | Mobile -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? $targetUser['email']) ?>" required maxlength="150">
                        <?= field_error('email') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" value="<?= esc(old('mobile') ?? $targetUser['mobile']) ?>" maxlength="20">
                        <?= field_error('mobile') ?>
                    </div>
                </div>
            </div>

            <!-- Row 3: Role | Blood Group -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Assigned Role <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-control" required>
                            <option value="">-- Select Organizational Role --</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= ((int)(old('role_id') ?? $targetUser['role_id']) === (int)$r['id']) ? 'selected' : '' ?>>
                                    <?= esc($r['role_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('role_id') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Blood Group</label>
                        <select name="blood_group_id" class="form-control">
                            <option value="">-- Select Blood Group (Optional) --</option>
                            <?php foreach ($bloodGroups as $bg): ?>
                                <option value="<?= $bg['id'] ?>" <?= ((int)(old('blood_group_id') ?? $targetUser['blood_group_id']) === (int)$bg['id']) ? 'selected' : '' ?>>
                                    <?= esc($bg['blood_group_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('blood_group_id') ?>
                    </div>
                </div>
            </div>

            <!-- Row 4: Change Password | Account Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Change Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password" minlength="6">
                        <?= field_error('password') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Account Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?= ((old('status') ?? $targetUser['status']) === 'active') ? 'selected' : '' ?>>Active (Can log in)</option>
                            <option value="inactive" <?= ((old('status') ?? $targetUser['status']) === 'inactive') ? 'selected' : '' ?>>Inactive (Suspended)</option>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Buttons inside the same card aligned to right -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                <a href="<?= site_url('org/masters/users') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
