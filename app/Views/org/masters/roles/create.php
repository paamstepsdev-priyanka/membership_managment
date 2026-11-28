<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-plus-circle2"></i> Create Organization Role</h1>
        <p>Define a new organizational designation, responsibilities, and permissions.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/masters/roles') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Roles Directory
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('org/masters/roles/store') ?>" method="POST" autocomplete="off" novalidate>
            <?= csrf_field() ?>

            <div class="row">
                <!-- Role Name / Designation -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Role Name / Designation <span class="text-danger">*</span></label>
                        <input type="text" name="role_name" class="form-control" placeholder="e.g. Vice President, Event Coordinator, Field Staff" value="<?= esc(old('role_name') ?? '') ?>" required minlength="2" maxlength="100">
                        <?= field_error('role_name') ?>
                    </div>
                </div>

                <!-- Role Status -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Role Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?= ((old('status') ?? 'active') === 'active') ? 'selected' : '' ?>>Active (Can be assigned)</option>
                            <option value="inactive" <?= ((old('status') ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>

                <!-- Role Description (Full width) -->
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label text-semibold">Role Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Brief outline of duties, responsibilities, and permissions..."><?= esc(old('description') ?? '') ?></textarea>
                        <?= field_error('description') ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Buttons inside the same card aligned to right -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                <a href="<?= site_url('org/masters/roles') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-check"></i> Save Role
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
