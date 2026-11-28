<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberAddressModel extends Model
{
    protected $table            = 'org_member_addresses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'member_id',
        'address_type',
        'address_line_1',
        'address_line_2',
        'country',
        'state',
        'district',
        'taluka',
        'city',
        'village',
        'pincode',
        'is_primary',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get all addresses for a member
     */
    public function getAddressesForMember(int $memberId, int $orgId): array
    {
        return $this->where('member_id', $memberId)
                    ->where('organization_id', $orgId)
                    ->orderBy('is_primary', 'DESC')
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }
}

