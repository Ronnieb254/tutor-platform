# Implementation Plan — Mwalimu Global (International Curriculum Frontend)

## Codebase findings

| Concern | Finding |
|---|---|
| Go-online routes | `tutor.go-online` and `tutor.go-offline` are registered in `routes/real-time-booking-routes.php` under `middleware('auth')->middleware('role:tutor')->prefix('tutor')->name('tutor.')`. They are POST routes, safe to reuse from the intl tutor dashboard form. |
| `hourly_rate` | Cast as `decimal:2` on `TutorProfile`, already in `$fillable`. No migration needed. |
| Middleware chain | `CurriculumVariant` and `EnsureTutorContractAccepted` are **global** (registered in `bootstrap/app.php` via `$middleware->append()`). Every `intl.*` route will pass through them automatically. `EnsureTutorContractAccepted` only acts on role=tutor and only blocks non-contract routes — it will allow `intl.*` routes freely (they are not in the blocked list, but tutors must have accepted the contract before accessing any post-contract route — this is acceptable). |
| `CurriculumVariant` middleware | Shares `$curriculum_variant`, `$isInternational`, `$isKenyan`, `$curriculumTrack` with every view automatically. |
| Existing `home-international.blade.php` | A single standalone page. The intl platform replaces/extends it with a full set of views under `resources/views/international/`. The existing page is **not deleted** — it still serves `/` when session variant = international. |
| Tutors query pattern | `HomeController::tutors()` does not query DB — it just passes the variant to the view which runs queries inline. `HomeController::tutorProfile()` queries the DB. The `International\HomeController` will follow the same pattern but filter to `track='international'`. |
| `approvedCurricula()` | Defined on `TutorProfile` as `$this->curricula()->wherePivot('verification_status', 'approved')`. Use `whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))` for the intl tutors filter. |
| Booking flow | Bookings use the existing `BookingController`. The intl tutor dashboard uses existing booking routes. No new booking controller needed. |
| `EarningsService` | Exists at `app/Services/EarningsService.php` with `calculateTutorEarnings()` and `getRecentEarnings()`. The intl tutor dashboard will use it. |
| No existing `International\` controllers | `app/Http/Controllers/International/` does not exist — create it. |
| No existing intl views | `resources/views/international/` does not exist — create it. |
| Design system decision | Each intl view is a **standalone `<!DOCTYPE html>` page** (same pattern as `home-international.blade.php`, tutor dashboard, student dashboard — none use `@extends`). They `@include` their own partials from `international.partials.*`. |
| Dashboard sidebar colour | `--navy: #1A2D3D` for the intl sidebar (not `#111C16` used in Kenyan dashboard). |

---

## Creation order

The plan is ordered by dependency:
1. Partials (head, nav, footer) — required by all pages.
2. Controllers — provide data to views.
3. Routes — wire controllers to URLs.
4. Public pages (home, tutors index, tutor profile, how-it-works) — no auth needed.
5. Dashboard pages (student, tutor) — depend on auth routes and controllers.

---

## Plan

- [ ] 1. Create `resources/views/international/partials/head.blade.php`

  Standalone `<head>` partial (no `<!DOCTYPE>` — just everything inside `<head>`). Contains:
  - `<meta charset>`, viewport, CSRF meta, favicon
  - Google Fonts: `Inter` (body) and `Playfair Display` (headings) — not Fraunces/DM Sans (those are Kenyan theme)
  - Font Awesome 6.5 CDN link
  - AlpineJS 3 CDN script (defer)
  - `<title>{{ $pageTitle ?? 'Mwalimu Global' }}</title>`
  - Full `:root` CSS variables block:
    ```css
    --navy:#1A2D3D; --navy-light:#243d52; --amber:#F59E0B; --amber-dark:#D97706;
    --white:#FFFFFF; --off-white:#F8F9FA; --muted:rgba(26,45,61,.6);
    --border:rgba(26,45,61,.12); --radius:16px; --shadow:0 4px 24px rgba(26,45,61,.08);
    ```
  - Global reset + base styles using `Inter` as body font and `Playfair Display` for `h1–h4`
  - Utility classes: `.intl-btn` (rounded-pill base), `.intl-btn-primary` (amber fill, navy text), `.intl-btn-secondary` (navy outline, navy text), `.intl-btn-navy` (navy fill, white text), `.intl-card` (white, 16px radius, shadow), `.intl-badge` (small pill), `.intl-container` (max-width 1360px, centered)
  - DO NOT include `curriculum-switcher.js` — the intl platform does not use the Kenyan curriculum switcher

  Files: `resources/views/international/partials/head.blade.php`
  Verify: Include this partial in any intl view and load the page — browser DevTools Network shows Inter + Playfair Display fonts loading from Google Fonts, Font Awesome icons render, no JS console errors.

