<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\BusRoute;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| 1. PASSENGER FACING ROUTES (Used by main script.js)
|--------------------------------------------------------------------------
*/

// Dynamic Dropdowns (From/To)
Route::get('/get-routes', function () {
    try {
        $fromTowns = BusRoute::raw(fn($collection) => $collection->distinct('from'));
        $toTowns = BusRoute::raw(fn($collection) => $collection->distinct('to'));
        return response()->json(['from' => $fromTowns, 'to' => $toTowns]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Bus Grid: Checks taken seats
Route::get('/booked-seats', [BookingController::class, 'getBookedSeats']);

// Booking: Processes the final seat reservation
Route::post('/process-booking', [BookingController::class, 'processBooking']);


/*
|--------------------------------------------------------------------------
| 2. ADMIN MANAGEMENT ROUTES
|--------------------------------------------------------------------------
| Note: In production, these should be wrapped in 'auth:sanctum' middleware
*/

// Admin Auth
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        return response()->json(['success' => true, 'message' => 'Welcome back!']);
    }
    return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
});

// Manifest & Dashboard Data
Route::get('/admin/bookings', [BookingController::class, 'index']); // Use this one!

// Action Routes
Route::post('/verify-payment/{id}', [BookingController::class, 'verifyPayment']);
Route::delete('/delete-booking/{id}', [BookingController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| 3. PAYMENT GATEWAY (M-PESA)
|--------------------------------------------------------------------------
*/
Route::post('/mpesa-stkpush', [MpesaController::class, 'stkPush']);


/*
|--------------------------------------------------------------------------
| 4. GLOBAL CORS & OPTIONS HANDLING
|--------------------------------------------------------------------------
*/
Route::options('{any}', function() {
    return response()->json([], 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE')
        ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With, Authorization, Accept, X-CSRF-TOKEN');
})->where('any', '.*');