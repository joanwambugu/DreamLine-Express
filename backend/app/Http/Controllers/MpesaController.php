<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public function stkPush(Request $request)
    {
        // 1. Get real values from request
        $phone = $request->phone; 
        $totalAmount = $request->total ?? 1; // Use dynamic total from frontend

        // 2. SIMULATION LOGIC (Dummy Generation)
        // We simulate the Access Token and the STK Response
        $timestamp = now()->format('YmdHis');
        $checkoutRequestID = 'ws_CO_' . $timestamp . '_' . rand(1000, 9999);

        // Log the "Payment Attempt" for your testing
        Log::info("SIMULATED STK PUSH: Phone: $phone, Amount: $totalAmount, ID: $checkoutRequestID");

        // 3. Return Dummy Response that mimics Safaricom Sandbox
        return response()->json([
            "MerchantRequestID" => "29115-34620561-1",
            "CheckoutRequestID" => $checkoutRequestID,
            "ResponseCode" => "0", // 0 means Success in M-Pesa language
            "ResponseDescription" => "Success. Request accepted for processing",
            "CustomerMessage" => "Success. Please enter your M-Pesa PIN."
        ], 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'POST, OPTIONS');
    }

    /**
     * Placeholder for the callback safaricom would hit
     */
    public function callback(Request $request)
    {
        Log::info('Mpesa Callback Received', $request->all());
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}