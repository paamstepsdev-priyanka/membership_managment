<?php

namespace App\Controllers\Org\Masters;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\RoleModel;
use App\Models\UserModel;

class RoleController extends BaseController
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

        $roleModel = model(RoleModel::class);
        $roles = $roleModel->getForOrg($orgId, $search, $status);

        return view('org/masters/roles/index', [
            'org'        => $org,
            'user'       => $user,
            'roles'      => $roles,
            'filters'    => [
                'search' => $search,
                'status' => $status,
            ],
            'pageTitle'  => 'User Role Master',
            'activeMenu' => 'roles',
        ]);
    }

    public function create()
    {
        [$user, $org] = $this->getOrgContext();

        return view('org/masters/roles/create', [
            'org'        => $org,
            'user'       => $user,
            'pageTitle'  => 'Create Organization Role',
            'activeMenu' => 'roles',
        ]);
    }

    public function store()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $rules = [
            'role_name' => [
                'label' => 'Role Name / Designation',
                'rules' => 'required|min_length[2]|max_length[100]',
            ],
            'description' => [
                'label' => 'Role Description',
                'rules' => 'permit_empty|max_length[500]',
            ],
            'status' => [
                'label' => 'Role Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string)$this->request->getPost('role_name'));
        $roleModel = model(RoleModel::class);

        // Check if role name exists for this organization
        $existing = $roleModel->where('organization_id', $orgId)
                              ->where('LOWER(role_name)', strtolower($name))
                              ->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('errors', ['role_name' => "Role '{$name}' already exists in your organization."]);
        }

        $roleModel->insert([
            'organization_id' => $orgId,
            'role_name'       => $name,
            'description'     => trim((string)$this->request->getPost('description')) ?: null,
            'status'          => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/roles'))
                         ->with('success', "Role '" . esc($name) . "' created successfully.");
    }

    public function edit($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $roleModel = model(RoleModel::class);
        $role = $roleModel->find($id);

        if (!$role || (int)$role['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/roles'))->with('error', 'Role record not found or access denied.');
        }

        $userModel = model(UserModel::class);
        $role['users_count'] = $userModel->where('role_id', $id)->countAllResults();

        return view('org/masters/roles/edit', [
            'org'        => $org,
            'user'       => $user,
            'role'       => $role,
            'pageTitle'  => 'Edit Role: ' . $role['role_name'],
            'activeMenu' => 'roles',
        ]);
    }

    public function update($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $roleModel = model(RoleModel::class);
        $item = $roleModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/roles'))->with('error', 'Role record not found or access denied.');
        }

        $rules = [
            'role_name' => [
                'label' => 'Role Name / Designation',
                'rules' => 'required|min_length[2]|max_length[100]',
            ],
            'description' => [
                'label' => 'Role Description',
                'rules' => 'permit_empty|max_length[500]',
            ],
            'status' => [
                'label' => 'Role Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string)$this->request->getPost('role_name'));

        // Check duplicate within organization
        $existing = $roleModel->where('organization_id', $orgId)
                              ->where('LOWER(role_name)', strtolower($name))
                              ->where('id !=', $id)
                              ->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('errors', ['role_name' => "Role '{$name}' already exists in your organization."]);
        }

        $roleModel->update($id, [
            'role_name'   => $name,
            'description' => trim((string)$this->request->getPost('description')) ?: null,
            'status'      => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/roles'))
                         ->with('success', "Role '{$name}' updated successfully.");
    }

    public function toggleStatus($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $roleModel = model(RoleModel::class);
        $item = $roleModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/roles'))->with('error', 'Record not found.');
        }

        $newStatus = ($item['status'] === 'active') ? 'inactive' : 'active';
        $roleModel->update($id, ['status' => $newStatus]);

        return redirect()->to(site_url('org/masters/roles'))
                         ->with('success', "Role '{$item['role_name']}' is now {$newStatus}.");
    }

    public function delete($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $roleModel = model(RoleModel::class);
        $item = $roleModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/roles'))->with('error', 'Record not found.');
        }

        // Check if assigned to any user
        $userModel = model(UserModel::class);
        $linkedUsers = $userModel->where('role_id', $id)->countAllResults();
        if ($linkedUsers > 0) {
            return redirect()->to(site_url('org/masters/roles'))
                             ->with('error', "Cannot delete role '{$item['role_name']}' because {$linkedUsers} user(s) are currently assigned to it. Reassign those users first.");
        }

        $roleModel->delete($id);

        return redirect()->to(site_url('org/masters/roles'))
                         ->with('success', "Role '{$item['role_name']}' deleted successfully.");
    }
}