---

- [ ] 2. Create `resources/views/international/partials/nav.blade.php`

  Read `resources/views/partials/nav.blade.php` first for structural reference.
  
  Standalone `<nav>` partial with:
  - Sticky positioning, dark navy background (`#1A2D3D`), `z-index:100`
  - Logo: "**Mwalimu Global**" text in Playfair Display, amber globe icon (`fa-globe`). Logo links to `route('intl.home')`
  - Desktop links (hidden on mobile, shown ≥1024px): Home → `intl.home`, Find Tutors → `intl.tutors.index`, How It Works → `intl.how-it-works`; link colour white, active link amber-underlined
  - Right side:
    - Guest: "Sign In" (white outline pill → `route('login')`) + "Get Started" (amber fill pill → `route('register')`)
    - Auth: user avatar + name dropdown with links to their appropriate dashboard and logout
  - Mobile hamburger (`fa-bars` / `fa-xmark`) with AlpineJS `x-data="{ open:false }"` drawer
  - Mobile drawer: same links + auth/guest buttons
  - `@php $cr = request()->route()?->getName() ?? ''; @endphp` at top for active state detection

  Files: `resources/views/international/partials/nav.blade.php`
  Verify: Render any intl page — nav appears navy, logo shows "Mwalimu Global", links point to `intl.*` routes, hamburger works on small viewport.

---

- [ ] 3. Create `resources/views/international/partials/footer.blade.php`

  Dark navy footer (`background:#1A2D3D`):
  - Four columns:
    1. Brand: "Mwalimu Global" logo + tagline "World-class tutors for international curricula."
    2. Subjects: Mathematics, Physics, Chemistry, Biology, English, Economics — each is `<a href="{{ route('intl.tutors.index') }}?subject=X">`
    3. Curricula: Cambridge IGCSE, IB Diploma, Edexcel A Level, SAT/ACT Prep — each links to `route('intl.tutors.index')` with `?exam_board=X`
    4. Platform: Find Tutors, How It Works, Login, Register, Become a Tutor
  - Copyright line at bottom: "© {{ date('Y') }} Mwalimu Global. Expert tutors for international curricula."
  - Responsive: 1 col on mobile → 4 cols on ≥1024px

  Files: `resources/views/international/partials/footer.blade.php`
  Verify: Render any intl page — footer appears dark, four columns show on desktop, links are correct.

---

