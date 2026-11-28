<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-pencil7"></i> Edit Member: <?= esc($member['full_name']) ?></h1>
        <p>Update membership credentials, personal details, contact data, and administrative approval status.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/members/view/' . $member['id']) ?>" class="sw-btn-secondary" style="margin-right: 8px;">
            <i class="icon-eye"></i> View Profile
        </a>
        <a href="<?= site_url('org/members') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Members Directory
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('org/members/update/' . $member['id']) ?>" method="POST" enctype="multipart/form-data" autocomplete="off" id="memberForm" novalidate>
            <?= csrf_field() ?>

            <!-- Section 1: Membership Details -->
            <div class="row" style="margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-vcard" style="margin-right: 6px;"></i> Membership Information
                    </h5>
                </div>
            </div>

            <!-- Member Code (Read Only) & Membership Type -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Code</label>
                        <input type="text" class="form-control" value="<?= esc($member['member_code']) ?>" readonly style="background-color: #f8fafc; font-weight: 600; font-family: monospace;">
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Type <span class="text-danger">*</span></label>
                        <select name="membership_type_id" class="form-control" required id="membershipTypeSelect">
                            <option value="">-- Select Membership Type --</option>
                            <?php foreach ($membershipTypes as $mt): ?>
                                <option value="<?= $mt['id'] ?>" data-fee="<?= $mt['default_fee'] ?? 0 ?>" <?= ((int)(old('membership_type_id') ?? $member['membership_type_id']) === (int)$mt['id']) ? 'selected' : '' ?>>
                                    <?= esc($mt['type_name']) ?> (₹<?= number_format($mt['default_fee'] ?? 0) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('membership_type_id') ?>
                    </div>
                </div>
            </div>

            <!-- Joining Date & Expiry Date -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Joining Date <span class="text-danger">*</span></label>
                        <input type="date" name="joining_date" class="form-control" value="<?= esc(old('joining_date') ?? $member['joining_date']) ?>" required>
                        <?= field_error('joining_date') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control" value="<?= esc(old('expiry_date') ?? $member['expiry_date']) ?>">
                        <?= field_error('expiry_date') ?>
                    </div>
                </div>
            </div>

            <!-- Membership Fee & Payment Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Fee (₹)</label>
                        <input type="number" step="0.01" name="membership_fee" class="form-control" placeholder="0.00" value="<?= esc(old('membership_fee') ?? $member['membership_fee']) ?>">
                        <?= field_error('membership_fee') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Payment Status</label>
                        <select name="payment_status" class="form-control">
                            <?php $currPay = old('payment_status') ?? $member['payment_status']; ?>
                            <option value="paid" <?= ($currPay === 'paid') ? 'selected' : '' ?>>Paid</option>
                            <option value="unpaid" <?= ($currPay === 'unpaid') ? 'selected' : '' ?>>Unpaid</option>
                            <option value="partial" <?= ($currPay === 'partial') ? 'selected' : '' ?>>Partial</option>
                            <option value="waived" <?= ($currPay === 'waived') ? 'selected' : '' ?>>Waived</option>
                        </select>
                        <?= field_error('payment_status') ?>
                    </div>
                </div>
            </div>

            <!-- Committee Designation -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Designation / Committee</label>
                        <input type="text" name="designation" class="form-control" placeholder="e.g. Executive Member, Secretary" value="<?= esc(old('designation') ?? $member['designation']) ?>" maxlength="100">
                        <?= field_error('designation') ?>
                    </div>
                </div>
            </div>

            <!-- Section 2: Personal Details -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-user" style="margin-right: 6px;"></i> Personal Information
                    </h5>
                </div>
            </div>

            <!-- First Name | Middle Name -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control" placeholder="First Name" value="<?= esc(old('first_name') ?? $member['first_name']) ?>" required maxlength="100">
                        <?= field_error('first_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Middle / Father's Name</label>
                        <input type="text" name="middle_name" class="form-control" placeholder="Middle Name" value="<?= esc(old('middle_name') ?? $member['middle_name']) ?>" maxlength="100">
                        <?= field_error('middle_name') ?>
                    </div>
                </div>
            </div>

            <!-- Last Name | Gender -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Last Name / Surname <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control" placeholder="Last Name" value="<?= esc(old('last_name') ?? $member['last_name']) ?>" required maxlength="100">
                        <?= field_error('last_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Gender <span class="text-danger">*</span></label>
                        <?php $currGender = old('gender') ?? $member['gender']; ?>
                        <select name="gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option value="Male" <?= ($currGender === 'Male') ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($currGender === 'Female') ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($currGender === 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                        <?= field_error('gender') ?>
                    </div>
                </div>
            </div>

            <!-- Date of Birth | Marital Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" name="date_of_birth" class="form-control" value="<?= esc(old('date_of_birth') ?? $member['date_of_birth']) ?>" required>
                        <?= field_error('date_of_birth') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Marital Status</label>
                        <?php $currMarital = old('marital_status') ?? $member['marital_status']; ?>
                        <select name="marital_status" class="form-control">
                            <option value="">-- Select Status --</option>
                            <option value="Married" <?= ($currMarital === 'Married') ? 'selected' : '' ?>>Married</option>
                            <option value="Single" <?= ($currMarital === 'Single') ? 'selected' : '' ?>>Single / Unmarried</option>
                            <option value="Widowed" <?= ($currMarital === 'Widowed') ? 'selected' : '' ?>>Widowed</option>
                            <option value="Divorced" <?= ($currMarital === 'Divorced') ? 'selected' : '' ?>>Divorced</option>
                        </select>
                        <?= field_error('marital_status') ?>
                    </div>
                </div>
            </div>

            <!-- Blood Group | Profile Photo -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Blood Group</label>
                        <select name="blood_group_id" class="form-control">
                            <option value="">-- Select Blood Group (Optional) --</option>
                            <?php foreach ($bloodGroups as $bg): ?>
                                <option value="<?= $bg['id'] ?>" <?= ((int)(old('blood_group_id') ?? ($member['blood_group_id'] ?? 0)) === (int)$bg['id']) ? 'selected' : '' ?>>
                                    <?= esc($bg['blood_group_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('blood_group_id') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Profile Photo</label>
                        <?php if (!empty($member['profile_photo'])): ?>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <img src="<?= base_url('uploads/members/photos/' . esc($member['profile_photo'])) ?>" alt="Current Photo" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 1px solid #cbd5e1;">
                                <span class="text-size-small text-muted">Current photo attached. Upload new to replace.</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="profile_photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <?= field_error('profile_photo') ?>
                    </div>
                </div>
            </div>

            <!-- Nationality | Religion / Community -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Nationality</label>
                        <input type="text" name="nationality" class="form-control" placeholder="e.g. Indian" value="<?= esc(old('nationality') ?? ($member['nationality'] ?? 'Indian')) ?>" maxlength="50">
                        <?= field_error('nationality') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Religion / Community (Optional)</label>
                        <input type="text" name="religion" class="form-control" placeholder="e.g. Hindu, Jain, Muslim" value="<?= esc(old('religion') ?? $member['religion']) ?>" maxlength="50">
                        <?= field_error('religion') ?>
                    </div>
                </div>
            </div>

            <!-- Section 3: Contact Details -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-phone2" style="margin-right: 6px;"></i> Contact Information
                    </h5>
                </div>
            </div>

            <!-- Primary Mobile | WhatsApp Number -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Primary Mobile Number <span class="text-danger">*</span></label>
                        <input type="text" name="mobile" class="form-control" placeholder="e.g. 9820123456" value="<?= esc(old('mobile') ?? $member['mobile']) ?>" required maxlength="20">
                        <?= field_error('mobile') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" class="form-control" placeholder="e.g. 9820123456" value="<?= esc(old('whatsapp_number') ?? $member['whatsapp_number']) ?>" maxlength="20">
                        <?= field_error('whatsapp_number') ?>
                    </div>
                </div>
            </div>

            <!-- Alternate Mobile | Email Address -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Alternate Mobile</label>
                        <input type="text" name="alternate_mobile" class="form-control" placeholder="e.g. 9820987654" value="<?= esc(old('alternate_mobile') ?? $member['alternate_mobile']) ?>" maxlength="20">
                        <?= field_error('alternate_mobile') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="member@example.org" value="<?= esc(old('email') ?? $member['email']) ?>" maxlength="150">
                        <?= field_error('email') ?>
                    </div>
                </div>
            </div>

            <!-- Section 4: Address Details -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-location4" style="margin-right: 6px;"></i> Permanent Address
                    </h5>
                </div>
            </div>

            <!-- Permanent Address Textarea -->
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Permanent Address (Street / House / Building) <span class="text-danger">*</span></label>
                        <textarea name="permanent_address" id="permAddress" class="form-control" rows="2" placeholder="Full residential street address..." required><?= esc(old('permanent_address') ?? $member['permanent_address']) ?></textarea>
                        <?= field_error('permanent_address') ?>
                    </div>
                </div>
            </div>

            <!-- City | State -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">City / Town <span class="text-danger">*</span></label>
                        <input type="text" name="permanent_city" id="permCity" class="form-control" placeholder="e.g. Mumbai" value="<?= esc(old('permanent_city') ?? $member['permanent_city']) ?>" required maxlength="100">
                        <?= field_error('permanent_city') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">State</label>
                        <input type="text" name="permanent_state" id="permState" class="form-control" placeholder="e.g. Maharashtra" value="<?= esc(old('permanent_state') ?? $member['permanent_state']) ?>" maxlength="100">
                        <?= field_error('permanent_state') ?>
                    </div>
                </div>
            </div>

            <!-- District | Taluka -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">District</label>
                        <input type="text" name="permanent_district" id="permDistrict" class="form-control" placeholder="District" value="<?= esc(old('permanent_district') ?? $member['permanent_district']) ?>" maxlength="100">
                        <?= field_error('permanent_district') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Taluka / Tehsil</label>
                        <input type="text" name="permanent_taluka" id="permTaluka" class="form-control" placeholder="Taluka" value="<?= esc(old('permanent_taluka') ?? $member['permanent_taluka']) ?>" maxlength="100">
                        <?= field_error('permanent_taluka') ?>
                    </div>
                </div>
            </div>

            <!-- Native Village | Pincode -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Native Village / Origin</label>
                        <input type="text" name="permanent_village" id="permVillage" class="form-control" placeholder="Native Village" value="<?= esc(old('permanent_village') ?? $member['permanent_village']) ?>" maxlength="100">
                        <?= field_error('permanent_village') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Pincode</label>
                        <input type="text" name="permanent_pincode" id="permPincode" class="form-control" placeholder="Pincode" value="<?= esc(old('permanent_pincode') ?? $member['permanent_pincode']) ?>" maxlength="20">
                        <?= field_error('permanent_pincode') ?>
                    </div>
                </div>
            </div>

            <!-- Current Address Checkbox Sync -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                        <h5 class="text-semibold" style="margin: 0; color: #0f172a;">
                            <i class="icon-home" style="margin-right: 6px;"></i> Current / Mailing Address
                        </h5>
                        <label style="margin: 0; font-weight: 500; cursor: pointer; user-select: none;">
                            <input type="checkbox" name="same_as_permanent_address" id="sameAddressCheck" value="1" <?= (!empty($member['same_as_permanent_address'])) ? 'checked' : '' ?>>
                            Same as Permanent Address
                        </label>
                    </div>
                </div>
            </div>

            <div id="currentAddressBlock" style="<?= (!empty($member['same_as_permanent_address'])) ? 'display: none;' : '' ?>">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current Address</label>
                            <textarea name="current_address" id="currAddress" class="form-control" rows="2" placeholder="Current residential address..."><?= esc(old('current_address') ?? $member['current_address']) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current City</label>
                            <input type="text" name="current_city" id="currCity" class="form-control" placeholder="City" value="<?= esc(old('current_city') ?? $member['current_city']) ?>" maxlength="100">
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current State</label>
                            <input type="text" name="current_state" id="currState" class="form-control" placeholder="State" value="<?= esc(old('current_state') ?? $member['current_state']) ?>" maxlength="100">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current District</label>
                            <input type="text" name="current_district" id="currDistrict" class="form-control" placeholder="District" value="<?= esc(old('current_district') ?? $member['current_district']) ?>" maxlength="100">
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current Pincode</label>
                            <input type="text" name="current_pincode" id="currPincode" class="form-control" placeholder="Pincode" value="<?= esc(old('current_pincode') ?? $member['current_pincode']) ?>" maxlength="20">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Professional Information -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-briefcase" style="margin-right: 6px;"></i> Professional & Academic Information
                    </h5>
                </div>
            </div>

            <!-- Qualification | Occupation -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Qualification</label>
                        <select name="qualification_id" class="form-control">
                            <option value="">-- Select Qualification --</option>
                            <?php foreach ($qualifications as $q): ?>
                                <option value="<?= $q['id'] ?>" <?= ((int)(old('qualification_id') ?? ($member['qualification_id'] ?? 0)) === (int)$q['id']) ? 'selected' : '' ?>>
                                    <?= esc($q['qualification_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('qualification_id') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Occupation / Profession</label>
                        <select name="occupation_id" class="form-control">
                            <option value="">-- Select Occupation --</option>
                            <?php foreach ($occupations as $occ): ?>
                                <option value="<?= $occ['id'] ?>" <?= ((int)(old('occupation_id') ?? ($member['occupation_id'] ?? 0)) === (int)$occ['id']) ? 'selected' : '' ?>>
                                    <?= esc($occ['occupation_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('occupation_id') ?>
                    </div>
                </div>
            </div>

            <!-- Company Name | Annual Income -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Company / Firm Name</label>
                        <input type="text" name="company_name" class="form-control" placeholder="Company Name" value="<?= esc(old('company_name') ?? $member['company_name']) ?>" maxlength="150">
                        <?= field_error('company_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Annual Income Range (Optional)</label>
                        <input type="text" name="annual_income" class="form-control" placeholder="Income range" value="<?= esc(old('annual_income') ?? $member['annual_income']) ?>" maxlength="50">
                        <?= field_error('annual_income') ?>
                    </div>
                </div>
            </div>

            <!-- Business Address -->
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Office / Business Address</label>
                        <textarea name="business_address" class="form-control" rows="2" placeholder="Full business location..."><?= esc(old('business_address') ?? $member['business_address']) ?></textarea>
                        <?= field_error('business_address') ?>
                    </div>
                </div>
            </div>

            <!-- Section 6: Status & Approval -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-shield-check" style="margin-right: 6px;"></i> Status
                    </h5>
                </div>
            </div>

            <!-- Membership Status | Approval Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Status <span class="text-danger">*</span></label>
                        <?php $currStatus = old('membership_status') ?? $member['membership_status']; ?>
                        <select name="membership_status" class="form-control" required>
                            <option value="active" <?= ($currStatus === 'active') ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ($currStatus === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                            <option value="expired" <?= ($currStatus === 'expired') ? 'selected' : '' ?>>Expired</option>
                            <option value="suspended" <?= ($currStatus === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                        </select>
                        <?= field_error('membership_status') ?>
                    </div>
                </div>
            </div>

            <!-- Form Action Buttons at bottom right inside the same card -->
            <div style="margin-top: 25px; padding-top: 18px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                <a href="<?= site_url('org/members/view/' . $member['id']) ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-checkmark3 position-left"></i> Update Member
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sameCheck = document.getElementById('sameAddressCheck');
    var currentBlock = document.getElementById('currentAddressBlock');

    if (sameCheck && currentBlock) {
        sameCheck.addEventListener('change', function () {
            if (this.checked) {
                currentBlock.style.display = 'none';
            } else {
                currentBlock.style.display = 'block';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
