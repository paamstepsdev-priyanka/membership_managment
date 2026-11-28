<?php

namespace App\Controllers\Org\Masters;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\BloodGroupModel;
use App\Services\AuditService;

class UserController extends BaseController
{
    protected function getOrgContext(): array
    {
        $session = session();
        $user = $session->get('user');
        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->find($user['organization_id'] ?? 0);

        return [$user, $org];
    }

    public function index()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $search = trim((string)$this->request->getGet('search'));
        $status = trim((string)$this->request->getGet('status'));
        $roleId = $this->request->getGet('role_id') ? (int)$this->request->getGet('role_id') : null;

        $userModel = model(UserModel::class);
        $users = $userModel->getForOrg($orgId, $search, $status, $roleId);

        $roleModel = model(RoleModel::class);
        $roles = $roleModel->getActiveForOrg($orgId);

        $bgModel = model(BloodGroupModel::class);
        $bloodGroups = $bgModel->getActiveForOrg($orgId);

        return view('org/masters/users/index', [
            'org'         => $org,
            'user'        => $user,
            'users'       => $users,
            'roles'       => $roles,
            'bloodGroups' => $bloodGroups,
            'filters'     => [
                'search'  => $search,
                'status'  => $status,
                'role_id' => $roleId,
            ],
            'pageTitle'   => 'Organization Users Master',
            'activeMenu'  => 'users',
        ]);
    }

    public function create()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $roleModel = model(RoleModel::class);
        $roles = $roleModel->getActiveForOrg($orgId);

        $bgModel = model(BloodGroupModel::class);
        $bloodGroups = $bgModel->getActiveForOrg($orgId);

        return view('org/masters/users/create', [
            'org'         => $org,
            'user'        => $user,
            'roles'       => $roles,
            'bloodGroups' => $bloodGroups,
            'pageTitle'   => 'Add Organization User',
            'activeMenu'  => 'users',
        ]);
    }

    public function store()
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $rules = [
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[150]',
            ],
            'username' => [
                'label' => 'Organization Login ID / Username',
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[rbac_users.username]',
            ],
            'email' => [
                'label' => 'Email Address',
                'rules' => 'required|valid_email|max_length[150]|is_unique[rbac_users.email]',
            ],
            'mobile' => [
                'label' => 'Mobile Number',
                'rules' => 'permit_empty|min_length[10]|max_length[20]',
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]',
            ],
            'confirm_password' => [
                'label' => 'Confirm Password',
                'rules' => 'required|matches[password]',
            ],
            'role_id' => [
                'label' => 'Assigned Role',
                'rules' => 'required|is_natural_no_zero',
            ],
            'blood_group_id' => [
                'label' => 'Blood Group',
                'rules' => 'permit_empty|is_natural_no_zero',
            ],
            'status' => [
                'label' => 'Account Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleId = (int)$this->request->getPost('role_id');
        $roleModel = model(RoleModel::class);
        $role = $roleModel->where('organization_id', $orgId)->find($roleId);

        if (!$role) {
            return redirect()->back()->withInput()->with('errors', ['role_id' => 'Selected Role is invalid or does not belong to your organization.']);
        }

        $bgId = $this->request->getPost('blood_group_id') ? (int)$this->request->getPost('blood_group_id') : null;
        if ($bgId) {
            $bgModel = model(BloodGroupModel::class);
            $bg = $bgModel->where('organization_id', $orgId)->find($bgId);
            if (!$bg) {
                return redirect()->back()->withInput()->with('errors', ['blood_group_id' => 'Selected Blood Group is invalid.']);
            }
        }

        // Determine general auth role
        $authRole = 'org_staff';
        if (strtolower($role['role_name']) === 'administrator' || strpos(strtolower($role['role_name']), 'admin') !== false) {
            $authRole = 'org_admin';
        } elseif (strpos(strtolower($role['role_name']), 'member') !== false || strpos(strtolower($role['role_name']), 'volunteer') !== false) {
            $authRole = 'org_member';
        }

        $userModel = model(UserModel::class);
        $newUserId = $userModel->insert([
            'organization_id' => $orgId,
            'full_name'       => trim((string)$this->request->getPost('full_name')),
            'username'        => trim((string)$this->request->getPost('username')),
            'email'           => trim((string)$this->request->getPost('email')),
            'mobile'          => trim((string)$this->request->getPost('mobile')) ?: null,
            'password_hash'   => password_hash((string)$this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'            => $authRole,
            'role_id'         => $roleId,
            'blood_group_id'  => $bgId,
            'status'          => (string)$this->request->getPost('status'),
        ]);

        AuditService::log(
            'CREATE_ORG_USER',
            'rbac_users',
            $newUserId,
            null,
            [
                'username'  => $this->request->getPost('username'),
                'role'      => $role['role_name'],
                'full_name' => $this->request->getPost('full_name')
            ],
            $currentUser['id']
        );

        return redirect()->to(site_url('org/masters/users'))
                         ->with('success', "User '{$this->request->getPost('username')}' registered successfully with role '{$role['role_name']}'.");
    }

    public function edit($id = null)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $userModel = model(UserModel::class);
        $targetUser = $userModel->find($id);

        if (!$targetUser || (int)$targetUser['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/users'))->with('error', 'User not found or access denied.');
        }

        $roleModel = model(RoleModel::class);
        $roles = $roleModel->getActiveForOrg($orgId);

        $bgModel = model(BloodGroupModel::class);
        $bloodGroups = $bgModel->getActiveForOrg($orgId);

        return view('org/masters/users/edit', [
            'org'         => $org,
            'user'        => $currentUser,
            'targetUser'  => $targetUser,
            'roles'       => $roles,
            'bloodGroups' => $bloodGroups,
            'pageTitle'   => 'Edit User: ' . ($targetUser['full_name'] ?: $targetUser['username']),
            'activeMenu'  => 'users',
        ]);
    }

    public function update($id = null)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $userModel = model(UserModel::class);
        $targetUser = $userModel->find($id);

        if (!$targetUser || (int)$targetUser['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/users'))->with('error', 'User not found or access denied.');
        }

        $rules = [
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[150]',
            ],
            'username' => [
                'label' => 'Organization Login ID / Username',
                'rules' => "required|min_length[3]|max_length[100]|is_unique[rbac_users.username,id,{$id}]",
            ],
            'email' => [
                'label' => 'Email Address',
                'rules' => "required|valid_email|max_length[150]|is_unique[rbac_users.email,id,{$id}]",
            ],
            'mobile' => [
                'label' => 'Mobile Number',
                'rules' => 'permit_empty|min_length[10]|max_length[20]',
            ],
            'role_id' => [
                'label' => 'Assigned Role',
                'rules' => 'required|is_natural_no_zero',
            ],
            'blood_group_id' => [
                'label' => 'Blood Group',
                'rules' => 'permit_empty|is_natural_no_zero',
            ],
            'status' => [
                'label' => 'Account Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        $newPassword = (string)$this->request->getPost('password');
        if (!empty($newPassword)) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleId = (int)$this->request->getPost('role_id');
        $roleModel = model(RoleModel::class);
        $role = $roleModel->where('organization_id', $orgId)->find($roleId);

        if (!$role) {
            return redirect()->back()->withInput()->with('errors', ['role_id' => 'Selected Role is invalid.']);
        }

        $bgId = $this->request->getPost('blood_group_id') ? (int)$this->request->getPost('blood_group_id') : null;
        if ($bgId) {
            $bgModel = model(BloodGroupModel::class);
            $bg = $bgModel->where('organization_id', $orgId)->find($bgId);
            if (!$bg) {
                return redirect()->back()->withInput()->with('errors', ['blood_group_id' => 'Selected Blood Group is invalid.']);
            }
        }

        // Prevent self-deactivation
        $newStatus = (string)$this->request->getPost('status');
        if ((int)$currentUser['id'] === (int)$id && $newStatus === 'inactive') {
            return redirect()->back()->withInput()->with('errors', ['status' => 'You cannot deactivate your own logged-in account.']);
        }

        // Determine general auth role
        $authRole = 'org_staff';
        if (strtolower($role['role_name']) === 'administrator' || strpos(strtolower($role['role_name']), 'admin') !== false) {
            $authRole = 'org_admin';
        } elseif (strpos(strtolower($role['role_name']), 'member') !== false || strpos(strtolower($role['role_name']), 'volunteer') !== false) {
            $authRole = 'org_member';
        }

        $updateData = [
            'full_name'      => trim((string)$this->request->getPost('full_name')),
            'username'       => trim((string)$this->request->getPost('username')),
            'email'          => trim((string)$this->request->getPost('email')),
            'mobile'         => trim((string)$this->request->getPost('mobile')) ?: null,
            'role'           => $authRole,
            'role_id'        => $roleId,
            'blood_group_id' => $bgId,
            'status'         => $newStatus,
        ];

        if (!empty($newPassword)) {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $userModel->update($id, $updateData);

        AuditService::log(
            'UPDATE_ORG_USER',
            'rbac_users',
            $id,
            $targetUser,
            $updateData,
            $currentUser['id']
        );

        return redirect()->to(site_url('org/masters/users'))
                         ->with('success', "User '{$updateData['username']}' updated successfully.");
    }

    public function toggleStatus($id = null)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        if ((int)$currentUser['id'] === (int)$id) {
            return redirect()->to(site_url('org/masters/users'))->with('error', 'You cannot deactivate your own logged-in account.');
        }

        $userModel = model(UserModel::class);
        $targetUser = $userModel->find($id);

        if (!$targetUser || (int)$targetUser['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/users'))->with('error', 'User not found.');
        }

        $newStatus = ($targetUser['status'] === 'active') ? 'inactive' : 'active';
        $userModel->update($id, ['status' => $newStatus]);

        AuditService::log(
            'TOGGLE_USER_STATUS',
            'rbac_users',
            $id,
            ['status' => $targetUser['status']],
            ['status' => $newStatus],
            $currentUser['id']
        );

        return redirect()->to(site_url('org/masters/users'))
                         ->with('success', "User '{$targetUser['username']}' is now {$newStatus}.");
    }

    public function delete($id = null)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        if ((int)$currentUser['id'] === (int)$id) {
            return redirect()->to(site_url('org/masters/users'))->with('error', 'You cannot delete your own account.');
        }

        $userModel = model(UserModel::class);
        $targetUser = $userModel->find($id);

        if (!$targetUser || (int)$targetUser['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/users'))->with('error', 'User not found.');
        }

        $userModel->delete($id);

        AuditService::log(
            'DELETE_ORG_USER',
            'rbac_users',
            $id,
            $targetUser,
            null,
            $currentUser['id']
        );

        return redirect()->to(site_url('org/masters/users'))
                         ->with('success', "User '{$targetUser['username']}' deleted successfully.");
    }
}

