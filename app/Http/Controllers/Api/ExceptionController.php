<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function indexForShipment(Request $request, int $shipmentId): JsonResponse
    {
        $shipment = Shipment::with('exceptions')->find($shipmentId);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        if ($request->user()->isCustomer() && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment->exceptions,
        ]);
    }

    public function store(Request $request, int $shipmentId): JsonResponse
    {
        $shipment = Shipment::find($shipmentId);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        if (!$request->user()->canManageShipments()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'exception_type' => ['required', 'string'],
            'severity' => ['required', 'in:LOW,MEDIUM,HIGH,CRITICAL'],
            'description' => ['required', 'string'],
            'detected_at' => ['nullable', 'date'],
        ]);

        $exception = $this->exceptionService->logException($shipment, $validated, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Exception logged successfully.',
            'data' => $exception,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $exception = ShipmentException::with('shipment')->find($id);
        if (!$exception) {
            return response()->json(['success' => false, 'message' => 'Exception not found.'], 404);
        }

        if (!$request->user()->canManageShipments()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:OPEN,INVESTIGATING,RESOLVED'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $exception = $this->exceptionService->updateStatus(
            $exception,
            $validated['status'],
            $validated['resolution_notes'] ?? null,
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Exception status updated successfully.',
            'data' => $exception,
        ]);
    }
}

