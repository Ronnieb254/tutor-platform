<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Http\Resources\TutorProfileResource;
use App\Models\TutorProfile;
use Illuminate\Http\Request;

class TutorListController extends Controller
{
    public function index(Request $request)
    {
        $query = TutorProfile::with(['user', 'subjects'])
            ->where('approval_status', 'approved')
            ->where('is_verified', true);

        // Filter by subject
        if ($request->has('subject_id')) {
            $query->whereHas('subjects', function ($q) use ($request) {
                $q->where('subjects.id', $request->subject_id);
            });
        }

        // Filter by curriculum
        if ($request->has('curriculum')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('curriculum', $request->curriculum);
            });
        }

        // Filter by hourly rate
        if ($request->has('price_min')) {
            $query->where('hourly_rate', '>=', $request->price_min);
        }
        if ($request->has('price_max')) {
            $query->where('hourly_rate', '<=', $request->price_max);
        }

        // Filter by minimum rating
        if ($request->has('rating_min')) {
            $query->where('rating_avg', '>=', $request->rating_min);
        }

        // Search by name
        if ($request->has('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'rating_avg');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tutors = $query->paginate($request->get('per_page', 15));

        return TutorProfileResource::collection($tutors);
    }

    public function show($id)
    {
        $tutor = TutorProfile::with(['user', 'subjects', 'availability'])
            ->where('approval_status', 'approved')
            ->findOrFail($id);

        return new TutorProfileResource($tutor);
    }

    public function availability($id)
    {
        $tutor = TutorProfile::findOrFail($id);
        $availability = $tutor->availability ?? [];

        return response()->json([
            'availability' => $availability,
        ]);
    }

    public function reviews($id)
    {
        $tutor = TutorProfile::findOrFail($id);
        
        $reviews = $tutor->reviews()
            ->with('student')
            ->where('is_visible', true)
            ->latest()
            ->paginate(10);

        return ReviewResource::collection($reviews);
    }
}
