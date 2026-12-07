<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupSessionResource;
use App\Models\GroupSession;
use App\Models\GroupSessionEnrollment;
use App\Models\GroupSessionSuggestion;
use Illuminate\Http\Request;

class GroupSessionApiController extends Controller
{
    public function index(Request $request)
    {
        $query = GroupSession::with(['tutor', 'subject'])
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>=', now());

        if ($request->has('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $sessions = $query->latest('scheduled_at')->paginate(15);

        return GroupSessionResource::collection($sessions);
    }

    public function show($id)
    {
        $session = GroupSession::with(['tutor', 'subject', 'enrollments'])
            ->findOrFail($id);

        return new GroupSessionResource($session);
    }

    public function enroll(Request $request, $id)
    {
        $session = GroupSession::findOrFail($id);
        $user = $request->user();

        if ($session->enrolled_count >= $session->max_students) {
            return response()->json([
                'message' => 'Session is full',
            ], 422);
        }

        $existing = GroupSessionEnrollment::where('group_session_id', $id)
            ->where('student_id', $user->id)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Already enrolled',
            ], 422);
        }

        GroupSessionEnrollment::create([
            'group_session_id' => $id,
            'student_id' => $user->id,
            'payment_status' => 'pending',
            'amount' => $session->price_per_student,
        ]);

        $session->increment('enrolled_count');

        return response()->json([
            'message' => 'Enrolled successfully',
        ]);
    }

    public function suggestions($id)
    {
        $suggestions = GroupSessionSuggestion::with('subject')
            ->where('group_session_id', $id)
            ->withCount('votes')
            ->orderByDesc('votes_count')
            ->get();

        return response()->json($suggestions);
    }

    public function storeSuggestion(Request $request, $id)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'topic' => 'required|string|max:255',
        ]);

        $suggestion = GroupSessionSuggestion::create([
            'group_session_id' => $id,
            'user_id' => $request->user()->id,
            'subject_id' => $validated['subject_id'],
            'topic' => $validated['topic'],
        ]);

        return response()->json($suggestion, 201);
    }

    public function voteSuggestion(Request $request, $id, $suggestionId)
    {
        $suggestion = GroupSessionSuggestion::findOrFail($suggestionId);
        $user = $request->user();

        // Toggle vote
        $existing = $suggestion->votes()->where('user_id', $user->id)->first();
        
        if ($existing) {
            $existing->delete();
            return response()->json(['message' => 'Vote removed']);
        }

        $suggestion->votes()->create(['user_id' => $user->id]);
        return response()->json(['message' => 'Voted successfully']);
    }
}
