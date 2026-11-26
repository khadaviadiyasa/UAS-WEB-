<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;
    protected User $customer;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::create([
            'name' => 'API Operator',
            'email' => 'api_operator@test.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->customer = User::create([
            'name' => 'API Customer',
            'email' => 'api_customer@test.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $carrier = Carrier::create([
            'code' => 'COS',
            'name' => 'COSCO Lines',
            'is_active' => true,
        ]);

        $origin = Location::create([
            'code' => 'CNSHA',
            'name' => 'Port of Shanghai',
            'city' => 'Shanghai',
            'country' => 'China',
            'type' => 'PORT',
            'latitude' => 31.23,
            'longitude' => 121.47,
        ]);

        $dest = Location::create([
            'code' => 'USLAX',
            'name' => 'Port of Los Angeles',
            'city' => 'Los Angeles',
            'country' => 'United States',
            'type' => 'PORT',
            'latitude' => 33.74,
            'longitude' => -118.26,
        ]);

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-API-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'API Electronics',
            'weight' => 8000,
            'volume' => 40,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(7),
            'estimated_arrival' => now()->addDays(7),
        ]);
    }

    public function test_api_login_returns_token(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'api_operator@test.com',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'data' => ['user', 'token', 'token_type'],
            ]);
    }

    public function test_api_get_shipments_with_bearer_token(): void
    {
        $token = $this->customer->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/shipments');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'data' => [
                    'data' => [
                        '*' => ['id', 'shipment_number', 'cargo_type'],
                    ],
                ],
            ]);
    }

    public function test_api_post_tracking_event(): void
    {
        $token = $this->operator->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/shipments/{$this->shipment->id}/tracking", [
                'event_type' => 'CHECKPOINT',
                'description' => 'Mid-Pacific waypoint verified by vessel AIS.',
                'latitude' => 32.5,
                'longitude' => 165.0,
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'event_type' => 'CHECKPOINT',
                    'shipment_id' => $this->shipment->id,
                ],
            ]);
    }

    public function test_indonesian_realtime_tracking_api_endpoint(): void
    {
        $response = $this->getJson("/api/lacak/{$this->shipment->shipment_number}");

        $response->assertStatus(200)
            ->assertJson([
                'sukses' => true,
            ])
            ->assertJsonStructure([
                'sukses',
                'pesan',
                'data' => [
                    'nomor_kargo',
                    'status_lifecycle',
                    'operator_pelayaran',
                    'rute_maritim',
                    'posisi_live',
                    'telemetri_cuaca_maritim_bmkg',
                    'analisis_keterlambatan',
                ],
            ]);
    }
}

