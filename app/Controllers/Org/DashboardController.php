<?php

namespace App\Controllers\Org;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();
        $user = $session->get('user');

        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->find($user['organization_id']);

        return view('org/dashboard/index', [
            'org'        => $org,
            'user'       => $user,
            'pageTitle'  => ($org['organization_name'] ?? 'Organization') . ' - Portal',
            'activeMenu' => 'dashboard',
        ]);
    }
}

