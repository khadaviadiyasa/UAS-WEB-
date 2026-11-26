<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Shipment;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;

class PublicTrackingController extends Controller
{
    public function __construct(
        protected ExternalApiService $externalApiService
    ) {}

    public function index()
    {
        $locations = Location::orderBy('name')->get();
        $activeShipments = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents'])
            ->latest()
            ->get();

        return view('tracking.public', compact('locations', 'activeShipments'));
    }

    /**
     * Live JSON endpoint for real-time map polling.
     */
    public function liveMap()
    {
        $shipments = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents' => function ($q) {
            $q->orderBy('occurred_at', 'asc');
        }])->latest()->get();

        return response()->json([
            'timestamp' => now()->toIso8601String(),
            'shipments' => $shipments,
        ]);
    }

    public function track(Request $request)
    {
        $request->validate([
            'number' => ['required', 'string'],
        ]);

        $shipmentNumber = trim($request->input('number'));

        $shipment = Shipment::with([
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'exceptions' => function ($q) {
                $q->whereIn('status', ['OPEN', 'INVESTIGATING']);
            },
        ])->where('shipment_number', $shipmentNumber)->first();

        if (!$shipment) {
            return back()->with('error', "No shipment found matching tracking number '{$shipmentNumber}'. Please check and try again.")
                ->withInput();
        }

        $latestEventWithCoords = $shipment->trackingEvents->last(function ($ev) {
            return !is_null($ev->latitude) && !is_null($ev->longitude);
        });

        $currentLat = $latestEventWithCoords?->latitude ?? $shipment->origin->latitude;
        $currentLng = $latestEventWithCoords?->longitude ?? $shipment->origin->longitude;
        $currentLocationName = $latestEventWithCoords?->location_name ?? $latestEventWithCoords?->location?->name ?? $shipment->origin->name;

        // Destination weather
        $destinationWeather = $this->externalApiService->getWeather(
            $shipment->destination->latitude,
            $shipment->destination->longitude
        );

        return view('tracking.public-result', compact(
            'shipment',
            'currentLat',
            'currentLng',
            'currentLocationName',
            'destinationWeather'
        ));
    }
}

