<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveCategoryAndReferralColumnsFromMembers extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Drop foreign key if exists on membership_category_id
        try {
            $db->query("ALTER TABLE `org_members` DROP FOREIGN KEY `fk_org_members_membership_cat_id`");
        } catch (\Throwable $e) {}

        // 2. Drop columns from org_members if they exist
        $fieldsToDrop = [];
        if ($db->fieldExists('membership_category_id', 'org_members')) {
            $fieldsToDrop[] = 'membership_category_id';
        }
        if ($db->fieldExists('referred_by_member_id', 'org_members')) {
            $fieldsToDrop[] = 'referred_by_member_id';
        }
        if ($db->fieldExists('introduced_by', 'org_members')) {
            $fieldsToDrop[] = 'introduced_by';
        }

        if (!empty($fieldsToDrop)) {
            $this->forge->dropColumn('org_members', $fieldsToDrop);
        }
    }

    public function down()
    {
        $fields = [
            'membership_category_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
            'referred_by_member_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
            'introduced_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
        ];

        $this->forge->addColumn('org_members', $fields);
    }
}

