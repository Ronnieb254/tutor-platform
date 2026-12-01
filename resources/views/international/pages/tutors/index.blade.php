<!DOCTYPE html>
<html lang="en">
<head>
@php $pageTitle = 'Find International Tutors — Mwalimu Global'; @endphp
@include('international.partials.head')
<style>
/* Layout */
.find-layout { display:flex; gap:0; min-height:calc(100vh - 66px); }

/* Sidebar */
.filter-sidebar {
  width:280px;
  flex-shrink:0;
  background:#fff;
  border-right:1px solid rgba(26,45,61,.1);
  position:sticky;
  top:66px;
  height:calc(100vh - 66px);
  overflow-y:auto;
  padding:24px 20px;
}

/* Main content */
.tutors-main { flex:1; min-width:0; padding:0; }

/* Tutor cards grid */
.tutor-cards-grid { display:grid; grid-template-columns:1fr; gap:16px; padding:24px; }
@media(min-width:768px)  { .tutor-cards-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1200px) { .tutor-cards-grid { grid-template-columns:repeat(3,1fr); } }

/* Filter label */
.filter-label {
  font-size:11px; font-weight:700; text-transform:uppercase;
  letter-spacing:.07em; color:rgba(26,45,61,.5);
  display:block; margin-bottom:6px; margin-top:16px;
}
.filter-label:first-child { margin-top:0; }

/* Pulse */
@keyframes intl-pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50%      { opacity:.5; transform:scale(1.15); }
}

/* Mobile sidebar toggle */
.mob-filter-toggle { display:none; }
@media(max-width:1023px) {
  .mob-filter-toggle { display:flex; }
  .filter-sidebar { display:none; position:fixed; top:0; left:0; bottom:0; z-index:200; height:100vh; padding-top:72px; }
  .filter-sidebar.open { display:block; }
  .mob-sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:199; }
  .mob-sidebar-overlay.show { display:block; }
  .tutor-cards-grid { padding:16px; }
}
</style>
</head>
<body>
@include('international.partials.nav')

