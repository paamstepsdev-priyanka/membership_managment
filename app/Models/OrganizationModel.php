<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganizationModel extends Model
{
    protected $table            = 'org_organizations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_code',
        'organization_name',
        'organization_type',
        'owner_name',
        'mobile',
        'email',
        'address',
        'registration_number',
        'pan_number',
        'logo',
        'theme_palette',
        'subscription_plan',
        'subscription_expires_at',
        'settings',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Supported Organization Types (Phase 1 Full Hierarchy)
     */
    public static function getOrganizationTypes(): array
    {
        return [
            'Trust',
            'Mandal',
            'Society',
            'Association',
            'Federation',
            'Sangh / Union',
            'Community Organization',
            'Charitable Organization',
            'Religious Organization',
            'Cultural Organization',
            'Educational Organization',
            'Social Welfare Organization',
            'Cooperative Society',
            'Sports Club / Association',
            'Other',
        ];
    }

    /**
     * Generate Unique Organization Code
     */
    public function generateUniqueCode(string $type = 'Trust'): string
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
            'Other'                       => 'OTHR',
        ];
        $prefix = $prefixMap[$type] ?? 'ORG';
        $year   = date('Y');

        // Find highest existing code with this prefix and year
        $pattern = "{$prefix}-{$year}-";
        $row = $this->like('organization_code', $pattern, 'after')
                    ->orderBy('id', 'DESC')
                    ->first();

        if ($row && !empty($row['organization_code'])) {
            $parts = explode('-', $row['organization_code']);
            $lastNum = isset($parts[2]) ? (int)$parts[2] : 0;
            $nextNum = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '0001';
        }

        $candidate = "{$prefix}-{$year}-{$nextNum}";

        // Ensure uniqueness
        while ($this->where('organization_code', $candidate)->countAllResults() > 0) {
            $nextNum = str_pad((int)$nextNum + 1, 4, '0', STR_PAD_LEFT);
            $candidate = "{$prefix}-{$year}-{$nextNum}";
        }

        return $candidate;
    }

    /**
     * Query organizations with optional filters and join admin user
     */
    public function getFilteredOrganizations(array $filters = [], int $perPage = 10): array
    {
        $builder = $this->select('org_organizations.*, rbac_users.id as admin_user_id, rbac_users.username as admin_username')
                        ->join('rbac_users', 'rbac_users.organization_id = org_organizations.id AND rbac_users.role = "org_admin"', 'left');

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $builder->groupStart()
                    ->like('org_organizations.organization_name', $search)
                    ->orLike('org_organizations.organization_code', $search)
                    ->orLike('org_organizations.email', $search)
                    ->orLike('org_organizations.mobile', $search)
                    ->orLike('org_organizations.owner_name', $search)
                    ->groupEnd();
        }

        if (!empty($filters['type'])) {
            $builder->where('org_organizations.organization_type', $filters['type']);
        }

        if (!empty($filters['status'])) {
            $builder->where('org_organizations.status', $filters['status']);
        }

        $builder->orderBy('org_organizations.id', 'DESC');

        return [
            'records' => $this->paginate($perPage, 'orgs'),
            'pager'   => $this->pager,
        ];
    }

    /**
     * Get statistics for Super Admin dashboard
     */
    public function getDashboardStats(): array
    {
        $db = \Config\Database::connect();

        $total    = $db->table('org_organizations')->countAllResults();
        $active   = $db->table('org_organizations')->where('status', 'active')->countAllResults();
        $inactive = $db->table('org_organizations')->where('status', 'inactive')->countAllResults();

        $totalAccounts = $db->table('rbac_users')->where('role !=', 'superadmin')->countAllResults();

        // Type breakdown
        $typeRows = $db->table('org_organizations')
                       ->select('organization_type, count(*) as count')
                       ->groupBy('organization_type')
                       ->get()
                       ->getResultArray();

        $types = [];
        foreach (self::getOrganizationTypes() as $ot) {
            $types[$ot] = 0;
        }
        foreach ($typeRows as $tr) {
            $types[$tr['organization_type']] = (int)$tr['count'];
        }

        return [
            'total_organizations'    => $total,
            'active_organizations'   => $active,
            'inactive_organizations' => $inactive,
            'total_org_accounts'     => $totalAccounts,
            'type_breakdown'         => $types,
        ];
    }
}
