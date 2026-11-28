<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-meter-fast"></i> Super Admin Dashboard</h1>
        <p>High-level platform metrics, organization accounts, and recent administrative actions.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/organizations/create') ?>" class="sw-btn-primary">
            <i class="icon-plus3"></i> Add Organization
        </a>
        <a href="<?= site_url('admin/organizations') ?>" class="sw-btn-secondary">
            <i class="icon-list"></i> Manage All
        </a>
    </div>
</div>

<!-- 4 Key Stat Summary Cards -->
<div class="row">
    <!-- 1. Total Organizations -->
    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body" style="border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 18px;">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin text-semibold" style="color: #0f172a;"><?= number_format($stats['total_organizations']) ?></h3>
                    <span class="text-uppercase text-size-mini text-muted text-semibold">Total Organizations</span>
                </div>
                <div class="media-right media-middle">
                    <i class="icon-office icon-2x text-primary-300"></i>
                </div>
            </div>
            <div class="text-muted text-size-small" style="margin-top: 10px;">
                <i class="icon-info22 text-size-mini position-left"></i> All registered organizations
            </div>
        </div>
    </div>

    <!-- 2. Active Organizations -->
    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body" style="border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 18px;">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin text-semibold" style="color: #0f172a;"><?= number_format($stats['active_organizations']) ?></h3>
                    <span class="text-uppercase text-size-mini text-muted text-semibold">Active Organizations</span>
                </div>
                <div class="media-right media-middle">
                    <i class="icon-checkmark-circle icon-2x text-success-300"></i>
                </div>
            </div>
            <div class="text-muted text-size-small" style="margin-top: 10px;">
                <span class="sw-pill-badge active" style="padding: 2px 8px; font-size: 11px;">Active Access</span>
            </div>
        </div>
    </div>

    <!-- 3. Inactive Organizations -->
    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body" style="border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 18px;">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin text-semibold" style="color: #0f172a;"><?= number_format($stats['inactive_organizations']) ?></h3>
                    <span class="text-uppercase text-size-mini text-muted text-semibold">Inactive Organizations</span>
                </div>
                <div class="media-right media-middle">
                    <i class="icon-blocked icon-2x text-danger-300"></i>
                </div>
            </div>
            <div class="text-muted text-size-small" style="margin-top: 10px;">
                <span class="sw-pill-badge inactive" style="padding: 2px 8px; font-size: 11px;">Suspended / Blocked</span>
            </div>
        </div>
    </div>

    <!-- 4. Total Organization Accounts -->
    <div class="col-sm-6 col-md-3">
        <div class="panel panel-body" style="border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 18px;">
            <div class="media no-margin">
                <div class="media-body">
                    <h3 class="no-margin text-semibold" style="color: #0f172a;"><?= number_format($stats['total_org_accounts']) ?></h3>
                    <span class="text-uppercase text-size-mini text-muted text-semibold">Total Org Accounts</span>
                </div>
                <div class="media-right media-middle">
                    <i class="icon-users4 icon-2x text-info-300"></i>
                </div>
            </div>
            <div class="text-muted text-size-small" style="margin-top: 10px;">
                <i class="icon-key text-size-mini position-left"></i> Organization admin users
            </div>
        </div>
    </div>
</div>

<!-- Organization Types Distribution Bar -->
<div class="row">
    <div class="col-md-12">
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-grid6" style="margin-right: 6px;"></i> Organizations by Classification Type (15 Categories)
                </div>
                <div class="sw-table-info">
                    Total: <strong><?= array_sum($stats['type_breakdown']) ?></strong>
                </div>
            </div>
            <div style="padding: 18px 20px 8px 20px;">
                <div class="row">
                    <?php 
                    $icons = [
                        'Trust'                       => 'icon-shield-notice text-primary',
                        'Mandal'                      => 'icon-tree6 text-info',
                        'Society'                     => 'icon-city text-success',
                        'Association'                 => 'icon-collaboration text-warning',
                        'Federation'                  => 'icon-office text-indigo',
                        'Sangh / Union'               => 'icon-users4 text-teal',
                        'Community Organization'      => 'icon-people text-blue',
                        'Charitable Organization'     => 'icon-heart6 text-danger',
                        'Religious Organization'      => 'icon-home4 text-purple',
                        'Cultural Organization'       => 'icon-paint-format text-pink',
                        'Educational Organization'    => 'icon-graduation text-slate',
                        'Social Welfare Organization' => 'icon-lifebuoy text-green',
                        'Cooperative Society'         => 'icon-briefcase text-orange',
                        'Sports Club / Association'   => 'icon-trophy4 text-amber',
                        'Other'                       => 'icon-grid text-muted',
                    ];
                    $typeList = \App\Models\OrganizationModel::getOrganizationTypes();
                    foreach ($typeList as $ot): 
                        $count = $stats['type_breakdown'][$ot] ?? 0;
                        $ic = $icons[$ot] ?? 'icon-office text-primary';
                    ?>
                        <div class="col-xs-6 col-sm-4 col-md-3 col-lg-2" style="margin-bottom: 12px;">
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; text-align: center;">
                                <div style="font-size: 18px; font-weight: 700; color: #0f172a; line-height: 1.2;">
                                    <?= $count ?>
                                </div>
                                <div class="text-size-mini text-muted text-truncate" title="<?= esc($ot) ?>" style="margin-top: 4px; font-weight: 500;">
                                    <i class="<?= $ic ?>" style="font-size: 11px; margin-right: 3px;"></i><?= esc($ot) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Row: Recently Added Organizations & Recent Activity -->
