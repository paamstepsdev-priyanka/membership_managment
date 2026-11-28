<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-plus-circle2"></i> Add New Organization</h1>
        <p>Register a new organization and provision its initial administrative login credentials.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Organizations
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('admin/organizations/store') ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
            <?= csrf_field() ?>

            <div class="row">
                <!-- Row 1: Organization Name | Classification Type -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Name <span class="text-danger">*</span></label>
                        <input type="text" name="organization_name" class="form-control" placeholder="e.g. Shree Marudhar Mitra Parishad" value="<?= esc(old('organization_name') ?? '') ?>" required>
                        <?= field_error('organization_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Classification Type <span class="text-danger">*</span></label>
                        <select name="organization_type" id="organizationTypeSelect" class="form-control" required>
                            <?php foreach (($types ?? \App\Models\OrganizationModel::getOrganizationTypes()) as $t): ?>
                                <option value="<?= esc($t) ?>" <?= ((old('organization_type') ?? 'Trust') === $t) ? 'selected' : '' ?>><?= esc($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('organization_type') ?>
                    </div>
                </div>

                <!-- Row 2: Organization Code | Registration Number -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Unique Organization Code</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-barcode2"></i></span>
                            <input type="text" id="organizationCodePreview" class="form-control" value="<?= esc($suggestedCode) ?>" readonly style="font-family: monospace; font-weight: bold; background: #f8fafc;">
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Registration Number</label>
                        <input type="text" name="registration_number" class="form-control" placeholder="e.g. E-18294/MUMBAI" value="<?= esc(old('registration_number') ?? '') ?>">
                        <?= field_error('registration_number') ?>
                    </div>
                </div>

                <!-- Row 3: PAN Number | Organization Logo -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">PAN Number (optional)</label>
                        <input type="text" name="pan_number" class="form-control text-uppercase" placeholder="e.g. AAATM1234P" maxlength="10" value="<?= esc(old('pan_number') ?? '') ?>">
                        <?= field_error('pan_number') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Logo</label>
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <img id="logoCreatePreview" src="#" alt="Logo Preview" style="display: none; width: 38px; height: 38px; object-fit: contain; border-radius: 6px; border: 2px solid #4f46e5; padding: 2px; background: #fff;">
                            <div style="flex: 1;">
                                <input type="file" name="logo" id="logoCreateInput" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp, image/gif, image/svg+xml">
                            </div>
                        </div>
                        <?= field_error('logo') ?>
                    </div>
                </div>

                <!-- Row 4: Owner / President Name | Mobile Number -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Owner / President / Trustee Name <span class="text-danger">*</span></label>
                        <input type="text" name="owner_name" class="form-control" placeholder="e.g. Pravin Jain" value="<?= esc(old('owner_name') ?? '') ?>" required>
                        <?= field_error('owner_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Contact Mobile Number <span class="text-danger">*</span></label>
                        <input type="text" name="mobile" class="form-control" placeholder="e.g. 9820112233" value="<?= esc(old('mobile') ?? '') ?>" required>
                        <?= field_error('mobile') ?>
                    </div>
                </div>

                <!-- Row 5: Official Email | Admin Login ID -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Official Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. contact@mmpmumbai.org" value="<?= esc(old('email') ?? '') ?>" required>
                        <?= field_error('email') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Organization Login ID / Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-user"></i></span>
                            <input type="text" name="admin_username" class="form-control" placeholder="e.g. mmp_admin" value="<?= esc(old('admin_username') ?? '') ?>" required minlength="3" maxlength="100">
                        </div>
                        <?= field_error('admin_username') ?>
                    </div>
                </div>

                <!-- Row 6: Initial Password | Account Status -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Initial Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="icon-lock2"></i></span>
                            <input type="password" name="admin_password" id="newAdminPassword" class="form-control" placeholder="Enter password (min 6 chars)" required minlength="6">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" id="toggleNewPwBtn" title="Show / Hide">
                                    <i class="icon-eye-blocked" id="toggleNewPwIcon"></i>
                                </button>
                            </span>
                        </div>
                        <?= field_error('admin_password') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Account Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?= (old('status') !== 'inactive') ? 'selected' : '' ?>>Active (Can log in immediately)</option>
                            <option value="inactive" <?= (old('status') === 'inactive') ? 'selected' : '' ?>>Inactive (Access blocked)</option>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>

                <!-- Row 7: Full Address (Full width) -->
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="control-label text-semibold">Registered Full Address <span class="text-danger">*</span></label>
                        <textarea name="address" rows="2" class="form-control" placeholder="Enter complete office/headquarters street address, city, state and PIN code" required><?= esc(old('address') ?? '') ?></textarea>
                        <?= field_error('address') ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Buttons inside the same card aligned to right -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-check"></i> Save & Provision Organization
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
$(document).ready(function() {
    // Logo Live Preview
    $('#logoCreateInput').on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(evt) {
                $('#logoCreatePreview').attr('src', evt.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Dynamic Code Generator on Type Change
    $('#organizationTypeSelect').on('change', function() {
        var selectedType = $(this).val();
        $.ajax({
            url: '<?= site_url('admin/organizations/generate-code') ?>',
            type: 'GET',
            data: { type: selectedType },
            dataType: 'json',
            success: function(res) {
                if (res && res.status) {
                    $('#organizationCodePreview').val(res.code);
                }
            }
        });
    });

    // Toggle Password Visibility
    $('#toggleNewPwBtn').on('click', function() {
        var input = $('#newAdminPassword');
        var icon = $('#toggleNewPwIcon');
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
<?= $this->endSection() ?>
