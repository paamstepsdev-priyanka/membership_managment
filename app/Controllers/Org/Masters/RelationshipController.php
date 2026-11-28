<?php

namespace App\Controllers\Org\Masters;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\RelationshipModel;

class RelationshipController extends BaseController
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

        $relModel = model(RelationshipModel::class);
        $relationships = $relModel->getForOrg($orgId, $search, $status);

        return view('org/masters/relationships/index', [
            'org'           => $org,
            'user'          => $user,
            'relationships' => $relationships,
            'filters'       => [
                'search' => $search,
                'status' => $status,
            ],
            'pageTitle'     => 'Family Relationships Master',
            'activeMenu'    => 'relationships',
        ]);
    }

    public function create()
    {
        [$user, $org] = $this->getOrgContext();

        return view('org/masters/relationships/create', [
            'org'        => $org,
            'user'       => $user,
            'pageTitle'  => 'Add Family Relationship',
            'activeMenu' => 'relationships',
        ]);
    }

    public function store()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $rules = [
            'relationship_name' => [
                'label' => 'Relationship Name',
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

        $relModel = model(RelationshipModel::class);
        $relModel->insert([
            'organization_id'   => $orgId,
            'relationship_name' => trim((string)$this->request->getPost('relationship_name')),
            'status'            => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/relationships'))
                         ->with('success', "Relationship '" . esc($this->request->getPost('relationship_name')) . "' added successfully.");
    }

    public function update($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $relModel = model(RelationshipModel::class);
        $item = $relModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/relationships'))->with('error', 'Relationship record not found or access denied.');
        }

        $rules = [
            'relationship_name' => [
                'label' => 'Relationship Name',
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

        $relModel->update($id, [
            'relationship_name' => trim((string)$this->request->getPost('relationship_name')),
            'status'            => (string)$this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('org/masters/relationships'))
                         ->with('success', "Relationship updated successfully.");
    }

    public function edit($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $relModel = model(RelationshipModel::class);
        $relationship = $relModel->find($id);

        if (!$relationship || (int)$relationship['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/relationships'))->with('error', 'Relationship record not found or access denied.');
        }

        return view('org/masters/relationships/edit', [
            'org'          => $org,
            'user'         => $user,
            'relationship' => $relationship,
            'pageTitle'    => 'Edit Relationship: ' . esc($relationship['relationship_name']),
            'activeMenu'   => 'relationships',
        ]);
    }

    public function toggleStatus($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $relModel = model(RelationshipModel::class);
        $item = $relModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/relationships'))->with('error', 'Record not found.');
        }

        $newStatus = ($item['status'] === 'active') ? 'inactive' : 'active';
        $relModel->update($id, ['status' => $newStatus]);

        return redirect()->to(site_url('org/masters/relationships'))
                         ->with('success', "Relationship '{$item['relationship_name']}' is now {$newStatus}.");
    }

    public function delete($id = null)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $relModel = model(RelationshipModel::class);
        $item = $relModel->find($id);

        if (!$item || (int)$item['organization_id'] !== $orgId) {
            return redirect()->to(site_url('org/masters/relationships'))->with('error', 'Record not found.');
        }

        $relModel->delete($id);

        return redirect()->to(site_url('org/masters/relationships'))->with('success', "Relationship '{$item['relationship_name']}' deleted successfully.");
    }
}
