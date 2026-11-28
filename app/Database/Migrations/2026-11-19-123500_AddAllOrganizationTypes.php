<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAllOrganizationTypes extends Migration
{
    public function up()
    {
        // 1. Modify sys_tenants organization_type to VARCHAR(100)
        $this->forge->modifyColumn('sys_tenants', [
            'organization_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Other',
                'null'       => false,
            ],
        ]);

        // 2. Modify org_organizations organization_type to VARCHAR(100)
        $this->forge->modifyColumn('org_organizations', [
            'organization_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Other',
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('sys_tenants', [
            'organization_type' => [
                'type'       => 'ENUM',
                'constraint' => ['Trust', 'Mandal', 'Society', 'Association'],
                'default'    => 'Trust',
            ],
        ]);

        $this->forge->modifyColumn('org_organizations', [
            'organization_type' => [
                'type'       => 'ENUM',
                'constraint' => ['Trust', 'Mandal', 'Society', 'Association'],
                'default'    => 'Trust',
            ],
        ]);
    }
}

