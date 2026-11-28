<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Check or Create Super Admin User
        $existingAdmin = $db->table('rbac_users')->where('username', 'superadmin')->get()->getRowArray();
        $adminId = null;

        if (!$existingAdmin) {
            $superAdminData = [
                'organization_id' => null,
                'username'        => 'superadmin',
                'email'           => 'superadmin@devcompany.com',
                'mobile'          => '9876543210',
                'password_hash'   => password_hash('Admin@12345', PASSWORD_BCRYPT),
                'role'            => 'superadmin',
                'status'          => 'active',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
            $db->table('rbac_users')->insert($superAdminData);
            $adminId = $db->insertID();

            // Log seeding
            $db->table('sys_audit_logs')->insert([
                'user_id'     => $adminId,
                'action'      => 'SYSTEM_SEED',
                'entity_type' => 'rbac_users',
                'entity_id'   => $adminId,
                'old_values'  => null,
                'new_values'  => json_encode(['username' => 'superadmin', 'role' => 'superadmin']),
                'ip_address'  => '127.0.0.1',
                'user_agent'  => 'System Seeder CLI',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } else {
            $adminId = $existingAdmin['id'];
        }

        // 2. Seed Sample Organization 1: Trust
        $existingOrg1 = $db->table('org_organizations')->where('organization_code', 'TRST-2026-0001')->get()->getRowArray();
        if (!$existingOrg1) {
            $db->table('org_organizations')->insert([
                'organization_code'   => 'TRST-2026-0001',
                'organization_name'   => 'Shree Marudhar Mitra Parishad',
                'organization_type'   => 'Trust',
                'owner_name'          => 'Pravin Jain (Managing Trustee)',
                'mobile'              => '9820112233',
                'email'               => 'mmpmumbai@example.com',
                'address'             => '120 Kalbadevi Road, Marine Lines, Mumbai - 400002',
                'registration_number' => 'E-18294/MUMBAI/1998',
                'pan_number'          => 'AAATM1234P',
                'logo'                => null,
                'status'              => 'active',
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);
            $org1Id = $db->insertID();

            $db->table('rbac_users')->insert([
                'organization_id' => $org1Id,
                'username'        => 'mmp_admin',
                'email'           => 'admin@mmpmumbai.org',
                'mobile'          => '9820112233',
                'password_hash'   => password_hash('Password@123', PASSWORD_BCRYPT),
                'role'            => 'org_admin',
                'status'          => 'active',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);

            $db->table('sys_audit_logs')->insert([
                'user_id'     => $adminId,
                'action'      => 'CREATE_ORGANIZATION',
                'entity_type' => 'org_organizations',
                'entity_id'   => $org1Id,
                'old_values'  => null,
                'new_values'  => json_encode(['name' => 'Shree Marudhar Mitra Parishad', 'code' => 'TRST-2026-0001']),
                'ip_address'  => '127.0.0.1',
                'user_agent'  => 'System Seeder CLI',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        // 3. Seed Sample Organization 2: Mandal
        $existingOrg2 = $db->table('org_organizations')->where('organization_code', 'MNDL-2026-0002')->get()->getRowArray();
        if (!$existingOrg2) {
            $db->table('org_organizations')->insert([
                'organization_code'   => 'MNDL-2026-0002',
                'organization_name'   => 'Navjeevan Pragati Mandal',
                'organization_type'   => 'Mandal',
                'owner_name'          => 'Ramesh Pareek (President)',
                'mobile'              => '9833445566',
                'email'               => 'navjeevan@example.org',
                'address'             => 'Plot 45, S.V. Road, Goregaon West, Mumbai - 400062',
                'registration_number' => 'MAH/MUM/2021/889',
                'pan_number'          => 'AABCN5678Q',
                'logo'                => null,
                'status'              => 'active',
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);
            $org2Id = $db->insertID();

            $db->table('rbac_users')->insert([
                'organization_id' => $org2Id,
                'username'        => 'navjeevan_admin',
                'email'           => 'admin@navjeevan.org',
                'mobile'          => '9833445566',
                'password_hash'   => password_hash('Password@123', PASSWORD_BCRYPT),
                'role'            => 'org_admin',
                'status'          => 'active',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);

            $db->table('sys_audit_logs')->insert([
                'user_id'     => $adminId,
                'action'      => 'CREATE_ORGANIZATION',
                'entity_type' => 'org_organizations',
                'entity_id'   => $org2Id,
                'old_values'  => null,
                'new_values'  => json_encode(['name' => 'Navjeevan Pragati Mandal', 'code' => 'MNDL-2026-0002']),
                'ip_address'  => '127.0.0.1',
                'user_agent'  => 'System Seeder CLI',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
