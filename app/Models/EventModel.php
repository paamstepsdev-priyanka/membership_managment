<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'org_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'event_code',
        'event_name',
        'event_type',
        'event_date',
        'end_date',
        'start_time',
        'end_time',
        'venue',
        'venue_address',
        'description',
        'max_attendees',
        'registration_fee',
        'status',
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
     * Standard Event Types
     */
    public static function getEventTypes(): array
    {
        return [
            'General Meeting',
            'Annual General Meeting (AGM)',
            'Executive Committee Meeting',
            'Workshop & Training',
            'Conference & Seminar',
            'Cultural Event',
            'Sports & Fitness',
            'Community Outreach',
            'Fundraiser',
            'Social Gathering',
            'Webinar / Online',
            'Other',
        ];
    }

    /**
     * Standard Event Statuses
     */
    public static function getStatuses(): array
    {
        return [
            'upcoming'  => 'Upcoming',
            'ongoing'   => 'Ongoing',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];
    }

    /**
     * Generate Unique Event Code scoped strictly by Organization
     * Format: EVT-YYYY-0001
     */
    public function generateEventCode(int $orgId): string
    {
        $db = \Config\Database::connect();
        $year = date('Y');
        $basePattern = "EVT-{$year}-";

        // Query the latest code matching this year for this organization
        $row = $db->table('org_events')
                  ->select('event_code')
                  ->where('organization_id', $orgId)
                  ->like('event_code', $basePattern, 'after')
                  ->orderBy('id', 'DESC')
                  ->limit(1)
                  ->get()
                  ->getRowArray();

        $nextSeq = 1;
        if (!empty($row['event_code'])) {
            $parts = explode('-', $row['event_code']);
            $lastNum = (int)end($parts);
            if ($lastNum > 0) {
                $nextSeq = $lastNum + 1;
            }
        }

        // Guarantee uniqueness for this organization
        do {
            $code = sprintf('%s%04d', $basePattern, $nextSeq);
            $exists = $db->table('org_events')
                         ->where('organization_id', $orgId)
                         ->where('event_code', $code)
                         ->countAllResults();
            if ($exists === 0) {
                return $code;
            }
            $nextSeq++;
        } while ($nextSeq < 99999);

        return $code;
    }

    /**
     * Strict multi-tenant single event finder
     */
    public function findForOrg(int $id, int $orgId): ?array
    {
        if ($id <= 0 || $orgId <= 0) {
            return null;
        }

        return $this->where('id', $id)
                    ->where('organization_id', $orgId)
                    ->first();
    }

    /**
     * Strict multi-tenant filtered query with pagination
     */
    public function getFilteredEvents(int $orgId, array $filters = [], int $perPage = 10, int $page = 1): array
    {
        $builder = $this->where('organization_id', $orgId);

        // Filter: search keyword
        if (!empty($filters['search'])) {
            $term = trim($filters['search']);
            $builder->groupStart()
                    ->like('event_name', $term)
                    ->orLike('event_code', $term)
                    ->orLike('venue', $term)
                    ->orLike('event_type', $term)
                    ->groupEnd();
        }

        // Filter: event_type
        if (!empty($filters['event_type'])) {
            $builder->where('event_type', trim($filters['event_type']));
        }

        // Filter: status
        if (!empty($filters['status'])) {
            $builder->where('status', trim($filters['status']));
        }

        // Filter: event_date
        if (!empty($filters['event_date'])) {
            $builder->where('event_date', trim($filters['event_date']));
        }

        // Count total matching
        $countBuilder = clone $builder;
        $total = $countBuilder->countAllResults(false);

        // Ordering & Pagination
        $offset = max(0, ($page - 1) * $perPage);
        $events = $builder->orderBy('event_date', 'DESC')
                          ->orderBy('id', 'DESC')
                          ->findAll($perPage, $offset);

        $totalPages = ($perPage > 0) ? (int)ceil($total / $perPage) : 1;

        return [
            'events'      => $events,
            'total'       => $total,
            'perPage'     => $perPage,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
        ];
    }

    /**
     * Strict multi-tenant query for CSV export
     */
    public function getExportEvents(int $orgId, array $filters = []): array
    {
        $builder = $this->where('organization_id', $orgId);

        if (!empty($filters['search'])) {
            $term = trim($filters['search']);
            $builder->groupStart()
                    ->like('event_name', $term)
                    ->orLike('event_code', $term)
                    ->orLike('venue', $term)
                    ->orLike('event_type', $term)
                    ->groupEnd();
        }

        if (!empty($filters['event_type'])) {
            $builder->where('event_type', trim($filters['event_type']));
        }

        if (!empty($filters['status'])) {
            $builder->where('status', trim($filters['status']));
        }

        if (!empty($filters['event_date'])) {
            $builder->where('event_date', trim($filters['event_date']));
        }

        return $builder->orderBy('event_date', 'DESC')
                       ->orderBy('id', 'DESC')
                       ->findAll();
    }
}

