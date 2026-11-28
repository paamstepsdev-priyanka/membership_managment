<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMembersModuleTables extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Create mst_membership_types
        if (!$db->tableExists('mst_membership_types')) {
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
                'type_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'fee' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'default'    => 0.00,
                ],
                'validity_months' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 12, // 0 = Lifetime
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
            $this->forge->addKey(['organization_id', 'status'], false, false, 'idx_memtypes_org_status');
            $this->forge->createTable('mst_membership_types', true, ['ENGINE' => 'InnoDB']);
            try {
                $db->query("ALTER TABLE `mst_membership_types` ADD CONSTRAINT `fk_mst_membership_types_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 2. Create mst_membership_categories
        if (!$db->tableExists('mst_membership_categories')) {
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
                'category_name' => [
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
            $this->forge->addKey(['organization_id', 'status'], false, false, 'idx_memcats_org_status');
            $this->forge->createTable('mst_membership_categories', true, ['ENGINE' => 'InnoDB']);
            try {
                $db->query("ALTER TABLE `mst_membership_categories` ADD CONSTRAINT `fk_mst_membership_categories_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 3. Create org_members main table
        if (!$db->tableExists('org_members')) {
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
                'member_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'first_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'middle_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'last_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'full_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                // Personal Information
                'gender' => [
                    'type'       => 'ENUM',
                    'constraint' => ['male', 'female', 'other'],
                    'default'    => 'male',
                ],
                'date_of_birth' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'marital_status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['single', 'married', 'widowed', 'divorced'],
                    'null'       => true,
                ],
                'blood_group_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'profile_photo' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'nationality' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'Indian',
                ],
                'religion' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'caste_category' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                // Contact Information
                'mobile' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                ],
                'alternate_mobile' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'whatsapp_number' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                // Address Information
                'permanent_address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'permanent_country' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'India',
                ],
                'permanent_state' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'permanent_district' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'permanent_taluka' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'permanent_city' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'permanent_village' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'permanent_pincode' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'current_address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'current_country' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'India',
                ],
                'current_state' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'current_district' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'current_taluka' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'current_city' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'current_village' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'current_pincode' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'same_as_permanent_address' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                // Membership Information
                'membership_type_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'membership_category_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'joining_date' => [
                    'type' => 'DATE',
                ],
                'membership_date' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'expiry_date' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'membership_status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'inactive', 'expired', 'suspended'],
                    'default'    => 'active',
                ],
                'membership_fee' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'default'    => 0.00,
                ],
                'payment_status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['paid', 'pending', 'partial', 'waived'],
                    'default'    => 'paid',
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
                'designation' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'department' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'committee_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                // Professional Information
                'qualification_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'occupation_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'company_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'business_address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'annual_income' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                // Family Summary Information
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
                'family_member_count' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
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
                // Administrative Information
                'approval_status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['pending', 'approved', 'rejected'],
                    'default'    => 'approved',
                ],
                'approved_by' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'approval_date' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'rejection_reason' => [
                    'type' => 'TEXT',
                    'null' => true,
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
            $this->forge->addUniqueKey(['organization_id', 'member_code'], 'uniq_org_member_code');
            $this->forge->addKey(['organization_id', 'membership_status'], false, false, 'idx_mem_org_status');
            $this->forge->addKey(['organization_id', 'approval_status'], false, false, 'idx_mem_org_approval');
            $this->forge->addKey(['organization_id', 'mobile'], false, false, 'idx_mem_org_mobile');
            $this->forge->addKey(['organization_id', 'joining_date'], false, false, 'idx_mem_org_joining');
            $this->forge->createTable('org_members', true, ['ENGINE' => 'InnoDB']);

            // Add virtual member_id column for backwards-compatible / aliased access
            try {
                $db->query("ALTER TABLE `org_members` ADD COLUMN `member_id` BIGINT(20) UNSIGNED AS (`id`) VIRTUAL AFTER `id`");
            } catch (\Throwable $e) {}

            // Foreign keys
            try {
                $db->query("ALTER TABLE `org_members` ADD CONSTRAINT `fk_org_members_organization_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_members` ADD CONSTRAINT `fk_org_members_blood_group_id` FOREIGN KEY (`blood_group_id`) REFERENCES `mst_blood_groups` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_members` ADD CONSTRAINT `fk_org_members_membership_type_id` FOREIGN KEY (`membership_type_id`) REFERENCES `mst_membership_types` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_members` ADD CONSTRAINT `fk_org_members_membership_cat_id` FOREIGN KEY (`membership_category_id`) REFERENCES `mst_membership_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_members` ADD CONSTRAINT `fk_org_members_qualification_id` FOREIGN KEY (`qualification_id`) REFERENCES `mst_qualifications` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_members` ADD CONSTRAINT `fk_org_members_occupation_id` FOREIGN KEY (`occupation_id`) REFERENCES `mst_occupations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 4. Create org_member_family
        if (!$db->tableExists('org_member_family')) {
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
                'member_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'first_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'middle_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'last_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'relationship_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'date_of_birth' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'gender' => [
                    'type'       => 'ENUM',
                    'constraint' => ['male', 'female', 'other'],
                    'null'       => true,
                ],
                'mobile' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'blood_group_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'occupation_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'is_dependent' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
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
            $this->forge->addKey(['organization_id', 'member_id'], false, false, 'idx_memfam_org_member');
            $this->forge->createTable('org_member_family', true, ['ENGINE' => 'InnoDB']);

            try {
                $db->query("ALTER TABLE `org_member_family` ADD COLUMN `family_id` BIGINT(20) UNSIGNED AS (`id`) VIRTUAL AFTER `id`");
            } catch (\Throwable $e) {}

            try {
                $db->query("ALTER TABLE `org_member_family` ADD CONSTRAINT `fk_org_member_family_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_member_family` ADD CONSTRAINT `fk_org_member_family_member_id` FOREIGN KEY (`member_id`) REFERENCES `org_members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_member_family` ADD CONSTRAINT `fk_org_member_family_rel_id` FOREIGN KEY (`relationship_id`) REFERENCES `mst_relationships` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 5. Create org_member_documents
        if (!$db->tableExists('org_member_documents')) {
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
                'member_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'document_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'document_number' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'document_file' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'file_size_kb' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                ],
                'file_ext' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['pending', 'verified', 'rejected'],
                    'default'    => 'verified',
                ],
                'uploaded_by' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'uploaded_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey(['organization_id', 'member_id'], false, false, 'idx_memdoc_org_member');
            $this->forge->createTable('org_member_documents', true, ['ENGINE' => 'InnoDB']);

            try {
                $db->query("ALTER TABLE `org_member_documents` ADD COLUMN `document_id` BIGINT(20) UNSIGNED AS (`id`) VIRTUAL AFTER `id`");
            } catch (\Throwable $e) {}

            try {
                $db->query("ALTER TABLE `org_member_documents` ADD CONSTRAINT `fk_org_member_docs_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_member_documents` ADD CONSTRAINT `fk_org_member_docs_member_id` FOREIGN KEY (`member_id`) REFERENCES `org_members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 6. Create org_member_nominees
        if (!$db->tableExists('org_member_nominees')) {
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
                'member_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'nominee_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'relationship_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'mobile' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'date_of_birth' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'share_percentage' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 100.00,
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
            $this->forge->addKey(['organization_id', 'member_id'], false, false, 'idx_memnom_org_member');
            $this->forge->createTable('org_member_nominees', true, ['ENGINE' => 'InnoDB']);

            try {
                $db->query("ALTER TABLE `org_member_nominees` ADD COLUMN `nominee_id` BIGINT(20) UNSIGNED AS (`id`) VIRTUAL AFTER `id`");
            } catch (\Throwable $e) {}

            try {
                $db->query("ALTER TABLE `org_member_nominees` ADD CONSTRAINT `fk_org_member_nom_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_member_nominees` ADD CONSTRAINT `fk_org_member_nom_member_id` FOREIGN KEY (`member_id`) REFERENCES `org_members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_member_nominees` ADD CONSTRAINT `fk_org_member_nom_rel_id` FOREIGN KEY (`relationship_id`) REFERENCES `mst_relationships` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 7. Create org_member_addresses
        if (!$db->tableExists('org_member_addresses')) {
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
                'member_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'address_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['permanent', 'current', 'office', 'other'],
                    'default'    => 'permanent',
                ],
                'address_line_1' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'address_line_2' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'country' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'India',
                ],
                'state' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'district' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'taluka' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'city' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'village' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'pincode' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'is_primary' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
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
            $this->forge->addKey(['organization_id', 'member_id'], false, false, 'idx_memaddr_org_member');
            $this->forge->createTable('org_member_addresses', true, ['ENGINE' => 'InnoDB']);

            try {
                $db->query("ALTER TABLE `org_member_addresses` ADD COLUMN `address_id` BIGINT(20) UNSIGNED AS (`id`) VIRTUAL AFTER `id`");
            } catch (\Throwable $e) {}

            try {
                $db->query("ALTER TABLE `org_member_addresses` ADD CONSTRAINT `fk_org_member_addr_org_id` FOREIGN KEY (`organization_id`) REFERENCES `org_organizations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
                $db->query("ALTER TABLE `org_member_addresses` ADD CONSTRAINT `fk_org_member_addr_member_id` FOREIGN KEY (`member_id`) REFERENCES `org_members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            } catch (\Throwable $e) {}
        }

        // 8. Seed default Membership Types and Categories for all existing organizations
        $now = date('Y-m-d H:i:s');
        $orgs = $db->table('org_organizations')->select('id')->get()->getResultArray();
        
        $defaultTypes = [
            ['type_name' => 'Life Member', 'fee' => 5000.00, 'validity_months' => 0, 'description' => 'Permanent membership for lifetime with full voting rights.'],
            ['type_name' => 'Annual Member', 'fee' => 1000.00, 'validity_months' => 12, 'description' => 'Regular membership renewable every 12 months.'],
            ['type_name' => 'Patron Member', 'fee' => 25000.00, 'validity_months' => 0, 'description' => 'Distinguished patron supporter with advisory rights.'],
            ['type_name' => 'Associate Member', 'fee' => 500.00, 'validity_months' => 12, 'description' => 'Affiliate / associate member with standard community access.'],
            ['type_name' => 'Honorary Member', 'fee' => 0.00, 'validity_months' => 0, 'description' => 'Honorary distinction awarded by the executive committee.'],
        ];

        $defaultCats = [
            ['category_name' => 'General', 'description' => 'Standard membership category.'],
            ['category_name' => 'Senior Citizen', 'description' => 'Members aged 60 and above.'],
            ['category_name' => 'Youth / Student', 'description' => 'Student and youth community members.'],
            ['category_name' => 'Corporate / Institution', 'description' => 'Corporate body, firm, or trust representative.'],
        ];

        foreach ($orgs as $o) {
            $orgId = (int)$o['id'];

            // Seed types if empty
            $typeCount = $db->table('mst_membership_types')->where('organization_id', $orgId)->countAllResults();
            if ($typeCount === 0) {
                foreach ($defaultTypes as $dt) {
                    $db->table('mst_membership_types')->insert([
                        'organization_id' => $orgId,
                        'type_name'       => $dt['type_name'],
                        'fee'             => $dt['fee'],
                        'validity_months' => $dt['validity_months'],
                        'description'     => $dt['description'],
                        'status'          => 'active',
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]);
                }
            }

            // Seed categories if empty
            $catCount = $db->table('mst_membership_categories')->where('organization_id', $orgId)->countAllResults();
            if ($catCount === 0) {
                foreach ($defaultCats as $dc) {
                    $db->table('mst_membership_categories')->insert([
                        'organization_id' => $orgId,
                        'category_name'   => $dc['category_name'],
                        'description'     => $dc['description'],
                        'status'          => 'active',
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $db->query("DROP TABLE IF EXISTS `org_member_addresses`");
        $db->query("DROP TABLE IF EXISTS `org_member_nominees`");
        $db->query("DROP TABLE IF EXISTS `org_member_documents`");
        $db->query("DROP TABLE IF EXISTS `org_member_family`");
        $db->query("DROP TABLE IF EXISTS `org_members`");
        $db->query("DROP TABLE IF EXISTS `mst_membership_categories`");
        $db->query("DROP TABLE IF EXISTS `mst_membership_types`");
    }
}