- [ ] 4. Create `app/Http/Controllers/International/HomeController.php`

  Namespace: `App\Http\Controllers\International`. Extends nothing (or `App\Http\Controllers\Controller`).

  **`index()`** method:
  ```php
  // Stat: count of approved international tutors
  $tutorCount = TutorProfile::approved()
      ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
      ->count();
  // Stat: total completed sessions (all tutors — reuse Booking::completed()->count())
  $sessionCount = \App\Models\Booking::completed()->count();
  // Stat: avg rating across international tutors
  $avgRating = TutorProfile::approved()
      ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
      ->avg('rating_avg') ?? 0;
  // Featured tutors (up to 6)
  $featuredTutors = TutorProfile::approved()
      ->with(['user', 'subjects', 'documents' => fn($q) => $q->where('type','passport_photo')->where('status','approved')])
      ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
      ->orderByDesc('rating_avg')
      ->take(6)
      ->get();
  return view('international.pages.home', compact('tutorCount', 'sessionCount', 'avgRating', 'featuredTutors'));
  ```

  **`tutors(Request $request)`** method — mirrors `HomeController::tutors()` pattern but runs DB query:
  ```php
  $search    = $request->query('search', '');
  $subjectId = $request->query('subject', '');
  $examBoard = $request->query('exam_board', '');
  $minRating = $request->query('min_rating', '');
  $maxRate   = $request->query('max_rate', '');
  $minRate   = $request->query('min_rate', '');
  $onlineOnly= $request->boolean('online_only');
  $sort      = $request->query('sort', 'rating_avg');
  
  $q = TutorProfile::approved()
      ->with(['user', 'subjects', 'approvedCurricula',
              'documents' => fn($dq) => $dq->where('type', 'passport_photo')->where('status', 'approved')])
      ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'));
  
  if ($search)     $q->search($search);  // uses existing scopeSearch
  if ($subjectId)  $q->whereHas('subjects', fn($s) => $s->where('subjects.id', $subjectId));
  if ($examBoard)  $q->whereHas('approvedCurricula', fn($c) => $c->where('track','international')->where('slug', $examBoard));
  if ($minRating)  $q->where('rating_avg', '>=', $minRating);
  if ($minRate)    $q->where('hourly_rate', '>=', $minRate);
  if ($maxRate)    $q->where('hourly_rate', '<=', $maxRate);
  if ($onlineOnly) $q->where('is_online', true)->where('online_until', '>', now());
  
  $q = match($sort) {
      'price_asc'  => $q->orderBy('hourly_rate'),
      'price_desc' => $q->orderByDesc('hourly_rate'),
      'sessions'   => $q->orderByDesc('total_sessions'),
      default      => $q->orderByDesc('rating_avg'),
  };
  
  $tutors = $q->paginate(12)->withQueryString();
  
  // Subjects with at least one international tutor (for filter dropdown)
  $subjects = \App\Models\Subject::whereHas('tutorProfiles', fn($tp) =>
      $tp->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
  )->orderBy('name')->get();
  
  // International curricula for exam board filter
  $curricula = \App\Models\Curriculum::where('track', 'international')->active()->orderBy('sort_order')->get();
  
  $onlineCount = TutorProfile::where('is_online', true)->where('online_until', '>', now())
      ->whereHas('approvedCurricula', fn($c) => $c->where('track', 'international'))
      ->count();
  
  return view('international.pages.tutors.index', compact(
      'tutors', 'subjects', 'curricula', 'onlineCount',
      'search', 'subjectId', 'examBoard', 'minRating', 'maxRate', 'minRate', 'onlineOnly', 'sort'
  ));
  ```

  **`tutorProfile(int $id)`** method — same pattern as `HomeController::tutorProfile()` but no curriculum-based subject filter:
  ```php
  $tutor = TutorProfile::with([
      'user',
      'subjects',
      'subjects.category',
      'reviews.student',
      'availabilities',
      'approvedCurricula',
      'documents' => fn($q) => $q->where('type', 'passport_photo')->where('status', 'approved'),
  ])->findOrFail($id);
  
  // Confirm this tutor teaches international curriculum (404 if not)
  abort_unless(
      $tutor->approvedCurricula->where('track', 'international')->isNotEmpty(),
      404, 'Tutor not found in international platform'
  );
  
  return view('international.pages.tutors.show', compact('tutor'));
  ```

  Files: `app/Http/Controllers/International/HomeController.php`
  Verify: `php artisan route:list --name=intl.` — routes resolve without errors after routes are registered (step 6).

---

- [ ] 5. Create `app/Http/Controllers/International/DashboardController.php`

  Namespace: `App\Http\Controllers\International`. Uses `Auth`, `Booking`, `Message`, `EarningsService`.

  **`student()`**: Same logic as `DashboardController::studentDashboard()` — copy the query block verbatim but return `'international.pages.dashboard.student'` view. Use `Auth::user()`.

  **`tutor()`**: Same logic as `DashboardController::tutorDashboard()` — copy the full query block (upcomingSessions, pendingBookings, unreadMessages, totalSessions, earningsThisMonth, avgRating, paymentHistory, earnings, verificationStatus, docs, categories, group sessions/clinics, unreadNotifs) but return `'international.pages.dashboard.tutor'` view.

  **`updateRate(Request $request)`**: 
  ```php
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
  ```

  Files: `app/Http/Controllers/International/DashboardController.php`
  Verify: `php artisan route:list --name=intl.dashboard` shows routes, controller loads without parse errors (`php artisan list` exits clean).

---

