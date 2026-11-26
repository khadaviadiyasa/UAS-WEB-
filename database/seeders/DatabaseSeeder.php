<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengguna (Users) dengan Role Sesuai Standar UAS
        $admin = User::create([
            'name' => 'Bambang Sudirgo (Admin)',
            'email' => 'admin@cargotrace.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'phone' => '+62 811-9988-771',
            'company_name' => 'CargoTrace Indonesia Headquarter',
        ]);

        $operator = User::create([
            'name' => 'Rahmat Hidayat (Operator)',
            'email' => 'operator@cargotrace.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_OPERATOR,
            'phone' => '+62 811-2233-441',
            'company_name' => 'Terminal Petikemas Tanjung Priok',
        ]);

        $customer1 = User::create([
            'name' => 'PT Nusantara Makmur Sentosa',
            'email' => 'customer@globaltrade.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
            'phone' => '+62 812-3456-7890',
            'company_name' => 'PT Nusantara Makmur Sentosa Tbk',
        ]);

        $customer2 = User::create([
            'name' => 'CV Indo Kargo Pasifik',
            'email' => 'customer2@pacificlogistics.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CUSTOMER,
            'phone' => '+62 813-9876-5432',
            'company_name' => 'CV Indo Kargo Pasifik Jaya',
        ]);

        // 2. Perusahaan Pelayaran Logistik Maritim Indonesia (Carriers)
        $samudera = Carrier::create([
            'code' => 'SMDR',
            'name' => 'PT Samudera Indonesia Tbk',
            'contact_email' => 'cs@samudera.id',
            'contact_phone' => '+62 21 5344 789',
            'website' => 'https://www.samudera.id',
            'is_active' => true,
        ]);

        $meratus = Carrier::create([
            'code' => 'MRTS',
            'name' => 'PT Meratus Line',
            'contact_email' => 'customer.care@meratusline.com',
            'contact_phone' => '+62 31 3555 777',
            'website' => 'https://www.meratusline.com',
            'is_active' => true,
        ]);

        $tanto = Carrier::create([
            'code' => 'TNTO',
            'name' => 'PT Tanto Intim Line',
            'contact_email' => 'support@tanto.co.id',
            'contact_phone' => '+62 21 6902 345',
            'website' => 'https://www.tanto.co.id',
            'is_active' => true,
        ]);

        $spil = Carrier::create([
            'code' => 'SPIL',
            'name' => 'PT Salam Pacific Indonesia Lines (SPIL)',
            'contact_email' => 'cs@spil.co.id',
            'contact_phone' => '+62 31 3550 555',
            'website' => 'https://www.spil.co.id',
            'is_active' => true,
        ]);

        $pelni = Carrier::create([
            'code' => 'PELNI',
            'name' => 'PT Pelni Logistics (Persero)',
            'contact_email' => 'logistik@pelni.co.id',
            'contact_phone' => '+62 21 162',
            'website' => 'https://www.pelni.co.id',
            'is_active' => true,
        ]);

        $maersk = Carrier::create([
            'code' => 'MSK',
            'name' => 'Maersk Line Indonesia',
            'contact_email' => 'support.id@maersk.com',
            'contact_phone' => '+62 21 3006 5000',
            'website' => 'https://www.maersk.com',
            'is_active' => true,
        ]);

        // 3. Pelabuhan dan Hub Logistik Maritim Indonesia (Locations)
        $locJkt = Location::create([
            'code' => 'IDJKT',
            'name' => 'Pelabuhan Tanjung Priok',
            'city' => 'Jakarta Utara',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -6.1018000,
            'longitude' => 106.8833000,
        ]);

        $locSub = Location::create([
            'code' => 'IDSUB',
            'name' => 'Pelabuhan Tanjung Perak',
            'city' => 'Surabaya',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -7.1994000,
            'longitude' => 112.7336000,
        ]);

        $locBlw = Location::create([
            'code' => 'IDBLW',
            'name' => 'Pelabuhan Belawan',
            'city' => 'Medan',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => 3.7844000,
            'longitude' => 98.6853000,
        ]);

        $locMak = Location::create([
            'code' => 'IDMAK',
            'name' => 'Pelabuhan Soekarno-Hatta Makassar',
            'city' => 'Makassar',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -5.1167000,
            'longitude' => 119.4167000,
        ]);

        $locBtm = Location::create([
            'code' => 'IDBTM',
            'name' => 'Pelabuhan Batu Ampar',
            'city' => 'Batam',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => 1.1567000,
            'longitude' => 104.0042000,
        ]);

        $locSin = Location::create([
            'code' => 'SGSIN',
            'name' => 'Port of Singapore (PSA)',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'type' => 'PORT',
            'latitude' => 1.2902700,
            'longitude' => 103.8519590,
        ]);

        $locRtm = Location::create([
            'code' => 'NLRTM',
            'name' => 'Port of Rotterdam',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'type' => 'PORT',
            'latitude' => 51.9244000,
            'longitude' => 4.4777000,
        ]);

        $locSha = Location::create([
            'code' => 'CNSHA',
            'name' => 'Port of Shanghai (Yangshan)',
            'city' => 'Shanghai',
            'country' => 'China',
            'type' => 'PORT',
            'latitude' => 31.2304000,
            'longitude' => 121.4737000,
        ]);

        $locLax = Location::create([
            'code' => 'USLAX',
            'name' => 'Port of Los Angeles',
            'city' => 'Los Angeles',
            'country' => 'United States',
            'type' => 'PORT',
            'latitude' => 33.7405000,
            'longitude' => -118.2720000,
        ]);

        $locDxb = Location::create([
            'code' => 'AEJEA',
            'name' => 'Jebel Ali Port, Dubai',
            'city' => 'Dubai',
            'country' => 'United Arab Emirates',
            'type' => 'PORT',
            'latitude' => 24.9857000,
            'longitude' => 55.0273000,
        ]);

        $locTyo = Location::create([
            'code' => 'JPTYO',
            'name' => 'Port of Tokyo',
            'city' => 'Tokyo',
            'country' => 'Japan',
            'type' => 'PORT',
            'latitude' => 35.6192000,
            'longitude' => 139.7798000,
        ]);

        $locNyc = Location::create([
            'code' => 'USNYC',
            'name' => 'Port of New York & New Jersey',
            'city' => 'New York',
            'country' => 'United States',
            'type' => 'PORT',
            'latitude' => 40.6681000,
            'longitude' => -74.0451000,
        ]);

        $locSyd = Location::create([
            'code' => 'AUSYD',
            'name' => 'Port Botany, Sydney',
            'city' => 'Sydney',
            'country' => 'Australia',
            'type' => 'PORT',
            'latitude' => -33.9715000,
            'longitude' => 151.2165000,
        ]);

        $locDur = Location::create([
            'code' => 'ZADUR',
            'name' => 'Port of Durban',
            'city' => 'Durban',
            'country' => 'South Africa',
            'type' => 'PORT',
            'latitude' => -29.8723000,
            'longitude' => 31.0249000,
        ]);

        // 4. Data Pengiriman Kargo Nyata (Shipments)
        $now = Carbon::now();

        // Shipment 1: Rute Jakarta -> Surabaya (Terlambat Akibat Cuaca Gelombang Laut Jawa)
        $expDep1 = $now->copy()->subDays(2);
        $expArr1 = $now->copy()->addDay();
        $estArr1 = $expArr1->copy()->addHours(28); // Terlambat 28 jam -> HIGH

        $s1 = Shipment::create([
            'shipment_number' => 'CT-202611-001',
            'customer_id' => $customer1->id,
            'carrier_id' => $samudera->id,
            'origin_id' => $locJkt->id,
            'destination_id' => $locSub->id,
            'cargo_type' => 'Komponen Otomotif & Perangkat Elektronik Industri',
            'weight' => 24500.00,
            'volume' => 85.00,
            'expected_departure' => $expDep1,
            'expected_arrival' => $expArr1,
            'estimated_arrival' => $estArr1,
            'actual_departure' => $expDep1,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 28,
            'delay_severity' => Shipment::DELAY_HIGH,
            'delay_reason' => 'Peringatan BMKG gelombang tinggi di Laut Jawa membatasi kecepatan kapal.',
            'notes' => 'Kontainer refrigerasi berpendingin #SMDR-88912. Muatan prioritas pabrik perakitan.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s1->id,
            'item_name' => 'Modul Electronic Control Unit (ECU)',
            'quantity' => 1500,
            'weight_kg' => 12500.00,
            'volume_cbm' => 42.00,
            'hs_code' => '8537.10',
            'description' => 'Kemasan anti-statis bersertifikasi ISO 9001.',
        ]);
        ShipmentItem::create([
            'shipment_id' => $s1->id,
            'item_name' => 'Baterai Industri Sealed Lead Acid',
            'quantity' => 800,
            'weight_kg' => 12000.00,
            'volume_cbm' => 43.00,
            'hs_code' => '8507.20',
            'description' => 'Muatan B3 Non-Flammable sesuai regulasi Ditjen Hubla.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locJkt->id,
            'location_name' => $locJkt->name,
            'latitude' => $locJkt->latitude,
            'longitude' => $locJkt->longitude,
            'description' => 'Surat Jalan & Manifest Elektronik diterbitkan di Terminal Priok.',
            'occurred_at' => $expDep1->copy()->subDay(),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'BOOKED',
            'status' => Shipment::STATUS_BOOKED,
            'location_id' => $locJkt->id,
            'location_name' => $locJkt->name,
            'latitude' => $locJkt->latitude,
            'longitude' => $locJkt->longitude,
            'description' => 'Slot kontainer dikonfirmasi pada KM Sinar Praya (Samudera Indonesia).',
            'occurred_at' => $expDep1->copy()->subHours(12),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'PICKED_UP',
            'status' => Shipment::STATUS_PICKED_UP,
            'location_id' => $locJkt->id,
            'location_name' => 'Jakarta International Container Terminal (JICT)',
            'latitude' => -6.1080000,
            'longitude' => 106.8900000,
            'description' => 'Peti kemas masuk pintu gerbang terminal dermaga JICT (Gate-In).',
            'occurred_at' => $expDep1->copy()->subHours(3),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'DEPARTED',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_id' => $locJkt->id,
            'location_name' => 'Alur Pelayaran Tanjung Priok',
            'latitude' => -6.0200000,
            'longitude' => 106.9500000,
            'description' => 'Kapal bertolak dari dermaga Pelabuhan Tanjung Priok menuju Tanjung Perak.',
            'occurred_at' => $expDep1,
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'CHECKPOINT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Perairan Laut Jawa (Utara Cirebon - Tegal)',
            'latitude' => -6.4500000,
            'longitude' => 108.9200000,
            'description' => 'Nakhoda menurunkan kecepatan jelajah menjadi 9 knot akibat peringatan cuaca BMKG.',
            'occurred_at' => $now->copy()->subHours(8),
            'created_by' => $operator->id,
        ]);

        $exc1 = ShipmentException::create([
            'shipment_id' => $s1->id,
            'exception_type' => ShipmentException::TYPE_WEATHER_DELAY,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'status' => ShipmentException::STATUS_INVESTIGATING,
            'description' => 'Peringatan Dini BMKG Maritim: Tinggi gelombang 3.0 meter di Laut Jawa Tengah memaksa rute berlayar memutar mendekati pesisir.',
            'detected_at' => $now->copy()->subHours(10),
            'reported_by' => $operator->id,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'EXCEPTION',
            'location_name' => 'Perairan Laut Jawa',
            'latitude' => -6.4500000,
            'longitude' => 108.9200000,
            'description' => '[GANGGUAN - CUACA BURUK BMKG] Gelombang tinggi di perairan Laut Jawa menunda kedatangan perkiraan 28 jam.',
            'occurred_at' => $now->copy()->subHours(10),
            'created_by' => $operator->id,
        ]);

        // Shipment 2: Rute Surabaya -> Makassar (Tepat Waktu / On-Time)
        $expDep2 = $now->copy()->subDay();
        $expArr2 = $now->copy()->addDays(2);

        $s2 = Shipment::create([
            'shipment_number' => 'CT-202611-002',
            'customer_id' => $customer1->id,
            'carrier_id' => $meratus->id,
            'origin_id' => $locSub->id,
            'destination_id' => $locMak->id,
            'cargo_type' => 'Logistik Sembako & Bahan Pangan Nusantara',
            'weight' => 38000.00,
            'volume' => 120.00,
            'expected_departure' => $expDep2,
            'expected_arrival' => $expArr2,
            'estimated_arrival' => $expArr2, // On-Time
            'actual_departure' => $expDep2,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => Shipment::DELAY_NONE,
            'notes' => 'Rute Tol Laut Koridor Timur Indonesia. Berlayar lancar sesuai jadwal.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s2->id,
            'item_name' => 'Tepung Terigu & Minyak Nabati Kemasan',
            'quantity' => 1200,
            'weight_kg' => 38000.00,
            'volume_cbm' => 120.00,
            'hs_code' => '1101.00',
            'description' => 'Standar sertifikasi pangan BPOM dan SNI.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locSub->id,
            'location_name' => $locSub->name,
            'latitude' => $locSub->latitude,
            'longitude' => $locSub->longitude,
            'description' => 'Muatan didaftarkan di Depo Petikemas Tanjung Perak.',
            'occurred_at' => $expDep2->copy()->subDay(),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'event_type' => 'DEPARTED',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_id' => $locSub->id,
            'location_name' => 'Dermaga Mirah Tanjung Perak',
            'latitude' => -7.1850000,
            'longitude' => 112.7280000,
            'description' => 'Kapal Meratus Kupang bertolak menuju Pelabuhan Soekarno-Hatta Makassar.',
            'occurred_at' => $expDep2,
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'event_type' => 'CHECKPOINT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Alur Laut Kepulauan Selat Madura - Selat Bali',
            'latitude' => -7.5000000,
            'longitude' => 114.8000000,
            'description' => 'Posisi kapal terpantau satelit AIS. Kecepatan 16 knot stabil, cuaca cerah.',
            'occurred_at' => $now->copy()->subHours(4),
            'created_by' => $operator->id,
        ]);

        // Shipment 3: Rute Jakarta -> Medan Belawan (DELIVERED / Selesai Terkirim)
        $expDep3 = $now->copy()->subDays(6);
        $expArr3 = $now->copy()->subDay();

        $s3 = Shipment::create([
            'shipment_number' => 'CT-202611-003',
            'customer_id' => $customer2->id,
            'carrier_id' => $tanto->id,
            'origin_id' => $locJkt->id,
            'destination_id' => $locBlw->id,
            'cargo_type' => 'Produk Tekstil & Garmen Konveksi Bandung',
            'weight' => 19200.00,
            'volume' => 70.00,
            'expected_departure' => $expDep3,
            'expected_arrival' => $expArr3,
            'estimated_arrival' => $expArr3,
            'actual_departure' => $expDep3,
            'actual_arrival' => $expArr3,
            'current_status' => Shipment::STATUS_DELIVERED,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => Shipment::DELAY_NONE,
            'notes' => 'Status terminal: Telah diterima dengan baik oleh distributor Medan.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s3->id,
            'item_name' => 'Kain Katun Rayon & Pakaian Jadi',
            'quantity' => 650,
            'weight_kg' => 19200.00,
            'volume_cbm' => 70.00,
            'hs_code' => '5208.11',
            'description' => 'Karton berlabel segel barcode barcode ekspedisi.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locJkt->id,
            'location_name' => $locJkt->name,
            'latitude' => $locJkt->latitude,
            'longitude' => $locJkt->longitude,
            'description' => 'Penerbitan Bill of Lading domestik.',
            'occurred_at' => $expDep3->copy()->subDay(),
            'created_by' => $admin->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'event_type' => 'DEPARTED',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_id' => $locJkt->id,
            'location_name' => $locJkt->name,
            'latitude' => $locJkt->latitude,
            'longitude' => $locJkt->longitude,
            'description' => 'Kapal KM Tanto Bersinar bertolak melintasi Selat Sunda.',
            'occurred_at' => $expDep3,
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'event_type' => 'ARRIVED_PORT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_id' => $locBlw->id,
            'location_name' => $locBlw->name,
            'latitude' => $locBlw->latitude,
            'longitude' => $locBlw->longitude,
            'description' => 'Kapal sandar di Dermaga Petikemas Belawan Medan.',
            'occurred_at' => $expArr3->copy()->subHours(6),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'event_type' => 'DELIVERED',
            'status' => Shipment::STATUS_DELIVERED,
            'location_id' => $locBlw->id,
            'location_name' => 'Kawasan Industri Medan (KIM 2)',
            'latitude' => 3.6800000,
            'longitude' => 98.7100000,
            'description' => 'Kargo telah serah terima dan ditandatangani oleh penerima: Bapak Gunawan.',
            'occurred_at' => $expArr3,
            'created_by' => $operator->id,
        ]);

        // Shipment 4: Rute Batam -> Singapura (Status BOOKED)
        $s4 = Shipment::create([
            'shipment_number' => 'CT-202611-004',
            'customer_id' => $customer2->id,
            'carrier_id' => $spil->id,
            'origin_id' => $locBtm->id,
            'destination_id' => $locSin->id,
            'cargo_type' => 'Modul Solar Panel & Inverter Energi Terbarukan',
            'weight' => 15600.00,
            'volume' => 52.00,
            'expected_departure' => $now->copy()->addDay(),
            'expected_arrival' => $now->copy()->addDays(2),
            'estimated_arrival' => $now->copy()->addDays(2),
            'current_status' => Shipment::STATUS_BOOKED,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => Shipment::DELAY_NONE,
            'notes' => 'Ekspor Kawasan Perdagangan Bebas FTZ Batam.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s4->id,
            'item_name' => 'Panel Surya Monocrystalline 550W',
            'quantity' => 400,
            'weight_kg' => 15600.00,
            'volume_cbm' => 52.00,
            'hs_code' => '8541.40',
            'description' => 'Petikemas berpalet kayu fumigasi standar ISPM-15.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locBtm->id,
            'location_name' => $locBtm->name,
            'latitude' => $locBtm->latitude,
            'longitude' => $locBtm->longitude,
            'description' => 'Pendaftaran kargo di Pelabuhan Batu Ampar Batam.',
            'occurred_at' => $now->copy()->subHours(6),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'event_type' => 'BOOKED',
            'status' => Shipment::STATUS_BOOKED,
            'location_id' => $locBtm->id,
            'location_name' => $locBtm->name,
            'latitude' => $locBtm->latitude,
            'longitude' => $locBtm->longitude,
            'description' => 'Slot feeder berlayar terpesan pada tongkang SPIL Express 02.',
            'occurred_at' => $now->copy()->subHours(1),
            'created_by' => $operator->id,
        ]);

        // Shipment 5: Rute Ekspor Jakarta -> Rotterdam (Customs Hold)
        $expDep5 = $now->copy()->subDays(4);
        $expArr5 = $now->copy()->addDays(12);
        $estArr5 = $expArr5->copy()->addHours(18); // 18 jam terlambat -> MEDIUM

        $s5 = Shipment::create([
            'shipment_number' => 'CT-202611-005',
            'customer_id' => $customer1->id,
            'carrier_id' => $pelni->id,
            'origin_id' => $locJkt->id,
            'destination_id' => $locRtm->id,
            'cargo_type' => 'Ekspor Kopi Arabika Toraja & Rempah Nusantara',
            'weight' => 21800.00,
            'volume' => 68.00,
            'expected_departure' => $expDep5,
            'expected_arrival' => $expArr5,
            'estimated_arrival' => $estArr5,
            'actual_departure' => $expDep5,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 18,
            'delay_severity' => Shipment::DELAY_MEDIUM,
            'delay_reason' => 'Verifikasi tambahan sertifikat fitosanitari dan karantina pelabuhan.',
            'notes' => 'Kopi mutu ekspor grade 1 specialty toraja.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s5->id,
            'item_name' => 'Biji Kopi Hijau Arabika Toraja Organik',
            'quantity' => 360,
            'weight_kg' => 21800.00,
            'volume_cbm' => 68.00,
            'hs_code' => '0901.11',
            'description' => 'Karung goni berlapis plastik kedap GrainPro.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locJkt->id,
            'location_name' => $locJkt->name,
            'latitude' => $locJkt->latitude,
            'longitude' => $locJkt->longitude,
            'description' => 'Pendaftaran kargo ekspor dan karantina pertanian.',
            'occurred_at' => $expDep5->copy()->subDay(),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'event_type' => 'DEPARTED',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_id' => $locJkt->id,
            'location_name' => 'Terminal Internasional Priok',
            'latitude' => $locJkt->latitude,
            'longitude' => $locJkt->longitude,
            'description' => 'Kapal bertolak menuju pelabuhan transshipment.',
            'occurred_at' => $expDep5,
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'event_type' => 'CHECKPOINT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Selat Malaka Koridor Internasional',
            'latitude' => 2.2000000,
            'longitude' => 102.1000000,
            'description' => 'Pemeriksaan rutin kepabeanan jalur ekspor.',
            'occurred_at' => $now->copy()->subHours(6),
            'created_by' => $operator->id,
        ]);

        $exc5 = ShipmentException::create([
            'shipment_id' => $s5->id,
            'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD,
            'severity' => ShipmentException::SEVERITY_MEDIUM,
            'status' => ShipmentException::STATUS_OPEN,
            'description' => 'Pemeriksaan kepabeanan memerlukan kelengkapan dokumen Certificate of Origin (SKA Form A) tambahan.',
            'detected_at' => $now->copy()->subHours(6),
            'reported_by' => $operator->id,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'event_type' => 'EXCEPTION',
            'location_name' => 'Pospam Bea Cukai Selat Malaka',
            'latitude' => 2.2000000,
            'longitude' => 102.1000000,
            'description' => '[GANGGUAN - TAHAN BEA CUKAI] Klarifikasi dokumen karantina ekspor. ETA mundur 18 jam.',
            'occurred_at' => $now->copy()->subHours(6),
            'created_by' => $operator->id,
        ]);

        // Shipment 6: Global Trans-Pacific Route (Shanghai -> Los Angeles)
        $expDep6 = $now->copy()->subDays(6);
        $expArr6 = $now->copy()->addDays(8);
        $s6 = Shipment::create([
            'shipment_number' => 'CT-202611-006',
            'customer_id' => $customer2->id,
            'carrier_id' => $maersk->id,
            'origin_id' => $locSha->id,
            'destination_id' => $locLax->id,
            'cargo_type' => 'ELECTRONICS',
            'weight' => 32000.00,
            'volume' => 110.00,
            'expected_departure' => $expDep6,
            'expected_arrival' => $expArr6,
            'estimated_arrival' => $expArr6,
            'actual_departure' => $expDep6,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
            'notes' => 'Trans-Pacific container vessel Maersk Essen.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s6->id,
            'item_name' => 'Semiconductor & Server Rack Units',
            'quantity' => 240,
            'weight_kg' => 32000.00,
            'volume_cbm' => 110.00,
            'hs_code' => '8471.50',
            'description' => 'Climate-controlled 40ft High Cube containers.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s6->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locSha->id,
            'location_name' => $locSha->name,
            'latitude' => $locSha->latitude,
            'longitude' => $locSha->longitude,
            'description' => 'Export manifest cleared at Yangshan Deep-Water Port, Shanghai.',
            'occurred_at' => $expDep6->copy()->subDay(),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s6->id,
            'event_type' => 'IN_TRANSIT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_id' => $locTyo->id,
            'location_name' => 'Tokyo Bay Transit Corridor',
            'latitude' => $locTyo->latitude,
            'longitude' => $locTyo->longitude,
            'description' => 'Vessel passed Tokyo Bay entering North Pacific shipping lane.',
            'occurred_at' => $now->copy()->subDays(2),
            'created_by' => $operator->id,
        ]);

        // Shipment 7: Global Middle East -> Europe Route (Dubai -> Rotterdam)
        $expDep7 = $now->copy()->subDays(4);
        $expArr7 = $now->copy()->addDays(5);
        $s7 = Shipment::create([
            'shipment_number' => 'CT-202611-007',
            'customer_id' => $customer1->id,
            'carrier_id' => $maersk->id,
            'origin_id' => $locDxb->id,
            'destination_id' => $locRtm->id,
            'cargo_type' => 'GENERAL',
            'weight' => 18500.00,
            'volume' => 62.00,
            'expected_departure' => $expDep7,
            'expected_arrival' => $expArr7,
            'estimated_arrival' => $expArr7->copy()->addHours(10),
            'actual_departure' => $expDep7,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 10,
            'delay_severity' => Shipment::DELAY_MEDIUM,
            'delay_reason' => 'Antrean konvoi Terusan Suez (Suez Canal transit queue).',
            'notes' => 'Jalur maritim Timur Tengah menuju Eropa.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s7->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locDxb->id,
            'location_name' => $locDxb->name,
            'latitude' => $locDxb->latitude,
            'longitude' => $locDxb->longitude,
            'description' => 'Container loaded at Jebel Ali Terminal, Dubai.',
            'occurred_at' => $expDep7,
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s7->id,
            'event_type' => 'IN_TRANSIT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Suez Canal Maritime Corridor, Egypt',
            'latitude' => 30.5852000,
            'longitude' => 32.2654000,
            'description' => 'Vessel transiting Suez Canal northbound toward Mediterranean Sea.',
            'occurred_at' => $now->copy()->subHours(12),
            'created_by' => $operator->id,
        ]);

        // Shipment 8: Trans-Atlantic (Rotterdam -> New York)
        $s8 = Shipment::create([
            'shipment_number' => 'CT-202611-008',
            'customer_id' => $customer2->id,
            'carrier_id' => $maersk->id,
            'origin_id' => $locRtm->id,
            'destination_id' => $locNyc->id,
            'cargo_type' => 'MACHINERY',
            'weight' => 41000.00,
            'volume' => 130.00,
            'expected_departure' => $now->copy()->subDays(5),
            'expected_arrival' => $now->copy()->addDays(4),
            'estimated_arrival' => $now->copy()->addDays(4),
            'actual_departure' => $now->copy()->subDays(5),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
            'notes' => 'North Atlantic Express Container Line.',
        ]);
        TrackingEvent::create([
            'shipment_id' => $s8->id,
            'event_type' => 'CREATED',
            'status' => Shipment::STATUS_CREATED,
            'location_id' => $locRtm->id,
            'location_name' => $locRtm->name,
            'latitude' => $locRtm->latitude,
            'longitude' => $locRtm->longitude,
            'description' => 'Departed Maasvlakte II Terminal, Rotterdam.',
            'occurred_at' => $now->copy()->subDays(5),
            'created_by' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s8->id,
            'event_type' => 'IN_TRANSIT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Mid-North Atlantic Ocean',
            'latitude' => 46.5000000,
            'longitude' => -38.2000000,
            'description' => 'Cruising across North Atlantic shipping lane at 19.5 knots.',
            'occurred_at' => $now->copy()->subHours(5),
            'created_by' => $operator->id,
        ]);

        // Shipment 9: Indian Ocean (Singapore -> Durban)
        $s9 = Shipment::create([
            'shipment_number' => 'CT-202611-009',
            'customer_id' => $customer1->id,
            'carrier_id' => $samudera->id,
            'origin_id' => $locSin->id,
            'destination_id' => $locDur->id,
            'cargo_type' => 'COMMODITIES',
            'weight' => 28000.00,
            'volume' => 92.00,
            'expected_departure' => $now->copy()->subDays(7),
            'expected_arrival' => $now->copy()->addDays(6),
            'estimated_arrival' => $now->copy()->addDays(6)->addHours(5),
            'actual_departure' => $now->copy()->subDays(7),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 5,
            'delay_severity' => Shipment::DELAY_LOW,
            'delay_reason' => 'Angin muson di Samudra Hindia bagian barat.',
            'notes' => 'Indian Ocean maritime corridor.',
        ]);
        TrackingEvent::create([
            'shipment_id' => $s9->id,
            'event_type' => 'IN_TRANSIT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Central Indian Ocean',
            'latitude' => -12.4000000,
            'longitude' => 72.8000000,
            'description' => 'Vessel navigating Central Indian Ocean corridor.',
            'occurred_at' => $now->copy()->subHours(8),
            'created_by' => $operator->id,
        ]);

        // Shipment 10: Asia-Oceania (Surabaya -> Sydney)
        $s10 = Shipment::create([
            'shipment_number' => 'CT-202611-010',
            'customer_id' => $customer2->id,
            'carrier_id' => $spil->id,
            'origin_id' => $locSub->id,
            'destination_id' => $locSyd->id,
            'cargo_type' => 'REFRIGERATED',
            'weight' => 16400.00,
            'volume' => 54.00,
            'expected_departure' => $now->copy()->subDays(3),
            'expected_arrival' => $now->copy()->addDays(4),
            'estimated_arrival' => $now->copy()->addDays(4),
            'actual_departure' => $now->copy()->subDays(3),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
            'notes' => 'Timor Sea & Coral Sea shipping lane.',
        ]);
        TrackingEvent::create([
            'shipment_id' => $s10->id,
            'event_type' => 'IN_TRANSIT',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'location_name' => 'Timor Sea Maritime Lane',
            'latitude' => -11.2000000,
            'longitude' => 129.5000000,
            'description' => 'Passing Timor Sea heading toward Torres Strait & Sydney.',
            'occurred_at' => $now->copy()->subHours(4),
            'created_by' => $operator->id,
        ]);

        // 5. Notifikasi (Notifications) Berbahasa Indonesia
        Notification::create([
            'user_id' => $customer1->id,
            'shipment_id' => $s1->id,
            'title' => 'Peringatan Cuaca Buruk BMKG: Keterlambatan 28 Jam',
            'message' => 'Pengiriman kargo #CT-202611-001 (Tanjung Priok ke Tanjung Perak) mengalami penyesuaian kecepatan akibat gelombang tinggi Laut Jawa.',
            'type' => 'DELAY_ALERT',
            'is_read' => false,
            'created_at' => $now->copy()->subHours(8),
        ]);

        Notification::create([
            'user_id' => $customer1->id,
            'shipment_id' => $s5->id,
            'title' => 'Pemberitahuan Pemeriksaan Bea Cukai',
            'message' => 'Peti kemas ekspor #CT-202611-005 memerlukan pembaruan Surat Keterangan Asal (SKA) di otoritas pelabuhan.',
            'type' => 'EXCEPTION_LOGGED',
            'is_read' => false,
            'created_at' => $now->copy()->subHours(6),
        ]);

        Notification::create([
            'user_id' => $customer2->id,
            'shipment_id' => $s3->id,
            'title' => 'Kargo Berhasil Diterima (Delivered)',
            'message' => 'Kargo #CT-202611-003 telah sukses tiba dan diserahterimakan di Pelabuhan Belawan Medan.',
            'type' => 'STATUS_UPDATE',
            'is_read' => true,
            'read_at' => $now->copy()->subDay(),
            'created_at' => $now->copy()->subDay(),
        ]);

        // 6. Audit Logs
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'INISIALISASI_SISTEM',
            'entity_type' => 'Sistem',
            'entity_id' => 1,
            'new_values' => ['keterangan' => 'Platform CargoTrace Indonesia berhasil diinisialisasi.'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Seeder Script Laravel',
            'created_at' => $now->copy()->subDays(7),
        ]);

        AuditLog::create([
            'user_id' => $operator->id,
            'action' => 'UPDATE_STATUS_PELAYARAN',
            'entity_type' => 'Shipment',
            'entity_id' => $s1->id,
            'old_values' => ['current_status' => 'PICKED_UP'],
            'new_values' => ['current_status' => 'IN_TRANSIT'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Google Chrome Windows',
            'created_at' => $expDep1,
        ]);

        // Seed seluruh pelabuhan internasional utama di dunia
        $this->call(GlobalPortsSeeder::class);
    }
}
