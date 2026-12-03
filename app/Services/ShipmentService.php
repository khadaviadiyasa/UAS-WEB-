<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        protected EtaService $etaService,
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Lifecycle allowed transitions map.
     */
    protected const ALLOWED_TRANSITIONS = [
        Shipment::STATUS_CREATED => [Shipment::STATUS_BOOKED, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_BOOKED => [Shipment::STATUS_PICKED_UP, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_PICKED_UP => [Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_IN_TRANSIT => [Shipment::STATUS_DELIVERED, Shipment::STATUS_CANCELLED],
        Shipment::STATUS_DELIVERED => [], // Terminal status: cannot revert!
        Shipment::STATUS_CANCELLED => [], // Terminal status: cannot revert!
    ];

    /**
     * Check if a transition is valid.
     */
    public function isValidTransition(string $currentStatus, string $newStatus): bool
    {
        if ($currentStatus === $newStatus) {
            return true;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];
        return in_array($newStatus, $allowed, true);
    }

    /**
     * Build a filtered, role-scoped, and sorted shipment query for Web & API listings.
     */
    public function buildFilteredQuery(Request $request, User $user, array $relations = []): Builder
    {
        $query = Shipment::with($relations);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->input('status'));
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->input('carrier_id'));
        }

        if ($request->filled('origin_id')) {
            $query->where('origin_id', $request->input('origin_id'));
        }

        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->input('destination_id'));
        }

        if ($request->filled('delay_status')) {
            if ($request->input('delay_status') === 'delayed') {
                $query->where('is_delayed', true);
            } elseif ($request->input('delay_status') === 'on_time') {
                $query->where('is_delayed', false);
            }
        } elseif ($request->filled('is_delayed')) {
            $query->where('is_delayed', $request->boolean('is_delayed'));
        }

        if ($request->filled('date_from')) {
            $query->where('expected_departure', '>=', Carbon::parse($request->input('date_from'))->startOfDay());
        }

        if ($request->filled('date_to')) {
            $query->where('expected_departure', '<=', Carbon::parse($request->input('date_to'))->endOfDay());
        }

        $sortField = (string) $request->input('sort', 'created_at');
        $sortDirection = strtolower((string) $request->input('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSorts = [
            'shipment_number',
            'expected_departure',
            'expected_arrival',
            'estimated_arrival',
            'current_status',
            'is_delayed',
            'created_at',
        ];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->latest();
        }

        return $query;
    }

    /**
     * Generate unique shipment number (e.g. CT-202611-0042)
     */
    public function generateShipmentNumber(): string
    {
        $prefix = 'CT-' . date('Ym') . '-';
        $random = strtoupper(substr(uniqid(), -5));
        $number = $prefix . $random;

        while (Shipment::where('shipment_number', $number)->exists()) {
            $random = strtoupper(substr(uniqid(), -5));
            $number = $prefix . $random;
        }

        return $number;
    }

    /**
     * Create a new shipment with item list & initial ETA delay calculation.
     */
    public function createShipment(array $data, ?User $actor = null): Shipment
    {
        return DB::transaction(function () use ($data, $actor) {
            if (empty($data['shipment_number'])) {
                $data['shipment_number'] = $this->generateShipmentNumber();
            }

            // Calculate delay on creation
            $etaCheck = $this->etaService->calculateDelay(
                $data['expected_arrival'],
                $data['estimated_arrival'] ?? $data['expected_arrival']
            );

            $data['is_delayed'] = $etaCheck['is_delayed'];
            $data['delay_hours'] = $etaCheck['delay_hours'];
            $data['delay_severity'] = $etaCheck['delay_severity'];
            $data['current_status'] = $data['current_status'] ?? Shipment::STATUS_CREATED;

            $items = $data['items'] ?? [];
            unset($data['items']);

            $shipment = Shipment::create($data);

            if (!empty($items)) {
                foreach ($items as $item) {
                    $shipment->items()->create($item);
                }
            }

            // Create initial tracking event
            $shipment->trackingEvents()->create([
                'event_type' => 'CREATED',
                'status' => Shipment::STATUS_CREATED,
                'location_id' => $shipment->origin_id,
                'location_name' => $shipment->origin?->name ?? 'Origin Hub',
                'latitude' => $shipment->origin?->latitude,
                'longitude' => $shipment->origin?->longitude,
                'description' => 'Shipment created and registered in CargoTrace system.',
                'occurred_at' => now(),
                'created_by' => $actor?->id,
            ]);

            // Audit Log
            $this->auditLogService->log(
                'CREATE_SHIPMENT',
                'Shipment',
                $shipment->id,
                null,
                $shipment->toArray(),
                $actor
            );

            // Notify Customer
            $this->notificationService->notify(
                $shipment->customer_id,
                'Shipment Created',
                "Shipment #{$shipment->shipment_number} has been created with expected arrival on " . Carbon::parse($shipment->expected_arrival)->format('M d, Y H:i'),
                'STATUS_UPDATE',
                $shipment->id
            );

            return $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items', 'trackingEvents']);
        });
    }

    /**
     * Transition shipment status with business rule validation.
     */
    public function updateStatus(
        Shipment $shipment,
        string $newStatus,
        ?string $description = null,
        ?int $locationId = null,
        ?float $latitude = null,
        ?float $longitude = null,
        ?User $actor = null,
        bool $createTrackingEvent = true
    ): Shipment {
        $oldStatus = $shipment->current_status;

        if (!$this->isValidTransition($oldStatus, $newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Invalid status transition from '{$oldStatus}' to '{$newStatus}'. Terminal statuses cannot be altered.",
            ]);
        }

        return DB::transaction(function () use ($shipment, $oldStatus, $newStatus, $description, $locationId, $latitude, $longitude, $actor, $createTrackingEvent) {
            $updates = ['current_status' => $newStatus];

            if ($newStatus === Shipment::STATUS_IN_TRANSIT && !$shipment->actual_departure) {
                $updates['actual_departure'] = now();
            }

            if ($newStatus === Shipment::STATUS_DELIVERED && !$shipment->actual_arrival) {
                $updates['actual_arrival'] = now();
            }

            $shipment->update($updates);

            // Create tracking event only when updateStatus is invoked directly (avoid duplicate events from TrackingService::addEvent)
            if ($createTrackingEvent) {
                $shipment->trackingEvents()->create([
                    'event_type' => $newStatus,
                    'status' => $newStatus,
                    'location_id' => $locationId,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'description' => $description ?? "Status advanced to {$newStatus}.",
                    'occurred_at' => now(),
                    'created_by' => $actor?->id,
                ]);
            }

            // Audit Log
            $this->auditLogService->log(
                'STATUS_TRANSITION',
                'Shipment',
                $shipment->id,
                ['current_status' => $oldStatus],
                ['current_status' => $newStatus],
                $actor
            );

            // Notify Customer
            $this->notificationService->notify(
                $shipment->customer_id,
                "Status Updated: {$newStatus}",
                "Shipment #{$shipment->shipment_number} is now {$newStatus}.",
                'STATUS_UPDATE',
                $shipment->id
            );

            return $shipment->fresh(['trackingEvents', 'customer']);
        });
    }

    /**
     * Update ETA and recompute delay metrics.
     */
    public function updateEta(
        Shipment $shipment,
        string $newEta,
        ?string $reason = null,
        ?User $actor = null
    ): Shipment {
        $oldEta = $shipment->estimated_arrival;
        $etaResult = $this->etaService->calculateDelay($shipment->expected_arrival, $newEta);

        $shipment->update([
            'estimated_arrival' => $newEta,
            'is_delayed' => $etaResult['is_delayed'],
            'delay_hours' => $etaResult['delay_hours'],
            'delay_severity' => $etaResult['delay_severity'],
            'delay_reason' => $reason ?? $shipment->delay_reason,
        ]);

        $this->auditLogService->log(
            'UPDATE_ETA',
            'Shipment',
            $shipment->id,
            ['estimated_arrival' => $oldEta],
            ['estimated_arrival' => $newEta, 'delay_hours' => $etaResult['delay_hours']],
            $actor
        );

        if ($etaResult['is_delayed']) {
            $this->notificationService->notify(
                $shipment->customer_id,
                "Delay Warning: {$etaResult['delay_severity']}",
                "Shipment #{$shipment->shipment_number} ETA revised. Estimated delay: {$etaResult['delay_hours']} hours." . ($reason ? " Reason: {$reason}" : ''),
                'DELAY_ALERT',
                $shipment->id
            );
        }

        return $shipment;
    }

    /**
     * Special Administrator override for terminal statuses (e.g. DELIVERED / CANCELLED).
     * Mandatory audit trail in audit_logs.
     */
    public function adminOverrideStatus(
        Shipment $shipment,
        string $newStatus,
        string $reason,
        User $actor
    ): Shipment {
        if (!$actor->isAdmin()) {
            throw ValidationException::withMessages([
                'status' => 'Only Administrators are authorized to override terminal shipment statuses.',
            ]);
        }

        $allowedStatuses = [
            Shipment::STATUS_CREATED,
            Shipment::STATUS_BOOKED,
            Shipment::STATUS_PICKED_UP,
            Shipment::STATUS_IN_TRANSIT,
            Shipment::STATUS_DELIVERED,
            Shipment::STATUS_CANCELLED,
        ];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            throw ValidationException::withMessages([
                'status' => "Invalid target status '{$newStatus}'.",
            ]);
        }

        $oldStatus = $shipment->current_status;

        return DB::transaction(function () use ($shipment, $oldStatus, $newStatus, $reason, $actor) {
            $updates = ['current_status' => $newStatus];
            if ($newStatus !== Shipment::STATUS_DELIVERED) {
                $updates['actual_arrival'] = null;
            }

            $shipment->update($updates);

            $shipment->trackingEvents()->create([
                'event_type' => 'ADMIN_OVERRIDE',
                'status' => $newStatus,
                'location_id' => $shipment->origin_id,
                'location_name' => 'System Override (Administrator)',
                'description' => "[ADMIN OVERRIDE: {$oldStatus} -> {$newStatus}] {$reason}",
                'occurred_at' => now(),
                'created_by' => $actor->id,
            ]);

            $this->auditLogService->log(
                'ADMIN_OVERRIDE',
                'Shipment',
                $shipment->id,
                ['current_status' => $oldStatus],
                ['current_status' => $newStatus, 'reason' => $reason],
                $actor
            );

            $this->notificationService->notify(
                $shipment->customer_id,
                "Status Override: {$newStatus}",
                "Administrator updated shipment #{$shipment->shipment_number} status from {$oldStatus} to {$newStatus}. Reason: {$reason}",
                'STATUS_UPDATE',
                $shipment->id
            );

            return $shipment->fresh(['trackingEvents', 'customer']);
        });
    }

    /**
     * Permanently delete a shipment with audit log recording.
     */
    public function deleteShipment(Shipment $shipment, ?User $actor = null): string
    {
        return DB::transaction(function () use ($shipment, $actor) {
            $shipmentId = $shipment->id;
            $number = $shipment->shipment_number;
            $oldValues = $shipment->toArray();

            $shipment->delete();

            $this->auditLogService->log(
                'DELETE_SHIPMENT',
                'Shipment',
                $shipmentId,
                $oldValues,
                null,
                $actor
            );

            return $number;
        });
    }
}

