<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrgEventsTable extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        if (!$db->tableExists('org_events')) {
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
                'event_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'event_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 200,
                ],
                'event_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'General Meeting',
                ],
                'event_date' => [
                    'type' => 'DATE',
                ],
                'end_date' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'start_time' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'end_time' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'venue' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'venue_address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'max_attendees' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'registration_fee' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'default'    => 0.00,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['upcoming', 'ongoing', 'completed', 'cancelled'],
                    'default'    => 'upcoming',
                ],
                'created_by' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'updated_by' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('organization_id', false, false, 'idx_events_org_id');
            $this->forge->addKey(['organization_id', 'event_code'], false, false, 'idx_events_org_code');
            $this->forge->addKey(['organization_id', 'status'], false, false, 'idx_events_org_status');
            $this->forge->addKey(['organization_id', 'event_date'], false, false, 'idx_events_org_date');
            $this->forge->addKey('deleted_at', false, false, 'idx_events_deleted_at');

            $this->forge->createTable('org_events', true, ['ENGINE' => 'InnoDB']);

            try {
                $db->query("ALTER TABLE `org_events` ADD CONSTRAINT `fk_org_events_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }
    }

    public function down()
    {
        $this->forge->dropTable('org_events', true);
    }
}

