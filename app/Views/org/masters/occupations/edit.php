<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-pencil7"></i> Edit Occupation: <?= esc($occupation['occupation_name']) ?></h1>
        <p>Update profession or business sector designation and status across member forms.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/masters/occupations') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Occupations
        </a>
    </div>
</div>


<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('org/masters/occupations/update/' . $occupation['id']) ?>" method="POST" autocomplete="off" novalidate>
            <?= csrf_field() ?>

            <div class="row">
                <!-- Occupation Name -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Occupation Name <span class="text-danger">*</span></label>
                        <input type="text" name="occupation_name" class="form-control" value="<?= esc(old('occupation_name') ?? $occupation['occupation_name']) ?>" required minlength="2" maxlength="150" placeholder="e.g. Chartered Accountant">
                        <?= field_error('occupation_name') ?>
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?= ((old('status') ?? $occupation['status']) === 'active') ? 'selected' : '' ?>>Active (Can be selected)</option>
                            <option value="inactive" <?= ((old('status') ?? $occupation['status']) === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Buttons inside the same card aligned to right -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--sw-border, #e2e8f0);">
                <a href="<?= site_url('org/masters/occupations') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