<div class="row">
    <!-- Recently Added Organizations -->
    <div class="col-lg-8">
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-office" style="margin-right: 6px;"></i> Recently Added Organizations
                </div>
                <a href="<?= site_url('admin/organizations') ?>" class="text-size-small text-primary text-semibold">View All &rarr;</a>
            </div>

            <div class="sw-table-responsive">
                <table class="sw-table">
                    <thead>
                        <tr>
                            <th style="white-space: nowrap;">Code</th>
                            <th>Organization Name</th>
                            <th>Type</th>
                            <th>Owner / Contact</th>
                            <th>Status</th>
                            <th>Added On</th>
                            <th class="text-center" style="width: 90px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrgs)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding: 30px;">
                                    <i class="icon-office icon-2x display-block" style="margin-bottom: 8px;"></i>
                                    No organizations registered yet.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentOrgs as $org): ?>
                                <tr>
                                    <td style="white-space: nowrap;">
                                        <span class="sw-pill-badge" style="font-family: monospace; font-size: 11px; background: #f1f5f9; color: #1e293b; border: 1px solid #e2e8f0; white-space: nowrap;">
                                            <?= esc($org['organization_code']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= site_url('admin/organizations/view/' . $org['id']) ?>" class="text-semibold text-primary" style="font-size: 13.5px;">
                                            <?= esc($org['organization_name']) ?>
                                        </a>
                                        <div class="text-muted text-size-mini"><?= esc($org['email']) ?></div>
                                    </td>
                                    <td>
                                        <span class="sw-pill-badge customer"><?= esc($org['organization_type']) ?></span>
                                    </td>
                                    <td>
                                        <div class="text-semibold"><?= esc($org['owner_name']) ?></div>
                                        <span class="text-muted text-size-mini"><?= esc($org['mobile']) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($org['status'] === 'active'): ?>
                                            <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
                                        <?php else: ?>
                                            <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d M Y', strtotime($org['created_at'])) ?></td>
                                    <td class="text-center">
                                        <div class="sw-action-buttons">
                                            <a href="<?= site_url('admin/organizations/view/' . $org['id']) ?>" class="sw-icon-btn" title="View Details">
                                                <i class="icon-eye"></i>
                                            </a>
                                            <a href="<?= site_url('admin/organizations/edit/' . $org['id']) ?>" class="sw-icon-btn edit" title="Edit Organization">
                                                <i class="icon-pencil7"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent System Activity / Audit Log -->
    <div class="col-lg-4">
        <div class="sw-table-card" style="margin-bottom: 24px;">
            <div class="sw-table-header">
                <div class="sw-table-title">
                    <i class="icon-history" style="margin-right: 6px;"></i> Recent Activity Logs
                </div>
                <a href="<?= site_url('admin/audit-logs') ?>" class="text-size-small text-primary text-semibold">All Logs &rarr;</a>
            </div>

            <div style="padding: 16px 20px;">
                <?php if (empty($recentLogs)): ?>
                    <p class="text-muted text-center text-size-small no-margin" style="padding: 20px 0;">No activity recorded yet.</p>
                <?php else: ?>
                    <ul class="list-feed no-margin" style="padding-left: 0;">
                        <?php foreach ($recentLogs as $log): ?>
                            <li class="feed-item" style="padding-bottom: 12px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; list-style: none;">
                                <div class="text-semibold text-size-small" style="color: #0f172a;">
                                    <span class="sw-pill-badge <?= ($log['action'] === 'CREATE_ORGANIZATION') ? 'active' : (($log['action'] === 'DEACTIVATE_ORGANIZATION') ? 'inactive' : 'customer') ?>">
                                        <?= esc(str_replace('_', ' ', $log['action'])) ?>
                                    </span>
                                </div>
                                <div class="text-muted text-size-mini" style="margin-top: 4px;">
                                    By: <strong><?= esc($log['username'] ?? 'System') ?></strong> &bull; IP: <?= esc($log['ip_address'] ?? '127.0.0.1') ?>
                                </div>
                                <div class="text-muted text-size-mini" style="margin-top: 2px;">
                                    <i class="icon-calendar52 text-size-mini"></i> <?= date('d M, H:i', strtotime($log['created_at'])) ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

