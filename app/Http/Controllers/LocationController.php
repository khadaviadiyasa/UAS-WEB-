<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use App\Services\AuditLogService;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLogService,
        protected ExternalApiService $externalApiService
    ) {}

    public function index()
    {
        $locations = Location::withCount(['originShipments', 'destinationShipments'])->orderBy('name')->get();
        return view('locations.index', compact('locations'));
    }

    public function store(StoreLocationRequest $request)
    {
        $location = Location::create($request->validated());

        $this->auditLogService->log(
            'CREATE_LOCATION',
            'Location',
            $location->id,
            null,
            $location->toArray(),
            Auth::user()
        );

        return back()->with('success', "Location '{$location->name}' added successfully.");
    }

    public function update(UpdateLocationRequest $request, Location $location)
    {
        $oldValues = $location->toArray();
        $location->update($request->validated());

        $this->auditLogService->log(
            'UPDATE_LOCATION',
            'Location',
            $location->id,
            $oldValues,
            $location->fresh()->toArray(),
            Auth::user()
        );

        return back()->with('success', "Location '{$location->name}' updated successfully.");
    }

    public function destroy(Location $location)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized: Admin role required.');
        }

        if ($location->originShipments()->exists() || $location->destinationShipments()->exists()) {
            return back()->with('error', "Location '{$location->name}' is referenced by existing shipments and cannot be deleted.");
        }

        $oldValues = $location->toArray();
        $name = $location->name;
        $locationId = $location->id;
        $location->delete();

        $this->auditLogService->log(
            'DELETE_LOCATION',
            'Location',
            $locationId,
            $oldValues,
            null,
            Auth::user()
        );

        return back()->with('success', "Location '{$name}' deleted successfully.");
    }

    public function geocode(Request $request)
    {
        $request->validate([
            'query' => ['required', 'string', 'min:2', 'max:255'],
        ]);

        return response()->json(
            $this->externalApiService->geocode($request->input('query'))
        );
    }
}

