<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Shipment::query();

        // Customer sees only their own data
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $totalShipments = (clone $query)->count();
        $inTransitCount = (clone $query)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $query)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $query)->where('is_delayed', true)->count();

        // Exceptions count
        if ($user->isCustomer()) {
            $openExceptionsCount = ShipmentException::whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            })->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        } else {
            $openExceptionsCount = ShipmentException::whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        }

        // Delay Rate & Exception Rate
        $delayRate = $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0;
        $exceptionRate = $totalShipments > 0 ? round(($openExceptionsCount / $totalShipments) * 100, 1) : 0;

        // Shipments by Status for Chart.js
        $statusBreakdown = (clone $query)
            ->select('current_status', DB::raw('count(*) as count'))
            ->groupBy('current_status')
            ->pluck('count', 'current_status')
            ->toArray();

        // Shipments by Carrier for Chart.js
        $carrierBreakdown = (clone $query)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select('carriers.name as carrier_name', DB::raw('count(shipments.id) as count'))
            ->groupBy('carriers.name')
            ->pluck('count', 'carrier_name')
            ->toArray();

        // Urgent delayed shipments
        $urgentDelayed = (clone $query)
            ->with(['carrier', 'origin', 'destination', 'customer'])
            ->where('is_delayed', true)
            ->orderBy('delay_hours', 'desc')
            ->take(5)
            ->get();

        // Recent tracking activity
        if ($user->isCustomer()) {
            $recentEvents = TrackingEvent::whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            })->with(['shipment', 'location'])->latest('occurred_at')->take(6)->get();
        } else {
            $recentEvents = TrackingEvent::with(['shipment', 'location'])->latest('occurred_at')->take(6)->get();
        }

        // Active shipments list for quick table
        $activeShipments = (clone $query)
            ->with(['carrier', 'origin', 'destination'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard.index', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'delayRate',
            'exceptionRate',
            'statusBreakdown',
            'carrierBreakdown',
            'urgentDelayed',
            'recentEvents',
            'activeShipments'
        ));
    }
}