- [ ] 6. Append international routes to `routes/web.php`

  Append **exactly** the following block at the end of `routes/web.php`, before the final `?>` if any (the file has no closing tag — just append):

  ```php

  // ─── International Curriculum ─────────────────────────────────────────────────
  Route::prefix('intl')->name('intl.')->group(function () {
      Route::get('/', [App\Http\Controllers\International\HomeController::class, 'index'])->name('home');
      Route::get('/tutors', [App\Http\Controllers\International\HomeController::class, 'tutors'])->name('tutors.index');
      Route::get('/tutors/{id}', [App\Http\Controllers\International\HomeController::class, 'tutorProfile'])->name('tutors.show')->where('id', '[0-9]+');
      Route::get('/how-it-works', fn() => view('international.pages.how-it-works'))->name('how-it-works');
  });

  Route::middleware('auth')->prefix('intl')->name('intl.')->group(function () {
      Route::get('/dashboard/student', [App\Http\Controllers\International\DashboardController::class, 'student'])->name('dashboard.student');
      Route::get('/dashboard/tutor', [App\Http\Controllers\International\DashboardController::class, 'tutor'])->name('dashboard.tutor');
      Route::patch('/tutor/rate', [App\Http\Controllers\International\DashboardController::class, 'updateRate'])->name('tutor.rate.update');
  });
  ```

  **Do not alter any existing route.** Confirm no route name starting with `intl.` already existed (they did not — verified by reading web.php).

  Files: `routes/web.php`
  Verify: `php artisan route:list --name=intl.` returns all 7 routes cleanly. `php artisan route:list` shows no duplicate route name errors.

---

- [ ] 7. Create `resources/views/international/pages/home.blade.php`

  Standalone `<!DOCTYPE html>` page. Structure:
  ```
  <!DOCTYPE html><html lang="en"><head>
  @include('international.partials.head')
  <title>Mwalimu Global — World-class Tutors for International Curricula</title>
  </head><body>
  @include('international.partials.nav')
  {{-- sections --}}
  @include('international.partials.footer')
  </body></html>
  ```

  **Sections in order:**

  1. **Hero** — dark navy gradient background (`linear-gradient(135deg,#1A2D3D,#243d52)`), large Playfair Display heading "World-class tutors for international curricula.", amber subtitle accent, subtext, two CTA buttons: "Find a Tutor" (amber pill → `intl.tutors.index`) + "How It Works" (navy outline pill → `intl.how-it-works`). Stats bar below hero: `$tutorCount` tutors, `$sessionCount` sessions, `{{ number_format($avgRating,1) }}★` average rating — pulled from controller-passed variables.

  2. **Exam Boards Grid** — 4-column grid on desktop (1 col mobile, 2 col tablet). Cards for Cambridge, IB, Edexcel, SAT/ACT. Each card: coloured icon, name, 2-line description, level tags, "Browse tutors" button linking to `route('intl.tutors.index').'?exam_board=cambridge'` etc. Reuse the visual design from `home-international.blade.php`'s exam boards section — it is already navy/amber themed.

  3. **Subjects Grid** — Pill buttons for Mathematics, Physics, Chemistry, Biology, English Language, Business Studies, Economics, Computer Science, History, Geography, French. Each links to `route('intl.tutors.index').'?subject='.urlencode($subject)`. Navy fill on default, amber fill on hover.

  4. **Featured Tutors** — `$featuredTutors` from controller. 3-column card grid on desktop. Each card: circular avatar (`border-radius:50%`), name, subjects (comma-joined), `rating_avg` stars, hourly_rate displayed as `${{ number_format($tutor->hourly_rate, 0) }}/hr`, green dot if `$tutor->is_online && $tutor->online_until > now()`. Buttons: "View Profile" (navy outline → `intl.tutors.show`) + "Book Now" (amber fill → `tutors.show` Kenyan booking page, same tutor ID, since booking flow is shared).

  5. **How It Works — 3 steps** (brief inline version):
     - Step 1: Search & Filter — find tutors by subject/curriculum/rating
     - Step 2: Book a Session — choose duration, pay securely online
     - Step 3: Learn Live — Jitsi-powered 1-on-1 video session

  6. **Social Proof Banner** — dark navy section with quote-style testimonial text and CTA.

  Files: `resources/views/international/pages/home.blade.php`
  Verify: Visit `http://tutor-platform.test/intl/` — page loads with hero, exam boards, subjects, featured tutors. No PHP errors.

