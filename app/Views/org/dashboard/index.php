<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Welcome Banner Card -->
<?php 
    $dashHasLogo = !empty($org['logo']) && file_exists(FCPATH . 'uploads/logos/' . $org['logo']);
    $dashLogoUrl = $dashHasLogo ? base_url('uploads/logos/' . esc($org['logo'])) . '?v=' . filemtime(FCPATH . 'uploads/logos/' . $org['logo']) : null;
    $dashInitial = strtoupper(substr($org['organization_name'] ?? 'O', 0, 1));
?>
<div class="panel panel-body" style="border-radius: 12px; border: 1px solid #cbd5e1; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 25px 30px; margin-bottom: 25px; background: #ffffff;">
    <div class="media">
        <div class="media-left media-middle">
            <?php if ($dashHasLogo): ?>
                <img src="<?= $dashLogoUrl ?>" alt="<?= esc($org['organization_name']) ?> Logo" style="width: 72px; height: 72px; object-fit: contain; border-radius: 10px; border: 1px solid #e2e8f0; padding: 4px; background: #ffffff; box-shadow: 0 2px 6px rgba(0,0,0,0.06);" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div class="img-circle bg-slate-100 text-semibold text-center" style="display: none; width: 72px; height: 72px; line-height: 72px; font-size: 28px; border: 2px solid var(--sw-primary-border); color: var(--sw-primary);">
                    <?= $dashInitial ?>
                </div>
            <?php else: ?>
                <div class="img-circle bg-slate-100 text-semibold text-center" style="width: 72px; height: 72px; line-height: 72px; font-size: 28px; border: 2px solid var(--sw-primary-border); color: var(--sw-primary); box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
                    <?= $dashInitial ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="media-body" style="padding-left: 20px;">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <h3 class="text-semibold no-margin" style="color: #0f172a;"><?= esc($org['organization_name']) ?></h3>
                <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active Organization</span>
                <span class="label label-default" style="font-family: monospace; font-size: 11px;"><?= esc($org['organization_code']) ?></span>
            </div>
            <p class="text-muted text-size-small" style="margin-top: 6px; margin-bottom: 0;">
                Authenticated Organization Admin: <strong><?= esc($user['username']) ?></strong> &bull;
                Contact: <strong><?= esc($org['owner_name']) ?></strong> &bull;
                Email: <strong><?= esc($org['email']) ?></strong>
            </p>
        </div>
    </div>
</div>

<!-- 3 Master Modules Quick Access Grid -->
<div class="row" style="margin-bottom: 25px;">
    <!-- 1. Qualifications Master Card -->
    <div class="col-md-4">
        <div class="sw-table-card" style="padding: 22px; height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div class="sw-stat-icon-wrapper blue" style="width: 44px; height: 44px; font-size: 20px;">
                        <i class="icon-graduation2"></i>
                    </div>
                    <span class="sw-pill-badge active">Active Master</span>
                </div>
                <h5 class="text-semibold no-margin" style="color: #0f172a;">Qualifications Master</h5>
                <p class="text-muted text-size-small" style="margin-top: 6px; line-height: 1.5;">
                    Manage educational qualifications, academic degrees, and professional certifications.
                </p>
            </div>
            <div style="margin-top: 15px;">
                <a href="<?= site_url('org/masters/qualifications') ?>" class="sw-btn-primary" style="width: 100%; justify-content: center; font-size: 13px;">
                    <i class="icon-arrow-right14 position-right"></i> Manage Qualifications
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Occupations Master Card -->
    <div class="col-md-4">
        <div class="sw-table-card" style="padding: 22px; height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div class="sw-stat-icon-wrapper emerald" style="width: 44px; height: 44px; font-size: 20px;">
                        <i class="icon-briefcase"></i>
                    </div>
                    <span class="sw-pill-badge active">Active Master</span>
                </div>
                <h5 class="text-semibold no-margin" style="color: #0f172a;">Occupations Master</h5>
                <p class="text-muted text-size-small" style="margin-top: 6px; line-height: 1.5;">
                    Manage professions, employment sectors, business vocations, and trade definitions.
                </p>
            </div>
            <div style="margin-top: 15px;">
                <a href="<?= site_url('org/masters/occupations') ?>" class="sw-btn-primary" style="width: 100%; justify-content: center; font-size: 13px;">
                    <i class="icon-arrow-right14 position-right"></i> Manage Occupations
                </a>
            </div>
        </div>
    </div>

    <!-- 3. Relationships Master Card -->
    <div class="col-md-4">
        <div class="sw-table-card" style="padding: 22px; height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div class="sw-stat-icon-wrapper purple" style="width: 44px; height: 44px; font-size: 20px; background: #f3e8ff; color: #7c3aed;">
                        <i class="icon-users4"></i>
                    </div>
                    <span class="sw-pill-badge active">Active Master</span>
                </div>
                <h5 class="text-semibold no-margin" style="color: #0f172a;">Relationships Master</h5>
                <p class="text-muted text-size-small" style="margin-top: 6px; line-height: 1.5;">
                    Manage family relationships for member directory, Kutumb family trees, and kin mapping.
                </p>
            </div>
            <div style="margin-top: 15px;">
                <a href="<?= site_url('org/masters/relationships') ?>" class="sw-btn-primary" style="width: 100%; justify-content: center; font-size: 13px;">
                    <i class="icon-arrow-right14 position-right"></i> Manage Relationships
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
