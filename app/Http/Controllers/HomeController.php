<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Curriculum;
use App\Models\TutorProfile;
use App\Models\BlogPost;
use App\Models\ExaminerClinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Read curriculum from the middleware-set session (unified by CurriculumVariant middleware).
        $variant = session('curriculum_variant', session('curriculum_track', 'kenyan'));
        if (!in_array($variant, ['kenyan', 'international'])) {
            $variant = 'kenyan';
        }

        // Cache whether the clinics table has curriculum_id — avoids hitting
        // INFORMATION_SCHEMA on every single request.
        $clinicsHasCurriculumId = Cache::remember('schema.examiner_clinics.has_curriculum_id', 3600, function () {
            return \Schema::hasColumn('examiner_clinics', 'curriculum_id');
        });

        // Featured tutors cached per variant for 5 minutes.
        $featuredTutors = Cache::remember("home.featured_tutors.{$variant}", 300, function () use ($variant) {
            return TutorProfile::approved()
                ->with(['user', 'subjects'])
                ->where(fn($q) => $q
                    ->whereHas('approvedCurricula', fn($c) => $c->where('track', $variant))
                    ->orWhereDoesntHave('approvedCurricula')
                )
                ->orderByDesc('rating_avg')
                ->take(6)
                ->get();
        });

        $recentPosts = Cache::remember('home.recent_posts', 300, function () {
            return BlogPost::published()->with('author')->latest('published_at')->take(3)->get();
        });

        // Upcoming clinics — short cache (1 min) since they change more often.
        $upcomingClinics = Cache::remember("home.upcoming_clinics.{$variant}", 60, function () use ($variant, $clinicsHasCurriculumId) {
            return ExaminerClinic::upcoming()
                ->with(['tutor', 'subject'])
                ->when($clinicsHasCurriculumId, fn($q) => $q->where(function ($inner) use ($variant) {
                    $inner->whereHas('curriculum', fn($c) => $c->where('track', $variant))
                          ->orWhereNull('curriculum_id');
                }))
                ->orderBy('scheduled_at')
                ->take(4)
                ->get();
        });

        // Categories — only for Kenyan variant, cached 10 min.
        $categories = $variant === 'kenyan'
            ? Cache::remember('home.categories.kenyan', 600, function () {
                return Category::active()->with(['subjects'])->take(8)->get();
              })
            : [];

        $viewName = $variant === 'international' ? 'pages.home-international' : 'pages.home';

        return view($viewName, compact('categories', 'featuredTutors', 'recentPosts', 'upcomingClinics', 'variant'));
    }

    /**
     * How It Works page — uses a controller method (not a closure)
     * so that route:cache doesn't break.
     */
    public function howItWorks(Request $request)
    {
        $variant = $request->query('variant') ?: (session('curriculum_variant') ?? 'kenyan');
        return view('pages.how-it-works', compact('variant'));
    }

    public function tutors(Request $request)
    {
        // Get curriculum from query or localStorage
        $variant = $request->query('variant') ?: (session('curriculum_variant') ?? 'kenyan');
        $curriculum = $request->query('curriculum', $variant);

        // Store preferences in session
        if ($request->has('curriculum')) {
            session(['curriculum_variant' => $curriculum]);
        }

        return view('pages.tutors.index', compact('variant', 'curriculum'));
    }

    public function tutorProfile(int $id)
    {
        $track = session('curriculum_variant') ?? session('curriculum_track') ?? 'kenyan';
        $tutor = TutorProfile::with([
            'user',
            'subjects' => fn($q) => $q->where('is_active', true)
                ->where(fn($s) => $s->whereHas('curriculum', fn($c) => $c->where('track', $track))
                                   ->orWhereNull('curriculum_id')),
            'subjects.category',
            'reviews.student',
            'availabilities',
            'documents' => fn($q) => $q->where('type', 'passport_photo')->where('status', 'approved'),
        ])->findOrFail($id);
        return view('pages.tutors.show', compact('tutor'));
    }

    public function tutorProfileBySlug(string $slug)
    {
        // Convert slug back: "ms-fatuma-abdi" → search by words
        $words = array_filter(explode('-', $slug), fn($w) => strlen($w) > 2);
        $query = \App\Models\User::where('role', 'tutor');
        foreach ($words as $word) {
            $query->where('name', 'like', "%{$word}%");
        }
        $user = $query->first();

        if (!$user) {
            abort(404, 'Tutor not found');
        }

        $tutor = TutorProfile::where('user_id', $user->id)
            ->with(['user', 'subjects.category', 'reviews.student', 'availabilities'])
            ->firstOrFail();

        // Redirect to canonical ID-based URL
        return redirect()->route('tutors.show', $tutor->id);
    }

    public function dashboard()
    {
        $user = auth()->user();
        if ($user->isAdmin())  return redirect()->route('admin.dashboard');
        if ($user->isTutor())  return redirect()->route('tutor.dashboard');
        return redirect()->route('student.dashboard');
    }
}
