<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;

class AuditLogController extends BaseController
{
    public function index()
    {
        $auditModel = model(AuditLogModel::class);

        $search     = trim((string)$this->request->getGet('search'));
        $action     = trim((string)$this->request->getGet('action'));
        $entityType = trim((string)$this->request->getGet('entity_type'));

        $filters = [
            'search'      => $search,
            'action'      => $action,
            'entity_type' => $entityType,
        ];

        $data = $auditModel->getFilteredLogs($filters, 15);

        // Fetch distinct actions and entities for filter dropdowns
        $db = \Config\Database::connect();
        $actions = $db->table('sys_audit_logs')->select('action')->distinct()->get()->getResultArray();
        $entities = $db->table('sys_audit_logs')->select('entity_type')->distinct()->get()->getResultArray();

        return view('superadmin/audit_logs/index', [
            'logs'       => $data['records'],
            'pager'      => $data['pager'],
            'filters'    => $filters,
            'actions'    => array_column($actions, 'action'),
            'entities'   => array_column($entities, 'entity_type'),
            'pageTitle'  => 'System Activity & Audit Logs',
            'activeMenu' => 'audit_logs',
        ]);
    }
}

