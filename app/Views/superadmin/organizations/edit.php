<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-pencil7"></i> Edit Organization: <?= esc($org['organization_name']) ?></h1>
        <p>Update organization configuration, contact persons, legal registrations, and access state.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to List
        </a>
        <a href="<?= site_url('admin/organizations/view/' . $org['id']) ?>" class="sw-btn-secondary">
            <i class="icon-eye"></i> View Details
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('admin/organizations/update/' . $org['id']) ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
            <?= csrf_field() ?>

            <div class="row">
                <!-- Row 1: Organization Code | Organization Name -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Code</label>
                        <input type="text" class="form-control" value="<?= esc($org['organization_code']) ?>" readonly style="font-family: monospace; font-weight: bold; background: #f8fafc;">
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Name <span class="text-danger">*</span></label>
                        <input type="text" name="organization_name" class="form-control" value="<?= esc(old('organization_name') ?? $org['organization_name']) ?>" required>
                        <?= field_error('organization_name') ?>
                    </div>
                </div>

                <!-- Row 2: Classification Type | Registration Number -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Classification Type <span class="text-danger">*</span></label>
                        <select name="organization_type" class="form-control" required>
                            <?php foreach (($types ?? \App\Models\OrganizationModel::getOrganizationTypes()) as $t): ?>
                                <option value="<?= esc($t) ?>" <?= (((old('organization_type') ?? $org['organization_type'])) === $t) ? 'selected' : '' ?>><?= esc($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('organization_type') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Registration Number</label>
                        <input type="text" name="registration_number" class="form-control" value="<?= esc(old('registration_number') ?? $org['registration_number']) ?>" placeholder="e.g. E-18294/MUMBAI">
                        <?= field_error('registration_number') ?>
                    </div>
                </div>

                <!-- Row 3: PAN Number | Organization Logo -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control text-uppercase" maxlength="10" value="<?= esc(old('pan_number') ?? $org['pan_number']) ?>" placeholder="e.g. AAATM1234P">
                        <?= field_error('pan_number') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Logo</label>
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <?php if (!empty($org['logo']) && file_exists(FCPATH . 'uploads/logos/' . $org['logo'])): ?>
                                <img src="<?= base_url('uploads/logos/' . esc($org['logo'])) ?>" id="currentLogoImg" alt="Current Logo" style="width: 38px; height: 38px; object-fit: contain; border-radius: 6px; border: 1px solid #cbd5e1; padding: 2px; background: #fff;">
                            <?php else: ?>
                                <div id="currentLogoImg" class="img-circle bg-slate-100 text-primary text-semibold" style="width: 38px; height: 38px; line-height: 38px; text-align: center; border: 1px solid #cbd5e1; font-size: 14px;">
                                    <?= strtoupper(substr($org['organization_name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <img id="logoLivePreview" src="#" alt="New Preview" style="display: none; width: 38px; height: 38px; object-fit: contain; border-radius: 6px; border: 2px solid #4f46e5; padding: 2px; background: #fff;">
                            <div style="flex: 1;">
                                <input type="file" name="logo" id="orgLogoInput" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp, image/gif, image/svg+xml">
                            </div>
                        </div>
                        <?= field_error('logo') ?>
                    </div>
                </div>

                <!-- Row 4: Owner / President Name | Mobile Number -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Owner / President Name <span class="text-danger">*</span></label>
                        <input type="text" name="owner_name" class="form-control" value="<?= esc(old('owner_name') ?? $org['owner_name']) ?>" required>
                        <?= field_error('owner_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Mobile Number <span class="text-danger">*</span></label>
                        <input type="text" name="mobile" class="form-control" value="<?= esc(old('mobile') ?? $org['mobile']) ?>" required>
                        <?= field_error('mobile') ?>
                    </div>
                </div>

                <!-- Row 5: Email Address | Organization Login ID -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? $org['email']) ?>" required>
                        <?= field_error('email') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Login ID <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-user"></i></span>
                            <input type="text" name="admin_username" class="form-control" value="<?= esc(old('admin_username') ?? ($adminUser['username'] ?? '')) ?>" required minlength="3" maxlength="100">
                        </div>
                        <?= field_error('admin_username') ?>
                    </div>
                </div>

                <!-- Row 6: Change Password | Account Status -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Change Password</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-lock2"></i></span>
                            <input type="password" name="admin_password" class="form-control" placeholder="Leave blank to keep current password" minlength="6">
                        </div>
                        <?= field_error('admin_password') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Account Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?= ((old('status') ?? $org['status']) === 'active') ? 'selected' : '' ?>>Active (Can log in)</option>
                            <option value="inactive" <?= ((old('status') ?? $org['status']) === 'inactive') ? 'selected' : '' ?>>Inactive (Access blocked)</option>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>

                <!-- Row 7: Full Address (Full width) -->
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label text-semibold">Full Address <span class="text-danger">*</span></label>
                        <textarea name="address" rows="2" class="form-control" required><?= esc(old('address') ?? $org['address']) ?></textarea>
                        <?= field_error('address') ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Buttons inside the same card aligned to right -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    var input = document.getElementById('orgLogoInput');
    var preview = document.getElementById('logoLivePreview');
    var current = document.getElementById('currentLogoImg');
    if (input && preview) {
        input.addEventListener('change', function(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(evt) {
                    preview.src = evt.target.result;
                    preview.style.display = 'block';
                    if (current) current.style.opacity = '0.35';
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
