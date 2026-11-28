<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-users2"></i> Members Directory</h1>
        <p>Manage membership records, family directories, verification approvals, and profile documents.</p>
    </div>
    <div class="sw-page-actions" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <!-- Export Data Dropdown -->
        <div class="btn-group">
            <button type="button" class="sw-btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="icon-file-excel"></i> Export Data <span class="caret" style="margin-left: 4px;"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-right" style="border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); padding: 6px 0; min-width: 230px;">
                <li>
                    <a href="<?= site_url('org/members/export?' . http_build_query(array_merge($filters, ['scope' => 'filtered']))) ?>">
                        <i class="icon-filter3 position-left"></i> Export Filtered (.xlsx)
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('org/members/export?scope=all') ?>">
                        <i class="icon-database-export position-left"></i> Export All Members (.xlsx)
                    </a>
                </li>
                <li class="divider" style="margin: 4px 0;"></li>
                <li>
                    <a href="#" onclick="submitBulkMemberAction('<?= site_url('org/members/export') ?>', 'selected'); return false;">
                        <i class="icon-checkbox-checked position-left"></i> Export Selected (.xlsx)
                    </a>
                </li>
            </ul>
        </div>

        <!-- Bulk Membership Cards Dropdown -->
        <div class="btn-group">
            <button type="button" class="sw-btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="icon-vcard"></i> Membership Cards <span class="caret" style="margin-left: 4px;"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-right" style="border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); padding: 6px 0; min-width: 250px;">
                <li class="dropdown-header" style="font-size: 11px; text-transform: uppercase; color: #64748b; padding: 4px 14px;">Selected Members</li>
                <li>
                    <a href="#" onclick="submitBulkMemberAction('<?= site_url('org/members/cards-bulk-pdf') ?>', 'selected'); return false;">
                        <i class="icon-file-pdf position-left"></i> Selected Cards (PDF)
                    </a>
                </li>
                <li>
                    <a href="#" onclick="submitBulkMemberAction('<?= site_url('org/members/cards-bulk-zip') ?>', 'selected'); return false;">
                        <i class="icon-file-zip position-left"></i> Selected Cards (ZIP)
                    </a>
                </li>
                <li class="divider" style="margin: 4px 0;"></li>
                <li class="dropdown-header" style="font-size: 11px; text-transform: uppercase; color: #64748b; padding: 4px 14px;">Filtered / All Members</li>
                <li>
                    <a href="<?= site_url('org/members/cards-bulk-pdf?' . http_build_query(array_merge($filters, ['scope' => 'filtered']))) ?>">
                        <i class="icon-file-pdf position-left"></i> Filtered Cards (PDF)
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('org/members/cards-bulk-zip?' . http_build_query(array_merge($filters, ['scope' => 'filtered']))) ?>">
                        <i class="icon-file-zip position-left"></i> Filtered Cards (ZIP)
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('org/members/cards-bulk-pdf?scope=all') ?>">
                        <i class="icon-files-empty position-left"></i> All Members Cards (PDF)
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('org/members/cards-bulk-zip?scope=all') ?>">
                        <i class="icon-archive position-left"></i> All Members Cards (ZIP)
                    </a>
                </li>
            </ul>
        </div>

        <a href="<?= site_url('org/members/create') ?>" class="sw-btn-primary">
            <i class="icon-user-plus"></i> Add Member
        </a>
    </div>
</div>