---

- [ ] 8. Create `resources/views/international/pages/tutors/index.blade.php`

  Standalone `<!DOCTYPE html>` page. Structure: head → nav → content → footer.

  **Filter sidebar** (left, sticky, 280px wide on desktop; collapsible on mobile):
  - Search input (text, `name="search"`, submits form)
  - Subject dropdown (`name="subject"`, populated from `$subjects` passed by controller)
  - Exam Board dropdown (`name="exam_board"`, populated from `$curricula`)
  - Min Rating select: 4★+, 4.5★+ options (`name="min_rating"`)
  - Hourly Rate range: Min ($) and Max ($) inputs (`name="min_rate"`, `name="max_rate"`)
  - Online Now toggle: `<input type="checkbox" name="online_only" value="1">` — checked if `$onlineOnly`
  - Sort dropdown: Highest Rated / Price: Low to High / Price: High to Low / Most Sessions (`name="sort"`)
  - Apply Filters submit button (amber)
  - All filters wrap in `<form method="GET" action="{{ route('intl.tutors.index') }}">`

  **Main area** (right):
  - Hero band: dark navy header "Find International Tutors", subtext
  - Online tutors badge: if `$onlineCount > 0`, amber pulsing badge "X tutors available now"
  - Results header: "{{ $tutors->total() }} tutors found"
  - **Tutor cards grid** (3-col desktop, 2-col tablet, 1-col mobile):
    Each card (`intl-card` class):
    - Circular photo (60px, `border-radius:50%`, fall back to `avatar_url` from User)
    - Green dot overlay on photo if `is_online && online_until > now()`
    - Name (Playfair Display, 16px, navy)
    - Approved curricula tags (amber pills, e.g. "Cambridge", "IB")
    - Subjects (comma-joined, muted, 12px)
    - Star rating: `{{ number_format($tutor->rating_avg,1) }}` ★ (amber) + `({{ $tutor->total_reviews }} reviews)`
    - Hourly rate: `${{ number_format($tutor->hourly_rate ?? 0, 0) }}/hr` (large, navy bold)
    - Three buttons:
      1. "View Profile" (navy outline → `route('intl.tutors.show', $tutor->id)`)
      2. "Book Now" (amber fill → `route('tutors.show', $tutor->id)` — existing Kenyan booking flow)
      3. "Save ❤️" (heart emoji + text, light border → `route('wishlist.toggle', $tutor->id)` if that route exists, else `#` with JS `alert('Sign in to save tutors')`)
  - Pagination: `$tutors->links()` — use default Laravel pagination or inline simple pagination

  > **Note**: The save/wishlist route may not have a named route. Check `route('wishlist.toggle')` exists before using — if not, make the button a placeholder that shows an alert if the user is not logged in.

  Files: `resources/views/international/pages/tutors/index.blade.php`
  Verify: Visit `/intl/tutors` — tutor cards render, filters work (append query params to URL), online badge shows, pagination links appear. `is_online` green dot works.

---

- [ ] 9. Create `resources/views/international/pages/tutors/show.blade.php`

  Standalone `<!DOCTYPE html>` page. Layout: head → nav → hero section → content columns → footer.

  **Hero** (dark navy gradient, same as home hero):
  - Circular tutor photo (120px diameter), TSC-Verified badge if `$tutor->is_approved`
  - Tutor name (Playfair Display, large, white)
  - Subjects list (white, comma-joined)
  - Star rating + review count (amber stars)
  - Hourly rate: `${{ number_format($tutor->hourly_rate ?? 0, 0) }}/hr` (amber, large)
  - Online status badge if `$tutor->is_online && $tutor->online_until > now()`

  **Two-column body** (left 2/3: details; right 1/3: booking widget):
  
  *Left column:*
  - **About**: `$tutor->bio` paragraph
  - **Subjects**: grid of subject pills (amber outlines)
  - **Exam Boards**: approved curricula tags
  - **Reviews**: list of `$tutor->reviews` (latest 10), each with student name, stars, comment, date. If none: "No reviews yet."
  - **Availability**: days/times from `$tutor->availabilities`

  *Right column — Booking Widget (sticky):*
  - White card, 16px radius, shadow
  - "Book a session with [Name]" heading
  - Hourly rate displayed prominently
  - Duration selector: 30 min / 60 min / 90 min custom buttons (not fixed KSh pricing — international is USD based)
  - **Calculate price inline**: `price = (hourly_rate / 60) * duration` displayed as `$X.XX`
  - "Book Now" button → `route('bookings.store')` POST (same booking controller as Kenyan platform, `subject_id` required). The form passes: `tutor_id`, `subject_id` (first subject or selected), `duration_minutes`, `scheduled_at` (datetime picker)
  - If not logged in: button text "Sign in to Book" → `route('login')`
  - Note below button: "Secure payment via Paystack"

  Files: `resources/views/international/pages/tutors/show.blade.php`
  Verify: Visit `/intl/tutors/1` (or any valid international tutor ID) — profile page loads, booking widget shows correct USD price calculation, reviews render.

