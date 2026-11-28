<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-user-plus"></i> Add Organization User</h1>
        <p>Register a new user account, assign organization designation, and provision portal credentials.</p>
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
        <form action="<?= site_url('org/masters/users/store') ?>" method="POST" autocomplete="off" novalidate>
            <?= csrf_field() ?>

            <!-- Row 1: Full Name | Username -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" placeholder="e.g. Ramesh Kumar" value="<?= esc(old('full_name') ?? '') ?>" required minlength="2" maxlength="150">
                        <?= field_error('full_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Login ID / Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="e.g. ramesh_k" value="<?= esc(old('username') ?? '') ?>" required minlength="3" maxlength="100">
                        <?= field_error('username') ?>
                    </div>
                </div>
            </div>

            <!-- Row 2: Email | Mobile -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="ramesh@example.org" value="<?= esc(old('email') ?? '') ?>" required maxlength="150">
                        <?= field_error('email') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" placeholder="e.g. 9820123456" value="<?= esc(old('mobile') ?? '') ?>" maxlength="20">
                        <?= field_error('mobile') ?>
                    </div>
                </div>
            </div>

            <!-- Row 3: Assigned Role | Account Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Assigned Role <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-control" required>
                            <option value="">-- Select Organizational Role --</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= ((int)(old('role_id') ?? 0) === (int)$r['id']) ? 'selected' : '' ?>>
                                    <?= esc($r['role_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('role_id') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Account Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?= ((old('status') ?? 'active') === 'active') ? 'selected' : '' ?>>Active (Can log in)</option>
                            <option value="inactive" <?= ((old('status') ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive (Suspended)</option>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>
            </div>

            <!-- Row 4: Password | Confirm Password (Side by Side) -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required minlength="6">
                        <?= field_error('password') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required minlength="6">
                        <?= field_error('confirm_password') ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Buttons inside the same card aligned to right -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                <a href="<?= site_url('org/masters/users') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-check"></i> Save User
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
