<?php

namespace App\Http\Controllers;

use App\Services\RealTimeBookingService;
use App\Models\Booking;
use App\Models\TutorProfile;
use Illuminate\Http\Request;

class RealTimeBookingController extends Controller
{
    protected $bookingService;

    public function __construct(RealTimeBookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Tutor: Go online
     */
    public function goOnline(Request $request)
    {
        $request->validate([
            'duration' => 'required|integer|in:30,60,120,180', // 30min, 1hr, 2hr, 3hr
        ]);

        $tutor = auth()->user()->tutorProfile;
        
        if (!$tutor) {
            return back()->with('error', 'Tutor profile not found.');
        }

        $success = $this->bookingService->goOnline($tutor, $request->duration);

        if ($success) {
            return back()->with('success', "You're now online for {$request->duration} minutes!");
        }

        return back()->with('error', 'Failed to go online. Please try again.');
    }

    /**
     * Tutor: Go offline
     */
    public function goOffline()
    {
        $tutor = auth()->user()->tutorProfile;
        
        if (!$tutor) {
            return back()->with('error', 'Tutor profile not found.');
        }

        $success = $this->bookingService->goOffline($tutor);

        if ($success) {
            return back()->with('success', "You're now offline.");
        }

        return back()->with('error', 'Failed to go offline. Please try again.');
    }

    /**
     * Tutor: Extend online time
     */
    public function extendOnlineTime(Request $request)
    {
        $request->validate([
            'additional_minutes' => 'integer|min:15|max:180',
        ]);

        $tutor = auth()->user()->tutorProfile;
        
        if (!$tutor) {
            return response()->json(['success' => false, 'message' => 'Tutor profile not found.']);
        }

        $minutes = $request->input('additional_minutes', 30);
        $success = $this->bookingService->extendOnlineTime($tutor, $minutes);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => "Extended for {$minutes} more minutes",
                'online_until' => $tutor->fresh()->online_until,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Failed to extend time.']);
    }

    /**
     * Tutor: Check if needs extension prompt
     */
    public function checkExtensionNeeded()
    {
        $tutor = auth()->user()->tutorProfile;
        
        if (!$tutor) {
            return response()->json(['needs_prompt' => false]);
        }

        $needsPrompt = $this->bookingService->needsExtensionPrompt($tutor);
        $minutesRemaining = $tutor->online_until 
            ? now()->diffInMinutes($tutor->online_until, false)
            : 0;

        return response()->json([
            'needs_prompt' => $needsPrompt,
            'minutes_remaining' => max(0, $minutesRemaining),
            'online_until' => $tutor->online_until,
        ]);
    }

    /**
     * Student: View online tutors
     */
    public function viewOnlineTutors(Request $request)
    {
        $subjectId = $request->input('subject_id');
        $tutors = $this->bookingService->getOnlineTutors($subjectId);

        return view('pages.online-tutors', compact('tutors', 'subjectId'));
    }

    /**
     * Student: Request instant booking
     */
    public function requestInstantBooking(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'scheduled_at' => 'required|date|after:now',
            'duration' => 'required|integer|in:20,40,60',
        ]);

        $booking = $this->bookingService->createBookingRequest([
            'student_id' => auth()->id(),
            'subject_id' => $request->subject_id,
            'scheduled_at' => $request->scheduled_at,
            'duration' => $request->duration,
        ]);

        if (!$booking) {
            return back()->with('error', 'No tutors are currently available. Please try again later.');
        }

        return redirect()->route('bookings.waiting', $booking->id)
            ->with('success', 'Request sent! Waiting for tutor confirmation...');
    }

    /**
     * Student: Waiting for tutor response page
     */
    public function waitingForResponse(Booking $booking)
    {
        // Check authorization
        if ($booking->student_id !== auth()->id()) {
            abort(403);
        }

        return view('pages.bookings.waiting', compact('booking'));
    }

    /**
     * Student: Check booking status (AJAX)
     */
    public function checkBookingStatus(Booking $booking)
    {
        // Check authorization
        if ($booking->student_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'status' => $booking->status,
            'tutor' => $booking->status === 'confirmed' ? [
                'name' => $booking->tutor->name,
                'photo' => null, // Add tutor photo URL
            ] : null,
            'attempt_number' => $booking->attempt_number,
            'deadline' => $booking->tutor_response_deadline,
        ]);
    }

    /**
     * Tutor: Accept booking request
     */
    public function acceptBooking(Booking $booking)
    {
        // Check authorization
        if ($booking->tutor_id !== auth()->id()) {
            abort(403);
        }

        $result = $this->bookingService->acceptBooking($booking, auth()->id());

        if ($result['success']) {
            return redirect()->route('tutor.dashboard')
                ->with('success', 'Booking confirmed! The session will start soon.');
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Tutor: Decline booking request
     */
    public function declineBooking(Request $request, Booking $booking)
    {
        // Check authorization
        if ($booking->tutor_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        $success = $this->bookingService->declineBooking(
            $booking,
            auth()->id(),
            $request->input('reason')
        );

        if ($success) {
            return redirect()->route('tutor.dashboard')
                ->with('success', 'Booking declined. It has been sent to another tutor.');
        }

        return back()->with('error', 'Failed to decline booking.');
    }

    /**
     * API: Get tutor online status
     */
    public function getTutorOnlineStatus()
    {
        $tutor = auth()->user()->tutorProfile;
        
        if (!$tutor) {
            return response()->json(['is_online' => false]);
        }

        // Check if truly online (flag + not expired)
        $isTrulyOnline = $tutor->is_online && 
            (!$tutor->online_until || $tutor->online_until > now());

        return response()->json([
            'is_online' => $isTrulyOnline,
            'online_until' => $tutor->online_until,
            'minutes_remaining' => $tutor->online_until 
                ? now()->diffInMinutes($tutor->online_until, false)
                : 0,
        ]);
    }
}
