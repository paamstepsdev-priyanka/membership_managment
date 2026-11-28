<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table            = 'mst_roles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'role_name',
        'description',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get roles for a specific organization with user counts and optional filters
     */
    public function getForOrg(int $orgId, ?string $search = null, ?string $status = null): array
    {
        $builder = $this->db->table('mst_roles')
                            ->select('mst_roles.*, COUNT(rbac_users.id) AS users_count')
                            ->join('rbac_users', 'rbac_users.role_id = mst_roles.id', 'left')
                            ->where('mst_roles.organization_id', $orgId)
                            ->groupBy('mst_roles.id');

        if (!empty($search)) {
            $builder->like('mst_roles.role_name', $search);
        }

        if (!empty($status)) {
            $builder->where('mst_roles.status', $status);
        }

        return $builder->orderBy('mst_roles.id', 'ASC')->get()->getResultArray();
    }

    /**
     * Get active roles for dropdown selection
     */
    public function getActiveForOrg(int $orgId): array
    {
        return $this->builder()
                    ->where('organization_id', $orgId)
                    ->where('status', 'active')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();
    }
}

