<?php

namespace App\Models;

use CodeIgniter\Model;

class QualificationModel extends Model
{
    protected $table            = 'mst_qualifications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'qualification_name',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get qualifications for a specific organization
     */
    public function getForOrg(int $orgId, ?string $search = null, ?string $status = null)
    {
        $builder = $this->builder()->where('organization_id', $orgId);

        if (!empty($search)) {
            $builder->like('qualification_name', $search);
        }

        if (!empty($status)) {
            $builder->where('status', $status);
        }

        return $builder->orderBy('id', 'ASC')->get()->getResultArray();
    }

    /**
     * Get active qualifications for dropdowns
     */
    public function getActiveForOrg(int $orgId): array
    {
        return $this->getForOrg($orgId, null, 'active');
    }
}
