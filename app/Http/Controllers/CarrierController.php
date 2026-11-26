<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarrierRequest;
use App\Http\Requests\UpdateCarrierRequest;
use App\Models\Carrier;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;

class CarrierController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    public function index()
    {
        $carriers = Carrier::withCount('shipments')->orderBy('name')->get();
        return view('carriers.index', compact('carriers'));
    }

    public function store(StoreCarrierRequest $request)
    {
        $carrier = Carrier::create($request->validated());

        $this->auditLogService->log(
            'CREATE_CARRIER',
            'Carrier',
            $carrier->id,
            null,
            $carrier->toArray(),
            Auth::user()
        );

        return back()->with('success', "Carrier '{$carrier->name}' added successfully.");
    }

    public function update(UpdateCarrierRequest $request, Carrier $carrier)
    {
        $oldValues = $carrier->toArray();
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);

        $carrier->update($validated);

        $this->auditLogService->log(
            'UPDATE_CARRIER',
            'Carrier',
            $carrier->id,
            $oldValues,
            $carrier->fresh()->toArray(),
            Auth::user()
        );

        return back()->with('success', "Carrier '{$carrier->name}' updated successfully.");
    }

    public function destroy(Carrier $carrier)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized: Admin role required.');
        }

        if ($carrier->shipments()->exists()) {
            return back()->with('error', "Carrier '{$carrier->name}' is linked to existing shipments and cannot be deleted.");
        }

        $oldValues = $carrier->toArray();
        $name = $carrier->name;
        $carrierId = $carrier->id;
        $carrier->delete();

        $this->auditLogService->log(
            'DELETE_CARRIER',
            'Carrier',
            $carrierId,
            $oldValues,
            null,
            Auth::user()
        );

        return back()->with('success', "Carrier '{$name}' deleted successfully.");
    }
}

