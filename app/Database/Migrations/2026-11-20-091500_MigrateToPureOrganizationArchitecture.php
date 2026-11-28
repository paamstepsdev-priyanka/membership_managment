<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MigrateToPureOrganizationArchitecture extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Drop foreign keys and tenant_id columns if they exist
        $tables = [
            'org_organizations',
            'rbac_users',
            'mst_qualifications',
            'mst_occupations',
            'mst_relationships',
        ];

        foreach ($tables as $tableName) {
            if ($db->tableExists($tableName)) {
                $fields = $db->getFieldNames($tableName);
                if (in_array('tenant_id', $fields, true)) {
                    // Try dropping foreign key if exists
                    try {
                        $this->db->query("ALTER TABLE `{$tableName}` DROP FOREIGN KEY `fk_{$tableName}_tenant_id`");
                    } catch (\Throwable $e) {
                        // ignore if FK doesn't exist
                    }
                    try {
                        $this->forge->dropColumn($tableName, 'tenant_id');
                    } catch (\Throwable $e) {
                        // ignore if column doesn't exist
                    }
                }
            }
        }

        // 2. Drop sys_tenants table if it exists
        if ($db->tableExists('sys_tenants')) {
            $this->forge->dropTable('sys_tenants', true);
        }

        // 3. Ensure org_organizations has subscription and settings columns
        if ($db->tableExists('org_organizations')) {
            $orgFields = $db->getFieldNames('org_organizations');
            $newFields = [];

            if (!in_array('subscription_plan', $orgFields, true)) {
                $newFields['subscription_plan'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'Standard',
                    'after'      => 'status',
                ];
            }
            if (!in_array('subscription_expires_at', $orgFields, true)) {
                $newFields['subscription_expires_at'] = [
                    'type'    => 'DATETIME',
                    'null'    => true,
                    'default' => null,
                    'after'   => 'subscription_plan',
                ];
            }
            if (!in_array('settings', $orgFields, true)) {
                $newFields['settings'] = [
                    'type'    => 'TEXT',
                    'null'    => true,
                    'default' => null,
                    'after'   => 'subscription_expires_at',
                ];
            }

            if (!empty($newFields)) {
                $this->forge->addColumn('org_organizations', $newFields);
            }
        }
    }

    public function down()
    {
        // One-way migration towards organization-based architecture
    }
}

