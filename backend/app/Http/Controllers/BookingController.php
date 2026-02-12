<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * GET /api/admin/bookings
     * Returns all bookings for the Admin Dashboard
     */
    public function index() 
    {
        try {
            $bookings = Booking::orderBy('created_at', 'desc')->get();
            return response()->json($bookings);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Dashboard Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * POST /api/process-booking
     * Saves a new passenger booking to MongoDB
     */
    public function processBooking(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'from'        => 'required|string',
                'to'          => 'required|string',
                'date'        => 'required|date',
                'time'        => 'required|string',
                'phone'       => 'required|string',
                'name'        => 'required|string',
                'seats'       => 'required|array',
                'total'       => 'required|numeric',
                'adult_count' => 'required|integer',
                'kid_count'   => 'required|integer',
                'mpesa_code'  => 'required|string|unique:bookings,mpesa_code' 
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => 'Validation Failed', 
                    'details' => $validator->errors()
                ], 422);
            }

            $booking = Booking::create([
                'name'        => strtoupper($request->name),
                'from'        => $request->from,
                'to'          => $request->to,
                'date'        => $request->date,
                'time'        => $request->time,
                'phone'       => $request->phone,
                'seats'       => $request->seats, 
                'total'       => (float) $request->total,
                'adult_count' => (int) $request->adult_count,
                'kid_count'   => (int) $request->kid_count,
                'mpesa_code'  => strtoupper($request->mpesa_code),
                'status'      => 'pending' 
            ]);

            return response()->json([
                'message' => 'Booking Successful', 
                'booking' => $booking
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/booked-seats
     * Fetches only seat numbers for the bus grid
     */
    public function getBookedSeats(Request $request)
    {
        // Ensure parameters exist to prevent unnecessary DB queries
        if (!$request->from || !$request->to || !$request->date) {
            return response()->json([]);
        }

        $bookedSeats = Booking::where('from', $request->from)
            ->where('to', $request->to)
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->pluck('seats') 
            ->flatten()
            ->unique()
            ->values()
            ->toArray();

        return response()->json($bookedSeats);
    }

    /**
     * POST /api/verify-payment/{id}
     */
    public function verifyPayment($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['error' => 'Booking not found'], 404);

        $booking->update(['status' => 'paid']);
        return response()->json(['success' => true, 'message' => 'Payment verified!']);
    }

    /**
     * DELETE /api/delete-booking/{id}
     */
    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['error' => 'Booking not found'], 404);

        $booking->delete();
        return response()->json(['success' => true, 'message' => 'Booking deleted']);
    }
}