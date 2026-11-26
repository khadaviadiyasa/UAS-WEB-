<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\AuditLogService;
use App\Services\ExternalApiService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected AuditLogService $auditLogService
    ) {}

    /**
     * Endpoint API Pelacakan Real-time Berbahasa Indonesia (Publik / Client)
     * Mengembalikan data status kargo, koordinat live, dan cuaca maritim BMKG terkini.
     */
    public function lacakRealtime(string $resi, ExternalApiService $externalApiService): JsonResponse
    {
        $shipment = Shipment::with([
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'exceptions' => fn($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING']),
        ])->where('shipment_number', trim($resi))->first();

        if (!$shipment) {
            return response()->json([
                'sukses' => false,
                'pesan' => "Nomor kargo / resi '{$resi}' tidak ditemukan dalam sistem CargoTrace Indonesia.",
                'kode_status' => 404,
            ], 404);
        }

        $latestEventWithCoords = $shipment->trackingEvents->last(function ($ev) {
            return !is_null($ev->latitude) && !is_null($ev->longitude);
        });

        $lat = $latestEventWithCoords?->latitude ?? $shipment->origin->latitude;
        $lng = $latestEventWithCoords?->longitude ?? $shipment->origin->longitude;
        $lokasiTerkini = $latestEventWithCoords?->location_name ?? $latestEventWithCoords?->location?->name ?? $shipment->origin->name;

        // Telemetri cuaca maritim Indonesia dari BMKG / Open-Meteo
        $cuacaBmkg = $externalApiService->getWeather($lat, $lng, $lokasiTerkini);

        return response()->json([
            'sukses' => true,
            'pesan' => 'Data pelacakan real-time kargo maritim Indonesia berhasil diambil.',
            'waktu_server' => now()->toIso8601String(),
            'data' => [
                'nomor_kargo' => $shipment->shipment_number,
                'status_lifecycle' => $shipment->current_status,
                'status_persentase' => $shipment->getProgressPercent() . '%',
                'operator_pelayaran' => [
                    'kode' => $shipment->carrier->code,
                    'nama' => $shipment->carrier->name,
                ],
                'rute_maritim' => [
                    'pelabuhan_asal' => "{$shipment->origin->name} ({$shipment->origin->city}, {$shipment->origin->code})",
                    'pelabuhan_tujuan' => "{$shipment->destination->name} ({$shipment->destination->city}, {$shipment->destination->code})",
                ],
                'posisi_live' => [
                    'nama_titik' => $lokasiTerkini,
                    'latitude' => $lat,
                    'longitude' => $lng,
                ],
                'telemetri_cuaca_maritim_bmkg' => $cuacaBmkg,
                'analisis_keterlambatan' => [
                    'terlambat' => $shipment->is_delayed,
                    'durasi_jam' => $shipment->delay_hours,
                    'tingkat_keparahan' => $shipment->delay_severity,
                    'keterangan_alasan' => $shipment->delay_reason ?? 'Berjalan sesuai jadwal SLA (On Schedule)',
                    'estimasi_tiba_eta' => $shipment->estimated_arrival->toIso8601String(),
                    'jadwal_kontrak_sla' => $shipment->expected_arrival->toIso8601String(),
                ],
                'komoditas_kargo' => [
                    'tipe' => $shipment->cargo_type,
                    'berat_kg' => (float) $shipment->weight,
                    'volume_cbm' => (float) $shipment->volume,
                    'jumlah_manifes' => $shipment->items->count(),
                ],
                'gangguan_operasional_aktif' => $shipment->exceptions->map(fn($e) => [
                    'tipe' => $e->exception_type,
                    'keparahan' => $e->severity,
                    'status' => $e->status,
                    'keterangan' => $e->description,
                    'terdeteksi_pada' => $e->detected_at->toIso8601String(),
                ]),
                'riwayat_milestone' => $shipment->trackingEvents->map(fn($ev) => [
                    'tipe_event' => $ev->event_type,
                    'lokasi' => $ev->location_name ?? $ev->location?->name,
                    'keterangan' => $ev->description,
                    'waktu' => $ev->occurred_at->toIso8601String(),
                ]),
            ],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'latestEvent']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->input('status'));
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->input('carrier_id'));
        }

        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', $request->boolean('is_delayed'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        $perPage = min(50, max(1, (int) $request->input('per_page', 15)));
        $shipments = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $shipments,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->user()->canManageShipments()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: Only operators and administrators can create shipments.',
            ], 403);
        }

        $validated = $request->validate([
            'shipment_number' => ['nullable', 'string', 'unique:shipments,shipment_number'],
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_id' => ['required', 'exists:locations,id', 'different:destination_id'],
            'destination_id' => ['required', 'exists:locations,id'],
            'cargo_type' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'numeric', 'min:0.1'],
            'volume' => ['required', 'numeric', 'min:0.01'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['nullable', 'array'],
            'items.*.item_name' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.weight_kg' => ['required', 'numeric'],
            'items.*.volume_cbm' => ['nullable', 'numeric'],
            'items.*.hs_code' => ['nullable', 'string'],
        ]);

        $shipment = $this->shipmentService->createShipment($validated, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment created successfully.',
            'data' => $shipment,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'exceptions',
        ])->find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        // Authorization check
        if ($request->user()->isCustomer() && $shipment->customer_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: You do not have permission to view this shipment.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        if (!$request->user()->canManageShipments()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['nullable', 'string'],
            'estimated_arrival' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        if (isset($validated['status']) && $validated['status'] !== $shipment->current_status) {
            $shipment = $this->shipmentService->updateStatus(
                $shipment,
                $validated['status'],
                $request->input('status_reason', 'Status updated via API'),
                null,
                null,
                null,
                $request->user()
            );
        }

        if (isset($validated['estimated_arrival'])) {
            $shipment = $this->shipmentService->updateEta(
                $shipment,
                $validated['estimated_arrival'],
                $request->input('eta_reason', 'ETA updated via API'),
                $request->user()
            );
        }

        if (isset($validated['notes'])) {
            $shipment->update(['notes' => $validated['notes']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated successfully.',
            'data' => $shipment->fresh(),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: Only administrators can delete shipments.',
            ], 403);
        }

        $shipment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ]);
    }

    public function tracking(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::with('trackingEvents.location')->find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        if ($request->user()->isCustomer() && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment->trackingEvents,
        ]);
    }

    public function storeTracking(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        if (!$request->user()->canManageShipments()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'event_type' => ['required', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:50'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string'],
            'occurred_at' => ['nullable', 'date'],
        ]);

        $event = $this->trackingService->addEvent($shipment, $validated, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Tracking event logged successfully.',
            'data' => $event,
        ], 201);
    }
}

