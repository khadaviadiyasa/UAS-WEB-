<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ShipmentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $customer1;
    protected User $customer2;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->operator = User::create([
            'name' => 'Operator User',
            'email' => 'op@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->customer1 = User::create([
            'name' => 'Customer One',
            'email' => 'c1@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->customer2 = User::create([
            'name' => 'Customer Two',
            'email' => 'c2@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->carrier = Carrier::create([
            'code' => 'MSK',
            'name' => 'Maersk',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'code' => 'SGSIN',
            'name' => 'Port of Singapore',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'type' => 'PORT',
            'latitude' => 1.29027,
            'longitude' => 103.85195,
        ]);

        $this->destination = Location::create([
            'code' => 'NLRTM',
            'name' => 'Port of Rotterdam',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'type' => 'PORT',
            'latitude' => 51.9244,
            'longitude' => 4.4777,
        ]);
    }

    public function test_operator_can_create_shipment_with_items_and_event(): void
    {
        $response = $this->actingAs($this->operator)->post('/shipments', [
            'shipment_number' => 'CT-TEST-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Medical Equipment',
            'weight' => 5000,
            'volume' => 20,
            'expected_departure' => now()->format('Y-m-d H:i:s'),
            'expected_arrival' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'estimated_arrival' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'items' => [
                [
                    'item_name' => 'X-Ray Scanners',
                    'quantity' => 10,
                    'weight_kg' => 5000,
                ],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('shipments', ['shipment_number' => 'CT-TEST-001']);
        $this->assertDatabaseHas('shipment_items', ['item_name' => 'X-Ray Scanners']);
        $this->assertDatabaseHas('tracking_events', ['event_type' => 'CREATED']);
    }

    public function test_customer_cannot_create_shipment(): void
    {
        $response = $this->actingAs($this->customer1)->post('/shipments', [
            'shipment_number' => 'CT-UNAUTH-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Contraband',
            'weight' => 100,
            'volume' => 1,
            'expected_departure' => now()->format('Y-m-d H:i:s'),
            'expected_arrival' => now()->addDays(3)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(403);
    }

    public function test_customer_can_only_view_own_shipment(): void
    {
        $shipment1 = Shipment::create([
            'shipment_number' => 'CT-C1-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Customer 1 Cargo',
            'weight' => 1000,
            'volume' => 5,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(4),
            'estimated_arrival' => now()->addDays(4),
        ]);

        // Customer 1 viewing own shipment -> 200 OK
        $res1 = $this->actingAs($this->customer1)->get("/shipments/{$shipment1->id}");
        $res1->assertStatus(200);

        // Customer 2 viewing Customer 1's shipment -> 403 Forbidden
        $res2 = $this->actingAs($this->customer2)->get("/shipments/{$shipment1->id}");
        $res2->assertStatus(403);
    }
}

