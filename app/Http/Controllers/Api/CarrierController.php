<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    public function index(): JsonResponse
    {
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        return response()->json(['success' => true, 'data' => $carriers]);
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Forbidden: Admin access required.'], 403);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:carriers,code'],
            'name' => ['required', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
        ]);

        $carrier = Carrier::create($validated);

        $this->auditLogService->log(
            'API_CREATE_CARRIER',
            'Carrier',
            $carrier->id,
            null,
            $carrier->toArray(),
            $request->user()
        );

        return response()->json(['success' => true, 'message' => 'Carrier created.', 'data' => $carrier], 201);
    }
}

