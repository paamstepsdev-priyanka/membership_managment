<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<?php
    $hasPhoto = !empty($member['profile_photo']) && file_exists(FCPATH . 'uploads/members/photos/' . $member['profile_photo']);
    $photoUrl = $hasPhoto ? base_url('uploads/members/photos/' . esc($member['profile_photo'])) : null;
    $initial = strtoupper(substr($member['first_name'] ?: 'M', 0, 1));
?>

<!-- Modern Page Header with Member Identity -->
<div class="sw-page-header" style="align-items: center;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <?php if ($hasPhoto): ?>
            <img src="<?= $photoUrl ?>" alt="Profile" style="width: 54px; height: 54px; border-radius: 50%; object-fit: cover; border: 2px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
        <?php else: ?>
            <div style="width: 54px; height: 54px; border-radius: 50%; background: #e2e8f0; color: #334155; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 22px; border: 1px solid #cbd5e1;">
                <?= $initial ?>
            </div>
        <?php endif; ?>

        <div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <h1 style="margin: 0; font-size: 22px; font-weight: 700; color: #0f172a;"><?= esc($member['full_name']) ?></h1>
                <span class="label label-default" style="font-family: monospace; font-size: 12px;"><?= esc($member['member_code']) ?></span>

                <!-- Membership Status Badge -->
                <?php if ($member['membership_status'] === 'active'): ?>
                    <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active Member</span>
                <?php elseif ($member['membership_status'] === 'expired'): ?>
                    <span class="sw-pill-badge expired"><span class="sw-badge-dot"></span> Expired</span>
                <?php elseif ($member['membership_status'] === 'suspended'): ?>
                    <span class="sw-pill-badge suspended"><span class="sw-badge-dot"></span> Suspended</span>
                <?php else: ?>
                    <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                <?php endif; ?>
            </div>

            <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">
                <span><i class="icon-phone2 text-muted" style="font-size: 11px;"></i> <?= esc($member['mobile']) ?></span>
                <?php if (!empty($member['email'])): ?>
                    <span style="margin-left: 12px;"><i class="icon-envelop5 text-muted" style="font-size: 11px;"></i> <?= esc($member['email']) ?></span>
                <?php endif; ?>
                <span style="margin-left: 12px;"><i class="icon-location4 text-muted" style="font-size: 11px;"></i> <?= esc($member['permanent_city']) ?>, <?= esc($member['permanent_state']) ?></span>
            </p>
        </div>
    </div>

    <div class="sw-page-actions">
        <a href="<?= site_url('org/members') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back
        </a>
        <a href="<?= site_url('org/members/card/' . $member['id']) ?>" class="sw-btn-secondary">
            <i class="icon-vcard"></i> Membership Card
        </a>
        <a href="<?= site_url('org/members/edit/' . $member['id']) ?>" class="sw-btn-primary">
            <i class="icon-pencil7"></i> Edit Member
        </a>
    </div>
</div>

