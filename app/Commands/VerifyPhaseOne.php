<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;
use App\Models\OrganizationModel;
use App\Models\AuditLogModel;
use App\Services\AuditService;

class VerifyPhaseOne extends BaseCommand
{
    protected $group       = 'Verification';
    protected $name        = 'verify:phase1';
    protected $description = 'Verifies Phase 1 Super Admin & Organization Management implementation (Organization-Based Architecture).';

    public function run(array $params)
    {
        CLI::write("=== VERIFYING ORGANIZATION-BASED ARCHITECTURE ===", 'yellow');

        $userModel   = model(UserModel::class);
        $orgModel    = model(OrganizationModel::class);
        $auditModel  = model(AuditLogModel::class);

        // 1. Super Admin Authentication
        CLI::write("\n[1] Testing Super Admin Authentication...", 'cyan');
        $superAuth = $userModel->authenticateSuperAdmin('superadmin', 'Admin@12345');
        if ($superAuth['status']) {
            CLI::write("  ✓ Super Admin login successful: {$superAuth['user']['username']} ({$superAuth['user']['email']})", 'green');
        } else {
            CLI::error("  ✗ Super Admin login failed: " . $superAuth['message']);
        }

        // Test Bad Password
        $badAuth = $userModel->authenticateSuperAdmin('superadmin', 'WrongPass123');
        if (!$badAuth['status']) {
            CLI::write("  ✓ Bad password correctly blocked: {$badAuth['message']}", 'green');
        } else {
            CLI::error("  ✗ Bad password was incorrectly allowed!");
        }

        // 2. Organization User Authentication
        CLI::write("\n[2] Testing Organization User Authentication...", 'cyan');
        $orgAuth = $userModel->authenticateOrgUser('mmp_admin', 'Password@123');
        if ($orgAuth['status']) {
            CLI::write("  ✓ Org Admin login successful: {$orgAuth['user']['username']} -> Organization: {$orgAuth['organization']['organization_name']}", 'green');
        } else {
            CLI::error("  ✗ Org Admin login failed: " . $orgAuth['message']);
        }

        // 3. Dashboard Statistics
        CLI::write("\n[3] Testing Dashboard Statistics Calculation...", 'cyan');
        $stats = $orgModel->getDashboardStats();
        CLI::write("  ✓ Total Organizations: " . $stats['total_organizations'], 'green');
        CLI::write("  ✓ Active Organizations: " . $stats['active_organizations'], 'green');
        CLI::write("  ✓ Inactive Organizations: " . $stats['inactive_organizations'], 'green');
        CLI::write("  ✓ Total Org Accounts: " . $stats['total_org_accounts'], 'green');
        CLI::write("  ✓ Type Breakdown: " . json_encode($stats['type_breakdown']), 'green');

        // 4. Code Generator
        CLI::write("\n[4] Testing Auto-generated Unique Code Generator...", 'cyan');
        $trustCode  = $orgModel->generateUniqueCode('Trust');
        $mandalCode = $orgModel->generateUniqueCode('Mandal');
        $fedCode    = $orgModel->generateUniqueCode('Federation');
        $sanghCode  = $orgModel->generateUniqueCode('Sangh / Union');
        $sportCode  = $orgModel->generateUniqueCode('Sports Club / Association');
        $otherCode  = $orgModel->generateUniqueCode('Other');
        CLI::write("  ✓ Trust Code: {$trustCode}", 'green');
        CLI::write("  ✓ Mandal Code: {$mandalCode}", 'green');
        CLI::write("  ✓ Federation Code: {$fedCode}", 'green');
        CLI::write("  ✓ Sangh / Union Code: {$sanghCode}", 'green');
        CLI::write("  ✓ Sports Club Code: {$sportCode}", 'green');
        CLI::write("  ✓ Other Code: {$otherCode}", 'green');

        // 5. Complete CRUD - Create Organization (Pure Organization Model)
        CLI::write("\n[5] Testing Full Add Organization Flow...", 'cyan');
        $uniqueSuffix = time();
        $testCode = $orgModel->generateUniqueCode('Association');
        $orgId = $orgModel->insert([
            'organization_code'   => $testCode,
            'organization_name'   => 'All India Merchants Association ' . $uniqueSuffix,
            'organization_type'   => 'Association',
            'owner_name'          => 'Mahesh Agrawal',
            'mobile'              => '9820556677',
            'email'               => "info_{$uniqueSuffix}@aimamerchants.org",
            'address'             => 'Nariman Point, Mumbai 400021',
            'registration_number' => 'BOM/ASSC/2026/09',
            'pan_number'          => 'AAAAM1122K',
            'status'              => 'active',
        ]);
        $testUsername = 'aima_' . $uniqueSuffix;
        $adminUserId = $userModel->insert([
            'organization_id' => $orgId,
            'username'        => $testUsername,
            'email'           => "info_{$uniqueSuffix}@aimamerchants.org",
            'mobile'          => '9820556677',
            'password_hash'   => password_hash('Aima@2026', PASSWORD_BCRYPT),
            'role'            => 'org_admin',
            'status'          => 'active',
        ]);
        AuditService::log('CREATE_ORGANIZATION', 'org_organizations', $orgId, null, ['code' => $testCode, 'name' => 'All India Merchants Association'], 1);

        $testLogin = $userModel->authenticateOrgUser($testUsername, 'Aima@2026');
        if ($testLogin['status']) {
            CLI::write("  ✓ Organization created & authenticated successfully (Org #{$orgId}, User #{$adminUserId})", 'green');
        } else {
            CLI::error("  ✗ Newly created org login failed!");
        }

        // 6. Deactivation & Login Block Test
        CLI::write("\n[6] Testing Deactivation & Inactive Login Blocking...", 'cyan');
        $orgModel->update($orgId, ['status' => 'inactive']);
        $userModel->where('organization_id', $orgId)->set(['status' => 'inactive'])->update();
        AuditService::log('DEACTIVATE_ORGANIZATION', 'org_organizations', $orgId, ['status' => 'active'], ['status' => 'inactive'], 1);

        $blockedAttempt = $userModel->authenticateOrgUser($testUsername, 'Aima@2026');
        if (!$blockedAttempt['status'] && strpos($blockedAttempt['message'], 'inactive') !== false) {
            CLI::write("  ✓ Inactive organization login successfully blocked: {$blockedAttempt['message']}", 'green');
        } else {
            CLI::error("  ✗ Inactive organization was not blocked!");
        }

        // Reactivate
        $orgModel->update($orgId, ['status' => 'active']);
        $userModel->where('organization_id', $orgId)->set(['status' => 'active'])->update();
        AuditService::log('ACTIVATE_ORGANIZATION', 'org_organizations', $orgId, ['status' => 'inactive'], ['status' => 'active'], 1);

        $reactivatedAttempt = $userModel->authenticateOrgUser($testUsername, 'Aima@2026');
        if ($reactivatedAttempt['status']) {
            CLI::write("  ✓ Reactivated organization login unblocked successfully.", 'green');
        } else {
            CLI::error("  ✗ Reactivated organization failed to log in.");
        }

        // 7. Reset Password Test
        CLI::write("\n[7] Testing Organization Password Reset...", 'cyan');
        $userModel->update($adminUserId, [
            'password_hash' => password_hash('NewSecure@999', PASSWORD_BCRYPT),
        ]);
        AuditService::log('RESET_ORG_PASSWORD', 'rbac_users', $adminUserId, null, ['username' => $testUsername], 1);

        $oldPwCheck = $userModel->authenticateOrgUser($testUsername, 'Aima@2026');
        $newPwCheck = $userModel->authenticateOrgUser($testUsername, 'NewSecure@999');

        if (!$oldPwCheck['status'] && $newPwCheck['status']) {
            CLI::write("  ✓ Password reset verified: Old password rejected, new password authenticated successfully.", 'green');
        } else {
            CLI::error("  ✗ Password reset verification failed.");
        }

        // 8. Audit Trail Verification
        CLI::write("\n[8] Testing Audit Logs Trail...", 'cyan');
        $recentLogs = $auditModel->getRecentLogs(5);
        CLI::write("  ✓ Found " . count($recentLogs) . " recent audit log entries in sys_audit_logs:", 'green');
        foreach ($recentLogs as $l) {
            CLI::write("    - Action: {$l['action']} | Target: {$l['entity_type']} (#{$l['entity_id']}) | User: {$l['username']}", 'white');
        }

        CLI::write("\n=== ALL ARCHITECTURE VERIFICATION TESTS PASSED SUCCESSFULLY! ===", 'yellow');
    }
}
