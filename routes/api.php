<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ShipmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint Real-time Pelacakan Maritim & Cuaca BMKG Indonesia
Route::get('/lacak/{resi}', [ShipmentController::class, 'lacakRealtime']);
Route::get('/live-map', [\App\Http\Controllers\PublicTrackingController::class, 'liveMap']);

Route::get('/carriers', [CarrierController::class, 'index']);
Route::get('/locations', [LocationController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Protected API Routes (Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Shipments
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store']);
    Route::get('/shipments/{id}', [ShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{id}', [ShipmentController::class, 'update']);
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy']);

    // Tracking
    Route::get('/shipments/{id}/tracking', [ShipmentController::class, 'tracking']);
    Route::post('/shipments/{id}/tracking', [ShipmentController::class, 'storeTracking']);

    // Exceptions
    Route::get('/shipments/{id}/exceptions', [ExceptionController::class, 'indexForShipment']);
    Route::post('/shipments/{id}/exceptions', [ExceptionController::class, 'store']);
    Route::patch('/exceptions/{id}', [ExceptionController::class, 'update']);

    // Resources management
    Route::post('/carriers', [CarrierController::class, 'store']);
    Route::post('/locations', [LocationController::class, 'store']);
    Route::get('/geocode', [\App\Http\Controllers\LocationController::class, 'geocode']);
});