<!-- Modern Filter Toolbar Card -->
<div class="sw-filter-card">
    <form action="<?= site_url('org/members') ?>" method="GET" class="sw-filter-grid">
        <div class="sw-search-group">
            <input type="text" name="search" class="sw-input" placeholder="Search by name, member code, mobile, email, city..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>

        <div>
            <select name="membership_type_id" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Membership Types --</option>
                <?php foreach ($membershipTypes as $mt): ?>
                    <option value="<?= $mt['id'] ?>" <?= ((int)($filters['membership_type_id'] ?? 0) === (int)$mt['id']) ? 'selected' : '' ?>>
                        <?= esc($mt['type_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="membership_status" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Status --</option>
                <option value="active" <?= (($filters['membership_status'] ?? '') === 'active') ? 'selected' : '' ?>>Active Only</option>
                <option value="inactive" <?= (($filters['membership_status'] ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive Only</option>
                <option value="expired" <?= (($filters['membership_status'] ?? '') === 'expired') ? 'selected' : '' ?>>Expired Only</option>
                <option value="suspended" <?= (($filters['membership_status'] ?? '') === 'suspended') ? 'selected' : '' ?>>Suspended / Lapsed</option>
            </select>
        </div>

        <button type="submit" class="sw-btn-primary"><i class="icon-filter3"></i> Filter</button>
        <?php if (!empty($filters['search']) || !empty($filters['membership_type_id']) || !empty($filters['membership_status'])): ?>
            <a href="<?= site_url('org/members') ?>" class="sw-btn-secondary"><i class="icon-reset"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Modern Data Table Card -->
<div class="sw-table-card">
    <div class="sw-table-header">
        <div class="sw-table-title">
            <i class="icon-table2" style="margin-right: 6px;"></i> Enrolled Members
        </div>
        <div class="sw-table-info">
            Total records: <strong><?= number_format($total) ?></strong> (Page <?= $currentPage ?> of <?= max(1, $totalPages) ?>)
        </div>
    </div>

    <!-- Bulk Selection Bar (Visible when members are checked) -->
    <div id="bulkSelectionBar" style="display: none; padding: 10px 20px; background: var(--sw-primary-subtle); border-bottom: 1px solid var(--sw-primary-border); align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="font-size: 13px; font-weight: 600; color: #0f172a;">
            <i class="icon-checkbox-checked text-primary position-left"></i>
            <span id="selectedMembersCount">0</span> member(s) selected
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <button type="button" class="sw-btn-secondary" style="padding: 5px 10px; font-size: 12px;" onclick="submitBulkMemberAction('<?= site_url('org/members/export') ?>', 'selected');">
                <i class="icon-file-excel"></i> Export Excel
            </button>
            <button type="button" class="sw-btn-secondary" style="padding: 5px 10px; font-size: 12px;" onclick="submitBulkMemberAction('<?= site_url('org/members/cards-bulk-pdf') ?>', 'selected');">
                <i class="icon-file-pdf"></i> Cards PDF
            </button>
            <button type="button" class="sw-btn-secondary" style="padding: 5px 10px; font-size: 12px;" onclick="submitBulkMemberAction('<?= site_url('org/members/cards-bulk-zip') ?>', 'selected');">
                <i class="icon-file-zip"></i> Cards ZIP
            </button>
            <button type="button" class="sw-btn-secondary" style="padding: 5px 10px; font-size: 12px;" onclick="clearMemberSelection();">
                Clear
            </button>
        </div>
    </div>

    <div class="sw-table-responsive">
        <table class="sw-table">
            <thead>
                <tr>
                    <th style="width: 36px; text-align: center;">
                        <input type="checkbox" id="selectAllMembers" title="Select all on this page">
                    </th>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th style="width: 140px;">Code</th>
                    <th>Name</th>
                    <th style="width: 110px;">Blood Group</th>
                    <th style="width: 90px;">Gender</th>
                    <th style="width: 180px;">Contact Info</th>
                    <th style="width: 150px;">Location</th>
                    <th style="width: 110px;">Status</th>
                    <th class="text-center" style="width: 165px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted" style="padding: 40px;">
                            <i class="icon-users2 icon-3x display-block" style="margin-bottom: 10px;"></i>
                            <h6 class="no-margin text-semibold">No Members Found</h6>
                            <p class="text-size-small" style="margin-top: 5px;">Enroll members into your organization to begin managing community records.</p>
                            <a href="<?= site_url('org/members/create') ?>" class="sw-btn-primary" style="margin-top: 10px;">
                                <i class="icon-user-plus"></i> Add First Member
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $rowNum = ($currentPage - 1) * $perPage + 1;
                    foreach ($members as $m): 
                        $hasPhoto = !empty($m['profile_photo']) && file_exists(FCPATH . 'uploads/members/photos/' . $m['profile_photo']);
                        $photoUrl = $hasPhoto ? base_url('uploads/members/photos/' . esc($m['profile_photo'])) : null;
                        $initial = strtoupper(substr($m['first_name'] ?: 'M', 0, 1));

                        // Status badge logic
                        $statusText = 'Active';
                        $badgeClass = 'active';

                        if ($m['membership_status'] === 'expired') {
                            $statusText = 'Expired';
                            $badgeClass = 'inactive';
                        } elseif ($m['membership_status'] === 'suspended') {
                            $statusText = 'Lapsed';
                            $badgeClass = 'inactive';
                        } elseif ($m['membership_status'] === 'inactive') {
                            $statusText = 'Inactive';
                            $badgeClass = 'inactive';
                        } elseif ($m['membership_status'] === 'pending') {
                            $statusText = 'Pending';
                            $badgeClass = 'vendor';
                        } else {
                            $statusText = 'Active';
                            $badgeClass = 'active';
                        }

                        $locParts = array_filter([$m['permanent_city'] ?? '', $m['permanent_state'] ?? '']);
                        $locationStr = implode(', ', $locParts);
                    ?>
                        <tr>
                            <!-- 0. Checkbox -->
                            <td class="text-center">
                                <input type="checkbox" class="member-select-cb" value="<?= (int)$m['id'] ?>" aria-label="Select <?= esc($m['full_name']) ?>">
                            </td>

                            <!-- 1. Serial Number -->
                            <td class="text-center text-muted" style="font-weight: 500;"><?= $rowNum++ ?></td>

                            <!-- 2. Code -->
                            <td>
                                <span style="font-family: monospace; font-weight: 600; font-size: 11.5px; color: #1e293b; background: #f8fafc; padding: 3px 7px; border-radius: 4px; border: 1px solid #e2e8f0; display: inline-block;">
                                    <?= esc($m['member_code']) ?>
                                </span>
                            </td>

                            <!-- 3. Name -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <?php if ($hasPhoto): ?>
                                        <img src="<?= $photoUrl ?>" alt="Photo" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                    <?php else: ?>
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; color: #475569; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; flex-shrink: 0; border: 1px solid #e2e8f0;">
                                            <?= $initial ?>
                                        </div>
                                    <?php endif; ?>
                                    <a href="<?= site_url('org/members/view/' . $m['id']) ?>" class="text-semibold text-default" style="font-size: 13px; text-decoration: none;">
                                        <?= esc($m['full_name']) ?>
                                    </a>
                                </div>
                            </td>

                            <!-- 4. Blood Group -->
                            <td>
                                <?php if (!empty($m['blood_group_name'])): ?>
                                    <span class="label label-danger" style="font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 3px;">
                                        <?= esc($m['blood_group_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted text-size-small">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- 5. Gender -->
                            <td>
                                <span class="text-size-small text-default"><?= esc($m['gender'] ?? '—') ?></span>
                            </td>

                            <!-- 6. Contact Info -->
                            <td>
                                <div style="font-size: 12px; line-height: 1.4;">
                                    <div><i class="icon-phone2 text-muted" style="font-size: 11px; margin-right: 4px;"></i> <?= esc($m['mobile']) ?></div>
                                    <?php if (!empty($m['email'])): ?>
                                        <div class="text-muted" style="font-size: 11px; margin-top: 2px;"><i class="icon-envelop5 text-muted" style="font-size: 11px; margin-right: 4px;"></i> <?= esc($m['email']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- 7. Location -->
                            <td>
                                <span class="text-size-small text-default"><?= esc($locationStr ?: '—') ?></span>
                            </td>

                            <!-- 8. Status -->
                            <td>
                                <span class="sw-pill-badge <?= $badgeClass ?>"><span class="sw-badge-dot"></span> <?= $statusText ?></span>
                            </td>

                            <!-- 9. Actions -->
                            <td class="text-center">
                                <div class="sw-action-buttons">
                                    <!-- View Profile -->
                                    <a href="<?= site_url('org/members/view/' . $m['id']) ?>" 
                                       class="sw-icon-btn customer" 
                                       title="View Profile">
                                        <i class="icon-eye"></i>
                                    </a>

                                    <!-- Generate Membership Card -->
                                    <a href="<?= site_url('org/members/card/' . $m['id']) ?>" 
                                       class="sw-icon-btn" 
                                       style="color: var(--sw-primary);"
                                       title="Generate Membership Card">
                                        <i class="icon-vcard"></i>
                                    </a>

                                    <!-- Edit Member -->
                                    <a href="<?= site_url('org/members/edit/' . $m['id']) ?>" 
                                       class="sw-icon-btn edit" 
                                       title="Edit Member">
                                        <i class="icon-pencil7"></i>
                                    </a>

                                    <!-- Disable / Enable Member -->
                                    <?php if ($m['membership_status'] === 'active'): ?>
                                        <a href="<?= site_url('org/members/toggle-status/' . $m['id']) ?>" 
                                           class="sw-icon-btn toggle-deactivate" 
                                           style="color: #dc2626; border-color: #fecaca; background: #fef2f2;"
                                           title="Disable Member"
                                           onclick="return confirm('Are you sure you want to disable member \'<?= esc($m['full_name']) ?>\'?');">
                                            <i class="icon-blocked"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= site_url('org/members/toggle-status/' . $m['id']) ?>" 
                                           class="sw-icon-btn toggle-activate" 
                                           style="color: #059669; border-color: #a7f3d0; background: #ecfdf5;"
                                           title="Enable Member">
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

    <!-- Pagination Controls -->
    <?php if ($totalPages > 1): ?>
        <div style="padding: 16px 20px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div class="text-muted text-size-small">
                Showing <strong><?= (($currentPage - 1) * $perPage) + 1 ?></strong> to <strong><?= min($total, $currentPage * $perPage) ?></strong> of <strong><?= $total ?></strong> members
            </div>
            <div>
                <ul class="pagination pagination-sm no-margin">
                    <?php if ($currentPage > 1): ?>
                        <li><a href="<?= site_url('org/members?' . http_build_query(array_merge($filters, ['page' => $currentPage - 1]))) ?>">&laquo; Prev</a></li>
                    <?php endif; ?>

                    <?php for ($p = max(1, $currentPage - 2); $p <= min($totalPages, $currentPage + 2); $p++): ?>
                        <li class="<?= ($p === $currentPage) ? 'active' : '' ?>">
                            <a href="<?= site_url('org/members?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <li><a href="<?= site_url('org/members?' . http_build_query(array_merge($filters, ['page' => $currentPage + 1]))) ?>">Next &raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Hidden Form for Selected Bulk Export / Card Generation -->
<form id="bulkActionForm" method="POST" style="display: none;">
    <?= csrf_field() ?>
    <input type="hidden" name="scope" id="bulkActionScope" value="selected">
    <input type="hidden" name="member_ids" id="bulkActionMemberIds" value="">
</form>

<script>
(function() {
    var selectAllCb = document.getElementById('selectAllMembers');
    var bar = document.getElementById('bulkSelectionBar');
    var countEl = document.getElementById('selectedMembersCount');

    function getCheckedIds() {
        var cbs = document.querySelectorAll('.member-select-cb:checked');
        var ids = [];
        for (var i = 0; i < cbs.length; i++) {
            ids.push(cbs[i].value);
        }
        return ids;
    }

    function updateSelectionUI() {
        var ids = getCheckedIds();
        var allCbs = document.querySelectorAll('.member-select-cb');
        if (countEl) countEl.textContent = ids.length;
        if (bar) bar.style.display = ids.length > 0 ? 'flex' : 'none';
        if (selectAllCb && allCbs.length > 0) {
            selectAllCb.checked = (ids.length === allCbs.length);
            selectAllCb.indeterminate = (ids.length > 0 && ids.length < allCbs.length);
        }
    }

    if (selectAllCb) {
        selectAllCb.addEventListener('change', function() {
            var cbs = document.querySelectorAll('.member-select-cb');
            for (var i = 0; i < cbs.length; i++) {
                cbs[i].checked = selectAllCb.checked;
            }
            updateSelectionUI();
        });
    }

    document.addEventListener('change', function(e) {
        if (e.target && e.target.classList && e.target.classList.contains('member-select-cb')) {
            updateSelectionUI();
        }
    });

    window.clearMemberSelection = function() {
        var cbs = document.querySelectorAll('.member-select-cb');
        for (var i = 0; i < cbs.length; i++) {
            cbs[i].checked = false;
        }
        if (selectAllCb) {
            selectAllCb.checked = false;
            selectAllCb.indeterminate = false;
        }
        updateSelectionUI();
    };

    window.submitBulkMemberAction = function(actionUrl, scope) {
        var ids = getCheckedIds();
        if (scope === 'selected' && ids.length === 0) {
            alert('Please select at least one member using the checkboxes first.');
            return;
        }
        var form = document.getElementById('bulkActionForm');
        form.action = actionUrl;
        document.getElementById('bulkActionScope').value = scope || 'selected';
        document.getElementById('bulkActionMemberIds').value = ids.join(',');
        form.submit();
    };
})();
</script>
<?= $this->endSection() ?>
