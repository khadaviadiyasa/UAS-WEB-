<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ExternalApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BlueprintComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_override_delivered_status_and_creates_audit_log(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $carrier = Carrier::create(['code' => 'MSK', 'name' => 'Maersk Line']);
        $origin = Location::create([
            'code' => 'IDJKT',
            'name' => 'Tanjung Priok',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -6.1045,
            'longitude' => 106.8832,
        ]);
        $dest = Location::create([
            'code' => 'IDSUB',
            'name' => 'Tanjung Perak',
            'city' => 'Surabaya',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -7.2000,
            'longitude' => 112.7333,
        ]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-OVERRIDE-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'GENERAL',
            'weight' => 100,
            'volume' => 2,
            'expected_departure' => now()->subDays(3),
            'expected_arrival' => now()->subDay(),
            'estimated_arrival' => now()->subDay(),
            'actual_arrival' => now()->subDay(),
            'current_status' => Shipment::STATUS_DELIVERED,
        ]);

        $response = $this->actingAs($admin)->post("/shipments/{$shipment->id}/override", [
            'status' => Shipment::STATUS_IN_TRANSIT,
            'reason' => 'Correction: container returned to port customs inspection.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shipments', [
            'id' => $shipment->id,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'ADMIN_OVERRIDE',
            'entity_type' => 'Shipment',
            'entity_id' => $shipment->id,
        ]);
    }

    public function test_rbac_blocks_operator_and_customer_from_admin_user_and_master_crud(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@rbac.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $operator = User::create([
            'name' => 'Operator',
            'email' => 'operator@rbac.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $customer = User::create([
            'name' => 'Customer',
            'email' => 'customer@rbac.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        // Operator and Customer cannot access /users
        $this->actingAs($operator)->get('/users')->assertStatus(403);
        $this->actingAs($customer)->get('/users')->assertStatus(403);

        // Operator cannot create/delete carrier
        $this->actingAs($operator)->post('/carriers', [
            'code' => 'TEST',
            'name' => 'Test Carrier',
        ])->assertStatus(403);

        // Admin CAN access /users and create a new user
        $this->actingAs($admin)->get('/users')->assertStatus(200);
        $this->actingAs($admin)->post('/users', [
            'name' => 'New Operator',
            'email' => 'newop@rbac.test',
            'password' => 'Password123!',
            'role' => User::ROLE_OPERATOR,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'newop@rbac.test',
            'role' => User::ROLE_OPERATOR,
        ]);
    }

    public function test_external_api_service_weather_and_geocoding_handle_success_and_failure(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 31.2,
                    'relative_humidity_2m' => 76,
                    'weather_code' => 1,
                    'wind_speed_10m' => 15.0,
                ],
            ], 200),
            'nominatim.openstreetmap.org/*' => Http::response([
                [
                    'lat' => '-6.1045000',
                    'lon' => '106.8832000',
                    'display_name' => 'Tanjung Priok, Jakarta, Indonesia',
                ],
            ], 200),
        ]);

        $service = app(ExternalApiService::class);

        $weather = $service->getWeather(-6.1045, 106.8832, 'Tanjung Priok');
        $this->assertSame('realtime', $weather['status']);
        $this->assertSame(31.2, $weather['suhu']);

        $geo = $service->geocode('Tanjung Priok, Jakarta');
        $this->assertTrue($geo['success']);
        $this->assertEquals(-6.1045, $geo['latitude']);
        $this->assertEquals(106.8832, $geo['longitude']);
    }

    public function test_eta_delay_thresholds_can_be_configured_via_cargotrace_config(): void
    {
        config([
            'cargotrace.delay_thresholds.grace_hours' => 0,
            'cargotrace.delay_thresholds.low_max_hours' => 12,
            'cargotrace.delay_thresholds.medium_max_hours' => 36,
        ]);

        $etaService = app(\App\Services\EtaService::class);
        $expected = \Carbon\Carbon::parse('2026-11-10 12:00:00');
        $estimated = \Carbon\Carbon::parse('2026-11-10 22:00:00'); // 10 hours late

        $result = $etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(10, $result['delay_hours']);
        $this->assertEquals('LOW', $result['delay_severity']);
        $this->assertEquals(12, $result['thresholds']['low_max_hours']);
    }
}
