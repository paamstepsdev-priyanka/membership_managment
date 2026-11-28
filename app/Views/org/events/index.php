<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Modern Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-calendar3"></i> Events Management</h1>
        <p>Schedule, manage, and coordinate organization events, meetings, and programs.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/events/export?' . http_build_query($filters)) ?>" class="sw-btn-secondary" title="Export current events list">
            <i class="icon-file-excel"></i> Export CSV
        </a>
        <a href="<?= site_url('org/events/create') ?>" class="sw-btn-primary">
            <i class="icon-plus22"></i> Add Event
        </a>
    </div>
</div>

<!-- Modern Filter Toolbar Card -->
<div class="sw-filter-card">
    <form action="<?= site_url('org/events') ?>" method="GET" class="sw-filter-grid">
        <div class="sw-search-group">
            <input type="text" name="search" class="sw-input" placeholder="Search by event name, code, venue, type..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>

        <div>
            <select name="event_type" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Event Types --</option>
                <?php foreach ($eventTypes as $type): ?>
                    <option value="<?= esc($type) ?>" <?= (($filters['event_type'] ?? '') === $type) ? 'selected' : '' ?>>
                        <?= esc($type) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="status" class="sw-select" onchange="this.form.submit()">
                <option value="">-- All Status --</option>
                <?php foreach ($statuses as $statusCode => $statusLabel): ?>
                    <option value="<?= esc($statusCode) ?>" <?= (($filters['status'] ?? '') === $statusCode) ? 'selected' : '' ?>>
                        <?= esc($statusLabel) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <input type="date" name="event_date" class="sw-input" value="<?= esc($filters['event_date'] ?? '') ?>" title="Filter by Event Date">
        </div>

        <button type="submit" class="sw-btn-primary"><i class="icon-filter3"></i> Filter</button>
        <?php if (!empty($filters['search']) || !empty($filters['event_type']) || !empty($filters['status']) || !empty($filters['event_date'])): ?>
            <a href="<?= site_url('org/events') ?>" class="sw-btn-secondary"><i class="icon-reset"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Modern Data Table Card -->
