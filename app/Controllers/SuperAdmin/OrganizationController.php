<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\UserModel;
use App\Services\AuditService;

class OrganizationController extends BaseController
{
    /**
     * List all organizations with search, filter, and pagination
     */
    public function index()
    {
        $orgModel = model(OrganizationModel::class);

        $search = trim((string)$this->request->getGet('search'));
        $type   = trim((string)$this->request->getGet('type'));
        $status = trim((string)$this->request->getGet('status'));

        $filters = [
            'search' => $search,
            'type'   => $type,
            'status' => $status,
        ];

        $data = $orgModel->getFilteredOrganizations($filters, 10);

        return view('superadmin/organizations/index', [
            'organizations' => $data['records'],
            'pager'         => $data['pager'],
            'filters'       => $filters,
            'types'         => OrganizationModel::getOrganizationTypes(),
            'pageTitle'     => 'Organization Management',
            'activeMenu'    => 'organizations',
        ]);
    }

    /**
     * Show form to add organization
     */
    public function create()
    {
        $orgModel = model(OrganizationModel::class);
        $defaultType = 'Trust';
        $suggestedCode = $orgModel->generateUniqueCode($defaultType);

        return view('superadmin/organizations/create', [
            'suggestedCode' => $suggestedCode,
            'types'         => OrganizationModel::getOrganizationTypes(),
            'pageTitle'     => 'Add New Organization',
            'activeMenu'    => 'organizations',
        ]);
    }

    /**
     * Store new organization
     */
    public function store()
    {
        $allowedTypes = implode(',', OrganizationModel::getOrganizationTypes());
        $rules = [
            'organization_name' => 'required|min_length[3]|max_length[255]',
            'organization_type' => "required|in_list[{$allowedTypes}]",
            'owner_name'        => 'required|min_length[3]|max_length[150]',
            'mobile'            => 'required|min_length[10]|max_length[15]',
            'email'             => 'required|valid_email|max_length[150]',
            'address'           => 'required|min_length[5]',
            'admin_username'    => 'required|min_length[4]|max_length[100]|is_unique[rbac_users.username]',
            'admin_password'    => 'required|min_length[6]',
            'confirm_password'  => 'required|matches[admin_password]',
            'status'            => 'required|in_list[active,inactive]',
            'logo'              => 'permit_empty|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png,image/webp,image/gif,image/svg+xml]|max_size[logo,10240]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $orgModel    = model(OrganizationModel::class);
        $userModel   = model(UserModel::class);
        $db          = \Config\Database::connect();

        $orgType = (string)$this->request->getPost('organization_type');
        $orgCode = $orgModel->generateUniqueCode($orgType);

        // Handle logo upload
        $logoName = null;
        $logoFile = $this->request->getFile('logo');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            if (!is_dir(FCPATH . 'uploads/logos')) {
                mkdir(FCPATH . 'uploads/logos', 0755, true);
            }
            $logoName = $logoFile->getRandomName();
            $logoFile->move(FCPATH . 'uploads/logos', $logoName);
        } elseif ($logoFile && $logoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->withInput()->with('error', 'Logo upload failed: ' . $logoFile->getErrorString());
        }

        $db->transStart();

        // 1. Create Organization
        $themePalette = \App\Services\BrandThemeService::extractAndGeneratePalette($logoName);
        $orgId = $orgModel->insert([
            'organization_code'   => $orgCode,
            'organization_name'   => $this->request->getPost('organization_name'),
            'organization_type'   => $orgType,
            'owner_name'          => $this->request->getPost('owner_name'),
            'mobile'              => $this->request->getPost('mobile'),
            'email'               => $this->request->getPost('email'),
            'address'             => $this->request->getPost('address'),
            'registration_number' => $this->request->getPost('registration_number') ?: null,
            'pan_number'          => $this->request->getPost('pan_number') ? strtoupper((string)$this->request->getPost('pan_number')) : null,
            'logo'                => $logoName,
            'theme_palette'       => json_encode($themePalette),
            'status'              => $this->request->getPost('status'),
        ]);

        // 2. Create Admin User for the Organization
        $userModel->insert([
            'organization_id' => $orgId,
            'username'        => trim((string)$this->request->getPost('admin_username')),
            'email'           => trim((string)$this->request->getPost('email')),
            'mobile'          => trim((string)$this->request->getPost('mobile')),
            'password_hash'   => password_hash((string)$this->request->getPost('admin_password'), PASSWORD_BCRYPT),
            'role'            => 'org_admin',
            'status'          => $this->request->getPost('status'),
        ]);

        // 3. Seed default masters for the new organization
        $this->seedDefaultMasters($orgId, $db);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to register organization due to a database error. Please try again.');
        }

