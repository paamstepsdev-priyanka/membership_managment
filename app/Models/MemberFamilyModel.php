<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberFamilyModel extends Model
{
    protected $table            = 'org_member_family';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'member_id',
        'first_name',
        'middle_name',
        'last_name',
        'relationship_id',
        'date_of_birth',
        'gender',
        'mobile',
        'blood_group_id',
        'occupation_id',
        'is_dependent',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get family members with joined relationship, blood group, occupation names
     */
    public function getFamilyForMember(int $memberId, int $orgId): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('org_member_family f');
        $builder->select('f.*, r.relationship_name, bg.blood_group_name, occ.occupation_name');
        $builder->join('mst_relationships r', 'r.id = f.relationship_id', 'left');
        $builder->join('mst_blood_groups bg', 'bg.id = f.blood_group_id', 'left');
        $builder->join('mst_occupations occ', 'occ.id = f.occupation_id', 'left');
        $builder->where('f.member_id', $memberId);
        $builder->where('f.organization_id', $orgId);
        $builder->orderBy('f.id', 'ASC');

        $rows = $builder->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['full_name'] = trim($row['first_name'] . ' ' . ($row['middle_name'] ? $row['middle_name'] . ' ' : '') . $row['last_name']);
            $row['age'] = !empty($row['date_of_birth']) ? date_diff(date_create($row['date_of_birth']), date_create('today'))->y : null;
        }

        return $rows;
    }
}

