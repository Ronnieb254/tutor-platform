<!DOCTYPE html>
<html lang="en">
<head>
@php $pageTitle = ($tutor->user->name ?? 'Tutor Profile').' — Mwalimu Global'; @endphp
@include('international.partials.head')
<style>
/* Two-column body */
.profile-layout { display:grid; grid-template-columns:1fr; gap:28px; padding:40px 0; }
@media(min-width:1024px) { .profile-layout { grid-template-columns:2fr 1fr; align-items:start; } }

/* Sticky booking widget */
@media(min-width:1024px) { .booking-widget { position:sticky; top:84px; } }

/* Stars */
.star-filled { color:#F59E0B; }
.star-empty  { color:rgba(26,45,61,.2); }

/* Duration button */
.dur-btn {
  padding:9px 20px; border-radius:10px; border:2px solid rgba(26,45,61,.15);
  background:#fff; color:#1A2D3D; font-size:14px; font-weight:600;
  cursor:pointer; font-family:inherit; transition:all .15s;
}
.dur-btn.selected, .dur-btn:hover {
  border-color:#F59E0B; background:#F59E0B; color:#1A2D3D;
}

/* Pulse */
@keyframes intl-pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50%      { opacity:.5; transform:scale(1.15); }
}

/* Availability slot */
.avail-slot {
  display:inline-flex; align-items:center; gap:6px;
  padding:5px 14px; border-radius:999px;
  background:rgba(26,45,61,.06); color:#1A2D3D;
  font-size:13px; font-weight:500; margin:3px;
}
</style>
</head>
<body>
@include('international.partials.nav')

@php
  $isOnline = $tutor->is_online && $tutor->online_until && $tutor->online_until > now();
  $doc      = $tutor->documents->first();