<div class="sw-table-card">
    <div class="sw-table-header">
        <div class="sw-table-title">
            <i class="icon-table2" style="margin-right: 6px;"></i> Organization Events
        </div>
        <div class="sw-table-info">
            Total records: <strong><?= number_format($total) ?></strong> (Page <?= $currentPage ?> of <?= max(1, $totalPages) ?>)
        </div>
    </div>

    <div class="sw-table-responsive">
        <table class="sw-table">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Event Name</th>
                    <th style="width: 140px;">Event Code</th>
                    <th style="width: 120px;">Event Date</th>
                    <th style="width: 130px;">Event Time</th>
                    <th>Venue</th>
                    <th style="width: 140px;">Event Type</th>
                    <th style="width: 110px;">Status</th>
                    <th class="text-center" style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted" style="padding: 40px;">
                            <i class="icon-calendar3 icon-3x display-block" style="margin-bottom: 10px;"></i>
                            <h6 class="no-margin text-semibold">No Events Found</h6>
                            <p class="text-size-small" style="margin-top: 5px;">Create and schedule your organization's first event to start engaging with members.</p>
                            <a href="<?= site_url('org/events/create') ?>" class="sw-btn-primary" style="margin-top: 10px;">
                                <i class="icon-plus22"></i> Add First Event
                            </a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $rowNum = ($currentPage - 1) * $perPage + 1;
                    foreach ($events as $e): 
                        // Status badge logic
                        $statusClass = 'active';
                        $statusLabel = 'Upcoming';
                        if ($e['status'] === 'ongoing') {
                            $statusClass = 'active';
                            $statusLabel = 'Ongoing';
                        } elseif ($e['status'] === 'completed') {
                            $statusClass = 'admin';
                            $statusLabel = 'Completed';
                        } elseif ($e['status'] === 'cancelled') {
                            $statusClass = 'inactive';
                            $statusLabel = 'Cancelled';
                        } else {
                            $statusClass = 'vendor';
                            $statusLabel = 'Upcoming';
                        }

                        // Date format
                        $dateFormatted = !empty($e['event_date']) ? date('d M Y', strtotime($e['event_date'])) : '—';
                        if (!empty($e['end_date']) && $e['end_date'] !== $e['event_date']) {
                            $dateFormatted .= '<br><span class="text-muted text-size-mini">to ' . date('d M Y', strtotime($e['end_date'])) . '</span>';
                        }

                        // Time format
                        $timeFormatted = '—';
                        if (!empty($e['start_time'])) {
                            $startT = date('h:i A', strtotime($e['start_time']));
                            if (!empty($e['end_time'])) {
                                $endT = date('h:i A', strtotime($e['end_time']));
                                $timeFormatted = "{$startT} - {$endT}";
                            } else {
                                $timeFormatted = $startT;
                            }
                        }
                    ?>
                        <tr>
                            <!-- 1. Serial Number -->
                            <td class="text-center text-muted" style="font-weight: 500;"><?= $rowNum++ ?></td>

                            <!-- 2. Event Name -->
                            <td>
                                <a href="<?= site_url('org/events/view/' . $e['id']) ?>" class="text-semibold text-default" style="font-size: 13px; text-decoration: none;">
                                    <?= esc($e['event_name']) ?>
                                </a>
                                <?php if (!empty($e['registration_fee']) && (float)$e['registration_fee'] > 0): ?>
                                    <div class="text-muted text-size-mini">
                                        <i class="icon-cash3" style="font-size: 10px;"></i> Fee: ₹<?= number_format((float)$e['registration_fee'], 2) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- 3. Event Code -->
                            <td>
                                <span style="font-family: monospace; font-weight: 600; font-size: 11.5px; color: #1e293b; background: #f8fafc; padding: 3px 7px; border-radius: 4px; border: 1px solid #e2e8f0; display: inline-block;">
                                    <?= esc($e['event_code']) ?>
                                </span>
                            </td>

                            <!-- 4. Event Date -->
                            <td>
                                <span class="text-semibold text-size-small"><?= $dateFormatted ?></span>
                            </td>

                            <!-- 5. Event Time -->
                            <td>
                                <span class="text-size-small text-muted"><i class="icon-alarm" style="font-size: 11px; margin-right: 4px;"></i><?= esc($timeFormatted) ?></span>
                            </td>

                            <!-- 6. Venue -->
                            <td>
                                <div style="font-size: 12px; line-height: 1.4;">
                                    <i class="icon-location4 text-muted" style="font-size: 11px; margin-right: 3px;"></i>
                                    <span class="text-semibold"><?= esc($e['venue']) ?></span>
                                    <?php if (!empty($e['venue_address'])): ?>
                                        <div class="text-muted text-size-mini" style="max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= esc($e['venue_address']) ?>">
                                            <?= esc($e['venue_address']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- 7. Event Type -->
                            <td>
                                <span class="label label-default" style="font-size: 11px; font-weight: 500; padding: 2px 7px; border-radius: 3px;">
                                    <?= esc($e['event_type']) ?>
                                </span>
                            </td>

                            <!-- 8. Status -->
                            <td>
                                <span class="sw-pill-badge <?= $statusClass ?>">
                                    <span class="sw-badge-dot"></span> <?= $statusLabel ?>
                                </span>
                            </td>

                            <!-- 9. Actions -->
                            <td class="text-center">
                                <div class="sw-action-buttons">
                                    <!-- View Details -->
                                    <a href="<?= site_url('org/events/view/' . $e['id']) ?>" 
                                       class="sw-icon-btn customer" 
                                       title="View Event Details">
                                        <i class="icon-eye"></i>
                                    </a>

                                    <!-- Edit Event -->
                                    <a href="<?= site_url('org/events/edit/' . $e['id']) ?>" 
                                       class="sw-icon-btn edit" 
                                       title="Edit Event">
                                        <i class="icon-pencil7"></i>
                                    </a>

                                    <!-- Delete Event -->
                                    <a href="<?= site_url('org/events/delete/' . $e['id']) ?>" 
                                       class="sw-icon-btn delete" 
                                       title="Delete Event"
                                       onclick="return confirm('Are you sure you want to delete event &quot;<?= esc($e['event_name'], 'js') ?>&quot;? This action cannot be undone.');">
                                        <i class="icon-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Table Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="sw-table-footer">
            <div class="sw-pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="<?= site_url('org/events?' . http_build_query(array_merge($filters, ['page' => $currentPage - 1]))) ?>" class="sw-page-link">
                        <i class="icon-arrow-left12"></i> Prev
                    </a>
                <?php endif; ?>

                <?php 
                $startP = max(1, $currentPage - 2);
                $endP   = min($totalPages, $currentPage + 2);
                for ($p = $startP; $p <= $endP; $p++): 
                ?>
                    <a href="<?= site_url('org/events?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>" class="sw-page-link <?= ($p === $currentPage) ? 'active' : '' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= site_url('org/events?' . http_build_query(array_merge($filters, ['page' => $currentPage + 1]))) ?>" class="sw-page-link">
                        Next <i class="icon-arrow-right13"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

