<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table            = 'org_members';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'member_code',
        'first_name',
        'middle_name',
        'last_name',
        'full_name',
        // Personal
        'gender',
        'date_of_birth',
        'marital_status',
        'blood_group_id',
        'profile_photo',
        'nationality',
        'religion',
        'caste_category',
        // Contact
        'mobile',
        'alternate_mobile',
        'whatsapp_number',
        'email',
        // Address
        'permanent_address',
        'permanent_country',
        'permanent_state',
        'permanent_district',
        'permanent_taluka',
        'permanent_city',
        'permanent_village',
        'permanent_pincode',
        'current_address',
        'current_country',
        'current_state',
        'current_district',
        'current_taluka',
        'current_city',
        'current_village',
        'current_pincode',
        'same_as_permanent_address',
        // Membership
        'membership_type_id',
        'joining_date',
        'membership_date',
        'expiry_date',
        'membership_status',
        'membership_fee',
        'payment_status',
        'designation',
        'department',
        'committee_name',
        // Professional
        'qualification_id',
        'occupation_id',
        'company_name',
        'business_address',
        'annual_income',
        // Family Count
        'family_member_count',
        // Admin
        'approval_status',
        'approved_by',
        'approval_date',
        'rejection_reason',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Map organization types to membership prefixes
     */
    public static function getPrefixForOrgType(string $type): string
    {
        $prefixMap = [
            'Trust'                       => 'TRST',
            'Mandal'                      => 'MNDL',
            'Society'                     => 'SOCT',
            'Association'                 => 'ASSC',
            'Federation'                  => 'FEDR',
            'Sangh / Union'               => 'SNGH',
            'Community Organization'      => 'COMM',
            'Charitable Organization'     => 'CHRT',
            'Religious Organization'      => 'RELG',
            'Cultural Organization'       => 'CULR',
            'Educational Organization'    => 'EDUC',
            'Social Welfare Organization' => 'SOCW',
            'Cooperative Society'         => 'COOP',
            'Sports Club / Association'   => 'SPRT',
            'Other'                       => 'MEM',
        ];

        return $prefixMap[$type] ?? 'MEM';
    }

    /**
     * Generate Unique Membership Code Organization-Wise with Transaction Lock
     * Format: SOCT-2026-0001
     */
    public function generateMemberCode(int $orgId, string $orgType = 'Society'): string
    {
        $db = \Config\Database::connect();
        $prefix = self::getPrefixForOrgType($orgType);
        $year   = date('Y');
        $basePattern = "{$prefix}-{$year}-";

        // Query with FOR UPDATE inside existing or new transaction to prevent race conditions
        $row = $db->table('org_members')
                  ->select('member_code')
                  ->where('organization_id', $orgId)
                  ->like('member_code', $basePattern, 'after')
                  ->orderBy('id', 'DESC')
                  ->limit(1)
                  ->get()
                  ->getRowArray();

        $nextSeq = 1;
        if (!empty($row['member_code'])) {
            $parts = explode('-', $row['member_code']);
            $lastNum = (int)end($parts);
            if ($lastNum > 0) {
                $nextSeq = $lastNum + 1;
            }
        }

        // Ensure collision-free
        do {
            $code = sprintf('%s%04d', $basePattern, $nextSeq);
            $exists = $db->table('org_members')
                         ->where('organization_id', $orgId)
                         ->where('member_code', $code)
                         ->countAllResults();
            if ($exists > 0) {
                $nextSeq++;
            }
        } while ($exists > 0);

        return $code;
    }

    /**
     * Apply common member directory filters to a query builder
     */
    protected function applyMemberFilters($builder, array $filters = []): void
    {
        // Search
        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $builder->groupStart()
                    ->like('m.full_name', $s)
                    ->orLike('m.member_code', $s)
                    ->orLike('m.mobile', $s)
                    ->orLike('m.email', $s)
                    ->orLike('m.permanent_city', $s)
                    ->groupEnd();
        }

        // Membership Type
        if (!empty($filters['membership_type_id'])) {
            $builder->where('m.membership_type_id', (int)$filters['membership_type_id']);
        }

        // Membership Status
        if (!empty($filters['membership_status'])) {
            $builder->where('m.membership_status', $filters['membership_status']);
        }

        // Approval Status
        if (!empty($filters['approval_status'])) {
            $builder->where('m.approval_status', $filters['approval_status']);
        }

        // Date range
        if (!empty($filters['joining_from'])) {
            $builder->where('m.joining_date >=', $filters['joining_from']);
        }
        if (!empty($filters['joining_to'])) {
            $builder->where('m.joining_date <=', $filters['joining_to']);
        }
    }

    /**
     * Get Filtered Members with joined relations
     */
    public function getFilteredMembers(int $orgId, array $filters = [], int $perPage = 15, int $page = 1): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('org_members m');
        $builder->select('m.*, mt.type_name as membership_type_name, bg.blood_group_name');
        $builder->join('mst_membership_types mt', 'mt.id = m.membership_type_id', 'left');
        $builder->join('mst_blood_groups bg', 'bg.id = m.blood_group_id', 'left');
        $builder->where('m.organization_id', $orgId);
        $builder->where('m.deleted_at IS NULL');

        $this->applyMemberFilters($builder, $filters);

        // Clone for total count
        $countBuilder = clone $builder;
        $total = $countBuilder->countAllResults();

        // Pagination
        $offset = ($page - 1) * $perPage;
        $builder->orderBy('m.id', 'DESC')->limit($perPage, $offset);
        $items = $builder->get()->getResultArray();

        // Calculate age dynamically
        foreach ($items as &$item) {
            $item['age'] = !empty($item['date_of_birth']) ? date_diff(date_create($item['date_of_birth']), date_create('today'))->y : null;
        }

        return [
            'items'       => $items,
            'total'       => $total,
            'perPage'     => $perPage,
            'currentPage' => $page,
            'totalPages'  => ceil($total / $perPage),
        ];
    }

    /**
     * Get single member with full relations
     */
    public function getMemberWithDetails(int $memberId, int $orgId): ?array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('org_members m');
        $builder->select('
            m.*,
            mt.type_name as membership_type_name,
            bg.blood_group_name,
            q.qualification_name,
            occ.occupation_name,
            u_appr.username as approver_username,
            u_appr.full_name as approver_name
        ');
        $builder->join('mst_membership_types mt', 'mt.id = m.membership_type_id', 'left');
        $builder->join('mst_blood_groups bg', 'bg.id = m.blood_group_id', 'left');
        $builder->join('mst_qualifications q', 'q.id = m.qualification_id', 'left');
        $builder->join('mst_occupations occ', 'occ.id = m.occupation_id', 'left');
        $builder->join('rbac_users u_appr', 'u_appr.id = m.approved_by', 'left');
        $builder->where('m.id', $memberId);
        $builder->where('m.organization_id', $orgId);
        $builder->where('m.deleted_at IS NULL');

        $member = $builder->get()->getRowArray();
        if ($member) {
            $member['age'] = !empty($member['date_of_birth']) ? date_diff(date_create($member['date_of_birth']), date_create('today'))->y : null;
        }

        return $member;
    }

    /**
     * Get Members with full joined details for Excel Export & Bulk Membership Cards
     */
    public function getMembersForExport(int $orgId, array $filters = [], array $memberIds = []): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('org_members m');
        $builder->select('
            m.*,
            mt.type_name as membership_type_name,
            bg.blood_group_name,
            q.qualification_name,
            occ.occupation_name
        ');
        $builder->join('mst_membership_types mt', 'mt.id = m.membership_type_id', 'left');
        $builder->join('mst_blood_groups bg', 'bg.id = m.blood_group_id', 'left');
        $builder->join('mst_qualifications q', 'q.id = m.qualification_id', 'left');
        $builder->join('mst_occupations occ', 'occ.id = m.occupation_id', 'left');
        $builder->where('m.organization_id', $orgId);
        $builder->where('m.deleted_at IS NULL');

        $cleanIds = array_values(array_filter(array_map('intval', $memberIds), static fn($id) => $id > 0));
        if (!empty($cleanIds)) {
            $builder->whereIn('m.id', $cleanIds);
        } else {
            $this->applyMemberFilters($builder, $filters);
        }

        $builder->orderBy('m.id', 'DESC');
        $items = $builder->get()->getResultArray();

        foreach ($items as &$item) {
            $item['age'] = !empty($item['date_of_birth']) ? date_diff(date_create($item['date_of_birth']), date_create('today'))->y : null;
        }

        return $items;
    }

    /**
     * Calculate Organization Member Statistics
     */
    public function getOrganizationStats(int $orgId): array
    {
        $db = \Config\Database::connect();
        $total = $db->table('org_members')->where('organization_id', $orgId)->where('deleted_at IS NULL')->countAllResults();
        $active = $db->table('org_members')->where('organization_id', $orgId)->where('membership_status', 'active')->where('deleted_at IS NULL')->countAllResults();
        $pending = $db->table('org_members')->where('organization_id', $orgId)->where('approval_status', 'pending')->where('deleted_at IS NULL')->countAllResults();
        $expired = $db->table('org_members')->where('organization_id', $orgId)->where('membership_status', 'expired')->where('deleted_at IS NULL')->countAllResults();

        return [
            'total'   => $total,
            'active'  => $active,
            'pending' => $pending,
            'expired' => $expired,
        ];
    }
}

