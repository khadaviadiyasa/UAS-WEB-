<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\TrackingEventController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicTrackingController::class, 'index'])->name('home');
Route::post('/track', [PublicTrackingController::class, 'track'])->name('track.search');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create')->middleware('role:admin,operator');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store')->middleware('role:admin,operator');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.destroy')->middleware('role:admin');
    Route::post('/shipments/{shipment}/override', [ShipmentController::class, 'overrideStatus'])->name('shipments.override')->middleware('role:admin');
    Route::patch('/shipments/{shipment}/eta', [ShipmentController::class, 'updateEta'])->name('shipments.update-eta')->middleware('role:admin,operator');

    // Tracking Events
    Route::post('/shipments/{shipment}/tracking', [TrackingEventController::class, 'store'])->name('tracking.store')->middleware('role:admin,operator');

    // Exceptions
    Route::get('/exceptions', [ShipmentExceptionController::class, 'index'])->name('exceptions.index');
    Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])->name('exceptions.store')->middleware('role:admin,operator');
    Route::patch('/exceptions/{exception}', [ShipmentExceptionController::class, 'update'])->name('exceptions.update')->middleware('role:admin,operator');

    // Carriers & Locations
    Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
    Route::post('/carriers', [CarrierController::class, 'store'])->name('carriers.store')->middleware('role:admin');
    Route::put('/carriers/{carrier}', [CarrierController::class, 'update'])->name('carriers.update')->middleware('role:admin');
    Route::delete('/carriers/{carrier}', [CarrierController::class, 'destroy'])->name('carriers.destroy')->middleware('role:admin');

    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store')->middleware('role:admin');
    Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update')->middleware('role:admin');
    Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy')->middleware('role:admin');
    Route::get('/locations/geocode', [LocationController::class, 'geocode'])->name('locations.geocode')->middleware('role:admin');

    // Users Management (Administrator Only)
    Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('role:admin');
    Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('role:admin');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('role:admin');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('role:admin');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Audit Logs (Administrator Only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index')->middleware('role:admin');
});
