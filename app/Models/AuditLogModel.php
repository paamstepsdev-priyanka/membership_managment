<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'sys_audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Get recent logs joined with user details
     */
    public function getRecentLogs(int $limit = 10): array
    {
        return $this->select('sys_audit_logs.*, rbac_users.username, rbac_users.email, rbac_users.role')
                    ->join('rbac_users', 'rbac_users.id = sys_audit_logs.user_id', 'left')
                    ->orderBy('sys_audit_logs.id', 'DESC')
                    ->limit($limit)
                    ->get()
                    ->getResultArray();
    }

    /**
     * Get paginated and filtered logs
     */
    public function getFilteredLogs(array $filters = [], int $perPage = 15): array
    {
        $builder = $this->select('sys_audit_logs.*, rbac_users.username, rbac_users.email, rbac_users.role')
                        ->join('rbac_users', 'rbac_users.id = sys_audit_logs.user_id', 'left');

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $builder->groupStart()
                    ->like('sys_audit_logs.action', $search)
                    ->orLike('sys_audit_logs.entity_type', $search)
                    ->orLike('rbac_users.username', $search)
                    ->orLike('sys_audit_logs.ip_address', $search)
                    ->groupEnd();
        }

        if (!empty($filters['action'])) {
            $builder->where('sys_audit_logs.action', $filters['action']);
        }

        if (!empty($filters['entity_type'])) {
            $builder->where('sys_audit_logs.entity_type', $filters['entity_type']);
        }

        $builder->orderBy('sys_audit_logs.id', 'DESC');

        return [
            'records' => $this->paginate($perPage, 'logs'),
            'pager'   => $this->pager,
        ];
    }
}

