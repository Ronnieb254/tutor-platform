<!DOCTYPE html>
<html lang="en">
<head>
@php $pageTitle = 'Mwalimu Global — World-class tutors for international curricula'; @endphp
@include('international.partials.head')
<style>
/* Hero */
.intl-hero { background: linear-gradient(135deg,#1A2D3D,#243d52); padding: 100px 0 72px; position: relative; overflow: hidden; }
.intl-hero::before { content:''; position:absolute; top:-120px; right:-120px; width:600px; height:600px; background:rgba(245,158,11,.07); border-radius:50%; pointer-events:none; }

/* Stats bar */
.stats-bar { display:flex; flex-wrap:wrap; gap:32px; justify-content:center; border-top:1px solid rgba(255,255,255,.1); padding-top:36px; margin-top:48px; }
.stat-item { text-align:center; }
.stat-num  { font-family:'Playfair Display',Georgia,serif; font-size:30px; font-weight:800; color:#fff; line-height:1; }
.stat-lbl  { font-size:12px; color:rgba(255,255,255,.45); margin-top:4px; }

/* Section */
.intl-section { padding: 80px 0; }
.intl-section-heading { font-family:'Playfair Display',Georgia,serif; font-size:clamp(28px,4vw,40px); color:#1A2D3D; margin-bottom:10px; }
.intl-section-sub { font-size:16px; color:rgba(26,45,61,.55); margin-bottom:40px; }

/* Exam board grid */
.board-grid { display:grid; grid-template-columns:1fr; gap:20px; }
@media(min-width:640px)  { .board-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .board-grid { grid-template-columns:repeat(4,1fr); } }

/* Subjects pills */
.subject-pill { display:inline-flex; align-items:center; padding:9px 20px; border-radius:999px; background:#1A2D3D; color:#fff; font-size:14px; font-weight:600; cursor:pointer; border:none; font-family:inherit; text-decoration:none; transition:background .15s, color .15s; margin:5px; }
.subject-pill:hover { background:#F59E0B; color:#1A2D3D; }

/* Tutors grid */
.tutors-grid { display:grid; grid-template-columns:1fr; gap:20px; }
@media(min-width:640px)  { .tutors-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .tutors-grid { grid-template-columns:repeat(3,1fr); } }

/* Steps */
.steps-row { display:grid; grid-template-columns:1fr; gap:24px; }
@media(min-width:768px) { .steps-row { grid-template-columns:repeat(3,1fr); } }

/* Pulse animation */
@keyframes intl-pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50%      { opacity:.5; transform:scale(1.15); }
}
</style>
</head>
<body>
@include('international.partials.nav')

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HERO --}}
<section class="intl-hero">
  <div class="intl-container" style="position:relative;z-index:1;text-align:center;">

    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(245,158,11,.18);color:#F59E0B;padding:6px 18px;border-radius:999px;font-size:13px;font-weight:600;margin-bottom:24px;letter-spacing:.04em;">
      <i class="fa-solid fa-globe"></i> Cambridge · IB · Edexcel · SAT/ACT
    </div>

    <h1 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(36px,6vw,68px);color:#fff;line-height:1.1;margin-bottom:20px;max-width:860px;margin-left:auto;margin-right:auto;">
      World-class tutors for <span style="color:#F59E0B;">international</span> curricula.
    </h1>

    <p style="font-size:18px;color:rgba(255,255,255,.65);max-width:580px;margin:0 auto 36px;line-height:1.8;">
      Mwalimu Global connects students and families with expert tutors for Cambridge IGCSE, IB Diploma, Edexcel, and American exams — anywhere in the world.
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;">
      <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary" style="font-size:15px;padding:14px 36px;">
        <i class="fa-solid fa-magnifying-glass"></i> Find a Tutor
      </a>
      <a href="{{ route('intl.how-it-works') }}" class="intl-btn intl-btn-secondary" style="color:#fff;border-color:rgba(255,255,255,.35);font-size:15px;padding:14px 36px;">
        <i class="fa-solid fa-circle-info"></i> How It Works
      </a>
    </div>

    {{-- Stats bar --}}
    <div class="stats-bar">
      <div class="stat-item">
        <div class="stat-num">{{ $tutorCount }}</div>
        <div class="stat-lbl">Expert Tutors</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">{{ $sessionCount }}</div>
        <div class="stat-lbl">Sessions Completed</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">{{ number_format($avgRating, 1) }}★</div>
        <div class="stat-lbl">Average Rating</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">4</div>
        <div class="stat-lbl">Exam Boards</div>
      </div>
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ EXAM BOARDS --}}
<section class="intl-section" id="exam-boards">
  <div class="intl-container">
    <div style="text-align:center;margin-bottom:48px;">
      <h2 class="intl-section-heading">Supported Exam Boards</h2>
      <p class="intl-section-sub">Specialised tutors for every major international curriculum</p>
    </div>

    <div class="board-grid">
      @php
      $boards = [
        ['cambridge', 'fa-graduation-cap', '#1D4F8C', 'rgba(29,79,140,.1)', 'Cambridge IGCSE',
          'Expert guidance for Cambridge O Level and IGCSE examinations across all core subjects.',
          ['Grades 9–11', 'O Level', 'IGCSE']],
        ['ib-diploma', 'fa-globe', '#003D7A', 'rgba(0,61,122,.1)', 'IB Diploma',
          'Specialised support for Internal Assessments, Extended Essays, and Theory of Knowledge.',
          ['Diploma Programme', 'MYP', 'PYP']],
        ['edexcel', 'fa-book-open', '#D97706', 'rgba(217,119,6,.1)', 'Edexcel A Level',
          'Thorough A Level and GCSE preparation with experienced UK-curriculum educators.',
          ['A Level', 'GCSE', 'BTEC']],
        ['sat-act', 'fa-pencil', '#1E40AF', 'rgba(30,64,175,.1)', 'SAT / ACT Prep',
          'Targeted test preparation for US university admissions with proven strategies.',
          ['SAT', 'ACT', 'AP Exams']],
      ];
      @endphp

      @foreach($boards as [$slug, $icon, $color, $bgColor, $name, $desc, $tags])
      <div class="intl-card" style="padding:28px;transition:transform .2s,box-shadow .2s;cursor:default;"
           onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 16px 40px rgba(26,45,61,.12)'"
           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
        <div style="width:52px;height:52px;border-radius:14px;background:{{ $bgColor }};display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
          <i class="fa-solid {{ $icon }}" style="font-size:22px;color:{{ $color }};"></i>
        </div>
        <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">{{ $name }}</h3>
        <p style="font-size:14px;color:rgba(26,45,61,.6);line-height:1.75;margin-bottom:16px;">{{ $desc }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;">
          @foreach($tags as $tag)
          <span style="background:{{ $bgColor }};color:{{ $color }};font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;">{{ $tag }}</span>
          @endforeach
        </div>
        <a href="{{ route('intl.tutors.index') }}?exam_board={{ $slug }}"
           class="intl-btn intl-btn-navy" style="font-size:13px;padding:9px 20px;">
          Browse Tutors <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ SUBJECTS --}}
