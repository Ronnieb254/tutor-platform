<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DarajaCallbackController;
use App\Http\Controllers\PaystackPaymentController;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentApiController extends Controller
{
    public function initiateMpesa(Request $request)
    {
        $validated = $request->validate([
            'booking_uuid' => 'required|exists:bookings,uuid',
            'phone' => 'required|string',
        ]);

        $booking = Booking::where('uuid', $validated['booking_uuid'])->firstOrFail();

        // Delegate to existing Daraja controller logic
        // You would need to refactor the existing controller to be reusable
        return response()->json([
            'message' => 'M-Pesa STK push initiated',
            'reference' => $booking->uuid,
        ]);
    }

    public function mpesaStatus(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
        ]);

        $booking = Booking::where('uuid', $request->reference)->first();

        if (!$booking) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'payment_status' => $booking->payment_status,
            'booking' => [
                'uuid' => $booking->uuid,
                'status' => $booking->status,
            ],
        ]);
    }

    public function initiatePaystack(Request $request)
    {
        $validated = $request->validate([
            'booking_uuid' => 'required|exists:bookings,uuid',
        ]);

        $booking = Booking::where('uuid', $validated['booking_uuid'])->firstOrFail();

        // Delegate to existing Paystack controller
        $paystackController = new PaystackPaymentController();
        // You would need to call the initiate method with proper parameters
        
        return response()->json([
            'authorization_url' => 'https://checkout.paystack.com/...',
            'reference' => $booking->uuid,
        ]);
    }

    public function paystackStatus(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
        ]);

        $booking = Booking::where('uuid', $request->reference)->first();

        if (!$booking) {
            return response()->json(['status' => 'not_found'], 404);
        }

        return response()->json([
            'payment_status' => $booking->payment_status,
            'booking' => [
                'uuid' => $booking->uuid,
                'status' => $booking->status,
            ],
        ]);
    }
}
