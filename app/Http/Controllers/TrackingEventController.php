<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrackingEventRequest;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Support\Facades\Auth;

class TrackingEventController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService
    ) {}

    public function store(StoreTrackingEventRequest $request, Shipment $shipment)
    {
        $this->trackingService->addEvent($shipment, $request->validated(), Auth::user());

        return back()->with('success', 'Tracking event successfully logged to timeline.');
    }
}

