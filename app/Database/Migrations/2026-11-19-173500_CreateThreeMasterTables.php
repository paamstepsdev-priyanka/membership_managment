<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateThreeMasterTables extends Migration
{
    public function up()
    {
        // 1. mst_qualifications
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
            'qualification_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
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
        $this->forge->addKey('organization_id');
        $this->forge->addKey('status');
        $this->forge->createTable('mst_qualifications', true);

        // 2. mst_occupations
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
            'occupation_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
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
        $this->forge->addKey('organization_id');
        $this->forge->addKey('status');
        $this->forge->createTable('mst_occupations', true);

        // 3. mst_relationships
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
            'relationship_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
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
        $this->forge->addKey('organization_id');
        $this->forge->addKey('status');
        $this->forge->createTable('mst_relationships', true);

        // Seed default records for all existing organizations
        $db = \Config\Database::connect();
        $orgs = $db->table('org_organizations')->select('id')->get()->getResultArray();
        $now = date('Y-m-d H:i:s');

        $qualifications = [
            '10th / Secondary (SSC)',
            '12th / Higher Secondary (HSC)',
            'Graduate / Bachelor Degree',
            'Post Graduate / Master Degree',
            'Engineering (B.E / B.Tech)',
            'Medical / Healthcare (MBBS / BDS / AYUSH)',
            'Chartered Accountant (CA / CS / CMA)',
            'Law / Legal (LLB / LLM)',
            'Management (MBA / PGDM)',
            'Doctorate / PhD',
            'Diploma / Vocational (ITI)',
            'Primary Education',
            'Other Qualification',
        ];

        $occupations = [
            'Business / Trade / Retail',
            'Manufacturing / Industrialist',
            'Private Sector Job',
            'Government / PSU Employee',
            'Professional / Consultant',
            'Agriculture / Farming',
            'Banking & Financial Services',
            'Education / Teacher / Professor',
            'Homemaker',
            'Student',
            'Retired',
            'Self-Employed / Freelancer',
            'Other Occupation',
        ];

        $relationships = [
            'Self (Head of Family)',
            'Spouse (Wife / Husband)',
            'Son',
            'Daughter',
            'Father',
            'Mother',
            'Brother',
            'Sister',
            'Grandfather',
            'Grandmother',
            'Grandson',
            'Granddaughter',
            'Uncle',
            'Aunt',
            'Nephew',
            'Niece',
            'Cousin',
            'Son-in-law',
            'Daughter-in-law',
            'Father-in-law',
            'Mother-in-law',
            'Other Relative',
        ];

        foreach ($orgs as $org) {
            $orgId = $org['id'];
            $qRows = [];
            foreach ($qualifications as $q) {
                $qRows[] = ['organization_id' => $orgId, 'qualification_name' => $q, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
            }
            $db->table('mst_qualifications')->insertBatch($qRows);

            $oRows = [];
            foreach ($occupations as $o) {
                $oRows[] = ['organization_id' => $orgId, 'occupation_name' => $o, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
            }
            $db->table('mst_occupations')->insertBatch($oRows);

            $rRows = [];
            foreach ($relationships as $r) {
                $rRows[] = ['organization_id' => $orgId, 'relationship_name' => $r, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now];
            }
            $db->table('mst_relationships')->insertBatch($rRows);
        }
    }

    public function down()
    {
        $this->forge->dropTable('mst_relationships', true);
        $this->forge->dropTable('mst_occupations', true);
        $this->forge->dropTable('mst_qualifications', true);
    }
}