        AuditService::log(
            'CREATE_ORGANIZATION',
            'org_organizations',
            $orgId,
            null,
            [
                'code'           => $orgCode,
                'name'           => $this->request->getPost('organization_name'),
                'type'           => $orgType,
                'admin_username' => $this->request->getPost('admin_username'),
                'status'         => $this->request->getPost('status'),
            ]
        );

        return redirect()->to(site_url('admin/organizations'))->with('success', "Organization '{$this->request->getPost('organization_name')}' ({$orgCode}) created successfully!");
    }

    /**
     * View organization details (Supports AJAX modal or standalone view)
     */
    public function view($id = null)
    {
        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->select('org_organizations.*, rbac_users.id as admin_user_id, rbac_users.username as admin_username, rbac_users.email as admin_email, rbac_users.last_login_at')
                        ->join('rbac_users', 'rbac_users.organization_id = org_organizations.id AND rbac_users.role = "org_admin"', 'left')
                        ->where('org_organizations.id', $id)
                        ->first();

        if (!$org) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => false, 'message' => 'Organization not found.']);
            }
            return redirect()->to(site_url('admin/organizations'))->with('error', 'Organization not found.');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => true, 'data' => $org]);
        }

        return view('superadmin/organizations/view', [
            'org'        => $org,
            'pageTitle'  => 'Organization Details: ' . $org['organization_name'],
            'activeMenu' => 'organizations',
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($id = null)
    {
        $orgModel  = model(OrganizationModel::class);
        $userModel = model(UserModel::class);
        $org       = $orgModel->find($id);

        if (!$org) {
            return redirect()->to(site_url('admin/organizations'))->with('error', 'Organization not found.');
        }

        $adminUser = $userModel->where('organization_id', $id)
                               ->where('role', 'org_admin')
                               ->first();

        return view('superadmin/organizations/edit', [
            'org'        => $org,
            'adminUser'  => $adminUser,
            'types'      => OrganizationModel::getOrganizationTypes(),
            'pageTitle'  => 'Edit Organization: ' . $org['organization_name'],
            'activeMenu' => 'organizations',
        ]);
    }

    /**
     * Update organization details
     */
    public function update($id = null)
    {
        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->find($id);

        if (!$org) {
            return redirect()->to(site_url('admin/organizations'))->with('error', 'Organization not found.');
        }

        $allowedTypes = implode(',', OrganizationModel::getOrganizationTypes());
        $rules = [
            'organization_name' => 'required|min_length[3]|max_length[255]',
            'organization_type' => "required|in_list[{$allowedTypes}]",
            'owner_name'        => 'required|min_length[3]|max_length[150]',
            'mobile'            => 'required|min_length[10]|max_length[15]',
            'email'             => 'required|valid_email|max_length[150]',
            'address'           => 'required|min_length[5]',
            'status'            => 'required|in_list[active,inactive]',
            'logo'              => 'permit_empty|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png,image/webp,image/gif,image/svg+xml]|max_size[logo,10240]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $logoName = $org['logo'];
        $logoFile = $this->request->getFile('logo');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            if (!is_dir(FCPATH . 'uploads/logos')) {
                mkdir(FCPATH . 'uploads/logos', 0755, true);
            }
            $logoName = $logoFile->getRandomName();
            $logoFile->move(FCPATH . 'uploads/logos', $logoName);

            // Clean up previous logo file if replaced
            if (!empty($org['logo']) && $org['logo'] !== $logoName && file_exists(FCPATH . 'uploads/logos/' . $org['logo'])) {
                @unlink(FCPATH . 'uploads/logos/' . $org['logo']);
            }
        } elseif ($logoFile && $logoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->withInput()->with('error', 'Logo upload failed: ' . $logoFile->getErrorString());
        }

        $updateData = [
            'organization_name'   => $this->request->getPost('organization_name'),
            'organization_type'   => $this->request->getPost('organization_type'),
            'owner_name'          => $this->request->getPost('owner_name'),
            'mobile'              => $this->request->getPost('mobile'),
            'email'               => $this->request->getPost('email'),
            'address'             => $this->request->getPost('address'),
            'registration_number' => $this->request->getPost('registration_number') ?: null,
            'pan_number'          => $this->request->getPost('pan_number') ? strtoupper((string)$this->request->getPost('pan_number')) : null,
            'logo'                => $logoName,
            'status'              => $this->request->getPost('status'),
        ];

        // Regenerate dynamic brand theme palette if logo changed or theme palette is missing
        if ($logoName !== $org['logo'] || empty($org['theme_palette'])) {
            $themePalette = \App\Services\BrandThemeService::extractAndGeneratePalette($logoName);
            $updateData['theme_palette'] = json_encode($themePalette);
        }

        $orgModel->update($id, $updateData);

        // Always sync linked organization admin user(s) status with organization status
        $userModel = model(UserModel::class);
        $userModel->where('organization_id', $id)
                  ->where('role', 'org_admin')
                  ->set(['status' => $updateData['status']])
                  ->update();

        // Sync or create admin user credentials if provided
        $adminUsername = trim((string)$this->request->getPost('admin_username'));
        $adminPassword = (string)$this->request->getPost('admin_password');

        if (!empty($adminUsername)) {
            $adminUser = $userModel->where('organization_id', $id)
                                   ->where('role', 'org_admin')
                                   ->first();

            // Check if username taken by another user
            $existing = $userModel->where('username', $adminUsername)->first();
            if ($existing && (!$adminUser || (int)$existing['id'] !== (int)$adminUser['id'])) {
                return redirect()->back()->withInput()->with('error', "The Login ID '{$adminUsername}' is already taken by another account. Please choose a different Login ID.");
            }

            if ($adminUser) {
                $userUpdate = [
                    'username' => $adminUsername,
                    'status'   => $updateData['status'],
                ];
                if (!empty($adminPassword)) {
                    $userUpdate['password_hash'] = password_hash($adminPassword, PASSWORD_BCRYPT);
                }
                $userModel->update($adminUser['id'], $userUpdate);
            } else {
                $adminEmail = !empty($updateData['email']) ? $updateData['email'] : ($adminUsername . '@' . strtolower($org['organization_code']) . '.org');
                $existingEmail = $userModel->where('email', $adminEmail)->first();
                if ($existingEmail) {
                    $emailDomain = substr(strrchr($adminEmail, '@'), 1) ?: 'org.local';
                    $adminEmail = $adminUsername . '.' . strtolower(str_replace('-', '', $org['organization_code'])) . '@' . $emailDomain;
                }

                $userModel->insert([
                    'organization_id' => $id,
                    'username'        => $adminUsername,
                    'email'           => $adminEmail,
                    'mobile'          => $updateData['mobile'] ?? null,
                    'password_hash'   => password_hash(!empty($adminPassword) ? $adminPassword : 'Password@123', PASSWORD_BCRYPT),
                    'role'            => 'org_admin',
                    'status'          => $updateData['status'],
                ]);
            }
        }

        AuditService::log(
            'UPDATE_ORGANIZATION',
            'org_organizations',
            $id,
            $org,
            $updateData
        );

        return redirect()->to(site_url('admin/organizations'))->with('success', 'Organization updated successfully.');
    }

    /**
     * Activate or Deactivate organization
     */
    public function toggleStatus($id = null)
    {
        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->find($id);

        if (!$org) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => false, 'message' => 'Organization not found.']);
            }
            return redirect()->to(site_url('admin/organizations'))->with('error', 'Organization not found.');
        }

        $newStatus = ($org['status'] === 'active') ? 'inactive' : 'active';

        $orgModel->update($id, ['status' => $newStatus]);

        // Sync linked Organization Admin Users
        $userModel = model(UserModel::class);
        $userModel->where('organization_id', $id)
                  ->where('role', 'org_admin')
                  ->set(['status' => $newStatus])
                  ->update();

        AuditService::log(
            $newStatus === 'active' ? 'ACTIVATE_ORGANIZATION' : 'DEACTIVATE_ORGANIZATION',
            'org_organizations',
            $id,
            ['status' => $org['status']],
            ['status' => $newStatus]
        );

        $msg = "Organization '{$org['organization_name']}' is now {$newStatus}.";

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => true, 'message' => $msg, 'newStatus' => $newStatus]);
        }

        return redirect()->to(site_url('admin/organizations'))->with('success', $msg);
    }

    /**
     * Reset / Update Organization Admin Login Credentials (Username & Password)
     */
    public function resetPassword($id = null)
    {
        $orgModel  = model(OrganizationModel::class);
        $userModel = model(UserModel::class);

        $org = $orgModel->find($id);
        if (!$org) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => false, 'message' => 'Organization not found.']);
            }
            return redirect()->to(site_url('admin/organizations'))->with('error', 'Organization not found.');
        }

        $adminUser = $userModel->where('organization_id', $id)
                               ->where('role', 'org_admin')
                               ->first();

        $adminUsername   = trim((string)$this->request->getPost('admin_username'));
        $newPassword     = (string)$this->request->getPost('new_password');
        $confirmPassword = (string)$this->request->getPost('confirm_password');

        $rules = [
            'admin_username' => 'required|min_length[3]|max_length[100]',
        ];

        // If no admin user exists, or if password was entered, validate password
        if (!$adminUser || !empty($newPassword)) {
            $rules['new_password']     = 'required|min_length[6]';
            $rules['confirm_password'] = 'required|matches[new_password]';
        }

        if (!$this->validate($rules)) {
            $errors = implode(', ', $this->validator->getErrors());
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => false, 'message' => $errors]);
            }
            return redirect()->back()->with('error', $errors);
        }

        // Check if username is already taken by another account
        $existing = $userModel->where('username', $adminUsername)->first();
        if ($existing && (!$adminUser || (int)$existing['id'] !== (int)$adminUser['id'])) {
            $errMsg = "The Login ID '{$adminUsername}' is already taken by another user. Please choose a different Login ID.";
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => false, 'message' => $errMsg]);
            }
            return redirect()->back()->with('error', $errMsg);
        }

        if ($adminUser) {
            $updateData = ['username' => $adminUsername];
            if (!empty($newPassword)) {
                $updateData['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
            }
            $userModel->update($adminUser['id'], $updateData);
            $userId = $adminUser['id'];
        } else {
            $adminEmail = !empty($org['email']) ? $org['email'] : ($adminUsername . '@' . strtolower($org['organization_code']) . '.org');
            $existingEmail = $userModel->where('email', $adminEmail)->first();
            if ($existingEmail) {
                $emailDomain = substr(strrchr($adminEmail, '@'), 1) ?: 'org.local';
                $adminEmail = $adminUsername . '.' . strtolower(str_replace('-', '', $org['organization_code'])) . '@' . $emailDomain;
            }

            $newPasswordHash = password_hash(!empty($newPassword) ? $newPassword : 'Password@123', PASSWORD_BCRYPT);
            $userId = $userModel->insert([
                'organization_id' => $id,
                'username'        => $adminUsername,
                'email'           => $adminEmail,
                'mobile'          => $org['mobile'] ?? null,
                'password_hash'   => $newPasswordHash,
                'role'            => 'org_admin',
                'status'          => $org['status'] ?? 'active',
            ]);
        }

        AuditService::log(
            'UPDATE_ORG_CREDENTIALS',
            'rbac_users',
            $userId,
            null,
            ['organization_id' => $id, 'admin_username' => $adminUsername]
        );

        $msg = "Login credentials for '{$adminUsername}' ({$org['organization_name']}) saved successfully. You can now log in to the Organization Portal using this Login ID and password.";

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'   => true,
                'message'  => $msg,
                'username' => $adminUsername
            ]);
        }

        return redirect()->to(site_url('admin/organizations'))->with('success', $msg);
    }

    /**
     * AJAX endpoint to generate next unique code
     */
    public function generateCode()
    {
        $type = (string)$this->request->getGet('type') ?: 'Trust';
        $orgModel = model(OrganizationModel::class);
        $code = $orgModel->generateUniqueCode($type);

        return $this->response->setJSON(['status' => true, 'code' => $code]);
    }

    /**
     * Seed initial default masters for a newly registered organization
     */
    private function seedDefaultMasters(int $orgId, $db = null): void
    {
        $db = $db ?? \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $qualifications = [
            '10th / Secondary (SSC)',
            '12th / Higher Secondary (HSC)',
            'Graduate / Bachelor Degree',
            'Post Graduate / Master Degree',
            'Engineering (B.E / B.Tech)',
            'Medical / Healthcare (MBBS / BDS / AYUSH)',
            'Chartered Accountant (CA / CS / CMA)',
            'Law / Legal (LLB / LLM)',
            'Management (MBA / PGDM)',
            'Doctorate / PhD',
            'Diploma / Vocational (ITI)',
            'Primary Education',
            'Other Qualification',
        ];

        $occupations = [
            'Business / Trade / Retail',
            'Manufacturing / Industrialist',
            'Private Sector Job',
            'Government / PSU Employee',
            'Professional / Consultant',
            'Agriculture / Farming',
            'Banking & Financial Services',
            'Education / Teacher / Professor',
            'Homemaker',
            'Student',
            'Retired',
            'Self-Employed / Freelancer',
            'Other Occupation',
        ];

        $relationships = [
            'Self (Head of Family)',
            'Spouse (Wife / Husband)',
            'Son',
            'Daughter',
            'Father',
            'Mother',
            'Brother',
            'Sister',
            'Grandfather',
            'Grandmother',
            'Grandson',
            'Granddaughter',
            'Uncle',
            'Aunt',
            'Nephew',
            'Niece',
            'Cousin',
            'Son-in-law',
            'Daughter-in-law',
            'Father-in-law',
            'Mother-in-law',
            'Other Relative',
        ];

        $qRows = [];
        foreach ($qualifications as $q) {
            $qRows[] = ['organization_id' => $orgId, 'qualification_name' => $q, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
        }
        $db->table('mst_qualifications')->insertBatch($qRows);

        $oRows = [];
        foreach ($occupations as $o) {
            $oRows[] = ['organization_id' => $orgId, 'occupation_name' => $o, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
        }
        $db->table('mst_occupations')->insertBatch($oRows);

        $rRows = [];
        foreach ($relationships as $r) {
            $rRows[] = ['organization_id' => $orgId, 'relationship_name' => $r, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
        }
        $db->table('mst_relationships')->insertBatch($rRows);

        // 4. Default Blood Groups
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Bombay Blood Group'];
        $bgRows = [];
        foreach ($bloodGroups as $bg) {
            $bgRows[] = ['organization_id' => $orgId, 'blood_group_name' => $bg, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
        }
        $db->table('mst_blood_groups')->insertBatch($bgRows);

        // 5. Default Roles
        $roles = [
            ['name' => 'Administrator',      'desc' => 'Full administrative access to manage organization settings and data.'],
            ['name' => 'Manager',            'desc' => 'Operational management, member verifications, and reports.'],
            ['name' => 'Secretary',          'desc' => 'Administrative correspondence, meeting notices, and official records.'],
            ['name' => 'Treasurer',          'desc' => 'Financial transactions, subscriptions, and receipt records.'],
            ['name' => 'Staff',              'desc' => 'Day-to-day staff operations, member inquiries, and data entry.'],
            ['name' => 'Member / Volunteer', 'desc' => 'General active member or community volunteer.'],
        ];
        $roleRows = [];
        foreach ($roles as $r) {
            $roleRows[] = ['organization_id' => $orgId, 'role_name' => $r['name'], 'description' => $r['desc'], 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
        }
        $db->table('mst_roles')->insertBatch($roleRows);

        // Link the organization's initial admin user to the Administrator role
        $adminRole = $db->table('mst_roles')
                        ->where('organization_id', $orgId)
                        ->where('role_name', 'Administrator')
                        ->get()
                        ->getRowArray();

        if ($adminRole) {
            $db->table('rbac_users')
               ->where('organization_id', $orgId)
               ->where('role', 'org_admin')
               ->where('role_id IS NULL')
               ->update(['role_id' => $adminRole['id']]);
        }
    }
}

