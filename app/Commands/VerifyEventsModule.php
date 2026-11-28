<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\EventModel;
use App\Models\OrganizationModel;

class VerifyEventsModule extends BaseCommand
{
    protected $group       = 'Verification';
    protected $name        = 'verify:events';
    protected $description = 'Verifies Events Management Module database schema, multi-tenant isolation, CRUD, and views.';

    public function run(array $params)
    {
        CLI::write("==================================================", 'yellow');
        CLI::write("   VERIFYING EVENTS MANAGEMENT MODULE            ", 'yellow');
        CLI::write("==================================================", 'yellow');

        $passCount = 0;
        $failCount = 0;

        $assert = function (string $title, bool $condition) use (&$passCount, &$failCount) {
            if ($condition) {
                CLI::write(" [PASS] {$title}", 'green');
                $passCount++;
            } else {
                CLI::write(" [FAIL] {$title}", 'red');
                $failCount++;
            }
        };

        $db = \Config\Database::connect();

        // 1. Check table existence
        $assert("Table 'org_events' exists in database", $db->tableExists('org_events'));

        // 2. Check required columns
        $requiredColumns = [
            'id', 'organization_id', 'event_code', 'event_name', 'event_type',
            'event_date', 'end_date', 'start_time', 'end_time', 'venue',
            'venue_address', 'description', 'max_attendees', 'registration_fee',
            'status', 'created_by', 'updated_by', 'created_at', 'updated_at', 'deleted_at'
        ];
        $fields = $db->getFieldNames('org_events');
        foreach ($requiredColumns as $col) {
            $assert("Column '{$col}' exists in org_events", in_array($col, $fields, true));
        }

        // 3. Test Multi-Tenant Organization Data Isolation
        $orgModel = model(OrganizationModel::class);
        $orgs = $orgModel->findAll(2);
        if (count($orgs) >= 2) {
            $org1Id = (int)$orgs[0]['id'];
            $org2Id = (int)$orgs[1]['id'];
        } else {
            // If only 1 org, we use simulated org IDs
            $org1Id = 1;
            $org2Id = 999999;
        }

        $eventModel = model(EventModel::class);

        // Generate codes
        $code1 = $eventModel->generateEventCode($org1Id);
        $code2 = $eventModel->generateEventCode($org2Id);
        $assert("Event code generated with format EVT-YYYY-0001", str_starts_with($code1, 'EVT-') && strlen($code1) >= 13);

        // Insert test event for Org 1
        $id1 = $eventModel->insert([
            'organization_id'  => $org1Id,
            'event_code'       => $code1,
            'event_name'       => 'Org 1 Annual Meet ' . uniqid(),
            'event_type'       => 'Annual General Meeting (AGM)',
            'event_date'       => date('Y-m-d', strtotime('+7 days')),
            'start_time'       => '10:00:00',
            'end_time'         => '14:00:00',
            'venue'            => 'Auditorium Alpha',
            'venue_address'    => '123 Alpha Road, Indore',
            'description'      => 'Annual convention of organization 1 members',
            'max_attendees'    => 200,
            'registration_fee' => 0.00,
            'status'           => 'upcoming',
        ]);
        $assert("Insert Event for Org 1 succeeded (ID: {$id1})", $id1 > 0);

        // Insert test event for Org 2
        $id2 = $eventModel->insert([
            'organization_id'  => $org2Id,
            'event_code'       => $code2,
            'event_name'       => 'Org 2 Secret Conclave ' . uniqid(),
            'event_type'       => 'Conference & Seminar',
            'event_date'       => date('Y-m-d', strtotime('+14 days')),
            'start_time'       => '09:00:00',
            'end_time'         => '17:00:00',
            'venue'            => 'Beta Convention Center',
            'venue_address'    => '456 Beta Way, Bhopal',
            'description'      => 'Private conference for organization 2',
            'max_attendees'    => 50,
            'registration_fee' => 500.00,
            'status'           => 'upcoming',
        ]);
        $assert("Insert Event for Org 2 succeeded (ID: {$id2})", $id2 > 0);

        // Verify Org 1 can find Event 1 but CANNOT find Event 2
        $found1ByOrg1 = $eventModel->findForOrg($id1, $org1Id);
        $found2ByOrg1 = $eventModel->findForOrg($id2, $org1Id);
        $assert("Org 1 can find its own event (ID: {$id1})", !empty($found1ByOrg1) && (int)$found1ByOrg1['id'] === $id1);
        $assert("Org 1 CANNOT find Org 2's event (Isolation Check)", empty($found2ByOrg1));

        // Verify Org 2 can find Event 2 but CANNOT find Event 1
        $found2ByOrg2 = $eventModel->findForOrg($id2, $org2Id);
        $found1ByOrg2 = $eventModel->findForOrg($id1, $org2Id);
        $assert("Org 2 can find its own event (ID: {$id2})", !empty($found2ByOrg2) && (int)$found2ByOrg2['id'] === $id2);
        $assert("Org 2 CANNOT find Org 1's event (Isolation Check)", empty($found1ByOrg2));

        // Verify getFilteredEvents isolation
        $org1List = $eventModel->getFilteredEvents($org1Id, [], 100, 1);
        $org1EventIds = array_column($org1List['events'], 'id');
        $assert("Org 1 listing contains Org 1 event", in_array($id1, $org1EventIds));
        $assert("Org 1 listing DOES NOT contain Org 2 event", !in_array($id2, $org1EventIds));

        // Verify CSV export query isolation
        $org1Export = $eventModel->getExportEvents($org1Id);
        $org1ExportIds = array_column($org1Export, 'id');
        $assert("Org 1 export contains Org 1 event", in_array($id1, $org1ExportIds));
        $assert("Org 1 export DOES NOT contain Org 2 event", !in_array($id2, $org1ExportIds));

        // Test Soft Delete
        $eventModel->delete($id1);
        $afterDeleteFound = $eventModel->findForOrg($id1, $org1Id);
        $assert("Deleted event is excluded from findForOrg", empty($afterDeleteFound));

        $org1ListAfter = $eventModel->getFilteredEvents($org1Id, [], 100, 1);
        $org1IdsAfter = array_column($org1ListAfter['events'], 'id');
        $assert("Deleted event is excluded from getFilteredEvents listing", !in_array($id1, $org1IdsAfter));

        // Clean up test event 2
        $eventModel->delete($id2, true); // purge
        $db->table('org_events')->where('id', $id1)->delete(); // purge

        // Summary
        CLI::newLine();
        CLI::write("Total Passed: {$passCount} | Total Failed: {$failCount}", $failCount === 0 ? 'green' : 'red');
        CLI::write("==================================================", 'yellow');
    }
}

