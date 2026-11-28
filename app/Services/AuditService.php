<?php

namespace App\Services;

use App\Models\AuditLogModel;

class AuditService
{
    /**
     * Record an audit log entry
     */
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        mixed $oldValues = null,
        mixed $newValues = null,
        ?int $userId = null
    ): void {
        try {
            $request = service('request');
            $session = session();

            if ($userId === null) {
                $sessionUser = $session->get('user');
                $userId = $sessionUser['id'] ?? null;
            }

            $model = model(AuditLogModel::class);
            $model->insert([
                'user_id'     => $userId,
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'old_values'  => is_array($oldValues) ? json_encode($oldValues, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $oldValues,
                'new_values'  => is_array($newValues) ? json_encode($newValues, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $newValues,
                'ip_address'  => $request->getIPAddress(),
                'user_agent'  => substr($request->getUserAgent()->getAgentString() ?? '', 0, 255),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AuditService error: ' . $e->getMessage());
        }
    }
}