<section style="padding:64px 0;background:rgba(26,45,61,.03);">
  <div class="intl-container">
    <div style="text-align:center;margin-bottom:36px;">
      <h2 class="intl-section-heading">Popular Subjects</h2>
      <p class="intl-section-sub">Browse by subject to find the perfect match</p>
    </div>
    <div style="text-align:center;">
      @php
      $subjects = ['Mathematics','Physics','Chemistry','Biology','English Language','Business Studies','Economics','Computer Science','History','Geography','French'];
      @endphp
      @foreach($subjects as $subject)
      <a href="{{ route('intl.tutors.index') }}?subject={{ urlencode($subject) }}"
         class="subject-pill">{{ $subject }}</a>
      @endforeach
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ FEATURED TUTORS --}}
<section class="intl-section">
  <div class="intl-container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:36px;">
      <div>
        <h2 class="intl-section-heading" style="margin-bottom:4px;">Featured Tutors</h2>
        <p style="font-size:15px;color:rgba(26,45,61,.55);">Handpicked educators with proven results</p>
      </div>
      <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-secondary">
        View All Tutors <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
      </a>
    </div>

    <div class="tutors-grid">
      @forelse($featuredTutors as $tutor)
      @php
        $isOnline = $tutor->is_online && $tutor->online_until && $tutor->online_until > now();
        $doc = $tutor->documents->first();
      @endphp
      <div class="intl-card" style="padding:24px;transition:transform .2s,box-shadow .2s;"
           onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 14px 36px rgba(26,45,61,.12)'"
           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">
        {{-- Avatar --}}
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
          <div style="position:relative;flex-shrink:0;">
            @if($doc)
              <img src="{{ asset('storage/'.$doc->file_path) }}" alt="{{ $tutor->user->name }}"
                   style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid {{ $isOnline ? '#10B981' : '#e5e7eb' }};">
            @else
              <div style="width:72px;height:72px;border-radius:50%;background:#1A2D3D;display:flex;align-items:center;justify-content:center;border:3px solid {{ $isOnline ? '#10B981' : '#e5e7eb' }};">
                <i class="fa-solid fa-user" style="color:#F59E0B;font-size:28px;"></i>
              </div>
            @endif
            @if($isOnline)
              <span style="position:absolute;bottom:3px;right:3px;width:14px;height:14px;background:#10B981;border-radius:50%;border:2px solid #fff;animation:intl-pulse 2s infinite;"></span>
            @endif
          </div>
          <div style="flex:1;min-width:0;">
            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:3px;">
              <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:17px;font-weight:700;color:#1A2D3D;">{{ $tutor->user->name }}</h3>
              @if($isOnline)
                <span style="background:rgba(16,185,129,.12);color:#059669;font-size:10px;font-weight:700;padding:2px 8px;border-radius:999px;">● Online</span>
              @endif
            </div>
            <div style="font-size:13px;color:rgba(26,45,61,.55);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
              {{ $tutor->subjects->pluck('name')->join(', ') ?: 'General Tutor' }}
            </div>
          </div>
        </div>

        {{-- Rating & Rate --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
          <div style="font-size:14px;color:#1A2D3D;font-weight:600;">
            <span style="color:#F59E0B;">★</span> {{ number_format($tutor->rating_avg ?? 0, 1) }}
          </div>
          <div style="font-family:'Playfair Display',Georgia,serif;font-size:18px;font-weight:700;color:#F59E0B;">
            ${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-family:'Inter',sans-serif;font-size:13px;font-weight:400;color:rgba(26,45,61,.5);">/hr</span>
          </div>
        </div>

        {{-- Action buttons --}}
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <a href="{{ route('intl.tutors.show', $tutor->id) }}" class="intl-btn intl-btn-secondary" style="flex:1;font-size:13px;padding:9px 16px;">
            View Profile
          </a>
          <a href="{{ route('tutors.show', $tutor->id) }}" class="intl-btn intl-btn-primary" style="flex:1;font-size:13px;padding:9px 16px;">
            Book Now
          </a>
        </div>
      </div>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:64px;color:rgba(26,45,61,.45);">
        <i class="fa-solid fa-user-graduate" style="font-size:40px;margin-bottom:12px;display:block;"></i>
        No featured tutors yet. <a href="{{ route('intl.tutors.index') }}" style="color:#F59E0B;font-weight:600;">Browse all tutors</a>
      </div>
      @endforelse
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HOW IT WORKS (brief) --}}
<section style="padding:80px 0;background:rgba(26,45,61,.03);">
  <div class="intl-container">
    <div style="text-align:center;margin-bottom:48px;">
      <h2 class="intl-section-heading">How It Works</h2>
      <p class="intl-section-sub">Three steps to your first international session</p>
    </div>

    <div class="steps-row">
      @php
      $steps = [
        ['1','fa-magnifying-glass','Search & Filter','Browse tutors by subject, exam board, rating, and price. Filter by availability and "Online Now" to get instant help.'],
        ['2','fa-calendar-check','Book a Session','Choose your session duration, pick a time, and pay securely in USD via Paystack. No hidden fees.'],
        ['3','fa-video','Learn Live','Join your private Jitsi video session from anywhere. 1-on-1 with your expert tutor.'],
      ];
      @endphp
      @foreach($steps as [$num, $icon, $title, $desc])
      <div style="text-align:center;padding:32px 24px;">
        <div style="width:64px;height:64px;border-radius:50%;background:#F59E0B;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;position:relative;">
          <i class="fa-solid {{ $icon }}" style="font-size:24px;color:#1A2D3D;"></i>
          <span style="position:absolute;top:-8px;right:-8px;width:24px;height:24px;background:#1A2D3D;border-radius:50%;font-size:11px;font-weight:800;color:#F59E0B;display:flex;align-items:center;justify-content:center;">{{ $num }}</span>
        </div>
        <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;font-weight:700;color:#1A2D3D;margin-bottom:10px;">{{ $title }}</h3>
        <p style="font-size:14px;color:rgba(26,45,61,.6);line-height:1.75;">{{ $desc }}</p>
      </div>
      @endforeach
    </div>

    <div style="text-align:center;margin-top:12px;">
      <a href="{{ route('intl.how-it-works') }}" class="intl-btn intl-btn-navy">
        <i class="fa-solid fa-circle-info"></i> See Full Guide
      </a>
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ SOCIAL PROOF --}}
<section style="padding:80px 0;background:linear-gradient(135deg,#1A2D3D,#243d52);">
  <div class="intl-container" style="text-align:center;">
    <i class="fa-solid fa-quote-left" style="font-size:36px;color:rgba(245,158,11,.3);display:block;margin-bottom:20px;"></i>
    <p style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(20px,3vw,30px);color:#fff;max-width:800px;margin:0 auto 20px;line-height:1.5;">
      "My daughter went from a C to an A* in Cambridge IGCSE Mathematics in just 8 weeks. The tutor was exceptional."
    </p>
    <p style="font-size:14px;color:rgba(255,255,255,.45);margin-bottom:36px;">— Parent of a student, Dubai</p>

    <div style="display:flex;flex-wrap:wrap;gap:32px;justify-content:center;padding:28px 0;border-top:1px solid rgba(255,255,255,.1);border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:36px;">
      @foreach(['Cambridge IGCSE','IB Diploma','Edexcel A Level','SAT/ACT'] as $board)
      <div style="text-align:center;">
        <i class="fa-solid fa-check-circle" style="color:#F59E0B;margin-right:6px;"></i>
        <span style="color:rgba(255,255,255,.75);font-size:14px;font-weight:600;">{{ $board }}</span>
      </div>
      @endforeach
    </div>

    <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary" style="font-size:16px;padding:15px 40px;">
      <i class="fa-solid fa-magnifying-glass"></i> Find Your Tutor
    </a>
  </div>
</section>

@include('international.partials.footer')
</body>
</html>
