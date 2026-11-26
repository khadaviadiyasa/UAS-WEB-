<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    public function index(): JsonResponse
    {
        $locations = Location::orderBy('name')->get();
        return response()->json(['success' => true, 'data' => $locations]);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Forbidden: Admin access required.'], 403);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:locations,code'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:PORT,AIRPORT,WAREHOUSE,HUB'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $location = Location::create($validated);

        $this->auditLogService->log(
            'API_CREATE_LOCATION',
            'Location',
            $location->id,
            null,
            $location->toArray(),
            $request->user()
        );

        return response()->json(['success' => true, 'message' => 'Location created.', 'data' => $location], 201);
    }
}

