<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>Find International Tutors — Mwalimu Global</title>
</head>
<body>
@include('international.partials.nav')

<div style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:40px 0;">
  <div class="intl-container">
    <h1 style="font-size:clamp(24px,4vw,40px);color:#fff;margin-bottom:8px;">Find International Tutors</h1>
    <p style="color:rgba(255,255,255,.6);">Expert tutors for Cambridge, IB, Edexcel and more.</p>
    @if($onlineCount > 0)
      <div style="display:inline-flex;align-items:center;gap:8px;margin-top:16px;padding:8px 16px;border-radius:999px;background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);">
        <span style="width:8px;height:8px;border-radius:50%;background:#10B981;animation:pulse 2s infinite;"></span>
        <span style="color:#10B981;font-size:14px;font-weight:600;">{{ $onlineCount }} tutor{{ $onlineCount !== 1 ? 's' : '' }} available now</span>
      </div>
    @endif
  </div>
</div>

<div class="intl-container" style="padding-top:32px;padding-bottom:48px;">
  <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap;">

    {{-- Filter Sidebar --}}
    <div style="width:260px;flex-shrink:0;" class="intl-filter-sidebar">
      <div class="intl-card" style="padding:24px;position:sticky;top:84px;">
        <h3 style="font-size:14px;font-weight:700;color:#1A2D3D;margin-bottom:20px;text-transform:uppercase;letter-spacing:.06em;">Filters</h3>
        <form method="GET" action="{{ route('intl.tutors.index') }}">
          <div style="margin-bottom:16px;">
            <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Search</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Name, subject…" class="intl-input">
          </div>
          <div style="margin-bottom:16px;">
            <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Subject</label>
            <select name="subject" class="intl-input" style="appearance:none;">
              <option value="">All Subjects</option>
              @foreach($subjects as $sub)
                <option value="{{ $sub->id }}" {{ $subjectId == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
              @endforeach
            </select>
          </div>
          <div style="margin-bottom:16px;">
            <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Exam Board</label>
            <select name="exam_board" class="intl-input" style="appearance:none;">
              <option value="">All Boards</option>
              @foreach($curricula as $cur)
                <option value="{{ $cur->slug }}" {{ $examBoard === $cur->slug ? 'selected' : '' }}>{{ $cur->name }}</option>
              @endforeach
            </select>
          </div>
          <div style="margin-bottom:16px;">
            <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Min Rating</label>
            <select name="min_rating" class="intl-input" style="appearance:none;">
              <option value="">Any Rating</option>
              <option value="4" {{ $minRating == '4' ? 'selected' : '' }}>4★ & above</option>
              <option value="4.5" {{ $minRating == '4.5' ? 'selected' : '' }}>4.5★ & above</option>
            </select>
          </div>
          <div style="margin-bottom:16px;">
            <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Hourly Rate (USD)</label>
            <div style="display:flex;gap:8px;">
              <input type="number" name="min_rate" value="{{ $minRate }}" placeholder="Min" class="intl-input" min="0">
              <input type="number" name="max_rate" value="{{ $maxRate }}" placeholder="Max" class="intl-input" min="0">
            </div>
          </div>
          <div style="margin-bottom:16px;display:flex;align-items:center;gap:10px;">
            <input type="checkbox" name="online_only" value="1" id="online_only" {{ $onlineOnly ? 'checked' : '' }}
                   style="width:16px;height:16px;accent-color:#F59E0B;">
            <label for="online_only" style="font-size:14px;font-weight:500;color:#1A2D3D;cursor:pointer;">Online Now Only</label>
          </div>
          <div style="margin-bottom:20px;">
            <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Sort By</label>
            <select name="sort" class="intl-input" style="appearance:none;">
              <option value="rating_avg" {{ $sort === 'rating_avg' ? 'selected' : '' }}>Highest Rated</option>
              <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
              <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
              <option value="sessions" {{ $sort === 'sessions' ? 'selected' : '' }}>Most Sessions</option>
            </select>
          </div>
          <button type="submit" class="intl-btn intl-btn-primary" style="width:100%;justify-content:center;">Apply Filters</button>
          @if($search || $subjectId || $examBoard || $minRating || $minRate || $maxRate || $onlineOnly)
            <a href="{{ route('intl.tutors.index') }}" style="display:block;text-align:center;margin-top:12px;font-size:13px;color:rgba(26,45,61,.55);">Clear filters</a>
          @endif
        </form>
      </div>
    </div>

    {{-- Main Content --}}
    <div style="flex:1;min-width:0;">
      <div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <p style="font-size:14px;color:rgba(26,45,61,.6);">
          <strong style="color:#1A2D3D;">{{ $tutors->total() }}</strong> tutor{{ $tutors->total() !== 1 ? 's' : '' }} found
        </p>
      </div>

      @if($tutors->isEmpty())
        <div class="intl-card" style="padding:48px;text-align:center;">
          <i class="fa-solid fa-magnifying-glass" style="font-size:36px;color:rgba(26,45,61,.2);margin-bottom:16px;"></i>
          <h3 style="font-size:18px;color:#1A2D3D;margin-bottom:8px;">No tutors found</h3>
          <p style="color:rgba(26,45,61,.55);">Try adjusting your filters.</p>
        </div>
      @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;">
          @foreach($tutors as $tutor)
            <div class="intl-card" style="padding:22px;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 28px rgba(26,45,61,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
              <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                <div style="position:relative;flex-shrink:0;">
                  <img src="{{ $tutor->user->avatar_url }}" alt="{{ $tutor->user->name }}"
                       style="width:56px;height:56px;border-radius:50%;object-fit:cover;">
                  @if($tutor->is_online && $tutor->online_until && $tutor->online_until > now())
                    <span style="position:absolute;bottom:1px;right:1px;width:11px;height:11px;background:#10B981;border-radius:50%;border:2px solid #fff;"></span>
                  @endif
                </div>
                <div style="min-width:0;">
                  <h3 style="font-size:15px;font-weight:700;color:#1A2D3D;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tutor->user->name }}</h3>
                  <p style="font-size:12px;color:rgba(26,45,61,.55);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tutor->subjects->pluck('name')->take(3)->implode(', ') }}</p>
                </div>
              </div>
              <div style="display:flex;gap:5px;flex-wrap:wrap;margin-bottom:12px;">
                @foreach($tutor->approvedCurricula->where('track','international')->take(3) as $cur)
                  <span style="font-size:11px;font-weight:600;padding:2px 9px;border-radius:999px;background:rgba(245,158,11,.12);color:#D97706;">{{ $cur->name }}</span>
                @endforeach
              </div>
              <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                <span style="color:#F59E0B;font-size:13px;font-weight:600;">
                  @for($i=1;$i<=5;$i++)
                    <i class="fa-{{ $i <= round($tutor->rating_avg ?? 0) ? 'solid' : 'regular' }} fa-star" style="font-size:11px;"></i>
                  @endfor
                  {{ number_format($tutor->rating_avg ?? 0, 1) }}
                  <span style="color:rgba(26,45,61,.4);font-weight:400;">({{ $tutor->total_reviews ?? 0 }})</span>
                </span>
                <span style="font-size:17px;font-weight:700;color:#1A2D3D;">${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-size:12px;font-weight:400;color:rgba(26,45,61,.5);">/hr</span></span>
              </div>
              <div style="display:flex;gap:7px;flex-wrap:wrap;">
                <a href="{{ route('intl.tutors.show', $tutor->id) }}" class="intl-btn intl-btn-secondary" style="flex:1;font-size:12px;padding:8px 10px;min-width:0;">View</a>
                <a href="{{ route('tutors.show', $tutor->id) }}" class="intl-btn intl-btn-primary" style="flex:1;font-size:12px;padding:8px 10px;min-width:0;">Book</a>
                @auth
                  <form method="POST" action="{{ route('tutors.save', $tutor->id) }}" style="flex-shrink:0;">
                    @csrf
                    <button type="submit" style="height:36px;padding:0 11px;border-radius:999px;border:1.5px solid var(--border);background:#fff;cursor:pointer;font-size:14px;" title="Save tutor">❤️</button>
                  </form>
                @else
                  <button type="button" onclick="alert('Sign in to save tutors')" style="height:36px;padding:0 11px;border-radius:999px;border:1.5px solid var(--border);background:#fff;cursor:pointer;font-size:14px;" title="Save tutor">❤️</button>
                @endauth
              </div>
            </div>
          @endforeach
        </div>
        <div style="margin-top:32px;">{{ $tutors->links() }}</div>
      @endif
    </div>
  </div>
</div>

@include('international.partials.footer')
<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
@media(max-width:767px){ .intl-filter-sidebar{ width:100% !important; } }
</style>
</body>
</html>