---

- [ ] 10. Create `resources/views/international/pages/how-it-works.blade.php`

  Standalone `<!DOCTYPE html>` page. Study `resources/views/pages/how-it-works.blade.php` for content reference.

  Structure:
  - Head → nav → hero → 3-step sections → tutor section → FAQ → CTA → footer
  
  **Hero**: dark navy gradient, Playfair Display heading "International exams, simplified.", amber accent, stats bar.
  
  **For Students — 3 steps** (vertical step cards with number badge, amber numbered circles):
  1. Search & Filter — browse by subject, exam board, rating, price, availability
  2. Book & Pay — choose session duration, pay securely in USD via Paystack
  3. Learn Live — join Jitsi video session, 1-on-1, from anywhere in the world

  **For Tutors — 3 steps** (separate section, navy cards):
  1. Create Profile — upload documents, add subjects, set your USD hourly rate
  2. Get Approved — admin reviews documents within 48 hours
  3. Go Online & Earn — toggle online status, receive instant booking requests

  **FAQ section**: 4–5 accordion items (AlpineJS toggle). Questions: "What curricula do you support?", "How is payment handled?", "Can I cancel a session?", "How do I become a tutor?", "What if the tutor doesn't show up?"
  
  **CTA banner**: amber background, navy text, "Find your international tutor today" with button.

  Files: `resources/views/international/pages/how-it-works.blade.php`
  Verify: Visit `/intl/how-it-works` — page loads, accordion FAQ toggles work, all 3-step sections render.

---

- [ ] 11. Create `resources/views/international/pages/dashboard/student.blade.php`

  Standalone `<!DOCTYPE html>` page. Study `resources/views/pages/dashboard/student.blade.php` for structure — the intl version is visually distinct but structurally identical.

  **Layout**: `.intl-layout` flex row, full viewport height.
  
  **Sidebar** (256px, `background:#1A2D3D` navy — not `#111C16`):
  - Logo: "Mwalimu Global" in Playfair Display, amber globe icon
  - Nav items (amber active state, not blue): Overview, My Bookings, Find Tutors, Messages, Settings
  - Footer: avatar, name, role, logout button
  - Mobile: same off-canvas drawer pattern as Kenyan dashboard

  **Main content** (white background `#F8F9FA`):
  - Topbar: hamburger (mobile), page title, notification bell with unread count badge
  - **Overview tab** content:
    - 4 stat cards: Total Sessions (`$totalSessions`), Upcoming (`$upcomingBookings->count()`), Amount Spent (`$totalSpent` in USD — note: amounts in DB are KSh, display as-is or add note), Unread Messages (`$unreadMessages`)
    - Upcoming bookings table: tutor name/avatar, subject, date/time, duration, status badge, "Join" button if `$booking->canJoin()`
    - Past bookings table: tutor name, subject, date, status, "Leave Review" button if completed with no review
    - Saved Tutors section: `$wishlist` as small cards with "Book Again" button
  - Each tab (My Bookings, Find Tutors, Messages, Settings) uses AlpineJS `x-show` to toggle visibility. Find Tutors tab: iframe or link to `/intl/tutors`.

  Uses variables passed by `International\DashboardController::student()`: `$user`, `$upcomingBookings`, `$pastBookings`, `$unreadMessages`, `$totalSessions`, `$totalSpent`, `$wishlist`, `$unreadNotifs`.

  Files: `resources/views/international/pages/dashboard/student.blade.php`
  Verify: Log in as a student, visit `/intl/dashboard/student` — dashboard loads, sidebar is navy, stat cards render, bookings table populates.

