<?php

namespace App\Controllers\Org;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\OrganizationModel;
use App\Services\AuditService;

class EventController extends BaseController
{
    /**
     * Retrieve current authenticated user and organization
     */
    protected function getOrgContext(): array
    {
        $session = session();
        $user = $session->get('user') ?? [];
        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->find($user['organization_id'] ?? 0);

        return [$user, $org];
    }

    /**
     * 1. Events Directory (List, Search, Filter, Paginate)
     */
    public function index()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        if ($orgId <= 0) {
            return redirect()->to(site_url('auth/login'))->with('error', 'Organization context is missing.');
        }

        $filters = [
            'search'     => trim((string)$this->request->getGet('search')),
            'event_type' => trim((string)$this->request->getGet('event_type')),
            'status'     => trim((string)$this->request->getGet('status')),
            'event_date' => trim((string)$this->request->getGet('event_date')),
        ];

        $page = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage = 10;

        $eventModel = model(EventModel::class);
        $result = $eventModel->getFilteredEvents($orgId, $filters, $perPage, $page);

        return view('org/events/index', [
            'org'         => $org,
            'user'        => $user,
            'events'      => $result['events'],
            'total'       => $result['total'],
            'perPage'     => $result['perPage'],
            'currentPage' => $result['currentPage'],
            'totalPages'  => $result['totalPages'],
            'filters'     => $filters,
            'eventTypes'  => EventModel::getEventTypes(),
            'statuses'    => EventModel::getStatuses(),
            'pageTitle'   => 'Events Management',
            'activeMenu'  => 'events',
        ]);
    }

    /**
     * 2. Add Event Form
     */
    public function create()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        if ($orgId <= 0) {
            return redirect()->to(site_url('auth/login'))->with('error', 'Organization context is missing.');
        }

        $eventModel = model(EventModel::class);
        $previewCode = $eventModel->generateEventCode($orgId);

        return view('org/events/create', [
            'org'         => $org,
            'user'        => $user,
            'previewCode' => $previewCode,
            'eventTypes'  => EventModel::getEventTypes(),
            'statuses'    => EventModel::getStatuses(),
            'pageTitle'   => 'Add Event',
            'activeMenu'  => 'events',
        ]);
    }

    /**
     * 3. Store Event
     */
    public function store()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        if ($orgId <= 0) {
            return redirect()->to(site_url('auth/login'))->with('error', 'Organization context is missing.');
        }

        $rules = [
            'event_name' => [
                'label' => 'Event Name',
                'rules' => 'required|min_length[2]|max_length[200]',
            ],
            'event_type' => [
                'label' => 'Event Type',
                'rules' => 'required|max_length[100]',
            ],
            'event_date' => [
                'label' => 'Event Date',
                'rules' => 'required|valid_date',
            ],
            'end_date' => [
                'label' => 'End Date',
                'rules' => 'permit_empty|valid_date',
            ],
            'start_time' => [
                'label' => 'Start Time',
                'rules' => 'permit_empty',
            ],
            'end_time' => [
                'label' => 'End Time',
                'rules' => 'permit_empty',
            ],
            'venue' => [
                'label' => 'Venue',
                'rules' => 'required|min_length[2]|max_length[255]',
            ],
            'venue_address' => [
                'label' => 'Venue Address',
                'rules' => 'permit_empty',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty',
            ],
            'max_attendees' => [
                'label' => 'Max Attendees',
                'rules' => 'permit_empty|is_natural_no_zero',
            ],
            'registration_fee' => [
                'label' => 'Registration Fee',
                'rules' => 'permit_empty|numeric',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[upcoming,ongoing,completed,cancelled]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $eventModel = model(EventModel::class);
        $eventCode = $eventModel->generateEventCode($orgId);

        $eventData = [
            'organization_id'  => $orgId,
            'event_code'       => $eventCode,
            'event_name'       => trim((string)$this->request->getPost('event_name')),
            'event_type'       => trim((string)$this->request->getPost('event_type')),
            'event_date'       => $this->request->getPost('event_date'),
            'end_date'         => $this->request->getPost('end_date') ?: null,
            'start_time'       => $this->request->getPost('start_time') ?: null,
            'end_time'         => $this->request->getPost('end_time') ?: null,
            'venue'            => trim((string)$this->request->getPost('venue')),
            'venue_address'    => trim((string)$this->request->getPost('venue_address')) ?: null,
            'description'      => trim((string)$this->request->getPost('description')) ?: null,
            'max_attendees'    => $this->request->getPost('max_attendees') ? (int)$this->request->getPost('max_attendees') : null,
            'registration_fee' => $this->request->getPost('registration_fee') ? (float)$this->request->getPost('registration_fee') : 0.00,
            'status'           => $this->request->getPost('status') ?: 'upcoming',
            'created_by'       => $user['id'] ?? null,
        ];

        $newEventId = $eventModel->insert($eventData);

        AuditService::log('CREATE_EVENT', 'org_events', $newEventId, null, $eventData);

        return redirect()->to(site_url('org/events'))->with('success', "Event '{$eventData['event_name']}' ({$eventCode}) created successfully.");
    }

    /**
     * 4. View Event Details
     */
    public function view(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $eventModel = model(EventModel::class);
        $event = $eventModel->findForOrg($id, $orgId);

        if (!$event) {
            return redirect()->to(site_url('org/events'))->with('error', 'Event not found or access denied.');
        }

        return view('org/events/view', [
            'org'        => $org,
            'user'       => $user,
            'event'      => $event,
            'pageTitle'  => 'Event Details - ' . $event['event_name'],
            'activeMenu' => 'events',
        ]);
    }

    /**
     * 5. Edit Event Form
     */
    public function edit(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $eventModel = model(EventModel::class);
        $event = $eventModel->findForOrg($id, $orgId);

        if (!$event) {
            return redirect()->to(site_url('org/events'))->with('error', 'Event not found or access denied.');
        }

        return view('org/events/edit', [
            'org'        => $org,
            'user'       => $user,
            'event'      => $event,
            'eventTypes' => EventModel::getEventTypes(),
            'statuses'   => EventModel::getStatuses(),
            'pageTitle'  => 'Edit Event - ' . $event['event_name'],
            'activeMenu' => 'events',
        ]);
    }

    /**
     * 6. Update Event
     */
    public function update(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $eventModel = model(EventModel::class);
        $event = $eventModel->findForOrg($id, $orgId);

        if (!$event) {
            return redirect()->to(site_url('org/events'))->with('error', 'Event not found or access denied.');
        }

        $rules = [
            'event_name' => [
                'label' => 'Event Name',
                'rules' => 'required|min_length[2]|max_length[200]',
            ],
            'event_type' => [
                'label' => 'Event Type',
                'rules' => 'required|max_length[100]',
            ],
            'event_date' => [
                'label' => 'Event Date',
                'rules' => 'required|valid_date',
            ],
            'end_date' => [
                'label' => 'End Date',
                'rules' => 'permit_empty|valid_date',
            ],
            'start_time' => [
                'label' => 'Start Time',
                'rules' => 'permit_empty',
            ],
            'end_time' => [
                'label' => 'End Time',
                'rules' => 'permit_empty',
            ],
            'venue' => [
                'label' => 'Venue',
                'rules' => 'required|min_length[2]|max_length[255]',
            ],
            'venue_address' => [
                'label' => 'Venue Address',
                'rules' => 'permit_empty',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty',
            ],
            'max_attendees' => [
                'label' => 'Max Attendees',
                'rules' => 'permit_empty|is_natural_no_zero',
            ],
            'registration_fee' => [
                'label' => 'Registration Fee',
                'rules' => 'permit_empty|numeric',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[upcoming,ongoing,completed,cancelled]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'event_name'       => trim((string)$this->request->getPost('event_name')),
            'event_type'       => trim((string)$this->request->getPost('event_type')),
            'event_date'       => $this->request->getPost('event_date'),
            'end_date'         => $this->request->getPost('end_date') ?: null,
            'start_time'       => $this->request->getPost('start_time') ?: null,
            'end_time'         => $this->request->getPost('end_time') ?: null,
            'venue'            => trim((string)$this->request->getPost('venue')),
            'venue_address'    => trim((string)$this->request->getPost('venue_address')) ?: null,
            'description'      => trim((string)$this->request->getPost('description')) ?: null,
            'max_attendees'    => $this->request->getPost('max_attendees') ? (int)$this->request->getPost('max_attendees') : null,
            'registration_fee' => $this->request->getPost('registration_fee') ? (float)$this->request->getPost('registration_fee') : 0.00,
            'status'           => $this->request->getPost('status') ?: 'upcoming',
            'updated_by'       => $user['id'] ?? null,
        ];

        $eventModel->update($id, $updateData);

        AuditService::log('UPDATE_EVENT', 'org_events', $id, $event, $updateData);

        return redirect()->to(site_url('org/events'))->with('success', "Event '{$updateData['event_name']}' updated successfully.");
    }

    /**
     * 7. Delete Event (Soft Delete strictly scoped by Org)
     */
    public function delete(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $eventModel = model(EventModel::class);
        $event = $eventModel->findForOrg($id, $orgId);

        if (!$event) {
            return redirect()->to(site_url('org/events'))->with('error', 'Event not found or access denied.');
        }

        $eventModel->delete($id);

        AuditService::log('DELETE_EVENT', 'org_events', $id, $event, ['deleted_at' => date('Y-m-d H:i:s')]);

        return redirect()->to(site_url('org/events'))->with('success', "Event '{$event['event_name']}' ({$event['event_code']}) deleted successfully.");
    }

    /**
     * 8. Export Events to CSV (Strictly scoped by Org and active filters)
     * Exact Columns:
     * 1. #
     * 2. Event Name
     * 3. Event Code
     * 4. Event Date
     * 5. Event Time
     * 6. Venue
     * 7. Event Type
     * 8. Status
     */
    public function export()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        if ($orgId <= 0) {
            return redirect()->to(site_url('auth/login'))->with('error', 'Organization context is missing.');
        }

        $filters = [
            'search'     => trim((string)$this->request->getGet('search')),
            'event_type' => trim((string)$this->request->getGet('event_type')),
            'status'     => trim((string)$this->request->getGet('status')),
            'event_date' => trim((string)$this->request->getGet('event_date')),
        ];

        $eventModel = model(EventModel::class);
        $events = $eventModel->getExportEvents($orgId, $filters);

        $filename = 'events_export_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        // UTF-8 BOM
        fputs($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            '#',
            'Event Name',
            'Event Code',
            'Event Date',
            'Event Time',
            'Venue',
            'Event Type',
            'Status',
        ]);

        $idx = 1;
        foreach ($events as $e) {
            // Format Event Time
            $timeStr = '—';
            if (!empty($e['start_time'])) {
                $startFormatted = date('h:i A', strtotime($e['start_time']));
                if (!empty($e['end_time'])) {
                    $endFormatted = date('h:i A', strtotime($e['end_time']));
                    $timeStr = "{$startFormatted} - {$endFormatted}";
                } else {
                    $timeStr = $startFormatted;
                }
            }

            // Format Event Date
            $dateStr = !empty($e['event_date']) ? date('d M Y', strtotime($e['event_date'])) : '—';
            if (!empty($e['end_date']) && $e['end_date'] !== $e['event_date']) {
                $dateStr .= ' to ' . date('d M Y', strtotime($e['end_date']));
            }

            $statusName = ucfirst($e['status'] ?? 'Upcoming');

            fputcsv($output, [
                $idx++,
                $e['event_name'] ?? '—',
                $e['event_code'] ?? '—',
                $dateStr,
                $timeStr,
                $e['venue'] ?? '—',
                $e['event_type'] ?? '—',
                $statusName,
            ]);
        }

        fclose($output);
        exit;
    }
}

