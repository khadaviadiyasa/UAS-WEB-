<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ShipmentException::with(['shipment.carrier', 'shipment.customer', 'reporter', 'resolver']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }

        if ($request->filled('type')) {
            $query->where('exception_type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        $exceptions = $query->latest('detected_at')->paginate(12)->withQueryString();

        return view('exceptions.index', compact('exceptions'));
    }

    public function store(StoreExceptionRequest $request, Shipment $shipment)
    {
        $this->exceptionService->logException($shipment, $request->validated(), Auth::user());

        return back()->with('success', 'Operational exception logged and customer notified.');
    }

    public function update(UpdateExceptionRequest $request, ShipmentException $exception)
    {
        $validated = $request->validated();

        $this->exceptionService->updateStatus(
            $exception,
            $validated['status'],
            $validated['resolution_notes'] ?? null,
            Auth::user()
        );

        return back()->with('success', "Exception status updated to {$validated['status']}.");
    }
}

