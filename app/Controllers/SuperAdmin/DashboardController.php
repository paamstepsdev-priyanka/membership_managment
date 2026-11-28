<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\AuditLogModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $orgModel      = model(OrganizationModel::class);
        $auditLogModel = model(AuditLogModel::class);
        $userModel     = model(UserModel::class);

        // Fetch high-level statistics
        $stats = $orgModel->getDashboardStats();

        // Fetch 5 most recently created organizations
        $recentOrgs = $orgModel->orderBy('org_organizations.id', 'DESC')
                               ->limit(5)
                               ->find();

        // Fetch recent audit logs
        $recentLogs = $auditLogModel->getRecentLogs(8);

        return view('superadmin/dashboard/index', [
            'stats'      => $stats,
            'recentOrgs' => $recentOrgs,
            'recentLogs' => $recentLogs,
            'pageTitle'  => 'Super Admin Dashboard',
            'activeMenu' => 'dashboard',
        ]);
    }
}

