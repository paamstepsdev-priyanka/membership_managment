<?php

namespace App\Models;

use CodeIgniter\Model;

class MembershipTypeModel extends Model
{
    protected $table            = 'mst_membership_types';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'type_name',
        'fee',
        'validity_months',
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
     * Get active membership types for organization
     */
    public function getActiveForOrg(int $orgId): array
    {
        return $this->where('organization_id', $orgId)
                    ->where('status', 'active')
                    ->orderBy('type_name', 'ASC')
                    ->findAll();
    }
}

