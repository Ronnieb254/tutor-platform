<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Request;

class SessionApiController extends Controller
{
    public function upcoming(Request $request)
    {
        $user = $request->user();
        
        $query = Booking::with(['student', 'tutor', 'subject'])
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->where('scheduled_at', '>=', now());

        if ($user->role === 'student' || $user->role === 'parent') {
            $query->where('student_id', $user->id);
        } elseif ($user->role === 'tutor') {
            $query->where('tutor_id', $user->id);
        }

        $sessions = $query->orderBy('scheduled_at', 'asc')->get();

        return BookingResource::collection($sessions);
    }

    public function history(Request $request)
    {
        $user = $request->user();
        
        $query = Booking::with(['student', 'tutor', 'subject', 'review'])
            ->whereIn('status', ['completed', 'cancelled'])
            ->orWhere('scheduled_at', '<', now());

        if ($user->role === 'student' || $user->role === 'parent') {
            $query->where('student_id', $user->id);
        } elseif ($user->role === 'tutor') {
            $query->where('tutor_id', $user->id);
        }

        $sessions = $query->orderBy('scheduled_at', 'desc')->paginate(20);

        return BookingResource::collection($sessions);
    }
}
