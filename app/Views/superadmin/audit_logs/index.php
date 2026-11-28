<?= $this->extend('layouts/superadmin') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-history"></i> System Activity & Audit Trail</h1>
        <p>Immutable administrative log of all critical actions, security events, logins, and organization modifications.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('admin/dashboard') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Dashboard
        </a>
    </div>
</div>

<!-- Modern Filter Toolbar Card -->
<div class="sw-filter-card">
    <form action="<?= site_url('admin/audit-logs') ?>" method="GET" class="sw-filter-grid">
        <div class="sw-search-group">
            <input type="text" name="search" class="sw-input" placeholder="Search by action, actor, IP..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>

        <div>
            <select name="action" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Actions --</option>
                <?php foreach ($actions as $act): ?>
                    <option value="<?= esc($act) ?>" <?= (($filters['action'] ?? '') === $act) ? 'selected' : '' ?>><?= esc($act) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="entity_type" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Entities --</option>
                <?php foreach ($entities as $ent): ?>
                    <option value="<?= esc($ent) ?>" <?= (($filters['entity_type'] ?? '') === $ent) ? 'selected' : '' ?>><?= esc($ent) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="sw-btn-primary"><i class="icon-filter3"></i> Filter</button>
        <?php if (!empty($filters['search']) || !empty($filters['action']) || !empty($filters['entity_type'])): ?>
            <a href="<?= site_url('admin/audit-logs') ?>" class="sw-btn-secondary"><i class="icon-reset"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Modern Logs Data Table Card -->
<div class="sw-table-card">
    <div class="sw-table-header">
        <div class="sw-table-title">
            <i class="icon-list3" style="margin-right: 6px;"></i> Activity Records
        </div>
        <div class="sw-table-info">
            Page Count: <strong><?= count($logs) ?></strong>
        </div>
    </div>

    <div class="sw-table-responsive">
        <table class="sw-table">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th style="width: 200px;">Action</th>
                    <th style="width: 150px;">Target Entity</th>
                    <th style="width: 90px;">Entity ID</th>
                    <th>Actor / User</th>
                    <th style="width: 130px;">IP Address</th>
                    <th style="width: 170px;">Timestamp</th>
                    <th class="text-center" style="width: 90px;">Payload</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted" style="padding: 35px;">
                            <i class="icon-history icon-2x display-block" style="margin-bottom: 8px;"></i>
                            No activity logs match the selected filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td>#<?= $log['id'] ?></td>
                            <td>
                                <?php
                                $badgeClass = 'customer';
                                if (strpos($log['action'], 'CREATE') !== false || strpos($log['action'], 'ACTIVATE') !== false) {
                                    $badgeClass = 'active';
                                } elseif (strpos($log['action'], 'DEACTIVATE') !== false || strpos($log['action'], 'FAILED') !== false) {
                                    $badgeClass = 'inactive';
                                } elseif (strpos($log['action'], 'UPDATE') !== false || strpos($log['action'], 'RESET') !== false) {
                                    $badgeClass = 'vendor';
                                }
                                ?>
                                <span class="sw-pill-badge <?= $badgeClass ?>" style="font-size: 11px;">
                                    <?= esc($log['action']) ?>
                                </span>
                            </td>
                            <td><code><?= esc($log['entity_type']) ?></code></td>
                            <td><?= $log['entity_id'] ? '#' . $log['entity_id'] : '-' ?></td>
                            <td>
                                <div class="text-semibold"><?= esc($log['username'] ?? 'System / Anonymous') ?></div>
                                <span class="text-muted text-size-mini"><?= esc($log['role'] ?? 'Guest') ?></span>
                            </td>
                            <td>
                                <span class="text-muted text-size-mini" style="font-family: monospace;"><?= esc($log['ip_address'] ?? '127.0.0.1') ?></span>
                            </td>
                            <td><?= date('d M Y, H:i:s', strtotime($log['created_at'])) ?></td>
                            <td class="text-center">
                                <?php if (!empty($log['old_values']) || !empty($log['new_values'])): ?>
                                    <button type="button" class="sw-icon-btn btn-view-payload" data-action="<?= esc($log['action']) ?>" data-old="<?= esc($log['old_values']) ?>" data-new="<?= esc($log['new_values']) ?>" title="View Payload Data">
                                        <i class="icon-code"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted text-size-mini">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modern Table Footer & Pagination -->
    <div class="sw-table-footer">
        <div class="sw-table-info">
            Showing paginated audit records
        </div>
        <div>
            <?= $pager->links('logs', 'default_full') ?>
        </div>
    </div>
</div>

<!-- Modal: View Payload Data -->
<div id="payloadModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-slate-800 text-white">
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                <h5 class="modal-title"><i class="icon-database position-left"></i> Audit Payload: <span id="modalActionTitle"></span></h5>
            </div>
            <div class="modal-body">
                <div id="oldValuesBox" style="margin-bottom: 15px;">
                    <label class="control-label text-semibold text-danger">Previous State (Old Values):</label>
                    <pre id="oldValuesPre" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; font-size: 11px; max-height: 200px; overflow-y: auto;"></pre>
                </div>
                <div id="newValuesBox">
                    <label class="control-label text-semibold text-success">Submitted State (New Values):</label>
                    <pre id="newValuesPre" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; font-size: 11px; max-height: 200px; overflow-y: auto;"></pre>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
$(document).ready(function() {
    $('.btn-view-payload').on('click', function() {
        var action = $(this).data('action');
        var oldVal = $(this).data('old');
        var newVal = $(this).data('new');

        $('#modalActionTitle').text(action);

        if (oldVal && oldVal !== 'null') {
            $('#oldValuesBox').show();
            try {
                var parsedOld = (typeof oldVal === 'object') ? oldVal : JSON.parse(oldVal);
                $('#oldValuesPre').text(JSON.stringify(parsedOld, null, 2));
            } catch (e) {
                $('#oldValuesPre').text(oldVal);
            }
        } else {
            $('#oldValuesBox').hide();
        }

        if (newVal && newVal !== 'null') {
            $('#newValuesBox').show();
            try {
                var parsedNew = (typeof newVal === 'object') ? newVal : JSON.parse(newVal);
                $('#newValuesPre').text(JSON.stringify(parsedNew, null, 2));
            } catch (e) {
                $('#newValuesPre').text(newVal);
            }
        } else {
            $('#newValuesBox').hide();
        }

        $('#payloadModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>

