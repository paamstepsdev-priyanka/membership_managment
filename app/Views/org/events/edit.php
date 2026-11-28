<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-pencil7"></i> Edit Event</h1>
        <p>Update event schedule, venue location, status, and participation details.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/events/view/' . $event['id']) ?>" class="sw-btn-secondary">
            <i class="icon-eye"></i> View Event Details
        </a>
        <a href="<?= site_url('org/events') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Events
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('org/events/update/' . $event['id']) ?>" method="POST" autocomplete="off" id="eventEditForm" novalidate>
            <?= csrf_field() ?>

            <!-- Section 1: Event Identity & Schedule -->
            <div class="row" style="margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-calendar3" style="margin-right: 6px;"></i> Event Information & Schedule
                    </h5>
                </div>
            </div>

            <!-- Event Code (Readonly) & Event Name -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Event Code</label>
                        <input type="text" class="form-control" value="<?= esc($event['event_code']) ?>" readonly style="background-color: #f8fafc; font-weight: 600; font-family: monospace;">
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Event Name <span class="text-danger">*</span></label>
                        <input type="text" name="event_name" class="form-control" placeholder="e.g. Annual General Body Meeting 2026" value="<?= esc(old('event_name') ?? $event['event_name']) ?>" required>
                        <?= field_error('event_name') ?>
                    </div>
                </div>
            </div>

            <!-- Event Type & Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Event Type <span class="text-danger">*</span></label>
                        <select name="event_type" class="form-control" required>
                            <option value="">-- Select Event Type --</option>
                            <?php foreach ($eventTypes as $type): ?>
                                <option value="<?= esc($type) ?>" <?= ((old('event_type') ?? $event['event_type']) === $type) ? 'selected' : '' ?>>
                                    <?= esc($type) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('event_type') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <?php foreach ($statuses as $statusCode => $statusLabel): ?>
                                <option value="<?= esc($statusCode) ?>" <?= ((old('status') ?? $event['status']) === $statusCode) ? 'selected' : '' ?>>
                                    <?= esc($statusLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('status') ?>
                    </div>
                </div>
            </div>

            <!-- Event Date & End Date -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Event Date <span class="text-danger">*</span></label>
                        <input type="date" name="event_date" class="form-control" value="<?= esc(old('event_date') ?? $event['event_date']) ?>" required>
                        <?= field_error('event_date') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">End Date (Optional)</label>
                        <input type="date" name="end_date" class="form-control" value="<?= esc(old('end_date') ?? $event['end_date']) ?>" placeholder="Leave blank if single-day event">
                        <?= field_error('end_date') ?>
                    </div>
                </div>
            </div>

            <!-- Start Time & End Time -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Start Time</label>
                        <input type="time" name="start_time" class="form-control" value="<?= esc(old('start_time') ?? ($event['start_time'] ? substr($event['start_time'], 0, 5) : '')) ?>">
                        <?= field_error('start_time') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">End Time</label>
                        <input type="time" name="end_time" class="form-control" value="<?= esc(old('end_time') ?? ($event['end_time'] ? substr($event['end_time'], 0, 5) : '')) ?>">
                        <?= field_error('end_time') ?>
                    </div>
                </div>
            </div>

            <!-- Section 2: Venue & Capacity -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-location4" style="margin-right: 6px;"></i> Venue & Participation Details
                    </h5>
                </div>
            </div>

            <!-- Venue Name & Registration Fee -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Venue / Location Name <span class="text-danger">*</span></label>
                        <input type="text" name="venue" class="form-control" placeholder="e.g. Community Hall / Grand Ballroom" value="<?= esc(old('venue') ?? $event['venue']) ?>" required>
                        <?= field_error('venue') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Registration Fee (₹)</label>
                        <input type="number" step="0.01" name="registration_fee" class="form-control" placeholder="0.00" value="<?= esc(old('registration_fee') ?? $event['registration_fee']) ?>">
                        <?= field_error('registration_fee') ?>
                    </div>
                </div>
            </div>

            <!-- Max Attendees & Spacer -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Maximum Attendees / Capacity</label>
                        <input type="number" name="max_attendees" class="form-control" placeholder="Leave empty for unlimited" value="<?= esc(old('max_attendees') ?? $event['max_attendees']) ?>">
                        <?= field_error('max_attendees') ?>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold text-muted">&nbsp;</label>
                        <p class="text-size-small text-muted" style="margin-top: 7px;">
                            <i class="icon-info22 text-primary" style="font-size: 12px;"></i> Set maximum capacity to limit attendance or leave blank for open registration.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Full Venue Address (Full Width) -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Complete Venue Address</label>
                        <textarea name="venue_address" class="form-control" rows="2" placeholder="Street address, landmarks, city, pincode..."><?= esc(old('venue_address') ?? $event['venue_address']) ?></textarea>
                        <?= field_error('venue_address') ?>
                    </div>
                </div>
            </div>

            <!-- Section 3: Event Description -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-file-text2" style="margin-right: 6px;"></i> Event Agenda & Description
                    </h5>
                </div>
            </div>

            <!-- Description (Full Width) -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Event Description & Agenda</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Brief outline of event objectives, schedule, topics, guest speakers..."><?= esc(old('description') ?? $event['description']) ?></textarea>
                        <?= field_error('description') ?>
                    </div>
                </div>
            </div>

            <!-- Form Action Buttons at bottom right inside the same card -->
            <div style="margin-top: 25px; padding-top: 18px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                <a href="<?= site_url('org/events') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-checkmark3 position-left"></i> Update Event
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

