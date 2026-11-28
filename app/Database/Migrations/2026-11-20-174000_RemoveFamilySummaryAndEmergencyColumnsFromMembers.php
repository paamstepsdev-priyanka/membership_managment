<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveFamilySummaryAndEmergencyColumnsFromMembers extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $columns = [
            'father_name',
            'mother_name',
            'spouse_name',
            'emergency_contact_name',
            'emergency_contact_mobile',
            'emergency_contact_relationship_id',
        ];

        $fieldsToDrop = [];
        foreach ($columns as $col) {
            if ($db->fieldExists($col, 'org_members')) {
                $fieldsToDrop[] = $col;
            }
        }

        if (!empty($fieldsToDrop)) {
            $this->forge->dropColumn('org_members', $fieldsToDrop);
        }
    }

    public function down()
    {
        $fields = [
            'father_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'mother_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'spouse_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'emergency_contact_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'emergency_contact_mobile' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'emergency_contact_relationship_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
        ];

        $this->forge->addColumn('org_members', $fields);
    }
}