<div class="find-layout" x-data="{ sidebarOpen: false }">

  {{-- Mobile overlay --}}
  <div class="mob-sidebar-overlay" :class="sidebarOpen ? 'show' : ''" @click="sidebarOpen=false"></div>

  {{-- ───────────────── FILTER SIDEBAR ───────────────── --}}
  <aside class="filter-sidebar" :class="sidebarOpen ? 'open' : ''">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
      <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Filters</span>
      <a href="{{ route('intl.tutors.index') }}" style="font-size:12px;color:#F59E0B;font-weight:600;">Clear All</a>
    </div>

    <form method="GET" action="{{ route('intl.tutors.index') }}">

      {{-- Search --}}
      <label class="filter-label" for="f-search">Search</label>
      <input id="f-search" type="text" name="search" value="{{ $search }}"
             placeholder="Name or keyword..."
             class="intl-input" style="margin-bottom:4px;">

      {{-- Subject --}}
      <label class="filter-label" for="f-subject">Subject</label>
      <select id="f-subject" name="subject" class="intl-input" style="height:44px;">
        <option value="">Any subject</option>
        @foreach($subjects as $s)
          <option value="{{ $s->id }}" @selected(isset($subjectId) && $subjectId == $s->id)>{{ $s->name }}</option>
        @endforeach
      </select>

      {{-- Exam Board --}}
      <label class="filter-label" for="f-board">Exam Board</label>
      <select id="f-board" name="exam_board" class="intl-input" style="height:44px;">
        <option value="">Any curriculum</option>
        @foreach($curricula as $c)
          <option value="{{ $c->slug }}" @selected(isset($examBoard) && $examBoard === $c->slug)>{{ $c->name }}</option>
        @endforeach
      </select>

      {{-- Min Rating --}}
      <label class="filter-label" for="f-rating">Min Rating</label>
      <select id="f-rating" name="min_rating" class="intl-input" style="height:44px;">
        <option value="">Any rating</option>
        <option value="4"   @selected(isset($minRating) && $minRating == 4)>4★ and above</option>
        <option value="4.5" @selected(isset($minRating) && $minRating == 4.5)>4.5★ and above</option>
      </select>

      {{-- Rate range --}}
      <label class="filter-label">Hourly Rate (USD)</label>
      <div style="display:flex;gap:8px;align-items:center;">
        <input type="number" name="min_rate" value="{{ $minRate ?? '' }}" placeholder="Min $"
               class="intl-input" style="height:40px;font-size:13px;" min="0">
        <span style="color:rgba(26,45,61,.4);flex-shrink:0;">–</span>
        <input type="number" name="max_rate" value="{{ $maxRate ?? '' }}" placeholder="Max $"
               class="intl-input" style="height:40px;font-size:13px;" min="0">
      </div>

      {{-- Online Now --}}
      <label class="filter-label" style="margin-top:16px;">Availability</label>
      <label style="display:flex;align-items:center;gap:10px;font-size:14px;font-weight:500;color:#1A2D3D;cursor:pointer;padding:10px;border-radius:10px;border:1.5px solid {{ $onlineOnly ? '#10B981' : 'rgba(26,45,61,.12)' }};background:{{ $onlineOnly ? 'rgba(16,185,129,.06)' : '#fff' }};">
        <input type="checkbox" name="online_only" value="1" {{ $onlineOnly ? 'checked' : '' }}
               style="width:16px;height:16px;accent-color:#10B981;">
        <span style="display:flex;align-items:center;gap:6px;">
          <span style="width:8px;height:8px;background:#10B981;border-radius:50%;display:inline-block;"></span>
          Online Now only
        </span>
      </label>

      {{-- Sort --}}
      <label class="filter-label" for="f-sort">Sort By</label>
      <select id="f-sort" name="sort" class="intl-input" style="height:44px;">
        <option value="rating" @selected(isset($sort) && $sort === 'rating')>Highest Rated</option>
        <option value="price_asc" @selected(isset($sort) && $sort === 'price_asc')>Price: Low → High</option>
        <option value="price_desc" @selected(isset($sort) && $sort === 'price_desc')>Price: High → Low</option>
        <option value="sessions" @selected(isset($sort) && $sort === 'sessions')>Most Sessions</option>
      </select>

      <button type="submit" class="intl-btn intl-btn-primary" style="width:100%;margin-top:20px;border-radius:12px;">
        <i class="fa-solid fa-filter"></i> Apply Filters
      </button>
    </form>
  </aside>

  {{-- ───────────────── MAIN AREA ───────────────── --}}
  <div class="tutors-main">

    {{-- Header band --}}
    <div style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:32px 24px;">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
          <h1 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(22px,3vw,32px);color:#fff;margin-bottom:6px;">
            Find International Tutors
          </h1>
          <p style="font-size:14px;color:rgba(255,255,255,.55);">Expert educators for Cambridge, IB, Edexcel &amp; SAT/ACT</p>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
          @if(isset($onlineCount) && $onlineCount > 0)
          <span style="display:flex;align-items:center;gap:6px;background:rgba(16,185,129,.18);color:#10B981;font-size:13px;font-weight:700;padding:7px 14px;border-radius:999px;border:1px solid rgba(16,185,129,.3);">
            <span style="width:8px;height:8px;background:#10B981;border-radius:50%;animation:intl-pulse 2s infinite;display:inline-block;"></span>
            {{ $onlineCount }} tutor{{ $onlineCount == 1 ? '' : 's' }} available now
          </span>
          @endif
          <button class="mob-filter-toggle intl-btn intl-btn-primary" style="font-size:13px;padding:9px 18px;" @click="sidebarOpen=true">
            <i class="fa-solid fa-sliders"></i> Filters
          </button>
        </div>
      </div>
    </div>

    {{-- Results count --}}
    <div style="padding:14px 24px;background:#fff;border-bottom:1px solid rgba(26,45,61,.08);font-size:14px;color:rgba(26,45,61,.55);">
      <strong style="color:#1A2D3D;">{{ $tutors->total() }}</strong> tutor{{ $tutors->total() == 1 ? '' : 's' }} found
      @if($search) · matching <em>"{{ $search }}"</em> @endif
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="intl-flash intl-flash-ok" style="margin:16px 24px 0;">
      <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Tutor cards --}}
    <div class="tutor-cards-grid">
      @forelse($tutors as $tutor)
      @php
        $isOnline = $tutor->is_online && $tutor->online_until && $tutor->online_until > now();
        $doc = $tutor->documents->first();
      @endphp
      <div class="intl-card" style="padding:20px;transition:transform .2s,box-shadow .2s;"
           onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 32px rgba(26,45,61,.12)'"
           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">

        {{-- Avatar + Name --}}
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
          <div style="position:relative;flex-shrink:0;">
            @if($doc)
              <img src="{{ asset('storage/'.$doc->file_path) }}" alt="{{ $tutor->user->name }}"
                   style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2.5px solid {{ $isOnline ? '#10B981' : '#e5e7eb' }};">
            @else
              <div style="width:60px;height:60px;border-radius:50%;background:#1A2D3D;display:flex;align-items:center;justify-content:center;border:2.5px solid {{ $isOnline ? '#10B981' : '#e5e7eb' }};">
                <span style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#F59E0B;">{{ strtoupper(substr($tutor->user->name,0,1)) }}</span>
              </div>
            @endif
            @if($isOnline)
              <span style="position:absolute;bottom:2px;right:2px;width:12px;height:12px;background:#10B981;border-radius:50%;border:2px solid #fff;animation:intl-pulse 2s infinite;"></span>
            @endif
          </div>
          <div style="flex:1;min-width:0;">
            <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
              <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tutor->user->name }}</span>
              @if($tutor->is_approved)
                <span class="intl-badge" style="background:rgba(245,158,11,.12);color:#D97706;font-size:10px;">✓ TSC Verified</span>
              @endif
            </div>
            @if($isOnline)
              <span style="font-size:11px;font-weight:700;color:#10B981;">● Online Now</span>
            @endif
          </div>
        </div>

        {{-- Curricula tags --}}
        @php $intlCurricula = $tutor->approvedCurricula->where('track','international'); @endphp
        @if($intlCurricula->count())
        <div style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:10px;">
          @foreach($intlCurricula as $c)
            <span class="intl-badge" style="background:rgba(26,45,61,.08);color:#1A2D3D;font-size:10px;">{{ $c->name }}</span>
          @endforeach
        </div>
        @endif

        {{-- Subjects --}}
        <p style="font-size:13px;color:rgba(26,45,61,.6);margin-bottom:10px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
          {{ $tutor->subjects->pluck('name')->join(', ') ?: '—' }}
        </p>

        {{-- Rating --}}
        <div style="font-size:13px;color:rgba(26,45,61,.6);margin-bottom:12px;">
          <span style="color:#F59E0B;font-weight:700;">★ {{ number_format($tutor->rating_avg ?? 0, 1) }}</span>
          <span style="color:rgba(26,45,61,.4);font-size:12px;">({{ $tutor->total_reviews ?? 0 }} reviews)</span>
        </div>

        {{-- Rate --}}
        <div style="font-family:'Playfair Display',Georgia,serif;font-size:22px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">
          ${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-family:'Inter',sans-serif;font-size:13px;font-weight:400;color:rgba(26,45,61,.45);">/hr</span>
        </div>

        {{-- Buttons --}}
        <div style="display:flex;gap:7px;flex-wrap:wrap;">
          <a href="{{ route('intl.tutors.show', $tutor->id) }}"
             class="intl-btn intl-btn-secondary" style="flex:1;font-size:12px;padding:8px 12px;">
            View Profile
          </a>
          <a href="{{ route('tutors.show', $tutor->id) }}"
             class="intl-btn intl-btn-primary" style="flex:1;font-size:12px;padding:8px 12px;">
            Book Now
          </a>
          @auth
            @if(Route::has('wishlist.toggle'))
              <a href="{{ route('wishlist.toggle', $tutor->id) }}"
                 class="intl-btn" style="padding:8px 12px;background:rgba(26,45,61,.06);color:#1A2D3D;font-size:12px;border-radius:10px;" title="Save tutor">
                Save ❤️
              </a>
            @else
              <button onclick="alert('Wishlist coming soon!')"
                      class="intl-btn" style="padding:8px 12px;background:rgba(26,45,61,.06);color:#1A2D3D;font-size:12px;border-radius:10px;" title="Save tutor">
                Save ❤️
              </button>
            @endif
          @else
            <button onclick="alert('Sign in to save tutors')"
                    class="intl-btn" style="padding:8px 12px;background:rgba(26,45,61,.06);color:#1A2D3D;font-size:12px;border-radius:10px;" title="Save tutor">
              Save ❤️
            </button>
          @endauth
        </div>
      </div>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:72px 24px;">
        <i class="fa-solid fa-user-graduate" style="font-size:48px;color:rgba(26,45,61,.2);display:block;margin-bottom:16px;"></i>
        <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:22px;color:#1A2D3D;margin-bottom:8px;">No tutors found</h3>
        <p style="font-size:14px;color:rgba(26,45,61,.5);margin-bottom:20px;">Try adjusting your filters or clearing the search.</p>
        <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary">Clear Filters</a>
      </div>
      @endforelse
    </div>

    {{-- Pagination --}}
    @if($tutors->hasPages())
    <div style="padding:20px 24px;border-top:1px solid rgba(26,45,61,.08);">
      {!! $tutors->links() !!}
    </div>
    @endif
  </div>
</div>

@include('international.partials.footer')
</body>
</html>
