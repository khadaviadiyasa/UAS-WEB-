<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Add a tracking event to a shipment.
     */
    public function addEvent(Shipment $shipment, array $data, ?User $actor = null): TrackingEvent
    {
        $occurredAt = isset($data['occurred_at']) ? Carbon::parse($data['occurred_at']) : now();

        // Historical time order validation (cannot precede earliest event or be in distant future)
        if ($occurredAt->isAfter(now()->addMinutes(15))) {
            throw ValidationException::withMessages([
                'occurred_at' => 'Tracking event timestamp cannot be in the future.',
            ]);
        }

        $latestEvent = $shipment->latestEvent;
        if ($latestEvent && $occurredAt->isBefore($latestEvent->occurred_at)) {
            throw ValidationException::withMessages([
                'occurred_at' => "New event cannot occur prior to the latest recorded event ({$latestEvent->occurred_at->format('Y-m-d H:i')}).",
            ]);
        }

        return DB::transaction(function () use ($shipment, $data, $occurredAt, $actor) {
            $event = $shipment->trackingEvents()->create([
                'event_type' => $data['event_type'],
                'status' => $data['status'] ?? null,
                'location_id' => $data['location_id'] ?? null,
                'location_name' => $data['location_name'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'],
                'occurred_at' => $occurredAt,
                'created_by' => $actor?->id,
            ]);

            // If a status update is requested and differs from current status
            if (!empty($data['status']) && $data['status'] !== $shipment->current_status) {
                $this->shipmentService->updateStatus(
                    $shipment,
                    $data['status'],
                    $data['description'],
                    $data['location_id'] ?? null,
                    $data['latitude'] ?? null,
                    $data['longitude'] ?? null,
                    $actor
                );
            }

            $this->auditLogService->log(
                'ADD_TRACKING_EVENT',
                'TrackingEvent',
                $event->id,
                null,
                $event->toArray(),
                $actor
            );

            return $event->load(['shipment', 'location', 'creator']);
        });
    }
}

