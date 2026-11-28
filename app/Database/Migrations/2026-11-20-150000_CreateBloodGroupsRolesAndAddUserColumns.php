<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBloodGroupsRolesAndAddUserColumns extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Create mst_blood_groups table
        if (!$db->tableExists('mst_blood_groups')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'organization_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'blood_group_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'inactive'],
                    'default'    => 'active',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey(['organization_id', 'status'], false, false, 'idx_bg_org_status');
            $this->forge->createTable('mst_blood_groups', true, ['ENGINE' => 'InnoDB']);
            try {
                $db->query("ALTER TABLE `mst_blood_groups` ADD CONSTRAINT `fk_mst_blood_groups_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 2. Create mst_roles table (organization-specific roles)
        if (!$db->tableExists('mst_roles')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'organization_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'role_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'inactive'],
                    'default'    => 'active',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey(['organization_id', 'status'], false, false, 'idx_roles_org_status');
            $this->forge->createTable('mst_roles', true, ['ENGINE' => 'InnoDB']);
            try {
                $db->query("ALTER TABLE `mst_roles` ADD CONSTRAINT `fk_mst_roles_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 3. Add full_name, role_id, and blood_group_id to rbac_users
        if ($db->tableExists('rbac_users')) {
            $fields = $db->getFieldNames('rbac_users');
            $userCols = [];

            if (!in_array('full_name', $fields, true)) {
                $userCols['full_name'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                    'after'      => 'username',
                ];
            }
            if (!in_array('role_id', $fields, true)) {
                $userCols['role_id'] = [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'role',
                ];
            }
            if (!in_array('blood_group_id', $fields, true)) {
                $userCols['blood_group_id'] = [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'role_id',
                ];
            }

            if (!empty($userCols)) {
                $this->forge->addColumn('rbac_users', $userCols);
            }

            // Add Foreign Keys if not exist
            try {
                $db->query("ALTER TABLE `rbac_users` ADD CONSTRAINT `fk_rbac_users_role_id` FOREIGN KEY (`role_id`) REFERENCES `mst_roles` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            } catch (\Throwable $e) {
                // Ignore if constraint exists
            }

            try {
                $db->query("ALTER TABLE `rbac_users` ADD CONSTRAINT `fk_rbac_users_blood_group_id` FOREIGN KEY (`blood_group_id`) REFERENCES `mst_blood_groups` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            } catch (\Throwable $e) {
                // Ignore if constraint exists
            }
        }

        // 4. Seed default blood groups and roles for all existing organizations
        $defaultBloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Bombay Blood Group'];
        $defaultRoles = [
            ['name' => 'Administrator',       'desc' => 'Full administrative access to manage organization settings and data.'],
            ['name' => 'Manager',             'desc' => 'Operational management, member verifications, and reports.'],
            ['name' => 'Secretary',           'desc' => 'Administrative correspondence, meeting notices, and official records.'],
            ['name' => 'Treasurer',           'desc' => 'Financial transactions, subscriptions, and receipt records.'],
            ['name' => 'Staff',               'desc' => 'Day-to-day staff operations, member inquiries, and data entry.'],
            ['name' => 'Member / Volunteer',  'desc' => 'General active member or community volunteer.'],
        ];

        $now = date('Y-m-d H:i:s');
        $orgs = $db->table('org_organizations')->select('id')->get()->getResultArray();

        foreach ($orgs as $org) {
            $orgId = (int)$org['id'];

            // Seed Blood Groups
            $existingBg = $db->table('mst_blood_groups')->where('organization_id', $orgId)->countAllResults();
            if ($existingBg === 0) {
                $bgBatch = [];
                foreach ($defaultBloodGroups as $bg) {
                    $bgBatch[] = [
                        'organization_id'  => $orgId,
                        'blood_group_name' => $bg,
                        'status'           => 'active',
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ];
                }
                $db->table('mst_blood_groups')->insertBatch($bgBatch);
            }

            // Seed Roles
            $existingRoles = $db->table('mst_roles')->where('organization_id', $orgId)->countAllResults();
            if ($existingRoles === 0) {
                $roleBatch = [];
                foreach ($defaultRoles as $r) {
                    $roleBatch[] = [
                        'organization_id' => $orgId,
                        'role_name'       => $r['name'],
                        'description'     => $r['desc'],
                        'status'          => 'active',
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ];
                }
                $db->table('mst_roles')->insertBatch($roleBatch);
            }

            // Assign Administrator role to existing org_admin users for this org
            $adminRole = $db->table('mst_roles')
                            ->where('organization_id', $orgId)
                            ->where('role_name', 'Administrator')
                            ->get()
                            ->getRowArray();

            if ($adminRole) {
                $db->table('rbac_users')
                   ->where('organization_id', $orgId)
                   ->where('role', 'org_admin')
                   ->where('role_id IS NULL')
                   ->update(['role_id' => $adminRole['id']]);
            }
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('rbac_users')) {
            try { $db->query("ALTER TABLE `rbac_users` DROP FOREIGN KEY `fk_rbac_users_role_id`"); } catch (\Throwable $e) {}
            try { $db->query("ALTER TABLE `rbac_users` DROP FOREIGN KEY `fk_rbac_users_blood_group_id`"); } catch (\Throwable $e) {}
            if (in_array('blood_group_id', $db->getFieldNames('rbac_users'), true)) {
                $this->forge->dropColumn('rbac_users', 'blood_group_id');
            }
            if (in_array('role_id', $db->getFieldNames('rbac_users'), true)) {
                $this->forge->dropColumn('rbac_users', 'role_id');
            }
            if (in_array('full_name', $db->getFieldNames('rbac_users'), true)) {
                $this->forge->dropColumn('rbac_users', 'full_name');
            }
        }
        $this->forge->dropTable('mst_roles', true);
        $this->forge->dropTable('mst_blood_groups', true);
    }
}
