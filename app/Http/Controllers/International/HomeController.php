<?php

namespace App\Http\Controllers\International;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $tutorCount = TutorProfile::approved()
            ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
            ->count();

        $sessionCount = \App\Models\Booking::completed()->count();

        $avgRating = TutorProfile::approved()
            ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
            ->avg('rating_avg') ?? 0;

        $featuredTutors = TutorProfile::approved()
            ->with([
                'user',
                'subjects',
                'documents' => fn($q) => $q->where('type', 'passport_photo')->where('status', 'approved'),
            ])
            ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
            ->orderByDesc('rating_avg')
            ->take(6)
            ->get();

        return view('international.pages.home', compact('tutorCount', 'sessionCount', 'avgRating', 'featuredTutors'));
    }

    public function tutors(Request $request)
    {
        $search     = $request->query('search', '');
        $subjectId  = $request->query('subject', '');
        $examBoard  = $request->query('exam_board', '');
        $minRating  = $request->query('min_rating', '');
        $maxRate    = $request->query('max_rate', '');
        $minRate    = $request->query('min_rate', '');
        $onlineOnly = $request->boolean('online_only');
        $sort       = $request->query('sort', 'rating_avg');

        $q = TutorProfile::approved()
            ->with([
                'user',
                'subjects',
                'approvedCurricula',
                'documents' => fn($dq) => $dq->where('type', 'passport_photo')->where('status', 'approved'),
            ])
            ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'));

        if ($search)    $q->search($search);
        if ($subjectId) $q->whereHas('subjects', fn($s) => $s->where('subjects.id', $subjectId));
        if ($examBoard) $q->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international')->where('slug', $examBoard));
        if ($minRating) $q->where('rating_avg', '>=', $minRating);
        if ($minRate)   $q->where('hourly_rate', '>=', $minRate);
        if ($maxRate)   $q->where('hourly_rate', '<=', $maxRate);
        if ($onlineOnly) $q->where('is_online', true)->where('online_until', '>', now());

        $q = match ($sort) {
            'price_asc'  => $q->orderBy('hourly_rate'),
            'price_desc' => $q->orderByDesc('hourly_rate'),
            'sessions'   => $q->orderByDesc('total_sessions'),
            default      => $q->orderByDesc('rating_avg'),
        };

        $tutors = $q->paginate(12)->withQueryString();

        $subjects = Subject::whereHas('tutorProfiles', fn($tp) =>
            $tp->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
        )->orderBy('name')->get();

        $curricula = Curriculum::where('track', 'international')->active()->orderBy('sort_order')->get();

        $onlineCount = TutorProfile::where('is_online', true)
            ->where('online_until', '>', now())
            ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
            ->count();

        return view('international.pages.tutors.index', compact(
            'tutors', 'subjects', 'curricula', 'onlineCount',
            'search', 'subjectId', 'examBoard', 'minRating', 'maxRate', 'minRate', 'onlineOnly', 'sort'
        ));
    }

    public function tutorProfile(int $id)
    {
        $tutor = TutorProfile::with([
            'user',
            'subjects',
            'subjects.category',
            'reviews.student',
            'availabilities',
            'approvedCurricula',
            'documents' => fn($q) => $q->where('type', 'passport_photo')->where('status', 'approved'),
        ])->findOrFail($id);

        abort_unless(
            $tutor->approvedCurricula->where('track', 'international')->isNotEmpty(),
            404,
            'Tutor not found in international platform'
        );

        return view('international.pages.tutors.show', compact('tutor'));
    }
}
