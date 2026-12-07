<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Review;
use App\Models\TutorProfile;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = Booking::with(['student', 'tutor', 'subject']);

        if ($user->role === 'student' || $user->role === 'parent') {
            $query->where('student_id', $user->id);
        } elseif ($user->role === 'tutor') {
            $query->where('tutor_id', $user->id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $bookings = $query->latest('scheduled_at')->paginate(20);

        return BookingResource::collection($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tutor_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'scheduled_at' => 'required|date|after:now',
            'duration' => 'required|integer|in:30,60,90,120',
            'notes' => 'nullable|string|max:1000',
        ]);

        $tutor = TutorProfile::where('user_id', $validated['tutor_id'])->firstOrFail();

        // Calculate amount
        $hours = $validated['duration'] / 60;
        $amount = $tutor->hourly_rate * $hours;
        $platformFee = $amount * 0.15; // 15% platform fee
        $tutorEarnings = $amount - $platformFee;

        $booking = Booking::create([
            'uuid' => Str::uuid(),
            'student_id' => $request->user()->id,
            'tutor_id' => $validated['tutor_id'],
            'subject_id' => $validated['subject_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'duration' => $validated['duration'],
            'notes' => $validated['notes'],
            'status' => 'pending',
            'payment_status' => 'pending',
            'amount' => $amount,
            'platform_fee' => $platformFee,
            'tutor_earnings' => $tutorEarnings,
        ]);

        return new BookingResource($booking->load(['student', 'tutor', 'subject']));
    }

    public function show(Request $request, $uuid)
    {
        $user = $request->user();
        
        $booking = Booking::with(['student', 'tutor', 'subject', 'review'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        // Authorization check
        if ($user->id !== $booking->student_id && $user->id !== $booking->tutor_id) {
            abort(403, 'Unauthorized');
        }

        return new BookingResource($booking);
    }

    public function cancel(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)->firstOrFail();
        $user = $request->user();

        // Authorization check
        if ($user->id !== $booking->student_id && $user->id !== $booking->tutor_id) {
            abort(403, 'Unauthorized');
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            throw ValidationException::withMessages([
                'booking' => ['This booking cannot be cancelled.'],
            ]);
        }

        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $request->reason,
        ]);

        return new BookingResource($booking->fresh());
    }

    public function confirm(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)->firstOrFail();
        
        if ($request->user()->id !== $booking->tutor_id) {
            abort(403, 'Only the tutor can confirm bookings.');
        }

        if ($booking->status !== 'pending') {
            throw ValidationException::withMessages([
                'booking' => ['This booking cannot be confirmed.'],
            ]);
        }

        $booking->update(['status' => 'confirmed']);

        return new BookingResource($booking->fresh());
    }

    public function complete(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)->firstOrFail();
        $user = $request->user();

        if ($user->id !== $booking->tutor_id) {
            abort(403, 'Only the tutor can complete bookings.');
        }

        if ($booking->status !== 'in_progress') {
            throw ValidationException::withMessages([
                'booking' => ['This booking cannot be completed.'],
            ]);
        }

        $booking->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return new BookingResource($booking->fresh());
    }

    public function review(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)->firstOrFail();
        
        if ($request->user()->id !== $booking->student_id) {
            abort(403, 'Only students can leave reviews.');
        }

        if ($booking->status !== 'completed') {
            throw ValidationException::withMessages([
                'booking' => ['You can only review completed sessions.'],
            ]);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review = Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'student_id' => $booking->student_id,
                'tutor_id' => $booking->tutor_id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'is_visible' => true,
            ]
        );

        // Update tutor rating average
        $tutorProfile = TutorProfile::where('user_id', $booking->tutor_id)->first();
        if ($tutorProfile) {
            $avgRating = Review::where('tutor_id', $booking->tutor_id)
                ->where('is_visible', true)
                ->avg('rating');
            $totalReviews = Review::where('tutor_id', $booking->tutor_id)
                ->where('is_visible', true)
                ->count();
                
            $tutorProfile->update([
                'rating_avg' => round($avgRating, 2),
                'total_reviews' => $totalReviews,
            ]);
        }

        return response()->json([
            'message' => 'Review submitted successfully.',
        ]);
    }

    public function getMeetingToken(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)->firstOrFail();
        $user = $request->user();

        // Authorization check
        if ($user->id !== $booking->student_id && $user->id !== $booking->tutor_id) {
            abort(403, 'Unauthorized');
        }

        if ($booking->payment_status !== 'paid') {
            throw ValidationException::withMessages([
                'booking' => ['Payment required to join the meeting.'],
            ]);
        }

        // Generate Jitsi JWT
        $roomName = 'booking-' . $booking->uuid;
        $jitsiSecret = env('JITSI_SECRET', 'your-jitsi-secret');
        $jitsiAppId = env('JITSI_APP_ID', 'mwalimu');

        $payload = [
            'iss' => $jitsiAppId,
            'aud' => $jitsiAppId,
            'sub' => env('JITSI_DOMAIN', 'meet.jit.si'),
            'room' => $roomName,
            'context' => [
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                ],
            ],
            'moderator' => $user->id === $booking->tutor_id,
            'exp' => time() + 7200, // 2 hours
        ];

        $token = JWT::encode($payload, $jitsiSecret, 'HS256');

        return response()->json([
            'token' => $token,
            'room_name' => $roomName,
            'domain' => env('JITSI_DOMAIN', 'meet.jit.si'),
        ]);
    }
}
