<?php

namespace App\Controllers\Org\Masters;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\BloodGroupModel;
use App\Models\UserModel;

class BloodGroupController extends BaseController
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

        $bgModel = model(BloodGroupModel::class);
        $bloodGroups = $bgModel->getForOrg($orgId, $search, $status);

        return view('org/masters/blood_groups/index', [
            'org'         => $org,
            'user'        => $user,
            'bloodGroups' => $bloodGroups,
            'filters'     => [
                'search' => $search,
                'status' => $status,
            ],
            'pageTitle'   => 'Blood Group Master',
            'activeMenu'  => 'blood_groups',
        ]);
    }

    public function create()
    {
        [$user, $org] = $this->getOrgContext();

        return view('org/masters/blood_groups/create', [
            'org'        => $org,
            'user'       => $user,
            'pageTitle'  => 'Add Blood Group',
            'activeMenu' => 'blood_groups',
        ]);
    }

    public function store()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $rules = [
            'blood_group_name' => [
                'label' => 'Blood Group Name',
                'rules' => 'required|min_length[1]|max_length[50]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string)$this->request->getPost('blood_group_name'));
        $bgModel = model(BloodGroupModel::class);

        // Check if blood group already exists for this org
        $existing = $bgModel->where('organization_id', $orgId)
                            ->where('LOWER(blood_group_name)', strtolower($name))
                            ->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('errors', ['blood_group_name' => "Blood group '{$name}' already exists in your organization."]);
        }

        $bgModel->insert([
            'organization_id'  => $orgId,
            'blood_group_name' => $name,
            'status'           => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/blood-groups'))
                         ->with('success', "Blood Group '" . esc($name) . "' added successfully.");
    }

    public function edit($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $bgModel = model(BloodGroupModel::class);
        $bloodGroup = $bgModel->find($id);

        if (!$bloodGroup || (int)$bloodGroup['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/blood-groups'))->with('error', 'Blood Group not found or access denied.');
        }

        $userModel = model(UserModel::class);
        $bloodGroup['users_count'] = $userModel->where('blood_group_id', $id)->countAllResults();

        return view('org/masters/blood_groups/edit', [
            'org'        => $org,
            'user'       => $user,
            'bloodGroup' => $bloodGroup,
            'pageTitle'  => 'Edit Blood Group: ' . $bloodGroup['blood_group_name'],
            'activeMenu' => 'blood_groups',
        ]);
    }

    public function update($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $bgModel = model(BloodGroupModel::class);
        $item = $bgModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/blood-groups'))->with('error', 'Blood Group record not found or access denied.');
        }

        $rules = [
            'blood_group_name' => [
                'label' => 'Blood Group Name',
                'rules' => 'required|min_length[1]|max_length[50]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string)$this->request->getPost('blood_group_name'));

        // Check unique within org
        $existing = $bgModel->where('organization_id', $orgId)
                            ->where('LOWER(blood_group_name)', strtolower($name))
                            ->where('id !=', $id)
                            ->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('errors', ['blood_group_name' => "Blood group '{$name}' already exists in your organization."]);
        }

        $bgModel->update($id, [
            'blood_group_name' => $name,
            'status'           => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/blood-groups'))
                         ->with('success', "Blood Group updated successfully.");
    }

    public function toggleStatus($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $bgModel = model(BloodGroupModel::class);
        $item = $bgModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/blood-groups'))->with('error', 'Record not found.');
        }

        $newStatus = ($item['status'] === 'active') ? 'inactive' : 'active';
        $bgModel->update($id, ['status' => $newStatus]);

        return redirect()->to(site_url('org/masters/blood-groups'))
                         ->with('success', "Blood Group '{$item['blood_group_name']}' is now {$newStatus}.");
    }

    public function delete($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $bgModel = model(BloodGroupModel::class);
        $item = $bgModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/blood-groups'))->with('error', 'Record not found.');
        }

        // Check if assigned to any user
        $userModel = model(UserModel::class);
        $linkedUsers = $userModel->where('blood_group_id', $id)->countAllResults();
        if ($linkedUsers > 0) {
            return redirect()->to(site_url('org/masters/blood-groups'))
                             ->with('error', "Cannot delete '{$item['blood_group_name']}' because {$linkedUsers} user(s) are assigned to this blood group.");
        }

        $bgModel->delete($id);

        return redirect()->to(site_url('org/masters/blood-groups'))
                         ->with('success', "Blood Group '{$item['blood_group_name']}' deleted successfully.");
    }
}

