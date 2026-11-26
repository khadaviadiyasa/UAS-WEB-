<?php

namespace Tests\Unit;

use App\Models\Shipment;
use App\Services\AuditLogService;
use App\Services\EtaService;
use App\Services\NotificationService;
use App\Services\ShipmentService;
use PHPUnit\Framework\TestCase;

class StatusTransitionTest extends TestCase
{
    protected ShipmentService $shipmentService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->shipmentService = new ShipmentService(
            new EtaService(),
            new AuditLogService(),
            new NotificationService()
        );
    }

    public function test_valid_forward_status_progression(): void
    {
        // CREATED -> BOOKED
        $this->assertTrue($this->shipmentService->isValidTransition(Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED));
        // BOOKED -> PICKED_UP
        $this->assertTrue($this->shipmentService->isValidTransition(Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP));
        // PICKED_UP -> IN_TRANSIT
        $this->assertTrue($this->shipmentService->isValidTransition(Shipment::STATUS_PICKED_UP, Shipment::STATUS_IN_TRANSIT));
        // IN_TRANSIT -> DELIVERED
        $this->assertTrue($this->shipmentService->isValidTransition(Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED));
    }

    public function test_invalid_backwards_transition_is_blocked(): void
    {
        // IN_TRANSIT cannot revert directly to CREATED
        $this->assertFalse($this->shipmentService->isValidTransition(Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_CREATED));
        // BOOKED cannot revert to CREATED
        $this->assertFalse($this->shipmentService->isValidTransition(Shipment::STATUS_BOOKED, Shipment::STATUS_CREATED));
    }

    public function test_delivered_terminal_status_cannot_revert(): void
    {
        // Slide 06 rule: Status terminal seperti DELIVERED tidak boleh kembali ke status awal
        $this->assertFalse($this->shipmentService->isValidTransition(Shipment::STATUS_DELIVERED, Shipment::STATUS_IN_TRANSIT));
        $this->assertFalse($this->shipmentService->isValidTransition(Shipment::STATUS_DELIVERED, Shipment::STATUS_CREATED));
        $this->assertFalse($this->shipmentService->isValidTransition(Shipment::STATUS_DELIVERED, Shipment::STATUS_BOOKED));
    }
}

