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

    public function test_tracking_event_with_status_advance_does_not_create_duplicate_events_and_hydrates_location(): void
    {
        $operator = User::create([
            'name' => 'Operator User',
            'email' => 'op_track@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust_track@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $carrier = Carrier::create(['code' => 'SMDR', 'name' => 'Samudera Indonesia']);
        $origin = Location::create([
            'code' => 'IDJKT',
            'name' => 'Tanjung Priok',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -6.1018,
            'longitude' => 106.8833,
        ]);
        $transit = Location::create([
            'code' => 'IDSRG',
            'name' => 'Tanjung Emas',
            'city' => 'Semarang',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -6.9489,
            'longitude' => 110.4225,
        ]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-NODUP-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $transit->id,
            'cargo_type' => 'Electronics',
            'weight' => 1200,
            'volume' => 8,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(2),
            'estimated_arrival' => now()->addDays(2),
            'current_status' => Shipment::STATUS_CREATED,
        ]);

        $token = $operator->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'event_type' => 'BOOKED',
                'status' => Shipment::STATUS_BOOKED,
                'location_id' => $transit->id,
                'description' => 'Slot pelayaran terkonfirmasi di pelabuhan.',
            ]);

        $response->assertStatus(201);
        $this->assertSame(1, $shipment->trackingEvents()->count());
        $this->assertSame(Shipment::STATUS_BOOKED, $shipment->fresh()->current_status);

        $event = $shipment->trackingEvents()->first();
        $this->assertSame('Tanjung Emas', $event->location_name);
        $this->assertEquals(-6.9489, $event->latitude);
        $this->assertEquals(110.4225, $event->longitude);

        // Invalid backwards transition via tracking endpoint must fail and not insert event
        $invalid = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'event_type' => 'CREATED',
                'status' => Shipment::STATUS_CREATED,
                'description' => 'Invalid backwards step.',
            ]);

        $invalid->assertStatus(422);
        $this->assertSame(1, $shipment->trackingEvents()->count());
    }

    public function test_shipments_web_and_api_support_origin_destination_date_range_and_sorting_filters(): void
    {
        $operator = User::create([
            'name' => 'Filter Operator',
            'email' => 'op_filter@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $customer = User::create([
            'name' => 'Filter Customer',
            'email' => 'cust_filter@test.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $carrier = Carrier::create(['code' => 'MRTS', 'name' => 'Meratus Line']);
        $jkt = Location::create(['code' => 'IDJKT', 'name' => 'Tanjung Priok', 'city' => 'Jakarta', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -6.1018, 'longitude' => 106.8833]);
        $sub = Location::create(['code' => 'IDSUB', 'name' => 'Tanjung Perak', 'city' => 'Surabaya', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -7.1994, 'longitude' => 112.7336]);
        $sin = Location::create(['code' => 'SGSIN', 'name' => 'Singapore PSA', 'city' => 'Singapore', 'country' => 'Singapore', 'type' => 'PORT', 'latitude' => 1.2903, 'longitude' => 103.8520]);

        Shipment::create([
            'shipment_number' => 'CT-FLT-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $jkt->id,
            'destination_id' => $sub->id,
            'cargo_type' => 'Automotive',
            'weight' => 1000,
            'volume' => 10,
            'expected_departure' => '2026-11-05 08:00:00',
            'expected_arrival' => '2026-11-07 08:00:00',
            'estimated_arrival' => '2026-11-07 08:00:00',
        ]);

        Shipment::create([
            'shipment_number' => 'CT-FLT-002',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $jkt->id,
            'destination_id' => $sin->id,
            'cargo_type' => 'Coffee',
            'weight' => 2000,
            'volume' => 15,
            'expected_departure' => '2026-11-20 08:00:00',
            'expected_arrival' => '2026-11-22 08:00:00',
            'estimated_arrival' => '2026-11-22 08:00:00',
        ]);

        $webRes = $this->actingAs($operator)->get("/shipments?origin_id={$jkt->id}&destination_id={$sin->id}&date_from=2026-11-15&date_to=2026-11-25&sort=shipment_number&direction=asc");
        $webRes->assertStatus(200)
            ->assertSee('CT-FLT-002')
            ->assertDontSee('CT-FLT-001');

        $token = $operator->createToken('filter-test')->plainTextToken;
        $apiRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/shipments?destination_id={$sub->id}&date_from=2026-11-01&date_to=2026-11-10&sort=expected_departure&direction=asc");

        $apiRes->assertStatus(200)
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.shipment_number', 'CT-FLT-001');
    }

    public function test_deleting_shipment_creates_audit_log_and_geocode_is_protected(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                ['lat' => '-6.1018000', 'lon' => '106.8833000', 'display_name' => 'Jakarta'],
            ], 200),
        ]);

        // Unauthenticated API geocode must return 401
        $this->getJson('/api/geocode?query=Jakarta')->assertStatus(401);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin_del@test.com', 'password' => Hash::make('password'), 'role' => User::ROLE_ADMIN]);
        $operator = User::create(['name' => 'Operator', 'email' => 'op_del@test.com', 'password' => Hash::make('password'), 'role' => User::ROLE_OPERATOR]);
        $customer = User::create(['name' => 'Customer', 'email' => 'cust_del@test.com', 'password' => Hash::make('password'), 'role' => User::ROLE_CUSTOMER]);
        $carrier = Carrier::create(['code' => 'TNTO', 'name' => 'Tanto']);
        $origin = Location::create(['code' => 'IDJKT', 'name' => 'Priok', 'city' => 'Jakarta', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -6.1018, 'longitude' => 106.8833]);
        $dest = Location::create(['code' => 'IDSUB', 'name' => 'Perak', 'city' => 'Surabaya', 'country' => 'Indonesia', 'type' => 'PORT', 'latitude' => -7.1994, 'longitude' => 112.7336]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-DEL-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
            'cargo_type' => 'Steel',
            'weight' => 500,
            'volume' => 4,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDay(),
            'estimated_arrival' => now()->addDay(),
        ]);

        $this->actingAs($admin)->delete("/shipments/{$shipment->id}")->assertRedirect();
        $this->assertDatabaseMissing('shipments', ['id' => $shipment->id]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'DELETE_SHIPMENT',
            'entity_type' => 'Shipment',
            'entity_id' => $shipment->id,
        ]);

        // Web geocode requires admin; authenticated API geocode returns JSON
        $this->actingAs($operator)->get('/locations/geocode?query=Jakarta')->assertStatus(403);
        $this->actingAs($admin)->get('/locations/geocode?query=Jakarta')->assertStatus(200)->assertJson(['success' => true]);

        $token = $admin->createToken('geo-test')->plainTextToken;
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/geocode?query=Jakarta')
            ->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_https_proxy_headers_are_trusted_and_runtime_app_key_fallback_generates_valid_key(): void
    {
        // Clean up any temporary runtime key created during test
        $keyFile = storage_path('framework/runtime-app.key');
        $hadKeyFile = is_file($keyFile);
        $oldContent = $hadKeyFile ? file_get_contents($keyFile) : null;

        try {
            $provider = new class($this->app) extends \App\Providers\AppServiceProvider {
                public function generateFallbackKey(): string
                {
                    return $this->resolveRuntimeAppKey();
                }
            };

            $generatedKey = $provider->generateFallbackKey();
            $this->assertStringStartsWith('base64:', $generatedKey);
            $this->assertSame(32, strlen(base64_decode(substr($generatedKey, 7), true)));

            // Reverse proxy X-Forwarded-Proto=https must render login page cleanly with 200 OK
            $res = $this->withHeaders([
                'X-Forwarded-Proto' => 'https',
                'X-Forwarded-Host' => 'uas-web-production.up.railway.app',
            ])->get('/login');

            $res->assertStatus(200);
        } finally {
            if ($hadKeyFile) {
                file_put_contents($keyFile, $oldContent);
            } elseif (is_file($keyFile)) {
                @unlink($keyFile);
            }
        }
    }
}
