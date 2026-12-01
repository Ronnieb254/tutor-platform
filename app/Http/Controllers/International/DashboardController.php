<?php

namespace App\Http\Controllers\International;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Message;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function student()
    {
        $user = Auth::user();

        $upcomingBookings = Booking::where('student_id', $user->id)
            ->upcoming()
            ->with(['tutor', 'subject'])
            ->orderBy('scheduled_at')
            ->get();

        $pastBookings = Booking::where('student_id', $user->id)
            ->history()
            ->with(['tutor', 'subject', 'review'])
            ->latest('scheduled_at')
            ->take(50)
            ->get();

        $unreadMessages = Message::where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->count();

        $unreadNotifs = $user->unreadNotifications()->count();

        $totalSessions = Booking::where('student_id', $user->id)
            ->completed()
            ->count();

        $pendingCount = Booking::where('student_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $totalSpent = Payment::where('user_id', $user->id)
            ->where('status', 'success')
            ->sum('amount');

        $spentThisMonth = Payment::where('user_id', $user->id)
            ->where('status', 'success')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $wishlistCount = $user->wishlist()->count();

        $wishlist = $user->wishlist()->with(['user', 'subjects'])->get();

        $notifications = $user->notifications()->latest()->paginate(20);

        return view('international.pages.dashboard.student', compact(
            'user',
            'upcomingBookings',
            'pastBookings',
            'unreadMessages',
            'unreadNotifs',
            'totalSessions',
            'pendingCount',
            'totalSpent',
            'spentThisMonth',
            'wishlistCount',
            'wishlist',
            'notifications'
        ));
    }

    public function tutor()
    {
        $user    = Auth::user();
        $profile = $user->tutorProfile;

        $upcomingSessions = Booking::where('tutor_id', $user->id)
            ->upcoming()
            ->with(['student', 'subject'])
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        $pendingBookings = Booking::where('tutor_id', $user->id)
            ->where('status', 'pending')
            ->with(['student', 'subject'])
            ->orderBy('scheduled_at')
            ->get();

        $unreadMessages = Message::where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->count();

        $totalSessions = Booking::where('tutor_id', $user->id)
            ->completed()
            ->count();

        $earningsThisMonth = Booking::where('tutor_id', $user->id)
            ->where('status', 'completed')
            ->whereMonth('completed_at', now()->month)
            ->whereYear('completed_at', now()->year)
            ->sum('tutor_earning');

        $avgRating = $user->reviewsReceived()->avg('rating') ?? 0;

        $paymentHistory = Booking::where('tutor_id', $user->id)
            ->where('status', 'completed')
            ->with(['student', 'subject'])
            ->orderByDesc('completed_at')
            ->limit(10)
            ->get();

        $earningsService  = new \App\Services\EarningsService();
        $allEarnings      = $earningsService->calculateTutorEarnings($user);
        $recentEarnings   = $earningsService->getRecentEarnings($user);
        $earnings         = array_merge($allEarnings, $recentEarnings);

        $isApproved        = $profile?->is_approved ?? false;
        $verificationStatus = $profile?->getVerificationStatusAttribute() ?? 'no_documents';

        $docs           = $profile?->documents ?? collect();
        $requiredTypes  = ['national_id', 'tsc_certificate', 'degree_certificate', 'passport_photo'];
        $uploadedTypes  = $docs->pluck('type')->toArray();
        $missingDocs    = array_diff($requiredTypes, $uploadedTypes);
        $missingCount   = count($missingDocs);
        $missingNames   = array_map(fn($t) => ucwords(str_replace('_', ' ', $t)), $missingDocs);

        $tutorSubjects     = $profile?->subjects ?? collect();
        $needsSubjectsBadge = $tutorSubjects->isEmpty();

        $upcoming = Booking::where('tutor_id', $user->id)
            ->upcoming()
            ->with(['student', 'subject'])
            ->orderBy('scheduled_at')
            ->get();

        $unreadNotifs = $user->unreadNotifications()->count();

        $categories = Category::with(['subjects' => fn($q) => $q->where('is_active', true)
            ->where(fn($s) => $s->whereHas('curriculum', fn($c) => $c->where('track', 'international'))
                               ->orWhereNull('curriculum_id'))
        ])->get()->filter(fn($cat) => $cat->subjects->isNotEmpty())->values();

        $upcomingGroupSessions = \App\Models\ExaminerClinic::where('tutor_id', $user->id)
            ->where('is_group_session', true)
            ->where('status', '!=', 'cancelled')
            ->where('scheduled_at', '>', now())
            ->withCount('enrollments as enrolled_count')
            ->orderBy('scheduled_at')
            ->get();

        $upcomingClinics = \App\Models\ExaminerClinic::where('tutor_id', $user->id)
            ->where('is_group_session', false)
            ->where('status', '!=', 'cancelled')
            ->where('scheduled_at', '>', now())
            ->withCount('enrollments as enrolled_count')
            ->orderBy('scheduled_at')
            ->get();

        $upcomingGroupSessionsCount = $upcomingGroupSessions->count();
        $upcomingClinicsCount       = $upcomingClinics->count();

        return view('international.pages.dashboard.tutor', compact(
            'user',
            'profile',
            'isApproved',
            'verificationStatus',
            'missingCount',
            'missingNames',
            'needsSubjectsBadge',
            'upcomingSessions',
            'pendingBookings',
            'unreadMessages',
            'totalSessions',
            'earningsThisMonth',
            'avgRating',
            'paymentHistory',
            'upcoming',
            'unreadNotifs',
            'earnings',
            'categories',
            'upcomingGroupSessions',
            'upcomingClinics',
            'upcomingGroupSessionsCount',
            'upcomingClinicsCount'
        ));
    }

    public function updateRate(Request $request)
    {
        $validated = $request->validate([
            'hourly_rate' => 'required|numeric|min:5|max:999',
        ]);

        $profile = auth()->user()->tutorProfile;
        abort_unless($profile, 403, 'No tutor profile found');

        $profile->update(['hourly_rate' => $validated['hourly_rate']]);

        return back()->with('success', 'Your hourly rate has been updated to $' . number_format($validated['hourly_rate'], 2));
    }
}
