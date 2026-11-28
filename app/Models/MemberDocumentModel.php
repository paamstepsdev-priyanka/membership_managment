<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberDocumentModel extends Model
{
    protected $table            = 'org_member_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'organization_id',
        'member_id',
        'document_type',
        'document_number',
        'document_file',
        'file_size_kb',
        'file_ext',
        'status',
        'uploaded_by',
        'uploaded_at',
    ];

    protected $useTimestamps = false;

    /**
     * Get documents for a member
     */
    public function getDocumentsForMember(int $memberId, int $orgId): array
    {
        return $this->where('member_id', $memberId)
                    ->where('organization_id', $orgId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }
}

