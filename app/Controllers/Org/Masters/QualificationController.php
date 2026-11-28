<?php

namespace App\Controllers\Org\Masters;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\QualificationModel;

class QualificationController extends BaseController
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

        $qualModel = model(QualificationModel::class);
        $qualifications = $qualModel->getForOrg($orgId, $search, $status);

        return view('org/masters/qualifications/index', [
            'org'            => $org,
            'user'           => $user,
            'qualifications' => $qualifications,
            'filters'        => [
                'search' => $search,
                'status' => $status,
            ],
            'pageTitle'      => 'Educational Qualifications Master',
            'activeMenu'     => 'qualifications',
        ]);
    }

    public function create()
    {
        [$user, $org] = $this->getOrgContext();

        return view('org/masters/qualifications/create', [
            'org'        => $org,
            'user'       => $user,
            'pageTitle'  => 'Add Educational Qualification',
            'activeMenu' => 'qualifications',
        ]);
    }

    public function store()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $rules = [
            'qualification_name' => [
                'label' => 'Qualification Name',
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

        $qualModel = model(QualificationModel::class);
        $qualModel->insert([
            'organization_id'    => $orgId,
            'qualification_name' => trim((string)$this->request->getPost('qualification_name')),
            'status'             => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/qualifications'))
                         ->with('success', "Qualification '" . esc($this->request->getPost('qualification_name')) . "' added successfully.");
    }

    public function update($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $qualModel = model(QualificationModel::class);
        $item = $qualModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/qualifications'))->with('error', 'Qualification record not found or access denied.');
        }

        $rules = [
            'qualification_name' => [
                'label' => 'Qualification Name',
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

        $qualModel->update($id, [
            'qualification_name' => trim((string)$this->request->getPost('qualification_name')),
            'status'             => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/qualifications'))
                         ->with('success', "Qualification updated successfully.");
    }

    public function edit($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $qualModel = model(QualificationModel::class);
        $qualification = $qualModel->find($id);

        if (!$qualification || (int)$qualification['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/qualifications'))->with('error', 'Qualification record not found or access denied.');
        }

        return view('org/masters/qualifications/edit', [
            'org'           => $org,
            'user'          => $user,
            'qualification' => $qualification,
            'pageTitle'     => 'Edit Qualification: ' . esc($qualification['qualification_name']),
            'activeMenu'    => 'qualifications',
        ]);
    }

    public function toggleStatus($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $qualModel = model(QualificationModel::class);
        $item = $qualModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/qualifications'))->with('error', 'Record not found.');
        }

        $newStatus = ($item['status'] === 'active') ? 'inactive' : 'active';
        $qualModel->update($id, ['status' => $newStatus]);

        return redirect()->to(site_url('org/masters/qualifications'))
                         ->with('success', "Qualification '{$item['qualification_name']}' is now {$newStatus}.");
    }

    public function delete($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $qualModel = model(QualificationModel::class);
        $item = $qualModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/qualifications'))->with('error', 'Record not found.');
        }

        $qualModel->delete($id);

        return redirect()->to(site_url('org/masters/qualifications'))
                         ->with('success', "Qualification '{$item['qualification_name']}' deleted successfully.");
    }
}
