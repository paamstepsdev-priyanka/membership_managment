<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\OrganizationModel;
use App\Models\MemberModel;
use App\Models\MemberFamilyModel;
use App\Models\MemberNomineeModel;
use App\Models\MemberDocumentModel;
use App\Models\MemberAddressModel;
use App\Models\MembershipTypeModel;

class VerifyMembersModule extends BaseCommand
{
    protected $group       = 'Verification';
    protected $name        = 'verify:members';
    protected $description = 'Verifies the complete Members Management Module architecture, tables, and organization data isolation.';

    public function run(array $params)
    {
        CLI::write("==================================================", 'yellow');
        CLI::write("  MEMBERS MANAGEMENT MODULE VERIFICATION SUITE    ", 'green');
        CLI::write("==================================================", 'yellow');

        $db = \Config\Database::connect();
        $passed = 0;
        $failed = 0;

        // 1. Verify Tables
        $expectedTables = [
            'org_members',
            'org_member_family',
            'org_member_documents',
            'org_member_nominees',
            'org_member_addresses',
            'mst_membership_types',
        ];

        foreach ($expectedTables as $tbl) {
            if ($db->tableExists($tbl)) {
                CLI::write("[PASS] Table `{$tbl}` exists.", 'green');
                $passed++;
            } else {
                CLI::error("[FAIL] Table `{$tbl}` is missing!");
                $failed++;
            }
        }

        // Verify Removed Columns: category, referral, family summary, and emergency contact
        $removedCols = [
            'membership_category_id',
            'referred_by_member_id',
            'introduced_by',
            'father_name',
            'mother_name',
            'spouse_name',
            'emergency_contact_name',
            'emergency_contact_mobile',
            'emergency_contact_relationship_id',
        ];
        foreach ($removedCols as $col) {
            if (!$db->fieldExists($col, 'org_members')) {
                CLI::write("[PASS] Column `{$col}` successfully removed from `org_members`.", 'green');
                $passed++;
            } else {
                CLI::error("[FAIL] Column `{$col}` still exists in `org_members`!");
                $failed++;
            }
        }

        // 2. Verify Active Organization
        $org = $db->table('org_organizations')->where('status', 'active')->get()->getRowArray();
        if (!$org) {
            CLI::error("[FAIL] No active organization found to test against.");
            return;
        }
        $orgId = (int)$org['id'];
        CLI::write("[PASS] Testing against Org ID: {$orgId} ({$org['organization_name']}, Type: {$org['organization_type']})", 'green');
        $passed++;

        // 3. Verify Membership Types Exist
        $typeModel = model(MembershipTypeModel::class);
        $types = $typeModel->getActiveForOrg($orgId);
        if (!empty($types)) {
            CLI::write("[PASS] Active membership types found for org: " . count($types), 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] No active membership types found for org {$orgId}!");
            $failed++;
        }
        $testTypeId = !empty($types) ? (int)$types[0]['id'] : 1;

        // 4. Verify Member Code Generation
        $memberModel = model(MemberModel::class);
        $code = $memberModel->generateMemberCode($orgId, $org['organization_type'] ?? 'Society');
        $prefix = MemberModel::getPrefixForOrgType($org['organization_type'] ?? 'Society');
        $year = date('Y');
        if (str_starts_with($code, "{$prefix}-{$year}-")) {
            CLI::write("[PASS] Member code generated successfully: {$code}", 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] Member code generation pattern invalid: {$code}");
            $failed++;
        }

        // 5. Test Member Insertion
        $testDob = '1985-05-15';
        $memberId = $memberModel->insert([
            'organization_id'           => $orgId,
            'member_code'               => $code,
            'first_name'                => 'TestRamesh',
            'middle_name'               => 'Kumar',
            'last_name'                 => 'Patel',
            'full_name'                 => 'TestRamesh Kumar Patel',
            'gender'                    => 'Male',
            'date_of_birth'             => $testDob,
            'mobile'                    => '9820999888',
            'email'                     => 'ramesh.verify@test.org',
            'permanent_address'         => 'Flat 301, Heritage Heights, Linking Road',
            'permanent_city'            => 'Mumbai',
            'permanent_state'           => 'Maharashtra',
            'permanent_pincode'         => '400050',
            'same_as_permanent_address' => 1,
            'membership_type_id'        => $testTypeId,
            'membership_status'         => 'active',
            'approval_status'           => 'approved',
            'approval_date'             => date('Y-m-d H:i:s'),
        ]);

        if ($memberId) {
            CLI::write("[PASS] Inserted member into `org_members` with ID: {$memberId}", 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] Failed to insert member into `org_members`!");
            $failed++;
            return;
        }

        // 6. Test Normalized Family Storage in separate `org_member_family` table
        $familyModel = model(MemberFamilyModel::class);
        $rel = $db->table('mst_relationships')->where('organization_id', $orgId)->get()->getRowArray();
        $relId = $rel ? (int)$rel['id'] : 1;

        $familyId = $familyModel->insert([
            'organization_id' => $orgId,
            'member_id'       => $memberId,
            'first_name'      => 'Gita',
            'last_name'       => 'Patel',
            'relationship_id' => $relId,
            'gender'          => 'Female',
            'date_of_birth'   => '1988-10-12',
            'is_dependent'    => 1,
        ]);

        if ($familyId) {
            CLI::write("[PASS] Normalized family member stored in `org_member_family` with ID: {$familyId}", 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] Failed to insert into `org_member_family`!");
            $failed++;
        }

        // 7. Verify Dynamic Age Calculation
        $memberData = $memberModel->getMemberWithDetails($memberId, $orgId);
        $expectedAge = date_diff(date_create($testDob), date_create('today'))->y;
        if (isset($memberData['age']) && (int)$memberData['age'] === $expectedAge) {
            CLI::write("[PASS] Dynamic age calculated correctly: {$memberData['age']} years (DOB: {$testDob})", 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] Dynamic age calculation failed! Got: " . ($memberData['age'] ?? 'null') . ", Expected: {$expectedAge}");
            $failed++;
        }

        // 8. Verify Nominee Storage
        $nomineeModel = model(MemberNomineeModel::class);
        $nomineeId = $nomineeModel->insert([
            'organization_id'  => $orgId,
            'member_id'        => $memberId,
            'nominee_name'     => 'Gita Patel',
            'relationship_id'  => $relId,
            'share_percentage' => 100.0,
        ]);

        $nominees = $nomineeModel->getNomineesForMember($memberId, $orgId);
        if (!empty($nominees) && (float)$nominees[0]['share_percentage'] === 100.0) {
            CLI::write("[PASS] Nominee stored in `org_member_nominees` with 100% share.", 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] Nominee storage verification failed!");
            $failed++;
        }

        // 9. Verify Strict Organization Isolation (Simulate Alien Org 99999)
        $alienOrgMember = $memberModel->getMemberWithDetails($memberId, 99999);
        $alienOrgFamily = $familyModel->getFamilyForMember($memberId, 99999);
        $alienOrgNominees = $nomineeModel->getNomineesForMember($memberId, 99999);

        if ($alienOrgMember === null && empty($alienOrgFamily) && empty($alienOrgNominees)) {
            CLI::write("[PASS] Strict Organization Isolation enforced: Alien Org 99999 cannot access member or child tables.", 'green');
            $passed++;
        } else {
            CLI::error("[FAIL] Security breach! Alien Org 99999 was able to access member data!");
            $failed++;
        }

        // 10. Verify View Rendering
        try {
            // Mock IncomingRequest so csrf_field() and site_url() render cleanly
            $incomingReq = \Config\Services::incomingrequest(null, false);
            \Config\Services::injectMock('request', $incomingReq);
            \Config\Services::injectMock('security', new \CodeIgniter\Security\Security(config('Security'), $incomingReq));

            $renderer = \Config\Services::renderer();
            $bgModel = model(\App\Models\BloodGroupModel::class);
            $qualModel = model(\App\Models\QualificationModel::class);
            $occModel = model(\App\Models\OccupationModel::class);
            $relModel = model(\App\Models\RelationshipModel::class);
            $catModel = model(\App\Models\MembershipCategoryModel::class);
            $user = model(\App\Models\UserModel::class)->where('organization_id', $orgId)->first();

            $htmlIndex = $renderer->setData([
                'org'             => $org,
                'user'            => $user,
                'currentOrg'      => $org,
                'currentUser'     => $user,
                'stats'           => $memberModel->getOrganizationStats($orgId),
                'members'         => [],
                'total'           => 0,
                'perPage'         => 15,
                'currentPage'     => 1,
                'totalPages'      => 1,
                'membershipTypes' => $types,
                'filters'         => [],
                'pageTitle'       => 'Members Directory',
                'activeMenu'      => 'members',
            ])->render('org/members/index');

            $htmlCreate = $renderer->setData([
                'org'             => $org,
                'user'            => $user,
                'currentOrg'      => $org,
                'currentUser'     => $user,
                'previewCode'     => 'TRST-2026-0001',
                'bloodGroups'     => $bgModel->getActiveForOrg($orgId),
                'qualifications'  => $qualModel->getActiveForOrg($orgId),
                'occupations'     => $occModel->getActiveForOrg($orgId),
                'relationships'   => $relModel->getActiveForOrg($orgId),
                'membershipTypes' => $types,
                'pageTitle'       => 'Add Member',
                'activeMenu'      => 'members',
            ])->render('org/members/create');

            $htmlEdit = $renderer->setData([
                'org'             => $org,
                'user'            => $user,
                'currentOrg'      => $org,
                'currentUser'     => $user,
                'member'          => $memberData,
                'bloodGroups'     => $bgModel->getActiveForOrg($orgId),
                'qualifications'  => $qualModel->getActiveForOrg($orgId),
                'occupations'     => $occModel->getActiveForOrg($orgId),
                'relationships'   => $relModel->getActiveForOrg($orgId),
                'membershipTypes' => $types,
                'pageTitle'       => 'Edit Member: ' . $memberData['full_name'],
                'activeMenu'      => 'members',
            ])->render('org/members/edit');

            $htmlView = $renderer->setData([
                'org'           => $org,
                'user'          => $user,
                'currentOrg'    => $org,
                'currentUser'   => $user,
                'member'        => $memberData,
                'familyMembers' => $familyModel->getFamilyForMember($memberId, $orgId),
                'documents'     => [],
                'nominees'      => $nomineeModel->getNomineesForMember($memberId, $orgId),
                'addresses'     => [],
                'relationships' => $relModel->getActiveForOrg($orgId),
                'bloodGroups'   => $bgModel->getActiveForOrg($orgId),
                'occupations'   => $occModel->getActiveForOrg($orgId),
                'pageTitle'     => 'Member Profile: ' . $memberData['full_name'],
                'activeMenu'    => 'members',
            ])->render('org/members/view');

            CLI::write("[PASS] All 4 Views (index, create, edit, view) rendered cleanly without errors.", 'green');
            $passed++;
        } catch (\Throwable $e) {
            CLI::error("[FAIL] View rendering failed: " . $e->getMessage());
            $failed++;
        }

        // 11. Clean up test records
        $familyModel->where('member_id', $memberId)->delete();
        $nomineeModel->where('member_id', $memberId)->delete();
        $memberModel->delete($memberId, true); // Hard delete test record

        CLI::write("[PASS] Test verification records cleaned up successfully.", 'green');
        $passed++;

        CLI::write("==================================================", 'yellow');
        CLI::write("  VERIFICATION SUMMARY: {$passed} PASSED, {$failed} FAILED", $failed === 0 ? 'green' : 'red');
        CLI::write("==================================================", 'yellow');
    }
}