<!-- Tabs Card -->
<div class="sw-table-card">
    <div style="border-bottom: 1px solid #e2e8f0; padding: 0 24px;">
        <ul class="nav nav-tabs nav-tabs-bottom" style="margin-bottom: 0; border-bottom: none;">
            <li class="active">
                <a href="#tab-overview" data-toggle="tab" style="font-weight: 600; font-size: 13.5px; padding: 14px 18px;">
                    <i class="icon-profile position-left"></i> Profile Overview
                </a>
            </li>
            <li>
                <a href="#tab-family" data-toggle="tab" style="font-weight: 600; font-size: 13.5px; padding: 14px 18px;">
                    <i class="icon-users4 position-left"></i> Family Directory (<?= count($familyMembers) ?>)
                </a>
            </li>
            <li>
                <a href="#tab-nominees" data-toggle="tab" style="font-weight: 600; font-size: 13.5px; padding: 14px 18px;">
                    <i class="icon-shield-check position-left"></i> Nominees (<?= count($nominees) ?>)
                </a>
            </li>
            <li>
                <a href="#tab-documents" data-toggle="tab" style="font-weight: 600; font-size: 13.5px; padding: 14px 18px;">
                    <i class="icon-file-text2 position-left"></i> Documents (<?= count($documents) ?>)
                </a>
            </li>
            <li>
                <a href="#tab-renewal" data-toggle="tab" style="font-weight: 600; font-size: 13.5px; padding: 14px 18px;">
                    <i class="icon-calendar52 position-left"></i> Membership & Renewal
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content" style="padding: 24px 28px;">
        <!-- ================= TAB 1: OVERVIEW ================= -->
        <div class="tab-pane active" id="tab-overview">
            <!-- Row: Personal & Membership Summary -->
            <div class="row">
                <!-- Personal Info Column -->
                <div class="col-md-6 col-sm-12">
                    <h6 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-user"></i> Personal Details
                    </h6>
                    <table class="table table-clean table-condensed text-size-small" style="margin-bottom: 20px;">
                        <tbody>
                            <tr>
                                <td style="width: 38%; color: #64748b; font-weight: 500;">Full Name</td>
                                <td style="font-weight: 600; color: #0f172a;"><?= esc($member['full_name']) ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Gender</td>
                                <td><?= esc($member['gender']) ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Date of Birth / Age</td>
                                <td>
                                    <?= !empty($member['date_of_birth']) ? date('d M Y', strtotime($member['date_of_birth'])) : 'N/A' ?>
                                    <?php if (!empty($member['age'])): ?>
                                        <span class="text-muted">(<?= $member['age'] ?> years)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Marital Status</td>
                                <td><?= esc($member['marital_status'] ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Blood Group</td>
                                <td>
                                    <?php if (!empty($member['blood_group_name'])): ?>
                                        <span class="label label-danger"><?= esc($member['blood_group_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Not specified</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Nationality</td>
                                <td><?= esc($member['nationality'] ?: 'Indian') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Religion / Caste</td>
                                <td><?= esc($member['religion'] ?: 'N/A') ?> <?= !empty($member['caste_category']) ? '(' . esc($member['caste_category']) . ')' : '' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Membership Info Column -->
                <div class="col-md-6 col-sm-12">
                    <h6 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-vcard"></i> Membership Status & Validity
                    </h6>
                    <table class="table table-clean table-condensed text-size-small" style="margin-bottom: 20px;">
                        <tbody>
                            <tr>
                                <td style="width: 38%; color: #64748b; font-weight: 500;">Membership Plan</td>
                                <td style="font-weight: 600; color: #0f172a;"><?= esc($member['membership_type_name'] ?? 'Standard') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Joining Date</td>
                                <td><?= !empty($member['joining_date']) ? date('d M Y', strtotime($member['joining_date'])) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Validity / Expiry</td>
                                <td>
                                    <?php if (!empty($member['expiry_date'])): ?>
                                        <strong><?= date('d M Y', strtotime($member['expiry_date'])) ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted">Lifetime / Unset</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Membership Fee</td>
                                <td>₹<?= number_format($member['membership_fee'] ?? 0, 2) ?> (<?= strtoupper($member['payment_status'] ?? 'UNPAID') ?>)</td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Designation</td>
                                <td><?= esc($member['designation'] ?: 'Member') ?> <?= !empty($member['committee_name']) ? '(' . esc($member['committee_name']) . ')' : '' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Row: Address Details -->
            <div class="row" style="margin-top: 15px;">
                <div class="col-md-6 col-sm-12">
                    <h6 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-location4"></i> Permanent Residence
                    </h6>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px 18px; font-size: 13px; line-height: 1.6;">
                        <p style="margin: 0; font-weight: 500; color: #0f172a;"><?= nl2br(esc($member['permanent_address'])) ?></p>
                        <div style="margin-top: 6px; color: #475569;">
                            <?= esc($member['permanent_city']) ?><?= !empty($member['permanent_taluka']) ? ', Taluka: ' . esc($member['permanent_taluka']) : '' ?><br>
                            <?= esc($member['permanent_district']) ?><?= !empty($member['permanent_state']) ? ', ' . esc($member['permanent_state']) : '' ?> - <?= esc($member['permanent_pincode']) ?><br>
                            <?= esc($member['permanent_country'] ?: 'India') ?>
                            <?php if (!empty($member['permanent_village'])): ?>
                                <br><span class="text-muted">Origin / Village: <strong><?= esc($member['permanent_village']) ?></strong></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <h6 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-home"></i> Current / Mailing Address
                    </h6>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px 18px; font-size: 13px; line-height: 1.6;">
                        <?php if ($member['same_as_permanent_address']): ?>
                            <span class="text-muted"><i class="icon-check text-success"></i> Same as permanent address</span>
                        <?php else: ?>
                            <p style="margin: 0; font-weight: 500; color: #0f172a;"><?= nl2br(esc($member['current_address'] ?: 'N/A')) ?></p>
                            <div style="margin-top: 6px; color: #475569;">
                                <?= esc($member['current_city']) ?>, <?= esc($member['current_state']) ?> - <?= esc($member['current_pincode']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Row: Professional & Emergency Summary -->
            <div class="row" style="margin-top: 25px;">
                <div class="col-md-6 col-sm-12">
                    <h6 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-briefcase"></i> Professional & Academic Profile
                    </h6>
                    <table class="table table-clean table-condensed text-size-small">
                        <tbody>
                            <tr>
                                <td style="width: 38%; color: #64748b; font-weight: 500;">Qualification</td>
                                <td style="font-weight: 600;"><?= esc($member['qualification_name'] ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Occupation</td>
                                <td style="font-weight: 600;"><?= esc($member['occupation_name'] ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Company / Firm</td>
                                <td><?= esc($member['company_name'] ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Annual Income</td>
                                <td><?= esc($member['annual_income'] ?: 'N/A') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-md-6 col-sm-12">
                    <h6 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-users4"></i> Family Directory Summary
                    </h6>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 18px 20px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <div class="text-muted text-size-small text-semibold text-uppercase">Registered Family Members</div>
                                <h3 class="text-semibold no-margin" style="color: #0f172a; margin-top: 4px;"><?= count($familyMembers) ?></h3>
                            </div>
                            <div class="sw-stat-icon-wrapper blue" style="width: 44px; height: 44px; font-size: 20px;">
                                <i class="icon-users4"></i>
                            </div>
                        </div>
                        <p class="text-muted text-size-small" style="margin-top: 10px; margin-bottom: 0;">
                            Family member profiles are maintained in the dedicated Family Directory tab.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= TAB 2: FAMILY MEMBERS ================= -->
        <div class="tab-pane" id="tab-family">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <div>
                    <h5 class="text-semibold no-margin" style="color: #0f172a;">Family Members Directory</h5>
                    <p class="text-muted text-size-small" style="margin-top: 2px;">Stored in normalized `org_member_family` table with isolated relations.</p>
                </div>
                <button type="button" class="sw-btn-primary" data-toggle="collapse" data-target="#addFamilyFormBlock">
                    <i class="icon-plus22"></i> Add Family Member
                </button>
            </div>

            <!-- Add Family Collapsible Form -->
            <div class="collapse" id="addFamilyFormBlock" style="margin-bottom: 20px;">
                <div class="panel panel-body" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px 24px;">
                    <form action="<?= site_url('org/members/add-family/' . $member['id']) ?>" method="POST" autocomplete="off" novalidate>
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Middle Name</label>
                                    <input type="text" name="middle_name" class="form-control" placeholder="Middle Name">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Last Name</label>
                                    <input type="text" name="last_name" class="form-control" placeholder="Last Name">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Relationship <span class="text-danger">*</span></label>
                                    <select name="relationship_id" class="form-control" required>
                                        <option value="">-- Select Relationship --</option>
                                        <?php foreach ($relationships as $r): ?>
                                            <option value="<?= $r['id'] ?>"><?= esc($r['relationship_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="">-- Gender --</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Date of Birth</label>
                                    <input type="date" name="date_of_birth" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Mobile Number</label>
                                    <input type="text" name="mobile" class="form-control" placeholder="Mobile">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Blood Group</label>
                                    <select name="blood_group_id" class="form-control">
                                        <option value="">-- Blood Group --</option>
                                        <?php foreach ($bloodGroups as $bg): ?>
                                            <option value="<?= $bg['id'] ?>"><?= esc($bg['blood_group_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Occupation</label>
                                    <select name="occupation_id" class="form-control">
                                        <option value="">-- Occupation --</option>
                                        <?php foreach ($occupations as $occ): ?>
                                            <option value="<?= $occ['id'] ?>"><?= esc($occ['occupation_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 10px;">
                            <label style="margin: 0; font-weight: 500;">
                                <input type="checkbox" name="is_dependent" value="1" checked> Dependent Member
                            </label>
                            <div>
                                <button type="button" class="btn btn-default btn-sm" data-toggle="collapse" data-target="#addFamilyFormBlock">Cancel</button>
                                <button type="submit" class="sw-btn-primary" style="margin-left: 8px;">Save Family Member</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Family Table -->
            <div class="table-responsive">
                <table class="sw-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">#</th>
                            <th>Full Name</th>
                            <th>Relationship</th>
                            <th>Gender / Age</th>
                            <th>Contact / Mobile</th>
                            <th>Blood Group</th>
                            <th>Dependent</th>
                            <th class="text-center" style="width: 80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($familyMembers)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted" style="padding: 30px;">
                                    <i class="icon-users4 icon-2x display-block" style="margin-bottom: 6px;"></i>
                                    No family members registered for this member yet.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $fIdx = 1; foreach ($familyMembers as $f): ?>
                                <tr>
                                    <td><?= $fIdx++ ?></td>
                                    <td>
                                        <span class="text-semibold text-default"><?= esc($f['full_name']) ?></span>
                                    </td>
                                    <td>
                                        <span class="label label-info" style="font-size: 11px;"><?= esc($f['relationship_name'] ?? 'Relation') ?></span>
                                    </td>
                                    <td>
                                        <?= esc($f['gender'] ?: 'N/A') ?>
                                        <?php if (!empty($f['age'])): ?>
                                            <span class="text-muted">(<?= $f['age'] ?>y)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($f['mobile'] ?: '--') ?></td>
                                    <td>
                                        <?php if (!empty($f['blood_group_name'])): ?>
                                            <span class="label label-danger"><?= esc($f['blood_group_name']) ?></span>
                                        <?php else: ?>
                                            --
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= $f['is_dependent'] ? '<span class="label label-success">Yes</span>' : '<span class="label label-default">No</span>' ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= site_url('org/members/delete-family/' . $member['id'] . '/' . $f['id']) ?>" class="sw-btn-icon" title="Remove Family Member" onclick="return confirm('Remove family member \'<?= esc($f['full_name']) ?>\'?');">
                                            <i class="icon-trash text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= TAB 3: NOMINEES ================= -->
        <div class="tab-pane" id="tab-nominees">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <div>
                    <h5 class="text-semibold no-margin" style="color: #0f172a;">Member Nominees</h5>
                    <p class="text-muted text-size-small" style="margin-top: 2px;">Designated beneficiaries with respective allocation share percentages.</p>
                </div>
                <button type="button" class="sw-btn-primary" data-toggle="collapse" data-target="#addNomineeBlock">
                    <i class="icon-plus22"></i> Add Nominee
                </button>
            </div>

            <!-- Add Nominee Collapsible Form -->
            <div class="collapse" id="addNomineeBlock" style="margin-bottom: 20px;">
                <div class="panel panel-body" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px 24px;">
                    <form action="<?= site_url('org/members/add-nominee/' . $member['id']) ?>" method="POST" autocomplete="off" novalidate>
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Nominee Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="nominee_name" class="form-control" placeholder="Full Name" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Relationship <span class="text-danger">*</span></label>
                                    <select name="relationship_id" class="form-control" required>
                                        <option value="">-- Select Relationship --</option>
                                        <?php foreach ($relationships as $r): ?>
                                            <option value="<?= $r['id'] ?>"><?= esc($r['relationship_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Share Percentage (%) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="1" max="100" name="share_percentage" class="form-control" placeholder="e.g. 100" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Mobile Number</label>
                                    <input type="text" name="mobile" class="form-control" placeholder="e.g. 9820123456">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Date of Birth</label>
                                    <input type="date" name="date_of_birth" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Residential Address</label>
                                    <input type="text" name="address" class="form-control" placeholder="Street / City">
                                </div>
                            </div>
                        </div>

                        <div class="text-right" style="margin-top: 10px;">
                            <button type="button" class="btn btn-default btn-sm" data-toggle="collapse" data-target="#addNomineeBlock">Cancel</button>
                            <button type="submit" class="sw-btn-primary" style="margin-left: 8px;">Save Nominee</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nominees Table -->
            <div class="table-responsive">
                <table class="sw-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">#</th>
                            <th>Nominee Name</th>
                            <th>Relationship</th>
                            <th>Share %</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th class="text-center" style="width: 80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($nominees)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding: 30px;">
                                    <i class="icon-shield-check icon-2x display-block" style="margin-bottom: 6px;"></i>
                                    No nominees designated for this member.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $nIdx = 1; foreach ($nominees as $n): ?>
                                <tr>
                                    <td><?= $nIdx++ ?></td>
                                    <td><strong class="text-default"><?= esc($n['nominee_name']) ?></strong></td>
                                    <td><span class="label label-info"><?= esc($n['relationship_name'] ?? 'Relation') ?></span></td>
                                    <td><strong class="text-primary"><?= number_format($n['share_percentage'], 1) ?>%</strong></td>
                                    <td><?= esc($n['mobile'] ?: '--') ?></td>
                                    <td><?= esc($n['address'] ?: '--') ?></td>
                                    <td class="text-center">
                                        <a href="<?= site_url('org/members/delete-nominee/' . $member['id'] . '/' . $n['id']) ?>" class="sw-btn-icon" title="Remove Nominee" onclick="return confirm('Remove nominee \'<?= esc($n['nominee_name']) ?>\'?');">
                                            <i class="icon-trash text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= TAB 4: DOCUMENTS ================= -->
        <div class="tab-pane" id="tab-documents">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <div>
                    <h5 class="text-semibold no-margin" style="color: #0f172a;">Member Documents & KYC Proofs</h5>
                    <p class="text-muted text-size-small" style="margin-top: 2px;">Upload Aadhaar, PAN card, address certificates, and admission files.</p>
                </div>
                <button type="button" class="sw-btn-primary" data-toggle="collapse" data-target="#uploadDocBlock">
                    <i class="icon-upload"></i> Upload Document
                </button>
            </div>

            <!-- Upload Document Collapsible Form -->
            <div class="collapse" id="uploadDocBlock" style="margin-bottom: 20px;">
                <div class="panel panel-body" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px 24px;">
                    <form action="<?= site_url('org/members/upload-doc/' . $member['id']) ?>" method="POST" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Document Type <span class="text-danger">*</span></label>
                                    <select name="document_type" class="form-control" required>
                                        <option value="">-- Select Type --</option>
                                        <option value="Aadhaar Card">Aadhaar Card</option>
                                        <option value="PAN Card">PAN Card</option>
                                        <option value="Voter ID">Voter ID</option>
                                        <option value="Passport">Passport</option>
                                        <option value="Birth Certificate">Birth Certificate</option>
                                        <option value="Address Proof">Address Proof</option>
                                        <option value="Membership Form">Signed Membership Form</option>
                                        <option value="Other">Other Certificate / Document</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Document / ID Number</label>
                                    <input type="text" name="document_number" class="form-control" placeholder="e.g. XXXX-XXXX-1234">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label text-semibold">Choose File (PDF/Image max 5MB) <span class="text-danger">*</span></label>
                                    <input type="file" name="document_file" class="form-control" accept=".pdf,image/jpeg,image/png" required>
                                </div>
                            </div>
                        </div>

                        <div class="text-right" style="margin-top: 10px;">
                            <button type="button" class="btn btn-default btn-sm" data-toggle="collapse" data-target="#uploadDocBlock">Cancel</button>
                            <button type="submit" class="sw-btn-primary" style="margin-left: 8px;">Upload Document</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Documents Table -->
            <div class="table-responsive">
                <table class="sw-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">#</th>
                            <th>Document Type</th>
                            <th>Document Number</th>
                            <th>File Info</th>
                            <th>Uploaded On</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 110px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($documents)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding: 30px;">
                                    <i class="icon-file-text2 icon-2x display-block" style="margin-bottom: 6px;"></i>
                                    No documents uploaded for this member.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $dIdx = 1; foreach ($documents as $doc): ?>
                                <tr>
                                    <td><?= $dIdx++ ?></td>
                                    <td><strong class="text-default"><?= esc($doc['document_type']) ?></strong></td>
                                    <td><?= esc($doc['document_number'] ?: '--') ?></td>
                                    <td>
                                        <span class="label label-default" style="font-size: 11px; text-transform: uppercase;"><?= esc($doc['file_ext'] ?? 'file') ?></span>
                                        <span class="text-muted text-size-small"><?= $doc['file_size_kb'] ? $doc['file_size_kb'] . ' KB' : '' ?></span>
                                    </td>
                                    <td><?= date('d M Y, H:i', strtotime($doc['uploaded_at'])) ?></td>
                                    <td><span class="label label-success">Verified</span></td>
                                    <td class="text-center">
                                        <div style="display: inline-flex; gap: 4px;">
                                            <a href="<?= base_url('uploads/members/documents/' . esc($doc['document_file'])) ?>" target="_blank" class="sw-btn-icon" title="View / Download Document">
                                                <i class="icon-download4"></i>
                                            </a>
                                            <a href="<?= site_url('org/members/delete-doc/' . $member['id'] . '/' . $doc['id']) ?>" class="sw-btn-icon" title="Delete Document" onclick="return confirm('Delete this uploaded document?');">
                                                <i class="icon-trash text-danger"></i>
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

        <!-- ================= TAB 5: MEMBERSHIP & RENEWAL ================= -->
        <div class="tab-pane" id="tab-renewal">
            <div class="row">
                <!-- Current Plan Status Column -->
                <div class="col-md-6 col-sm-12">
                    <h5 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-vcard"></i> Current Subscription Status
                    </h5>
                    <table class="table table-clean table-condensed text-size-small" style="margin-top: 10px;">
                        <tbody>
                            <tr>
                                <td style="width: 40%; color: #64748b; font-weight: 500;">Membership Plan</td>
                                <td style="font-weight: 600; font-size: 14px;"><?= esc($member['membership_type_name'] ?? 'Standard') ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Membership Status</td>
                                <td>
                                    <?php if ($member['membership_status'] === 'active'): ?>
                                        <span class="sw-pill-badge active"><span class="sw-badge-dot"></span> Active</span>
                                    <?php elseif ($member['membership_status'] === 'expired'): ?>
                                        <span class="sw-pill-badge expired"><span class="sw-badge-dot"></span> Expired</span>
                                    <?php else: ?>
                                        <span class="sw-pill-badge inactive"><span class="sw-badge-dot"></span> Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Joining Date</td>
                                <td><?= !empty($member['joining_date']) ? date('d M Y', strtotime($member['joining_date'])) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Expiration Date</td>
                                <td>
                                    <?php if (!empty($member['expiry_date'])): ?>
                                        <strong style="color: #0f172a; font-size: 13.5px;"><?= date('d M Y', strtotime($member['expiry_date'])) ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted">Lifetime Membership</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Payment Status</td>
                                <td>
                                    <span class="label <?= ($member['payment_status'] === 'paid') ? 'label-success' : 'label-danger' ?>">
                                        <?= strtoupper($member['payment_status'] ?? 'UNPAID') ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #64748b; font-weight: 500;">Membership Fee</td>
                                <td>₹<?= number_format($member['membership_fee'] ?? 0, 2) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Renew Subscription Column -->
                <div class="col-md-6 col-sm-12">
                    <h5 class="text-semibold" style="margin-top: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-loop3"></i> Renew Membership Term
                    </h5>
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px 24px;">
                        <form action="<?= site_url('org/members/renew/' . $member['id']) ?>" method="POST" novalidate>
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="control-label text-semibold">New Expiry Date <span class="text-danger">*</span></label>
                                <input type="date" name="expiry_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 year')) ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="control-label text-semibold">Renewal Fee Collected (₹)</label>
                                <input type="number" step="0.01" name="membership_fee" class="form-control" value="<?= esc($member['membership_fee'] ?? '0.00') ?>" required>
                            </div>

                            <button type="submit" class="sw-btn-primary" style="width: 100%; justify-content: center;">
                                <i class="icon-checkmark3 position-left"></i> Confirm Renewal & Activate
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

