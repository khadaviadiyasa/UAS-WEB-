<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function __construct(
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Record an operational exception on a shipment.
     */
    public function logException(Shipment $shipment, array $data, ?User $actor = null): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $exception = $shipment->exceptions()->create([
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'description' => $data['description'],
                'detected_at' => $data['detected_at'] ?? now(),
                'reported_by' => $actor?->id,
            ]);

            // Add corresponding tracking event to timeline
            $shipment->trackingEvents()->create([
                'event_type' => 'EXCEPTION',
                'description' => "[EXCEPTION - {$exception->exception_type} ({$exception->severity})] {$exception->description}",
                'occurred_at' => now(),
                'created_by' => $actor?->id,
            ]);

            // Audit Log
            $this->auditLogService->log(
                'LOG_EXCEPTION',
                'ShipmentException',
                $exception->id,
                null,
                $exception->toArray(),
                $actor
            );

            // Notify Customer
            $this->notificationService->notify(
                $shipment->customer_id,
                "Operational Exception: {$exception->exception_type}",
                "An exception ({$exception->severity}) was recorded on shipment #{$shipment->shipment_number}: {$exception->description}",
                'EXCEPTION_LOGGED',
                $shipment->id,
                ['exception_id' => $exception->id, 'severity' => $exception->severity]
            );

            return $exception->load(['shipment', 'reporter']);
        });
    }

    /**
     * Update exception status (e.g. INVESTIGATING or RESOLVED).
     */
    public function updateStatus(
        ShipmentException $exception,
        string $status,
        ?string $resolutionNotes = null,
        ?User $actor = null
    ): ShipmentException {
        return DB::transaction(function () use ($exception, $status, $resolutionNotes, $actor) {
            $oldValues = $exception->only(['status', 'resolved_at', 'resolution_notes']);

            $updates = ['status' => $status];

            if ($status === ShipmentException::STATUS_RESOLVED) {
                $updates['resolved_at'] = now();
                $updates['resolved_by'] = $actor?->id;
                if ($resolutionNotes) {
                    $updates['resolution_notes'] = $resolutionNotes;
                }

                // Add resolution tracking event to timeline
                $exception->shipment->trackingEvents()->create([
                    'event_type' => 'EXCEPTION_RESOLVED',
                    'description' => "[RESOLVED - {$exception->exception_type}] " . ($resolutionNotes ?? 'Exception resolved by operations team.'),
                    'occurred_at' => now(),
                    'created_by' => $actor?->id,
                ]);

                // Notify Customer
                $this->notificationService->notify(
                    $exception->shipment->customer_id,
                    "Exception Resolved: {$exception->exception_type}",
                    "The issue regarding shipment #{$exception->shipment->shipment_number} has been resolved: " . ($resolutionNotes ?? 'Standard operations resumed.'),
                    'EXCEPTION_RESOLVED',
                    $exception->shipment_id
                );
            }

            $exception->update($updates);

            $this->auditLogService->log(
                'UPDATE_EXCEPTION_STATUS',
                'ShipmentException',
                $exception->id,
                $oldValues,
                $exception->fresh()->toArray(),
                $actor
            );

            return $exception->fresh(['resolver', 'reporter']);
        });
    }
}

