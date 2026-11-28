<?php

namespace App\Controllers\Org\Masters;

use App\Controllers\BaseController;
use App\Models\OccupationModel;
use App\Models\OrganizationModel;

class OccupationController extends BaseController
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

        $occModel = model(OccupationModel::class);
        $occupations = $occModel->getForOrg($orgId, $search, $status);

        return view('org/masters/occupations/index', [
            'org'           => $org,
            'user'          => $user,
            'occupations'   => $occupations,
            'filters'       => [
                'search' => $search,
                'status' => $status,
            ],
            'pageTitle'     => 'Member Occupations Master',
            'activeMenu'    => 'occupations',
        ]);
    }

    public function create()
    {
        [$user, $org] = $this->getOrgContext();

        return view('org/masters/occupations/create', [
            'org'        => $org,
            'user'       => $user,
            'pageTitle'  => 'Add Member Occupation',
            'activeMenu' => 'occupations',
        ]);
    }

    public function store()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $rules = [
            'occupation_name' => [
                'label' => 'Occupation Name',
                'rules' => 'required|min_length[2]|max_length[150]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $occModel = model(OccupationModel::class);
        $occModel->insert([
            'organization_id' => $orgId,
            'occupation_name' => trim((string)$this->request->getPost('occupation_name')),
            'status'          => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/occupations'))
                         ->with('success', "Occupation '" . esc($this->request->getPost('occupation_name')) . "' added successfully.");
    }

    public function update($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $occModel = model(OccupationModel::class);
        $item = $occModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/occupations'))->with('error', 'Occupation record not found or access denied.');
        }

        $rules = [
            'occupation_name' => [
                'label' => 'Occupation Name',
                'rules' => 'required|min_length[2]|max_length[150]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $occModel->update($id, [
            'occupation_name' => trim((string)$this->request->getPost('occupation_name')),
            'status'          => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/occupations'))
                         ->with('success', "Occupation updated successfully.");
    }

    public function edit($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $occModel = model(OccupationModel::class);
        $occupation = $occModel->find($id);

        if (!$occupation || (int)$occupation['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/occupations'))->with('error', 'Occupation record not found or access denied.');
        }

        return view('org/masters/occupations/edit', [
            'org'        => $org,
            'user'       => $user,
            'occupation' => $occupation,
            'pageTitle'  => 'Edit Occupation: ' . esc($occupation['occupation_name']),
            'activeMenu' => 'occupations',
        ]);
    }

    public function toggleStatus($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $occModel = model(OccupationModel::class);
        $item = $occModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/occupations'))->with('error', 'Record not found.');
        }

        $newStatus = ($item['status'] === 'active') ? 'inactive' : 'active';
        $occModel->update($id, ['status' => $newStatus]);

        return redirect()->to(site_url('org/masters/occupations'))
                         ->with('success', "Occupation '{$item['occupation_name']}' is now {$newStatus}.");
    }

    public function delete($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $occModel = model(OccupationModel::class);
        $item = $occModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/occupations'))->with('error', 'Record not found.');
        }

        $occModel->delete($id);

        return redirect()->to(site_url('org/masters/occupations'))->with('success', "Occupation '{$item['occupation_name']}' deleted successfully.");
    }
}
