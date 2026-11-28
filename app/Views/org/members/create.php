<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header">
    <div class="sw-page-title-box">
        <h1><i class="icon-user-plus"></i> Add Member</h1>
        <p>Register a new member, configure membership type, and record personal and family information.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/members') ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Members Directory
        </a>
    </div>
</div>

<!-- Single Card Form -->
<div class="sw-table-card">
    <div style="padding: 24px 28px;">
        <form action="<?= site_url('org/members/store') ?>" method="POST" enctype="multipart/form-data" autocomplete="off" id="memberForm" novalidate>
            <?= csrf_field() ?>

            <!-- Section 1: Membership Details -->
            <div class="row" style="margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-vcard" style="margin-right: 6px;"></i> Membership Information
                    </h5>
                </div>
            </div>

            <!-- Member Code Preview & Membership Type -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Code</label>
                        <input type="text" class="form-control" value="<?= esc($previewCode) ?>" readonly style="background-color: #f8fafc; font-weight: 600; font-family: monospace;">
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Type <span class="text-danger">*</span></label>
                        <select name="membership_type_id" class="form-control" required id="membershipTypeSelect">
                            <option value="">-- Select Membership Type --</option>
                            <?php foreach ($membershipTypes as $mt): ?>
                                <option value="<?= $mt['id'] ?>" data-fee="<?= $mt['default_fee'] ?? 0 ?>" <?= ((int)(old('membership_type_id') ?? 0) === (int)$mt['id']) ? 'selected' : '' ?>>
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
                        <input type="date" name="joining_date" class="form-control" value="<?= esc(old('joining_date') ?? date('Y-m-d')) ?>" required>
                        <?= field_error('joining_date') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control" value="<?= esc(old('expiry_date') ?? date('Y-m-d', strtotime('+1 year'))) ?>">
                        <?= field_error('expiry_date') ?>
                    </div>
                </div>
            </div>

            <!-- Membership Fee & Payment Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Fee (₹)</label>
                        <input type="number" step="0.01" name="membership_fee" id="membershipFeeInput" class="form-control" placeholder="0.00" value="<?= esc(old('membership_fee') ?? '0.00') ?>">
                        <?= field_error('membership_fee') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Payment Status</label>
                        <select name="payment_status" class="form-control">
                            <option value="paid" <?= ((old('payment_status') ?? 'paid') === 'paid') ? 'selected' : '' ?>>Paid</option>
                            <option value="unpaid" <?= ((old('payment_status') ?? '') === 'unpaid') ? 'selected' : '' ?>>Unpaid</option>
                            <option value="partial" <?= ((old('payment_status') ?? '') === 'partial') ? 'selected' : '' ?>>Partial</option>
                            <option value="waived" <?= ((old('payment_status') ?? '') === 'waived') ? 'selected' : '' ?>>Waived</option>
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
                        <input type="text" name="designation" class="form-control" placeholder="e.g. Executive Member, Secretary" value="<?= esc(old('designation') ?? '') ?>" maxlength="100">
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
                        <input type="text" name="first_name" class="form-control" placeholder="e.g. Suresh" value="<?= esc(old('first_name') ?? '') ?>" required maxlength="100">
                        <?= field_error('first_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Middle / Father's Name</label>
                        <input type="text" name="middle_name" class="form-control" placeholder="e.g. Ramesh" value="<?= esc(old('middle_name') ?? '') ?>" maxlength="100">
                        <?= field_error('middle_name') ?>
                    </div>
                </div>
            </div>

            <!-- Last Name | Gender -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Last Name / Surname <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control" placeholder="e.g. Sharma" value="<?= esc(old('last_name') ?? '') ?>" required maxlength="100">
                        <?= field_error('last_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Gender <span class="text-danger">*</span></label>
                        <select name="gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option value="Male" <?= ((old('gender') ?? '') === 'Male') ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ((old('gender') ?? '') === 'Female') ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ((old('gender') ?? '') === 'Other') ? 'selected' : '' ?>>Other</option>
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
                        <input type="date" name="date_of_birth" class="form-control" value="<?= esc(old('date_of_birth') ?? '') ?>" required>
                        <?= field_error('date_of_birth') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Marital Status</label>
                        <select name="marital_status" class="form-control">
                            <option value="">-- Select Status --</option>
                            <option value="Married" <?= ((old('marital_status') ?? '') === 'Married') ? 'selected' : '' ?>>Married</option>
                            <option value="Single" <?= ((old('marital_status') ?? '') === 'Single') ? 'selected' : '' ?>>Single / Unmarried</option>
                            <option value="Widowed" <?= ((old('marital_status') ?? '') === 'Widowed') ? 'selected' : '' ?>>Widowed</option>
                            <option value="Divorced" <?= ((old('marital_status') ?? '') === 'Divorced') ? 'selected' : '' ?>>Divorced</option>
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
                                <option value="<?= $bg['id'] ?>" <?= ((int)(old('blood_group_id') ?? 0) === (int)$bg['id']) ? 'selected' : '' ?>>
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
                        <input type="text" name="nationality" class="form-control" placeholder="e.g. Indian" value="<?= esc(old('nationality') ?? 'Indian') ?>" maxlength="50">
                        <?= field_error('nationality') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Religion / Community (Optional)</label>
                        <input type="text" name="religion" class="form-control" placeholder="e.g. Hindu, Jain, Muslim" value="<?= esc(old('religion') ?? '') ?>" maxlength="50">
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
                        <input type="text" name="mobile" class="form-control" placeholder="e.g. 9820123456" value="<?= esc(old('mobile') ?? '') ?>" required maxlength="20">
                        <?= field_error('mobile') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" class="form-control" placeholder="e.g. 9820123456" value="<?= esc(old('whatsapp_number') ?? '') ?>" maxlength="20">
                        <?= field_error('whatsapp_number') ?>
                    </div>
                </div>
            </div>

            <!-- Alternate Mobile | Email Address -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Alternate Mobile</label>
                        <input type="text" name="alternate_mobile" class="form-control" placeholder="e.g. 9820987654" value="<?= esc(old('alternate_mobile') ?? '') ?>" maxlength="20">
                        <?= field_error('alternate_mobile') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="member@example.org" value="<?= esc(old('email') ?? '') ?>" maxlength="150">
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
                        <textarea name="permanent_address" id="permAddress" class="form-control" rows="2" placeholder="Full residential street address..." required><?= esc(old('permanent_address') ?? '') ?></textarea>
                        <?= field_error('permanent_address') ?>
                    </div>
                </div>
            </div>

            <!-- City | State -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">City / Town <span class="text-danger">*</span></label>
                        <input type="text" name="permanent_city" id="permCity" class="form-control" placeholder="e.g. Mumbai" value="<?= esc(old('permanent_city') ?? '') ?>" required maxlength="100">
                        <?= field_error('permanent_city') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">State</label>
                        <input type="text" name="permanent_state" id="permState" class="form-control" placeholder="e.g. Maharashtra" value="<?= esc(old('permanent_state') ?? '') ?>" maxlength="100">
                        <?= field_error('permanent_state') ?>
                    </div>
                </div>
            </div>

            <!-- District | Taluka -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">District</label>
                        <input type="text" name="permanent_district" id="permDistrict" class="form-control" placeholder="e.g. Mumbai Suburban" value="<?= esc(old('permanent_district') ?? '') ?>" maxlength="100">
                        <?= field_error('permanent_district') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Taluka / Tehsil</label>
                        <input type="text" name="permanent_taluka" id="permTaluka" class="form-control" placeholder="e.g. Andheri" value="<?= esc(old('permanent_taluka') ?? '') ?>" maxlength="100">
                        <?= field_error('permanent_taluka') ?>
                    </div>
                </div>
            </div>

            <!-- Native Village | Pincode -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Native Village / Origin</label>
                        <input type="text" name="permanent_village" id="permVillage" class="form-control" placeholder="e.g. Sumerpur" value="<?= esc(old('permanent_village') ?? '') ?>" maxlength="100">
                        <?= field_error('permanent_village') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Pincode</label>
                        <input type="text" name="permanent_pincode" id="permPincode" class="form-control" placeholder="e.g. 400058" value="<?= esc(old('permanent_pincode') ?? '') ?>" maxlength="20">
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
                            <input type="checkbox" name="same_as_permanent_address" id="sameAddressCheck" value="1" <?= (old('same_as_permanent_address') || old('same_as_permanent_address') === null) ? 'checked' : '' ?>>
                            Same as Permanent Address
                        </label>
                    </div>
                </div>
            </div>

            <div id="currentAddressBlock" style="<?= (old('same_as_permanent_address') || old('same_as_permanent_address') === null) ? 'display: none;' : '' ?>">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current Address</label>
                            <textarea name="current_address" id="currAddress" class="form-control" rows="2" placeholder="Current residential address..."><?= esc(old('current_address') ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current City</label>
                            <input type="text" name="current_city" id="currCity" class="form-control" placeholder="City" value="<?= esc(old('current_city') ?? '') ?>" maxlength="100">
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current State</label>
                            <input type="text" name="current_state" id="currState" class="form-control" placeholder="State" value="<?= esc(old('current_state') ?? '') ?>" maxlength="100">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current District</label>
                            <input type="text" name="current_district" id="currDistrict" class="form-control" placeholder="District" value="<?= esc(old('current_district') ?? '') ?>" maxlength="100">
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label text-semibold">Current Pincode</label>
                            <input type="text" name="current_pincode" id="currPincode" class="form-control" placeholder="Pincode" value="<?= esc(old('current_pincode') ?? '') ?>" maxlength="20">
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
                                <option value="<?= $q['id'] ?>" <?= ((int)(old('qualification_id') ?? 0) === (int)$q['id']) ? 'selected' : '' ?>>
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
                                <option value="<?= $occ['id'] ?>" <?= ((int)(old('occupation_id') ?? 0) === (int)$occ['id']) ? 'selected' : '' ?>>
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
                        <input type="text" name="company_name" class="form-control" placeholder="e.g. Apex Enterprises" value="<?= esc(old('company_name') ?? '') ?>" maxlength="150">
                        <?= field_error('company_name') ?>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Annual Income Range (Optional)</label>
                        <input type="text" name="annual_income" class="form-control" placeholder="e.g. ₹5 - 10 Lakhs" value="<?= esc(old('annual_income') ?? '') ?>" maxlength="50">
                        <?= field_error('annual_income') ?>
                    </div>
                </div>
            </div>

            <!-- Business Address -->
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Office / Business Address</label>
                        <textarea name="business_address" class="form-control" rows="2" placeholder="Full business/office location..."><?= esc(old('business_address') ?? '') ?></textarea>
                        <?= field_error('business_address') ?>
                    </div>
                </div>
            </div>

            <!-- Section 6: Initial Family Members Sub-Table (Optional inline registration) -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                        <h5 class="text-semibold" style="margin: 0; color: #0f172a;">
                            <i class="icon-tree6" style="margin-right: 6px;"></i> Family Members (Stored in normalized Family Directory)
                        </h5>
                        <button type="button" class="btn btn-default btn-xs" id="addFamilyRowBtn" style="font-weight: 600;">
                            <i class="icon-plus22"></i> Add Family Member
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <div class="table-responsive" style="margin-bottom: 15px;">
                        <table class="table table-bordered table-striped" id="familyTable" style="margin-bottom: 0;">
                            <thead>
                                <tr style="background: #f8fafc; font-size: 12px;">
                                    <th style="width: 25%;">First Name <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Last Name</th>
                                    <th style="width: 20%;">Relationship <span class="text-danger">*</span></th>
                                    <th style="width: 15%;">Gender</th>
                                    <th style="width: 15%;">Birth Date</th>
                                    <th style="width: 5%; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="familyTableBody">
                                <!-- Dynamic rows added via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 7: Status & Approval -->
            <div class="row" style="margin-top: 15px; margin-bottom: 14px;">
                <div class="col-xs-12">
                    <h5 class="text-semibold" style="margin: 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a;">
                        <i class="icon-shield-check" style="margin-right: 6px;"></i> Status & Administrative Approval
                    </h5>
                </div>
            </div>

            <!-- Membership Status | Approval Status -->
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label text-semibold">Membership Status <span class="text-danger">*</span></label>
                        <select name="membership_status" class="form-control" required>
                            <option value="active" <?= ((old('membership_status') ?? 'active') === 'active') ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ((old('membership_status') ?? '') === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                            <option value="pending" <?= ((old('membership_status') ?? '') === 'pending') ? 'selected' : '' ?>>Pending Verification</option>
                            <option value="suspended" <?= ((old('membership_status') ?? '') === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                        </select>
                        <?= field_error('membership_status') ?>
                    </div>
                </div>
            </div>

            <!-- Form Action Buttons at bottom right inside the same card -->
            <div style="margin-top: 25px; padding-top: 18px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 12px;">
                <a href="<?= site_url('org/members') ?>" class="sw-btn-secondary">Cancel</a>
                <button type="submit" class="sw-btn-primary">
                    <i class="icon-checkmark3 position-left"></i> Save Member
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Template for dynamic family member rows -->
<template id="familyRowTemplate">
    <tr>
        <td>
            <input type="text" name="family[__INDEX__][first_name]" class="form-control input-sm" placeholder="First Name" required>
        </td>
        <td>
            <input type="text" name="family[__INDEX__][last_name]" class="form-control input-sm" placeholder="Last Name">
        </td>
        <td>
            <select name="family[__INDEX__][relationship_id]" class="form-control input-sm" required>
                <option value="">-- Relation --</option>
                <?php foreach ($relationships as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= esc($r['relationship_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <select name="family[__INDEX__][gender]" class="form-control input-sm">
                <option value="">-- Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </td>
        <td>
            <input type="date" name="family[__INDEX__][date_of_birth]" class="form-control input-sm">
        </td>
        <td style="text-align: center;">
            <button type="button" class="btn btn-default btn-xs text-danger remove-family-row" title="Remove">
                <i class="icon-cross2"></i>
            </button>
        </td>
    </tr>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Same Address Auto-Sync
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

    // 2. Auto-fill default fee on membership type change
    var typeSelect = document.getElementById('membershipTypeSelect');
    var feeInput = document.getElementById('membershipFeeInput');
    if (typeSelect && feeInput) {
        typeSelect.addEventListener('change', function () {
            var selectedOption = this.options[this.selectedIndex];
            var fee = selectedOption.getAttribute('data-fee');
            if (fee && (!feeInput.value || feeInput.value === '0.00' || feeInput.value === '0')) {
                feeInput.value = parseFloat(fee).toFixed(2);
            }
        });
    }

    // 3. Dynamic Family Member Rows
    var addFamilyBtn = document.getElementById('addFamilyRowBtn');
    var familyTbody = document.getElementById('familyTableBody');
    var familyTpl = document.getElementById('familyRowTemplate');
    var familyIdx = 0;

    if (addFamilyBtn && familyTbody && familyTpl) {
        addFamilyBtn.addEventListener('click', function () {
            var rowHtml = familyTpl.innerHTML.replace(/__INDEX__/g, familyIdx);
            familyTbody.insertAdjacentHTML('beforeend', rowHtml);
            familyIdx++;
        });

        familyTbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.remove-family-row');
            if (btn) {
                var row = btn.closest('tr');
                if (row) {
                    row.remove();
                }
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