---

- [ ] 12. Create `resources/views/international/pages/dashboard/tutor.blade.php`

  Read `resources/views/pages/dashboard/tutor.blade.php` offset 540–620 carefully for the go-online widget HTML — copy its logic exactly, restyled in amber/navy.

  **Layout**: same sidebar + main pattern as student dashboard.

  **Sidebar** (`background:#1A2D3D`):
  - Logo: "Mwalimu Global", amber globe icon
  - Nav items: Overview, Go Online, My Bookings, Earnings, Subjects, Availability, Profile
  - Active state: amber background (`#F59E0B`) with navy text (inverse of Kenyan's blue)
  - Footer: avatar, name, "Tutor" role tag, logout

  **Main content** tabs (AlpineJS `x-data="{ tab: 'overview' }"`):

  **Go Online tab** / widget (also shown prominently on Overview):
  Reuse the **exact same form action** as the Kenyan dashboard:
  ```html
  {{-- OFFLINE STATE --}}
  @if(!$profile || !$profile->is_online || ($profile->online_until && $profile->online_until->isPast()))
  <form method="POST" action="{{ route('tutor.go-online') }}" ...>
      @csrf
      <select name="duration">... same options as Kenyan dashboard ...</select>
      <button type="submit">Go Online</button>
  </form>
  
  {{-- ONLINE STATE --}}
  @else
  <div>... You're Online display ...</div>
  <form method="POST" action="{{ route('tutor.go-offline') }}" ...>
      @csrf <button>Go Offline</button>
  </form>
  @endif
  ```
  Style the Go Online button in **amber** (`background:#F59E0B; color:#1A2D3D`) and Go Offline in coral/red — not green.
  Copy the `extendOnlineTime()` JS function from the Kenyan dashboard for the extend button.

  **Set Your Rate widget** (prominent card on Overview and Rate tab):
  ```html
  <form method="POST" action="{{ route('intl.tutor.rate.update') }}" ...>
      @method('PATCH') @csrf
      <label>Your hourly rate (USD)</label>
      <div style="display:flex;align-items:center;gap:8px;">
          <span style="font-size:20px;color:var(--navy);">$</span>
          <input type="number" name="hourly_rate" 
                 value="{{ $profile->hourly_rate ?? '' }}" 
                 min="5" max="999" step="1" 
                 placeholder="e.g. 25" required>
          <span style="color:var(--muted);">/hr</span>
      </div>
      <p style="font-size:12px;color:var(--muted);">Minimum $5/hr — Maximum $999/hr</p>
      <button type="submit" class="intl-btn intl-btn-primary">Update Rate</button>
  </form>
  ```
  Show current rate prominently: "Current rate: **${{ number_format($profile->hourly_rate ?? 0, 0) }}/hr**"

  **Overview tab** stat cards: Total Sessions (`$totalSessions`), Earnings This Month (USD formatted `$earningsThisMonth`), Average Rating (`$avgRating`), Pending Bookings (`$pendingBookings->count()`).

  **My Bookings tab**: upcoming sessions table, pending bookings table (same structure as Kenyan dashboard).
  
  **Earnings tab**: use `$earnings` array from `EarningsService` for breakdown.

  Uses all variables passed by `International\DashboardController::tutor()`.

  Files: `resources/views/international/pages/dashboard/tutor.blade.php`
  Verify: Log in as a tutor, visit `/intl/dashboard/tutor` — sidebar is navy, Go Online widget renders, rate form renders with current `hourly_rate`, submitting rate form updates DB and redirects back with success flash.

---

## Important constraints to enforce during implementation

1. **Route names**: The appended routes use `intl.` prefix. `intl.dashboard.student`, `intl.dashboard.tutor`, `intl.tutor.rate.update`, `intl.home`, `intl.tutors.index`, `intl.tutors.show`, `intl.how-it-works`. None of these collide with existing routes (confirmed by reading `web.php`).

2. **Go-online reuse**: The intl tutor dashboard posts to `route('tutor.go-online')` and `route('tutor.go-offline')` — the existing RealTimeBookingController handles these. These routes require `role:tutor` middleware, which all tutors have. No change to those routes.

3. **Booking flow**: "Book Now" on intl tutor cards links to `route('tutors.show', $tutor->id)` (Kenyan platform) for the booking widget, since the BookingController is shared and handles payment in KSh. The intl tutor profile page shows a **price preview in USD** (hourly_rate-based calculation) but the actual booking goes through the existing shared Kenyan flow. This is an intentional MVP trade-off — flag in comments for future USD payment integration.

4. **`$hourly_rate` display**: For international tutors who have not set a rate (`hourly_rate` is null or 0), display "Rate not set" rather than "$0/hr". Add: `$tutor->hourly_rate ? '$' . number_format($tutor->hourly_rate, 0) . '/hr' : 'Rate TBD'`

5. **`EnsureTutorContractAccepted` middleware**: Applied globally. For tutors accessing `intl.dashboard.tutor`, the middleware allows it only if contract is accepted — same as the Kenyan tutor dashboard. No bypass needed.

6. **`CurriculumVariant` middleware**: Applied globally, shares `$curriculum_variant` and `$isInternational` with all views. The intl views can use `$isInternational` if needed but should not depend on it for core functionality.

7. **No Vite/React/Vue**: All views are standalone Blade + inline CSS + vanilla JS + AlpineJS from CDN.

8. **Font Awesome classes**: Use `fa-solid fa-*` (FA6 syntax) consistently — that's what the CDN link in `head.blade.php` loads.

9. **Wishlist route check**: Before using `route('wishlist.toggle')` in the tutors index, wrap in `@if(Route::has('wishlist.toggle'))`. If it doesn't exist, the Save button shows an `onclick="alert(...)"` placeholder.

10. **`@php` DB queries in views**: The tutors index view receives all data from the controller — do not add `@php` DB queries directly in `international/pages/tutors/index.blade.php`. The controller does all querying.

---

## Files to create (complete list)

| # | File | Depends on |
|---|---|---|
| 1 | `resources/views/international/partials/head.blade.php` | — |
| 2 | `resources/views/international/partials/nav.blade.php` | Routes (intl.home, intl.tutors.index, intl.how-it-works) registered in step 6 |
| 3 | `resources/views/international/partials/footer.blade.php` | Routes (step 6) |
| 4 | `app/Http/Controllers/International/HomeController.php` | Models (TutorProfile, Booking, Curriculum, Subject) |
| 5 | `app/Http/Controllers/International/DashboardController.php` | Models, EarningsService |
| 6 | `routes/web.php` (append) | Controllers (steps 4–5) |
| 7 | `resources/views/international/pages/home.blade.php` | Partials (steps 1–3), Controller vars |
| 8 | `resources/views/international/pages/tutors/index.blade.php` | Partials, Controller vars |
| 9 | `resources/views/international/pages/tutors/show.blade.php` | Partials, Controller vars |
| 10 | `resources/views/international/pages/how-it-works.blade.php` | Partials |
| 11 | `resources/views/international/pages/dashboard/student.blade.php` | Partials, Controller vars |
| 12 | `resources/views/international/pages/dashboard/tutor.blade.php` | Partials, Controller vars, go-online routes |

---

## Verification after all files are created

```bash
php artisan route:list --name=intl.
# Expected: 7 routes listed (home, tutors.index, tutors.show, how-it-works,
#           dashboard.student, dashboard.tutor, tutor.rate.update)

php artisan config:clear && php artisan route:clear && php artisan view:clear
# Expected: all clear without errors

# Manual browser tests:
# GET /intl/                          → home page, navy/amber theme, no errors
# GET /intl/tutors                    → tutors list, filters, international tutors only
# GET /intl/tutors/1                  → tutor profile (replace 1 with real intl tutor ID)
# GET /intl/how-it-works              → how it works page
# GET /intl/dashboard/student         → (auth as student) student dashboard, navy sidebar
# GET /intl/dashboard/tutor           → (auth as tutor) tutor dashboard, navy sidebar,
#                                       Go Online widget, Rate form
# PATCH /intl/tutor/rate              → (from tutor dashboard form) updates hourly_rate,
#                                       redirects back with success flash
```
