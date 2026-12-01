<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>Tutor Dashboard — Mwalimu Global</title>
<style>
.intl-layout { display:flex; min-height:100vh; }
.intl-sidebar { width:256px; background:#1A2D3D; flex-shrink:0; display:flex; flex-direction:column; }
.intl-main { flex:1; min-width:0; background:#F8F9FA; }
.intl-sidebar-link { display:flex; align-items:center; gap:10px; padding:11px 20px; font-size:14px; font-weight:500; color:rgba(255,255,255,.65); border-radius:10px; margin:2px 10px; transition:all .15s; text-decoration:none; cursor:pointer; }
.intl-sidebar-link:hover, .intl-sidebar-link.active { background:rgba(245,158,11,.18); color:#F59E0B; }
.intl-sidebar-link i { width:16px; text-align:center; }
@media(max-width:1023px){ .intl-sidebar{ display:none; } .intl-sidebar.open{ display:flex; position:fixed; top:0; left:0; bottom:0; z-index:200; } }
</style>
</head>
<body>
<div class="intl-layout" x-data="{ tab: 'overview', sidebarOpen: false }">

  {{-- Sidebar --}}
  <aside class="intl-sidebar" :class="sidebarOpen ? 'open' : ''">
    <div style="padding:20px 16px 10px;border-bottom:1px solid rgba(255,255,255,.08);">
      <a href="{{ route('intl.home') }}" style="display:flex;align-items:center;gap:8px;text-decoration:none;">
        <i class="fa-solid fa-globe" style="color:#F59E0B;font-size:18px;"></i>
        <span style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#fff;">Mwalimu Global</span>
      </a>
    </div>
    <nav style="flex:1;padding:12px 0;overflow-y:auto;">
      @foreach([
        ['overview','fa-chart-bar','Overview'],
        ['online','fa-wifi','Go Online'],
        ['bookings','fa-calendar','My Bookings'],
        ['earnings','fa-dollar-sign','Earnings'],
        ['rate','fa-tag','My Rate'],
        ['profile','fa-user','Profile'],
      ] as [$t,$icon,$label])
        <a href="#" @click.prevent="tab='{{ $t }}';sidebarOpen=false"
           :class="tab==='{{ $t }}' ? 'active' : ''"
           class="intl-sidebar-link">
          <i class="fa-solid {{ $icon }}"></i> {{ $label }}
        </a>
      @endforeach
    </nav>
    <div style="padding:16px;border-top:1px solid rgba(255,255,255,.08);">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
        <img src="{{ $user->avatar_url }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
        <div style="min-width:0;">
          <div style="font-size:13px;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $user->name }}</div>
          <span style="font-size:11px;padding:1px 8px;border-radius:999px;background:rgba(245,158,11,.2);color:#F59E0B;font-weight:600;">Tutor</span>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}" style="margin-top:12px;">@csrf
        <button type="submit" style="width:100%;padding:9px;border-radius:10px;background:rgba(220,38,38,.15);color:#FCA5A5;border:1px solid rgba(220,38,38,.2);font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;">
          <i class="fa-solid fa-right-from-bracket"></i> Sign Out
        </button>
      </form>
    </div>
  </aside>

  {{-- Main --}}
  <div class="intl-main">
    {{-- Topbar --}}
    <div style="background:#fff;border-bottom:1px solid rgba(26,45,61,.08);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
      <div style="display:flex;align-items:center;gap:12px;">
        <button @click="sidebarOpen=!sidebarOpen" class="intl-ham-dash" style="display:none;width:38px;height:38px;border-radius:10px;border:1.5px solid rgba(26,45,61,.1);background:#fff;cursor:pointer;align-items:center;justify-content:center;">
          <i class="fa-solid fa-bars" style="font-size:14px;color:#1A2D3D;"></i>
        </button>
        <h1 style="font-size:17px;font-weight:700;color:#1A2D3D;" x-text="tab.charAt(0).toUpperCase() + tab.slice(1)"></h1>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        @if($unreadNotifs > 0)
          <span style="display:flex;align-items:center;gap:5px;padding:4px 11px;border-radius:999px;background:rgba(245,158,11,.12);color:#D97706;font-size:13px;font-weight:600;">
            <i class="fa-solid fa-bell" style="font-size:11px;"></i> {{ $unreadNotifs }}
          </span>
        @endif
      </div>
    </div>

    <div style="padding:24px;">
      @if(session('success'))
        <div class="intl-flash intl-flash-ok"><i class="fa-solid fa-check-circle"></i> {{ session('success') }}</div>
      @endif

      {{-- Overview Tab --}}
      <div x-show="tab === 'overview'">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:28px;">
          @foreach([
            ['fa-graduation-cap','#F59E0B','Total Sessions',$totalSessions],
            ['fa-clock','#10B981','Pending',$pendingBookings->count()],
            ['fa-dollar-sign','#1A2D3D','Earnings (Month)','$'.number_format($earningsThisMonth/100,2)],
            ['fa-star','#6366F1','Avg Rating',number_format($avgRating,1).'★'],
          ] as [$icon,$color,$label,$val])
            <div class="intl-card" style="padding:20px;">
              <div style="width:40px;height:40px;border-radius:10px;background:{{ $color }}1a;display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
                <i class="fa-solid {{ $icon }}" style="color:{{ $color }};font-size:16px;"></i>
              </div>
              <div style="font-size:11px;font-weight:600;color:rgba(26,45,61,.5);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">{{ $label }}</div>
              <div style="font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:#1A2D3D;">{{ $val }}</div>
            </div>
          @endforeach
        </div>

        {{-- Go Online Widget (inline on overview) --}}
        <div class="intl-card" style="padding:24px;margin-bottom:20px;">
          <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
            <i class="fa-solid fa-wifi" style="color:#F59E0B;"></i> Online Status
          </h2>
          @if(!$profile || !$profile->is_online || ($profile->online_until && $profile->online_until->isPast()))
            <div style="display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:12px;background:rgba(26,45,61,.05);margin-bottom:16px;">
              <span style="width:10px;height:10px;border-radius:50%;background:rgba(26,45,61,.3);flex-shrink:0;"></span>
              <div>
                <div style="font-size:15px;font-weight:700;color:#1A2D3D;">You're Offline</div>
                <div style="font-size:13px;color:rgba(26,45,61,.5);">Go online to receive instant booking requests</div>
              </div>
            </div>
            <form method="POST" action="{{ route('tutor.go-online') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
              @csrf
              <div style="flex:1;min-width:200px;">
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.45);margin-bottom:6px;display:block;">How long will you be available?</label>
                <select name="duration" required class="intl-input">
                  <option value="30">30 minutes</option>
                  <option value="60" selected>1 hour</option>
                  <option value="120">2 hours</option>
                  <option value="180">3 hours</option>
                </select>
              </div>
              <button type="submit" class="intl-btn intl-btn-primary" style="height:44px;padding:0 24px;background:#F59E0B;color:#1A2D3D;font-weight:700;">
                <i class="fa-solid fa-wifi"></i> Go Online
              </button>
            </form>
          @else
            <div style="display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:12px;background:rgba(16,185,129,.08);margin-bottom:16px;">
              <span style="width:10px;height:10px;border-radius:50%;background:#10B981;animation:pulse 2s infinite;flex-shrink:0;"></span>
              <div>
                <div style="font-size:15px;font-weight:700;color:#059669;">You're Online</div>
                <div style="font-size:13px;color:rgba(26,45,61,.55);">
                  Available until {{ $profile->online_until->format('g:i A') }}
                </div>
              </div>
            </div>
            <form method="POST" action="{{ route('tutor.go-offline') }}">
              @csrf
              <button type="submit" class="intl-btn" style="background:#DC2626;color:#fff;padding:10px 20px;">
                <i class="fa-solid fa-power-off"></i> Go Offline
              </button>
            </form>
          @endif
        </div>

        {{-- Current Rate --}}
        <div class="intl-card" style="padding:24px;">
          <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:4px;">Your Hourly Rate</h2>
          <div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:700;color:#1A2D3D;margin:8px 0;">
            ${{ number_format($profile->hourly_rate ?? 0, 0) }}<span style="font-size:16px;font-weight:400;color:rgba(26,45,61,.5);">/hr</span>
          </div>
          <button type="button" @click="tab='rate'" class="intl-btn intl-btn-secondary" style="font-size:13px;padding:8px 18px;">Update Rate</button>
        </div>
      </div>

      {{-- Go Online Tab --}}
      <div x-show="tab === 'online'" x-cloak>
        <div class="intl-card" style="padding:32px;max-width:520px;">
          <h2 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:20px;">Online Status</h2>
          @if(!$profile || !$profile->is_online || ($profile->online_until && $profile->online_until->isPast()))
            <div style="display:flex;align-items:center;gap:12px;padding:16px 20px;border-radius:12px;background:rgba(26,45,61,.05);margin-bottom:24px;">
              <span style="width:12px;height:12px;border-radius:50%;background:rgba(26,45,61,.3);flex-shrink:0;"></span>
              <div>
                <div style="font-size:16px;font-weight:700;color:#1A2D3D;">Currently Offline</div>
                <div style="font-size:13px;color:rgba(26,45,61,.5);">Students cannot request instant sessions while you're offline.</div>
              </div>
            </div>
            <form method="POST" action="{{ route('tutor.go-online') }}">
              @csrf
              <div style="margin-bottom:20px;">
                <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);margin-bottom:8px;display:block;">How long will you be available?</label>
                <select name="duration" required class="intl-input">
                  <option value="30">30 minutes</option>
                  <option value="60" selected>1 hour</option>
                  <option value="120">2 hours</option>
                  <option value="180">3 hours</option>
                </select>
              </div>
              <button type="submit" class="intl-btn intl-btn-primary" style="width:100%;justify-content:center;padding:13px;background:#F59E0B;color:#1A2D3D;font-size:15px;">
                <i class="fa-solid fa-wifi"></i> Go Online
              </button>
            </form>
          @else
            <div style="display:flex;align-items:center;gap:12px;padding:16px 20px;border-radius:12px;background:rgba(16,185,129,.08);margin-bottom:24px;">
              <span style="width:12px;height:12px;border-radius:50%;background:#10B981;animation:pulse 2s infinite;flex-shrink:0;"></span>
              <div>
                <div style="font-size:16px;font-weight:700;color:#059669;">You're Online</div>
                <div style="font-size:13px;color:rgba(26,45,61,.55);">Available until {{ $profile->online_until->format('g:i A, M j') }}</div>
              </div>
            </div>
            <form method="POST" action="{{ route('tutor.go-offline') }}">
              @csrf
              <button type="submit" class="intl-btn" style="width:100%;justify-content:center;padding:13px;background:#DC2626;color:#fff;font-size:15px;">
                <i class="fa-solid fa-power-off"></i> Go Offline
              </button>
            </form>
          @endif
        </div>
      </div>

      {{-- Bookings Tab --}}
      <div x-show="tab === 'bookings'" x-cloak>
        <div class="intl-card" style="padding:24px;margin-bottom:20px;">
          <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Upcoming Sessions</h2>
          @if($upcomingSessions->isEmpty())
            <p style="color:rgba(26,45,61,.5);font-size:14px;">No upcoming sessions.</p>
          @else
            <div style="overflow-x:auto;">
              <table style="width:100%;border-collapse:collapse;">
                <thead>
                  <tr>
                    @foreach(['Student','Subject','Date & Time','Duration','Status'] as $h)
                      <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(26,45,61,.5);padding:9px 12px;text-align:left;border-bottom:1.5px solid rgba(26,45,61,.08);white-space:nowrap;">{{ $h }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  @foreach($upcomingSessions as $booking)
                    <tr style="border-bottom:1px solid rgba(26,45,61,.05);">
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->student->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->subject->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;white-space:nowrap;">{{ $booking->scheduled_at->format('M j, Y g:i A') }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->duration_minutes }} min</td>
                      <td style="padding:12px;">
                        <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:{{ $booking->status === 'confirmed' ? 'rgba(16,185,129,.12)' : 'rgba(245,158,11,.12)' }};color:{{ $booking->status === 'confirmed' ? '#059669' : '#D97706' }};">{{ ucfirst($booking->status) }}</span>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>

        @if($pendingBookings->isNotEmpty())
          <div class="intl-card" style="padding:24px;">
            <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Pending Requests</h2>
            <div style="overflow-x:auto;">
              <table style="width:100%;border-collapse:collapse;">
                <thead>
                  <tr>
                    @foreach(['Student','Subject','Date & Time'] as $h)
                      <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(26,45,61,.5);padding:9px 12px;text-align:left;border-bottom:1.5px solid rgba(26,45,61,.08);white-space:nowrap;">{{ $h }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  @foreach($pendingBookings as $booking)
                    <tr style="border-bottom:1px solid rgba(26,45,61,.05);">
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->student->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->subject->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;white-space:nowrap;">{{ $booking->scheduled_at->format('M j, Y g:i A') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endif
      </div>

      {{-- Earnings Tab --}}
      <div x-show="tab === 'earnings'" x-cloak>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px;">
          <div class="intl-card" style="padding:20px;">
            <div style="font-size:11px;font-weight:600;color:rgba(26,45,61,.5);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">This Month</div>
            <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#1A2D3D;">${{ number_format($earningsThisMonth/100, 2) }}</div>
          </div>
          <div class="intl-card" style="padding:20px;">
            <div style="font-size:11px;font-weight:600;color:rgba(26,45,61,.5);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">Total Sessions</div>
            <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#1A2D3D;">{{ $totalSessions }}</div>
          </div>
        </div>
        <div class="intl-card" style="padding:24px;">
          <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Recent Payments</h2>
          @if($paymentHistory->isEmpty())
            <p style="color:rgba(26,45,61,.5);font-size:14px;">No completed sessions yet.</p>
          @else
            <div style="overflow-x:auto;">
              <table style="width:100%;border-collapse:collapse;">
                <thead>
                  <tr>
                    @foreach(['Student','Subject','Date','Earning'] as $h)
                      <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(26,45,61,.5);padding:9px 12px;text-align:left;border-bottom:1.5px solid rgba(26,45,61,.08);">{{ $h }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  @foreach($paymentHistory as $booking)
                    <tr style="border-bottom:1px solid rgba(26,45,61,.05);">
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->student->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->subject->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;white-space:nowrap;">{{ $booking->completed_at?->format('M j, Y') ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;font-weight:600;color:#059669;">${{ number_format($booking->tutor_earning/100, 2) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      {{-- Rate Tab --}}
      <div x-show="tab === 'rate'" x-cloak>
        <div class="intl-card" style="padding:32px;max-width:460px;">
          <h2 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:6px;">Set Your Hourly Rate</h2>
          <p style="font-size:14px;color:rgba(26,45,61,.55);margin-bottom:24px;">Students see this rate when browsing your profile.</p>
          <div style="margin-bottom:24px;padding:16px 20px;border-radius:12px;background:rgba(245,158,11,.08);border:1.5px solid rgba(245,158,11,.2);">
            <div style="font-size:12px;color:rgba(26,45,61,.5);margin-bottom:4px;">Current rate</div>
            <div style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:#1A2D3D;">
              ${{ number_format($profile->hourly_rate ?? 0, 0) }}<span style="font-size:16px;font-weight:400;color:rgba(26,45,61,.5);">/hr</span>
            </div>
          </div>
          <form method="POST" action="{{ route('intl.tutor.rate.update') }}">
            @method('PATCH')
            @csrf
            <div style="margin-bottom:20px;">
              <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);margin-bottom:8px;display:block;">Your hourly rate (USD)</label>
              <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:22px;font-weight:700;color:#1A2D3D;">$</span>
                <input type="number" name="hourly_rate"
                       value="{{ $profile->hourly_rate ?? '' }}"
                       min="5" max="999" step="1"
                       placeholder="e.g. 25"
                       required
                       class="intl-input"
                       style="max-width:140px;">
                <span style="font-size:15px;color:rgba(26,45,61,.5);">/hr</span>
              </div>
              @error('hourly_rate')
                <p style="font-size:12px;color:#DC2626;margin-top:6px;">{{ $message }}</p>
              @enderror
              <p style="font-size:12px;color:rgba(26,45,61,.45);margin-top:6px;">Minimum $5/hr — Maximum $999/hr</p>
            </div>
            <button type="submit" class="intl-btn intl-btn-primary" style="width:100%;justify-content:center;padding:13px;">
              <i class="fa-solid fa-check"></i> Update Rate
            </button>
          </form>
        </div>
      </div>

      {{-- Profile Tab --}}
      <div x-show="tab === 'profile'" x-cloak>
        <div class="intl-card" style="padding:32px;text-align:center;">
          <i class="fa-solid fa-user" style="font-size:36px;color:rgba(26,45,61,.2);margin-bottom:16px;"></i>
          <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">Manage Your Profile</h3>
          <a href="{{ route('tutor.dashboard') }}" class="intl-btn intl-btn-navy">Go to Full Dashboard</a>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
@media(max-width:1023px){ .intl-ham-dash{ display:flex !important; } }
</style>
</body>
</html>
