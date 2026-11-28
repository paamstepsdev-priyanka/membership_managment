<?php

namespace App\Models;

use CodeIgniter\Model;

class MembershipCategoryModel extends Model
{
    protected $table            = 'mst_membership_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'category_name',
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
     * Get active membership categories for organization
     */
    public function getActiveForOrg(int $orgId): array
    {
        return $this->where('organization_id', $orgId)
                    ->where('status', 'active')
                    ->orderBy('category_name', 'ASC')
                    ->findAll();
    }
}

