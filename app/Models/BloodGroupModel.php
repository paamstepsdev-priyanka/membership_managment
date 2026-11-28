<?php

namespace App\Models;

use CodeIgniter\Model;

class BloodGroupModel extends Model
{
    protected $table            = 'mst_blood_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'blood_group_name',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get blood groups for a specific organization with optional filters
     */
    public function getForOrg(int $orgId, ?string $search = null, ?string $status = null): array
    {
        $builder = $this->builder()->where('organization_id', $orgId);

        if (!empty($search)) {
            $builder->like('blood_group_name', $search);
        }

        if (!empty($status)) {
            $builder->where('status', $status);
        }

        return $builder->orderBy('id', 'ASC')->get()->getResultArray();
    }

    /**
     * Get active blood groups for dropdowns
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

