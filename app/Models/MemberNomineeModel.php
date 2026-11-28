<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberNomineeModel extends Model
{
    protected $table            = 'org_member_nominees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'member_id',
        'nominee_name',
        'relationship_id',
        'mobile',
        'date_of_birth',
        'address',
        'share_percentage',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get nominees for a member with joined relationship name
     */
    public function getNomineesForMember(int $memberId, int $orgId): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('org_member_nominees n');
        $builder->select('n.*, r.relationship_name');
        $builder->join('mst_relationships r', 'r.id = n.relationship_id', 'left');
        $builder->where('n.member_id', $memberId);
        $builder->where('n.organization_id', $orgId);
        $builder->orderBy('n.id', 'ASC');

        return $builder->get()->getResultArray();
    }
}

