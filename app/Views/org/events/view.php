<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<?php
    $statusClass = 'active';
    $statusLabel = 'Upcoming';
    if ($event['status'] === 'ongoing') {
        $statusClass = 'active';
        $statusLabel = 'Ongoing';
    } elseif ($event['status'] === 'completed') {
        $statusClass = 'admin';
        $statusLabel = 'Completed';
    } elseif ($event['status'] === 'cancelled') {
        $statusClass = 'inactive';
        $statusLabel = 'Cancelled';
    } else {
        $statusClass = 'vendor';
        $statusLabel = 'Upcoming';
    }

    $dateFormatted = !empty($event['event_date']) ? date('l, d F Y', strtotime($event['event_date'])) : '—';
    if (!empty($event['end_date']) && $event['end_date'] !== $event['event_date']) {
        $dateFormatted .= ' &mdash; ' . date('l, d F Y', strtotime($event['end_date']));
    }

    $timeFormatted = '—';
    if (!empty($event['start_time'])) {
        $startT = date('h:i A', strtotime($event['start_time']));
        if (!empty($event['end_time'])) {
            $endT = date('h:i A', strtotime($event['end_time']));
            $timeFormatted = "{$startT} - {$endT}";
        } else {
            $timeFormatted = $startT;
        }
    }
?>

<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-calendar3"></i> <?= esc($event['event_name']) ?></h1>
        <p>Event details, schedule timing, venue information, and registration terms.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/events') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Events
        </a>
        <a href="<?= site_url('org/events/edit/' . $event['id']) ?>" class="sw-btn-primary">
            <i class="icon-pencil7"></i> Edit Event
        </a>
        <a href="<?= site_url('org/events/delete/' . $event['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?');" style="margin-left: 6px;">
            <i class="icon-trash"></i> Delete
        </a>
    </div>
</div>

<!-- Details Card -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <!-- Top Summary Banner -->
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; margin-bottom: 24px; gap: 14px;">
            <div>
                <span style="font-family: monospace; font-weight: 700; font-size: 13px; color: #1e293b; background: #f8fafc; padding: 5px 10px; border-radius: 4px; border: 1px solid #cbd5e1; display: inline-block;">
                    <?= esc($event['event_code']) ?>
                </span>
                <span class="label label-default" style="font-size: 12px; font-weight: 500; padding: 4px 10px; border-radius: 4px; margin-left: 8px;">
                    <?= esc($event['event_type']) ?>
                </span>
            </div>
            <div>
                <span class="sw-pill-badge <?= $statusClass ?>" style="font-size: 13px; padding: 6px 14px;">
                    <span class="sw-badge-dot"></span> <?= $statusLabel ?>
                </span>
            </div>
        </div>

        <!-- Section 1: Schedule & Timing -->
        <div class="row" style="margin-bottom: 18px;">
            <div class="col-xs-12">
                <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                    <i class="icon-alarm" style="margin-right: 6px;"></i> Schedule & Timing
                </h5>
            </div>
        </div>

        <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="control-label text-muted text-size-small">Event Date</label>
                    <div class="text-semibold" style="font-size: 14px; color: #1e293b;">
                        <i class="icon-calendar2 text-primary" style="margin-right: 6px;"></i>
                        <?= $dateFormatted ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="control-label text-muted text-size-small">Event Time</label>
                    <div class="text-semibold" style="font-size: 14px; color: #1e293b;">
                        <i class="icon-watch2 text-primary" style="margin-right: 6px;"></i>
                        <?= esc($timeFormatted) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Venue & Location -->
        <div class="row" style="margin-bottom: 18px;">
            <div class="col-xs-12">
                <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                    <i class="icon-location4" style="margin-right: 6px;"></i> Venue & Location
                </h5>
            </div>
        </div>

        <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="control-label text-muted text-size-small">Venue Name</label>
                    <div class="text-semibold" style="font-size: 14px; color: #1e293b;">
                        <?= esc($event['venue']) ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="control-label text-muted text-size-small">Venue Address</label>
                    <div style="font-size: 13px; color: #334155;">
                        <?= !empty($event['venue_address']) ? nl2br(esc($event['venue_address'])) : '<span class="text-muted">—</span>' ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Participation & Fees -->
        <div class="row" style="margin-bottom: 18px;">
            <div class="col-xs-12">
                <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                    <i class="icon-coin-dollar" style="margin-right: 6px;"></i> Participation & Registration
                </h5>
            </div>
        </div>

        <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="control-label text-muted text-size-small">Registration Fee</label>
                    <div class="text-semibold" style="font-size: 14px; color: #1e293b;">
                        <?php if (!empty($event['registration_fee']) && (float)$event['registration_fee'] > 0): ?>
                            ₹<?= number_format((float)$event['registration_fee'], 2) ?>
                        <?php else: ?>
                            <span class="label label-success" style="font-size: 11px;">Free Entry</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label class="control-label text-muted text-size-small">Capacity / Max Attendees</label>
                    <div class="text-semibold" style="font-size: 14px; color: #1e293b;">
                        <?php if (!empty($event['max_attendees']) && (int)$event['max_attendees'] > 0): ?>
                            <?= number_format((int)$event['max_attendees']) ?> Attendees
                        <?php else: ?>
                            <span class="text-muted">Unlimited</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Description & Agenda -->
        <?php if (!empty($event['description'])): ?>
            <div class="row" style="margin-bottom: 18px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-file-text2" style="margin-right: 6px;"></i> Event Description & Agenda
                    </h5>
                </div>
            </div>

            <div class="row" style="margin-bottom: 20px;">
                <div class="col-xs-12">
                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px 20px; font-size: 13.5px; line-height: 1.6; color: #334155;">
                        <?= nl2br(esc($event['description'])) ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Metadata Footer -->
        <div style="margin-top: 25px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 12px; color: #64748b;">
            <div>
                Created on: <strong><?= !empty($event['created_at']) ? date('d M Y, h:i A', strtotime($event['created_at'])) : '—' ?></strong>
                <?php if (!empty($event['updated_at'])): ?>
                    &bull; Last modified: <strong><?= date('d M Y, h:i A', strtotime($event['updated_at'])) ?></strong>
                <?php endif; ?>
            </div>
            <div>
                <a href="<?= site_url('org/events') ?>" class="sw-btn-secondary">
                    <i class="icon-arrow-left52"></i> Back to Directory
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

