<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ExternalApiService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected ExternalApiService $externalApiService
    ) {}

    public function index(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $shipments = $this->shipmentService->buildFilteredQuery(
            $request,
            Auth::user(),
            ['customer', 'carrier', 'origin', 'destination', 'latestEvent', 'openExceptions']
        )->paginate(10)->withQueryString();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    public function create()
    {
        $this->authorizeManage();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(StoreShipmentRequest $request)
    {
        $shipment = $this->shipmentService->createShipment($request->validated(), Auth::user());

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Shipment #{$shipment->shipment_number} created successfully.");
    }

    public function show(Shipment $shipment)
    {
        // Customer authorization: must own shipment
        if (Auth::user()->isCustomer() && $shipment->customer_id !== Auth::id()) {
            abort(403, 'Unauthorized access: You can only view your own shipments.');
        }

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.reporter',
            'exceptions.resolver',
        ]);

        // Get latest location coordinate (from latest event if available, else origin)
        $latestEventWithCoords = $shipment->trackingEvents->last(function ($ev) {
            return !is_null($ev->latitude) && !is_null($ev->longitude);
        });

        $currentLat = $latestEventWithCoords?->latitude ?? $shipment->origin->latitude;
        $currentLng = $latestEventWithCoords?->longitude ?? $shipment->origin->longitude;
        $currentLocationName = $latestEventWithCoords?->location_name ?? $latestEventWithCoords?->location?->name ?? $shipment->origin->name;

        // Fetch live weather data via External API for destination port
        $destinationWeather = $this->externalApiService->getWeather(
            $shipment->destination->latitude,
            $shipment->destination->longitude
        );

        $locations = Location::orderBy('name')->get();

        return view('shipments.show', compact(
            'shipment',
            'currentLat',
            'currentLng',
            'currentLocationName',
            'destinationWeather',
            'locations'
        ));
    }

    public function updateEta(Request $request, Shipment $shipment)
    {
        $this->authorizeManage();

        $validated = $request->validate([
            'estimated_arrival' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->shipmentService->updateEta(
            $shipment,
            $validated['estimated_arrival'],
            $validated['reason'] ?? null,
            Auth::user()
        );

        return back()->with('success', 'ETA updated and delay analysis recalculated successfully.');
    }

    public function destroy(Shipment $shipment)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can delete shipments.');
        }

        $number = $this->shipmentService->deleteShipment($shipment, Auth::user());

        return redirect()->route('shipments.index')
            ->with('success', "Shipment #{$number} has been deleted.");
    }

    public function overrideStatus(Request $request, Shipment $shipment)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can override terminal shipment statuses.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $this->shipmentService->adminOverrideStatus(
            $shipment,
            $validated['status'],
            $validated['reason'],
            Auth::user()
        );

        return back()->with('success', "Admin override applied: status changed to {$validated['status']}.");
    }

    protected function authorizeManage(): void
    {
        if (!Auth::user()->canManageShipments()) {
            abort(403, 'Unauthorized action: Logistics operator or Administrator role required.');
        }
    }
}