@endphp

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HERO --}}
<section style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:60px 0 48px;position:relative;overflow:hidden;">
  <div style="position:absolute;top:-80px;right:-80px;width:400px;height:400px;background:rgba(245,158,11,.06);border-radius:50%;pointer-events:none;"></div>
  <div class="intl-container" style="position:relative;z-index:1;">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-start;gap:28px;">

      {{-- Avatar --}}
      <div style="position:relative;flex-shrink:0;">
        @if($doc)
          <img src="{{ asset('storage/'.$doc->file_path) }}" alt="{{ $tutor->user->name }}"
               style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:4px solid {{ $isOnline ? '#10B981' : 'rgba(255,255,255,.25)' }};">
        @else
          <div style="width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;border:4px solid {{ $isOnline ? '#10B981' : 'rgba(255,255,255,.2)' }};">
            <i class="fa-solid fa-user" style="color:#F59E0B;font-size:46px;"></i>
          </div>
        @endif
        @if($isOnline)
          <span style="position:absolute;bottom:6px;right:6px;width:18px;height:18px;background:#10B981;border-radius:50%;border:3px solid #1A2D3D;animation:intl-pulse 2s infinite;"></span>
        @endif
      </div>

      {{-- Info --}}
      <div style="flex:1;min-width:0;">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px;">
          <h1 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(26px,4vw,38px);color:#fff;">{{ $tutor->user->name }}</h1>
          @if($tutor->is_approved)
            <span style="background:#F59E0B;color:#1A2D3D;font-size:12px;font-weight:800;padding:4px 12px;border-radius:999px;">
              <i class="fa-solid fa-shield-halved"></i> TSC Verified
            </span>
          @endif
          @if($isOnline)
            <span style="background:rgba(16,185,129,.2);color:#10B981;font-size:12px;font-weight:700;padding:4px 12px;border-radius:999px;border:1px solid rgba(16,185,129,.3);">
              ● Online Now
            </span>
          @endif
        </div>

        <p style="font-size:16px;color:rgba(255,255,255,.7);margin-bottom:14px;max-width:600px;">
          {{ $tutor->subjects->pluck('name')->join(' · ') ?: 'General International Tutor' }}
        </p>

        <div style="display:flex;flex-wrap:wrap;gap:20px;align-items:center;">
          <div style="font-size:16px;">
            @for($i = 1; $i <= 5; $i++)
              <i class="fa-solid fa-star {{ $i <= round($tutor->rating_avg ?? 0) ? 'star-filled' : 'star-empty' }}"></i>
            @endfor
            <span style="color:rgba(255,255,255,.75);font-size:14px;margin-left:4px;">
              {{ number_format($tutor->rating_avg ?? 0, 1) }} ({{ $tutor->reviews->count() }} reviews)
            </span>
          </div>
          <div style="font-family:'Playfair Display',Georgia,serif;font-size:26px;font-weight:700;color:#F59E0B;">
            ${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-family:'Inter',sans-serif;font-size:14px;font-weight:400;color:rgba(255,255,255,.5);">/hr</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ BODY --}}
<div class="intl-container">
  <div class="profile-layout">

    {{-- ─── LEFT COLUMN ─── --}}
    <div>

      {{-- Flash --}}
      @if(session('success'))
      <div class="intl-flash intl-flash-ok" style="margin-bottom:20px;">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
      </div>
      @endif
      @if(session('error'))
      <div class="intl-flash intl-flash-err" style="margin-bottom:20px;">{{ session('error') }}</div>
      @endif

      {{-- About --}}
      <div class="intl-card" style="padding:28px;margin-bottom:20px;">
        <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:14px;">About</h2>
        <p style="font-size:15px;color:rgba(26,45,61,.7);line-height:1.85;">{{ $tutor->bio ?? 'No bio provided.' }}</p>
      </div>

      {{-- Subjects --}}
      @if($tutor->subjects->count())
      <div class="intl-card" style="padding:28px;margin-bottom:20px;">
        <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:16px;">Subjects</h2>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          @foreach($tutor->subjects as $subject)
            <span style="display:inline-flex;align-items:center;padding:7px 16px;border-radius:999px;border:2px solid #F59E0B;color:#1A2D3D;font-size:13px;font-weight:600;">
              {{ $subject->name }}
            </span>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Exam Boards --}}
      @php $intlCurricula = $tutor->approvedCurricula->where('track','international'); @endphp
      @if($intlCurricula->count())
      <div class="intl-card" style="padding:28px;margin-bottom:20px;">
        <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:16px;">Exam Boards</h2>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          @foreach($intlCurricula as $c)
            <span style="display:inline-flex;align-items:center;gap:6px;padding:7px 16px;border-radius:999px;background:#F59E0B;color:#1A2D3D;font-size:13px;font-weight:700;">
              <i class="fa-solid fa-graduation-cap" style="font-size:11px;"></i> {{ $c->name }}
            </span>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Availability --}}
      @if(isset($tutor->availabilities) && $tutor->availabilities->count())
      <div class="intl-card" style="padding:28px;margin-bottom:20px;">
        <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:16px;">Availability</h2>
        <div style="display:flex;flex-wrap:wrap;">
          @foreach($tutor->availabilities as $slot)
            <span class="avail-slot">
              <i class="fa-solid fa-clock" style="font-size:11px;color:#F59E0B;"></i>
              <strong>{{ $slot->day ?? $slot->day_of_week ?? '' }}</strong>
              @if(isset($slot->start_time) && isset($slot->end_time))
                · {{ $slot->start_time }} – {{ $slot->end_time }}
              @endif
            </span>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Reviews --}}
      <div class="intl-card" style="padding:28px;margin-bottom:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
          <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;">
            Reviews <span style="font-size:14px;font-weight:400;color:rgba(26,45,61,.45);">({{ $tutor->reviews->count() }})</span>
          </h2>
        </div>
        @forelse($tutor->reviews->take(10) as $review)
        <div style="padding-bottom:18px;margin-bottom:18px;border-bottom:1px solid rgba(26,45,61,.07);">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;flex-wrap:wrap;gap:6px;">
            <span style="font-weight:700;font-size:14px;color:#1A2D3D;">
              {{ $review->student->name ?? $review->reviewer_name ?? 'Anonymous' }}
            </span>
            <div style="display:flex;align-items:center;gap:6px;">
              <div>
                @for($i = 1; $i <= 5; $i++)
                  <i class="fa-solid fa-star {{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}" style="font-size:12px;"></i>
                @endfor
              </div>
              <span style="font-size:12px;color:rgba(26,45,61,.4);">{{ $review->created_at->format('M Y') }}</span>
            </div>
          </div>
          @if($review->comment)
          <p style="font-size:14px;color:rgba(26,45,61,.65);line-height:1.75;">{{ $review->comment }}</p>
          @endif
        </div>
        @empty
        <div style="text-align:center;padding:32px;color:rgba(26,45,61,.4);">
          <i class="fa-regular fa-star" style="font-size:36px;display:block;margin-bottom:10px;"></i>
          No reviews yet.
        </div>
        @endforelse
      </div>
    </div>

    {{-- ─── RIGHT COLUMN — BOOKING WIDGET ─── --}}
    <div class="booking-widget">
      <div class="intl-card" style="padding:28px;">
        <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:19px;color:#1A2D3D;margin-bottom:4px;">
          Book a session with {{ explode(' ', $tutor->user->name)[0] }}
        </h2>
        <p style="font-size:14px;color:rgba(26,45,61,.5);margin-bottom:20px;">Select duration, date, and subject below.</p>

        {{-- Current rate display --}}
        <div style="background:rgba(245,158,11,.08);border:1.5px solid rgba(245,158,11,.2);border-radius:12px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;">
          <span style="font-size:14px;font-weight:600;color:rgba(26,45,61,.65);">Hourly Rate</span>
          <span style="font-family:'Playfair Display',Georgia,serif;font-size:22px;font-weight:700;color:#1A2D3D;">
            ${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-family:'Inter',sans-serif;font-size:13px;font-weight:400;color:rgba(26,45,61,.45);">/hr</span>
          </span>
        </div>

        {{-- Duration selector --}}
        <div style="margin-bottom:18px;">
          <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);display:block;margin-bottom:8px;">Duration</label>
          <div style="display:flex;gap:8px;">
            <button type="button" class="dur-btn selected" onclick="selectDuration(this, 30)">30 min</button>
            <button type="button" class="dur-btn" onclick="selectDuration(this, 60)">1 hour</button>
            <button type="button" class="dur-btn" onclick="selectDuration(this, 90)">90 min</button>
          </div>
        </div>

        {{-- Price preview --}}
        <div style="background:rgba(26,45,61,.04);border-radius:10px;padding:12px 16px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;">
          <span style="font-size:13px;font-weight:600;color:rgba(26,45,61,.6);">Session Cost</span>
          <span id="price-preview" style="font-family:'Playfair Display',Georgia,serif;font-size:20px;font-weight:700;color:#1A2D3D;">
            ${{ number_format(($tutor->hourly_rate ?? 0) / 2, 2) }}
          </span>
        </div>

        @auth
        <form method="POST" action="{{ route('bookings.store') }}">
          @csrf
          <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
          <input type="hidden" name="duration_minutes" id="duration-hidden" value="30">

          {{-- Subject --}}
          <div style="margin-bottom:14px;">
            <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);display:block;margin-bottom:6px;">Subject</label>
            <select name="subject_id" class="intl-input" style="height:44px;">
              <option value="">Select subject</option>
              @foreach($tutor->subjects as $sub)
                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
              @endforeach
            </select>
          </div>

          {{-- Date & Time --}}
          <div style="margin-bottom:20px;">
            <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);display:block;margin-bottom:6px;">Date &amp; Time</label>
            <input type="datetime-local" name="scheduled_at" class="intl-input" required style="height:44px;">
          </div>

          <button type="submit" class="intl-btn intl-btn-primary" style="width:100%;border-radius:12px;font-size:15px;padding:14px;">
            <i class="fa-solid fa-calendar-check"></i> Book Now
          </button>
        </form>
        @else
        <div style="text-align:center;padding:16px 0;">
          <p style="font-size:14px;color:rgba(26,45,61,.55);margin-bottom:16px;">Sign in to book a session</p>
          <a href="{{ route('login') }}" class="intl-btn intl-btn-primary" style="width:100%;border-radius:12px;font-size:15px;padding:14px;display:flex;justify-content:center;">
            <i class="fa-solid fa-right-to-bracket"></i> Sign In to Book
          </a>
        </div>
        @endauth

        {{-- Trust note --}}
        <div style="margin-top:16px;text-align:center;font-size:12px;color:rgba(26,45,61,.4);display:flex;align-items:center;justify-content:center;gap:5px;">
          <i class="fa-solid fa-shield-halved" style="color:#10B981;"></i>
          Secure payment via Paystack
        </div>
      </div>

      {{-- Back link --}}
      <div style="margin-top:12px;text-align:center;">
        <a href="{{ route('intl.tutors.index') }}" style="font-size:13px;color:rgba(26,45,61,.5);">
          <i class="fa-solid fa-arrow-left" style="font-size:11px;"></i> Back to tutors
        </a>
      </div>
    </div>
  </div>
</div>

@include('international.partials.footer')

<script>
const rate = {{ $tutor->hourly_rate ?? 0 }};

function selectDuration(btn, mins) {
  document.querySelectorAll('.dur-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  updatePrice(mins);
}

function updatePrice(mins) {
  const cost = (rate / 60) * mins;
  document.getElementById('price-preview').textContent = '$' + cost.toFixed(2);
  const hidden = document.getElementById('duration-hidden');
  if (hidden) hidden.value = mins;
}

// Initialize
updatePrice(30);
</script>
</body>
</html>
