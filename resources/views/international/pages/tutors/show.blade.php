<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>{{ $tutor->user->name }} — Mwalimu Global</title>
</head>
<body>
@include('international.partials.nav')

<div style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:48px 0 36px;">
  <div class="intl-container">
    <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
      <div style="position:relative;flex-shrink:0;">
        <img src="{{ $tutor->user->avatar_url }}" alt="{{ $tutor->user->name }}"
             style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.3);">
        @if($tutor->is_online && $tutor->online_until && $tutor->online_until > now())
          <span style="position:absolute;bottom:4px;right:4px;width:16px;height:16px;background:#10B981;border-radius:50%;border:3px solid #1A2D3D;"></span>
        @endif
      </div>
      <div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
          <h1 style="font-size:clamp(22px,3.5vw,34px);color:#fff;">{{ $tutor->user->name }}</h1>
          @if($tutor->is_approved)
            <span class="intl-badge" style="background:rgba(245,158,11,.2);color:#F59E0B;"><i class="fa-solid fa-shield-halved"></i> TSC Verified</span>
          @endif
          @if($tutor->is_online && $tutor->online_until && $tutor->online_until > now())
            <span class="intl-badge" style="background:rgba(16,185,129,.2);color:#10B981;"><i class="fa-solid fa-circle" style="font-size:7px;"></i> Online Now</span>
          @endif
        </div>
        <p style="color:rgba(255,255,255,.65);font-size:15px;margin-bottom:10px;">{{ $tutor->subjects->pluck('name')->implode(' · ') }}</p>
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
          <span style="color:#F59E0B;font-size:14px;font-weight:600;">
            @for($i=1;$i<=5;$i++)
              <i class="fa-{{ $i <= round($tutor->rating_avg ?? 0) ? 'solid' : 'regular' }} fa-star"></i>
            @endfor
            {{ number_format($tutor->rating_avg ?? 0, 1) }} ({{ $tutor->total_reviews ?? 0 }} reviews)
          </span>
          <span style="font-size:22px;font-weight:700;color:#F59E0B;">${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-size:14px;font-weight:400;color:rgba(255,255,255,.5);">/hr</span></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="intl-container" style="padding-top:32px;padding-bottom:48px;">
  <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap;">

    {{-- Left: Details --}}
    <div style="flex:2;min-width:280px;">
      @if($tutor->bio)
        <div class="intl-card" style="padding:24px;margin-bottom:20px;">
          <h2 style="font-size:17px;font-weight:700;color:#1A2D3D;margin-bottom:12px;">About</h2>
          <p style="color:rgba(26,45,61,.75);line-height:1.75;">{{ $tutor->bio }}</p>
        </div>
      @endif

      <div class="intl-card" style="padding:24px;margin-bottom:20px;">
        <h2 style="font-size:17px;font-weight:700;color:#1A2D3D;margin-bottom:14px;">Subjects</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          @foreach($tutor->subjects as $sub)
            <span style="padding:6px 14px;border-radius:999px;border:1.5px solid #F59E0B;color:#D97706;font-size:13px;font-weight:600;">{{ $sub->name }}</span>
          @endforeach
        </div>
      </div>

      @if($tutor->approvedCurricula->where('track','international')->isNotEmpty())
        <div class="intl-card" style="padding:24px;margin-bottom:20px;">
          <h2 style="font-size:17px;font-weight:700;color:#1A2D3D;margin-bottom:14px;">Exam Boards</h2>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @foreach($tutor->approvedCurricula->where('track','international') as $cur)
              <span style="padding:6px 14px;border-radius:999px;background:rgba(26,45,61,.07);color:#1A2D3D;font-size:13px;font-weight:600;">{{ $cur->name }}</span>
            @endforeach
          </div>
        </div>
      @endif

      <div class="intl-card" style="padding:24px;">
        <h2 style="font-size:17px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Reviews</h2>
        @forelse($tutor->reviews->take(10) as $review)
          <div style="padding-bottom:16px;margin-bottom:16px;border-bottom:1px solid rgba(26,45,61,.08);">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
              <span style="font-size:14px;font-weight:600;color:#1A2D3D;">{{ $review->student->name ?? 'Student' }}</span>
              <span style="color:#F59E0B;font-size:12px;">
                @for($i=1;$i<=5;$i++)
                  <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                @endfor
              </span>
            </div>
            @if($review->comment)
              <p style="font-size:14px;color:rgba(26,45,61,.65);">{{ $review->comment }}</p>
            @endif
            <p style="font-size:12px;color:rgba(26,45,61,.4);margin-top:4px;">{{ $review->created_at->format('M j, Y') }}</p>
          </div>
        @empty
          <p style="color:rgba(26,45,61,.5);font-size:14px;">No reviews yet.</p>
        @endforelse
      </div>
    </div>

    {{-- Right: Booking Widget --}}
    <div style="width:300px;flex-shrink:0;" class="intl-booking-widget">
      <div class="intl-card" style="padding:24px;position:sticky;top:84px;">
        <h3 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:4px;">Book a session</h3>
        <p style="font-size:13px;color:rgba(26,45,61,.55);margin-bottom:20px;">with {{ $tutor->user->name }}</p>
        <div style="font-size:28px;font-weight:700;color:#1A2D3D;margin-bottom:20px;">
          ${{ number_format($tutor->hourly_rate ?? 0, 0) }}<span style="font-size:14px;font-weight:400;color:rgba(26,45,61,.5);">/hr</span>
        </div>
        @auth
          <form method="POST" action="{{ route('bookings.store') }}" x-data="bookingWidget({{ $tutor->hourly_rate ?? 0 }})">
            @csrf
            <input type="hidden" name="tutor_id" value="{{ $tutor->user_id }}">
            <input type="hidden" name="subject_id" value="{{ $tutor->subjects->first()?->id }}">
            <div style="margin-bottom:16px;">
              <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:8px;">Duration</label>
              <div style="display:flex;gap:8px;">
                @foreach([30 => '30 min', 60 => '1 hr', 90 => '1.5 hr'] as $mins => $label)
                  <button type="button" x-on:click="duration = {{ $mins }}"
                          :style="duration === {{ $mins }} ? 'background:#1A2D3D;color:#fff;border-color:#1A2D3D;' : 'background:#fff;color:#1A2D3D;'"
                          style="flex:1;padding:9px 4px;border-radius:10px;border:1.5px solid var(--border);cursor:pointer;font-size:13px;font-weight:600;font-family:inherit;transition:all .15s;">
                    {{ $label }}
                  </button>
                @endforeach
              </div>
              <input type="hidden" name="duration_minutes" x-bind:value="duration">
            </div>
            <div style="margin-bottom:20px;padding:12px;background:#f8f9fa;border-radius:10px;text-align:center;">
              <span style="font-size:12px;color:rgba(26,45,61,.55);">Estimated price</span>
              <div style="font-size:22px;font-weight:700;color:#1A2D3D;margin-top:2px;">
                $<span x-text="price"></span>
              </div>
            </div>
            <div style="margin-bottom:16px;">
              <label style="font-size:12px;font-weight:600;color:rgba(26,45,61,.6);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:6px;">Date & Time</label>
              <input type="datetime-local" name="scheduled_at" required class="intl-input">
            </div>
            <button type="submit" class="intl-btn intl-btn-primary" style="width:100%;justify-content:center;padding:13px;">Book Now</button>
          </form>
          <p style="font-size:12px;color:rgba(26,45,61,.45);text-align:center;margin-top:12px;"><i class="fa-solid fa-lock" style="font-size:10px;"></i> Secure payment via Paystack</p>
        @else
          <a href="{{ route('login') }}" class="intl-btn intl-btn-primary" style="width:100%;justify-content:center;padding:13px;">Sign in to Book</a>
        @endauth
      </div>
    </div>

  </div>
</div>

@include('international.partials.footer')
<script>
function bookingWidget(hourlyRate) {
  return {
    duration: 60,
    get price() {
      return ((hourlyRate / 60) * this.duration).toFixed(2);
    }
  }
}
</script>
<style>
@media(max-width:767px){ .intl-booking-widget{ width:100% !important; } }
</style>
</body>
</html>
