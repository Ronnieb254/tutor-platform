<!DOCTYPE html>
<html lang="en">
<head>
@php $pageTitle = 'Tutor Dashboard — Mwalimu Global'; @endphp
@include('international.partials.head')
<style>
/* Full-viewport layout */
html, body { height: 100%; }
body { background: #F0F2F5; }

.intl-layout { display: flex; height: 100vh; overflow: hidden; }

/* ── Sidebar ─────────────────────────────────────────────── */
.intl-sidebar {
  width: 256px;
  background: #1A2D3D;
  display: flex;
  flex-direction: column;
  flex-shrink: 0;
  transition: left .25s;
  z-index: 50;
}
.intl-sb-logo {
  padding: 20px 18px;
  border-bottom: 1px solid rgba(255,255,255,.07);
  display: flex; align-items: center; gap: 10px;
}
.intl-sb-nav { flex: 1; padding: 10px 8px; overflow-y: auto; }
.intl-sb-link {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px; border-radius: 10px;
  font-size: 13.5px; font-weight: 500;
  color: rgba(255,255,255,.58);
  transition: all .15s; margin-bottom: 2px;
  cursor: pointer; border: none; background: none;
  width: 100%; text-align: left; font-family: inherit;
  text-decoration: none;
}
.intl-sb-link:hover { background: rgba(255,255,255,.07); color: #fff; }
.intl-sb-link.active { background: #F59E0B; color: #1A2D3D; font-weight: 700; }
.intl-sb-footer {
  padding: 14px;
  border-top: 1px solid rgba(255,255,255,.07);
}

/* ── Mobile sidebar overlay ─────────────────────────────── */
.intl-mob-overlay {
  display: none; position: fixed; inset: 0;
  background: rgba(0,0,0,.45); z-index: 49;
}
@media (max-width: 1023px) {
  .intl-sidebar { position: fixed; left: -256px; top: 0; bottom: 0; }
  .intl-sidebar.open { left: 0; }
  .intl-mob-overlay.show { display: block; }
  .intl-mob-toggle { display: flex !important; }
}

/* ── Main ────────────────────────────────────────────────── */
.intl-main { flex: 1; min-height: 0; display: flex; flex-direction: column; overflow: hidden; }

/* Topbar */
.intl-topbar {
  height: 60px; background: #fff;
  border-bottom: 1px solid rgba(26,45,61,.1);
  display: flex; align-items: center;
  justify-content: space-between;
  padding: 0 24px; flex-shrink: 0;
}
.intl-mob-toggle {
  display: none; width: 36px; height: 36px;
  border-radius: 10px; border: 1px solid rgba(26,45,61,.12);
  background: #fff; align-items: center; justify-content: center;
  color: rgba(26,45,61,.55); cursor: pointer;
}

/* Content scroll area */
.intl-content { flex: 1; min-height: 0; overflow-y: auto; padding: 24px; }

/* Stat cards */
.intl-stat {
  background: #fff; border-radius: 14px;
  border: 1px solid rgba(26,45,61,.08);
  padding: 20px;
}
.intl-stat-icon {
  width: 44px; height: 44px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 14px;
}
.intl-stat-label {
  font-size: 11px; font-weight: 700; text-transform: uppercase;
  letter-spacing: .07em; color: rgba(26,45,61,.5); margin-bottom: 4px;
}
.intl-stat-value {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 28px; font-weight: 700; color: #1A2D3D; line-height: 1;
}

.intl-stats-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px; margin-bottom: 20px;
}
@media (min-width: 768px) { .intl-stats-grid { grid-template-columns: repeat(4, 1fr); } }

/* Table */
table { width: 100%; border-collapse: collapse; }
thead th {
  font-size: 11px; font-weight: 700; text-transform: uppercase;
  letter-spacing: .07em; color: rgba(26,45,61,.5);
  padding: 10px 14px; text-align: left;
  border-bottom: 1px solid rgba(26,45,61,.08); white-space: nowrap;
}
tbody tr { border-bottom: 1px solid rgba(26,45,61,.05); transition: background .1s; }
tbody tr:hover { background: #FAFBFC; }
tbody tr:last-child { border-bottom: none; }
td { padding: 12px 14px; font-size: 13.5px; vertical-align: middle; }

/* Badge */
.bdg {
  display: inline-flex; align-items: center; gap: 4px;
  padding: 3px 10px; border-radius: 999px;
  font-size: 11px; font-weight: 600;
}
.bdg-green  { background: #DCFCE7; color: #166534; }
.bdg-amber  { background: #FEF9C3; color: #854D0E; }
.bdg-blue   { background: #DBEAFE; color: #1E40AF; }
.bdg-red    { background: #FEE2E2; color: #991B1B; }
.bdg-gray   { background: #F3F4F6; color: #6B7280; }

/* Go-online widget */
.go-online-widget {
  border-radius: 18px;
  padding: 28px;
  margin-bottom: 20px;
  position: relative;
  overflow: hidden;
}

/* Pulse */
@keyframes intl-pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50%      { opacity:.5; transform:scale(1.15); }
}
</style>
</head>
<body>

<div class="intl-layout" x-data="{ sidebarOpen: false, tab: '{{ request('tab','overview') }}' }">

  {{-- Mobile overlay --}}
  <div class="intl-mob-overlay" :class="sidebarOpen ? 'show' : ''" @click="sidebarOpen=false"></div>

  {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ SIDEBAR --}}
  <aside class="intl-sidebar" :class="sidebarOpen ? 'open' : ''">

    {{-- Logo --}}
    <div class="intl-sb-logo">
      <i class="fa-solid fa-globe" style="font-size:22px;color:#F59E0B;flex-shrink:0;"></i>
      <div>
        <div style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#fff;line-height:1.2;">Mwalimu Global</div>
        <div style="font-size:10px;color:rgba(255,255,255,.35);margin-top:1px;">Tutor Portal</div>
      </div>
    </div>

    {{-- Nav --}}
    <nav class="intl-sb-nav">
      <button class="intl-sb-link" :class="tab==='overview' ? 'active' : ''"
              @click="tab='overview'; sidebarOpen=false">
        <i class="fa-solid fa-grid-2" style="width:16px;text-align:center;"></i> Overview
      </button>
      <button class="intl-sb-link" :class="tab==='online' ? 'active' : ''"
              @click="tab='online'; sidebarOpen=false">
        <i class="fa-solid fa-broadcast-tower" style="width:16px;text-align:center;"></i> Go Online
      </button>
      <button class="intl-sb-link" :class="tab==='bookings' ? 'active' : ''"
              @click="tab='bookings'; sidebarOpen=false">
        <i class="fa-solid fa-calendar" style="width:16px;text-align:center;"></i> My Bookings
        @if(isset($pendingBookings) && $pendingBookings->count() > 0)
          <span style="margin-left:auto;background:#F59E0B;color:#1A2D3D;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">{{ $pendingBookings->count() }}</span>
        @endif
      </button>
      <button class="intl-sb-link" :class="tab==='earnings' ? 'active' : ''"
              @click="tab='earnings'; sidebarOpen=false">
        <i class="fa-solid fa-dollar-sign" style="width:16px;text-align:center;"></i> Earnings
      </button>
      <button class="intl-sb-link" :class="tab==='rate' ? 'active' : ''"
              @click="tab='rate'; sidebarOpen=false">
        <i class="fa-solid fa-tag" style="width:16px;text-align:center;"></i> My Rate
      </button>
      <button class="intl-sb-link" :class="tab==='profile' ? 'active' : ''"
              @click="tab='profile'; sidebarOpen=false">
        <i class="fa-solid fa-user-pen" style="width:16px;text-align:center;"></i> Profile
      </button>
    </nav>

    {{-- Sidebar footer --}}
    <div class="intl-sb-footer">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;border-radius:50%;background:#F59E0B;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:'Playfair Display',serif;font-weight:700;color:#1A2D3D;font-size:14px;">
          {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
        </div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:13px;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->name }}</div>
          <div style="font-size:11px;color:rgba(255,255,255,.35);">Tutor</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" style="width:28px;height:28px;border-radius:8px;border:none;background:rgba(255,255,255,.08);color:rgba(255,255,255,.45);display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;" title="Sign out">
            <i class="fa-solid fa-right-from-bracket" style="font-size:12px;"></i>
          </button>
        </form>
      </div>
    </div>
  </aside>

  {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ MAIN --}}
  <div class="intl-main">

    {{-- Topbar --}}
    <header class="intl-topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="intl-mob-toggle" @click="sidebarOpen=!sidebarOpen">
          <i class="fa-solid fa-bars" style="font-size:14px;"></i>
        </button>
        <span style="font-family:'Playfair Display',Georgia,serif;font-size:17px;font-weight:700;color:#1A2D3D;"
              x-text="{ overview:'Tutor Dashboard', online:'Go Online', bookings:'My Bookings', earnings:'Earnings', rate:'My Rate' }[tab] || 'Tutor Dashboard'">
        </span>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        <a href="{{ route('intl.tutors.show', auth()->user()->tutorProfile->id ?? 0) }}"
           class="intl-btn intl-btn-secondary" style="font-size:12px;padding:8px 16px;border-radius:10px;">
          <i class="fa-solid fa-eye" style="font-size:11px;"></i> My Profile
        </a>
      </div>
    </header>

    {{-- Content area --}}
    <div class="intl-content">

      {{-- Flash messages --}}
      @if(session('success'))
      <div class="intl-flash intl-flash-ok" style="margin-bottom:16px;">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
      </div>
      @endif
      @if(session('error'))
      <div class="intl-flash intl-flash-err" style="margin-bottom:16px;">{{ session('error') }}</div>
      @endif

      {{-- ══════════════════════════════════════ OVERVIEW TAB --}}
      <div x-show="tab==='overview'">

        <div style="margin-bottom:20px;">
          <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:24px;font-weight:700;color:#1A2D3D;">
            Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋
          </h2>
          <p style="font-size:14px;color:rgba(26,45,61,.5);margin-top:4px;">{{ now()->format('l, F j, Y') }}</p>
        </div>

        {{-- Go-Online Widget (embedded on Overview) --}}
        @include('international.pages.dashboard._go_online_widget')

        {{-- Stat cards --}}
        <div class="intl-stats-grid">
          <div class="intl-stat">
            <div class="intl-stat-icon" style="background:rgba(245,158,11,.12);">
              <i class="fa-solid fa-calendar-check" style="color:#F59E0B;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Total Sessions</div>
            <div class="intl-stat-value">{{ $totalSessions ?? 0 }}</div>
          </div>
          <div class="intl-stat">
            <div class="intl-stat-icon" style="background:rgba(16,185,129,.1);">
              <i class="fa-solid fa-dollar-sign" style="color:#10B981;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Earnings This Month</div>
            <div class="intl-stat-value" style="font-size:20px;">${{ number_format($earningsThisMonth ?? 0, 2) }}</div>
          </div>
          <div class="intl-stat">
            <div class="intl-stat-icon" style="background:rgba(245,158,11,.1);">
              <i class="fa-solid fa-star" style="color:#F59E0B;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Average Rating</div>
            <div class="intl-stat-value">{{ number_format($avgRating ?? 0, 1) }}★</div>
          </div>
          <div class="intl-stat">
            <div class="intl-stat-icon" style="background:rgba(59,130,246,.1);">
              <i class="fa-solid fa-clock" style="color:#3B82F6;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Pending Bookings</div>
            <div class="intl-stat-value">{{ isset($pendingBookings) ? $pendingBookings->count() : 0 }}</div>
          </div>
        </div>

        {{-- Upcoming sessions preview --}}
        @if(isset($upcomingBookings) && $upcomingBookings->count())
        <div class="intl-card" style="margin-bottom:20px;overflow:hidden;">
          <div style="padding:16px 20px;border-bottom:1px solid rgba(26,45,61,.08);display:flex;align-items:center;justify-content:space-between;">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Upcoming Sessions</span>
            <button @click="tab='bookings'" class="intl-btn intl-btn-secondary" style="font-size:12px;padding:6px 14px;border-radius:8px;">View All</button>
          </div>
          @foreach($upcomingBookings->take(5) as $b)
          <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid rgba(26,45,61,.05);">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(26,45,61,.08);display:flex;align-items:center;justify-content:center;font-weight:700;color:#1A2D3D;font-size:16px;flex-shrink:0;">
              {{ strtoupper(substr($b->student->name ?? 'S', 0, 1)) }}
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:600;font-size:14px;color:#1A2D3D;">{{ $b->student->name ?? '—' }}</div>
              <div style="font-size:12px;color:rgba(26,45,61,.5);">{{ $b->subject?->name ?? 'General' }} · {{ $b->duration_minutes ?? 60 }}min</div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
              <div style="font-weight:600;font-size:13px;color:#1A2D3D;">{{ $b->scheduled_at->format('M d') }}</div>
              <div style="font-size:12px;color:rgba(26,45,61,.45);">{{ $b->scheduled_at->format('H:i') }}</div>
            </div>
            @php $bsc = ['pending'=>'bdg-amber','confirmed'=>'bdg-blue','completed'=>'bdg-green','cancelled'=>'bdg-gray'][$b->status] ?? 'bdg-gray'; @endphp
            <span class="bdg {{ $bsc }}">{{ ucfirst($b->status) }}</span>
          </div>
          @endforeach
        </div>
        @endif

        {{-- Set Rate widget (also on Overview) --}}
        <div class="intl-card" style="padding:24px;max-width:480px;">
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:18px;color:#1A2D3D;margin-bottom:16px;">
            <i class="fa-solid fa-tag" style="color:#F59E0B;margin-right:6px;"></i> Your Hourly Rate
          </h3>
          <form method="POST" action="{{ route('intl.tutor.rate.update') }}">
            @method('PATCH') @csrf
            <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);display:block;margin-bottom:8px;">Hourly Rate (USD)</label>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
              <span style="font-size:22px;font-weight:700;color:#1A2D3D;">$</span>
              <input type="number" name="hourly_rate"
                     value="{{ $profile->hourly_rate ?? '' }}"
                     min="5" max="999" step="1"
                     placeholder="e.g. 25" required
                     class="intl-input" style="max-width:160px;">
              <span style="font-size:14px;color:rgba(26,45,61,.5);">/hr</span>
            </div>
            <p style="font-size:12px;color:rgba(26,45,61,.45);margin-bottom:14px;">Minimum $5/hr — Maximum $999/hr</p>
            <button type="submit" class="intl-btn intl-btn-primary" style="font-size:13px;padding:9px 20px;">
              <i class="fa-solid fa-check"></i> Update Rate
            </button>
          </form>
          <p style="font-size:14px;color:rgba(26,45,61,.55);margin-top:14px;">
            Current rate: <strong style="color:#1A2D3D;">${{ number_format($profile->hourly_rate ?? 0, 0) }}/hr</strong>
          </p>
        </div>
      </div>

      {{-- ══════════════════════════════════════ GO ONLINE TAB --}}
      <div x-show="tab==='online'" x-cloak>
        <div style="max-width:640px;">
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:16px;">Online Status</h3>
          @include('international.pages.dashboard._go_online_widget')
        </div>
      </div>

      {{-- ══════════════════════════════════════ MY BOOKINGS TAB --}}
      <div x-show="tab==='bookings'" x-cloak>

        {{-- Pending --}}
        @if(isset($pendingBookings) && $pendingBookings->count())
        <div class="intl-card" style="margin-bottom:20px;overflow:hidden;">
          <div style="padding:16px 20px;border-bottom:1px solid rgba(26,45,61,.08);display:flex;align-items:center;gap:10px;">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Pending Bookings</span>
            <span class="bdg bdg-amber">{{ $pendingBookings->count() }}</span>
          </div>
          <div style="overflow-x:auto;">
            <table>
              <thead><tr>
                <th>Student</th><th>Subject</th><th>Date &amp; Time</th><th>Duration</th><th>Amount</th><th>Status</th><th></th>
              </tr></thead>
              <tbody>
                @foreach($pendingBookings as $b)
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <div style="width:34px;height:34px;border-radius:50%;background:rgba(26,45,61,.1);display:flex;align-items:center;justify-content:center;font-weight:700;color:#1A2D3D;font-size:12px;flex-shrink:0;">
                        {{ strtoupper(substr($b->student->name ?? 'S',0,1)) }}
                      </div>
                      <span style="font-weight:600;font-size:13.5px;">{{ $b->student->name ?? '—' }}</span>
                    </div>
                  </td>
                  <td style="color:rgba(26,45,61,.55);">{{ $b->subject?->name ?? 'General' }}</td>
                  <td style="white-space:nowrap;font-size:13px;">{{ $b->scheduled_at->format('M d, Y H:i') }}</td>
                  <td>{{ $b->duration_minutes ?? 60 }}min</td>
                  <td style="font-weight:600;">${{ number_format($b->tutor_earning ?? $b->total_amount ?? 0, 2) }}</td>
                  <td><span class="bdg bdg-amber">Pending</span></td>
                  <td><a href="{{ route('bookings.show', $b->uuid) }}" class="intl-btn intl-btn-secondary" style="font-size:12px;padding:6px 12px;border-radius:8px;">View</a></td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
        @endif

        {{-- Upcoming --}}
        <div class="intl-card" style="margin-bottom:20px;overflow:hidden;">
          <div style="padding:16px 20px;border-bottom:1px solid rgba(26,45,61,.08);">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Upcoming Confirmed Sessions</span>
          </div>
          <div style="overflow-x:auto;">
            <table>
              <thead><tr>
                <th>Student</th><th>Subject</th><th>Date &amp; Time</th><th>Duration</th><th>Earning</th><th>Status</th><th></th>
              </tr></thead>
              <tbody>
                @forelse(isset($upcomingBookings) ? $upcomingBookings : [] as $b)
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <div style="width:34px;height:34px;border-radius:50%;background:rgba(26,45,61,.1);display:flex;align-items:center;justify-content:center;font-weight:700;color:#1A2D3D;font-size:12px;flex-shrink:0;">
                        {{ strtoupper(substr($b->student->name ?? 'S',0,1)) }}
                      </div>
                      <span style="font-weight:600;font-size:13.5px;">{{ $b->student->name ?? '—' }}</span>
                    </div>
                  </td>
                  <td style="color:rgba(26,45,61,.55);">{{ $b->subject?->name ?? 'General' }}</td>
                  <td style="white-space:nowrap;font-size:13px;">{{ $b->scheduled_at->format('M d, Y H:i') }}</td>
                  <td>{{ $b->duration_minutes ?? 60 }}min</td>
                  <td style="font-weight:600;color:#10B981;">${{ number_format($b->tutor_earning ?? 0, 2) }}</td>
                  <td>
                    @php $bsc = ['pending'=>'bdg-amber','confirmed'=>'bdg-blue','completed'=>'bdg-green','cancelled'=>'bdg-gray'][$b->status] ?? 'bdg-gray'; @endphp
                    <span class="bdg {{ $bsc }}">{{ ucfirst($b->status) }}</span>
                  </td>
                  <td>
                    @if(method_exists($b,'canJoin') && $b->canJoin())
                      <a href="{{ route('bookings.show', $b->uuid) }}" class="intl-btn intl-btn-primary" style="font-size:12px;padding:6px 12px;border-radius:8px;">Join</a>
                    @else
                      <a href="{{ route('bookings.show', $b->uuid) }}" class="intl-btn intl-btn-secondary" style="font-size:12px;padding:6px 12px;border-radius:8px;">View</a>
                    @endif
                  </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:rgba(26,45,61,.4);">No upcoming sessions.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════ EARNINGS TAB --}}
      <div x-show="tab==='earnings'" x-cloak>
        <div class="intl-card" style="padding:24px;margin-bottom:20px;">
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:20px;">Earnings Breakdown</h3>

          {{-- Summary strip --}}
          <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin-bottom:24px;">
            <div style="background:rgba(16,185,129,.06);border:1.5px solid rgba(16,185,129,.2);border-radius:12px;padding:16px;">
              <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);margin-bottom:6px;">This Month</div>
              <div style="font-family:'Playfair Display',Georgia,serif;font-size:26px;font-weight:700;color:#10B981;">${{ number_format($earningsThisMonth ?? 0, 2) }}</div>
            </div>
            <div style="background:rgba(245,158,11,.06);border:1.5px solid rgba(245,158,11,.2);border-radius:12px;padding:16px;">
              <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);margin-bottom:6px;">Total Sessions</div>
              <div style="font-family:'Playfair Display',Georgia,serif;font-size:26px;font-weight:700;color:#F59E0B;">{{ $totalSessions ?? 0 }}</div>
            </div>
          </div>

          {{-- Monthly breakdown table --}}
          @if(isset($earnings) && count($earnings))
          <div style="overflow-x:auto;">
            <table>
              <thead><tr><th>Month</th><th>Sessions</th><th>Earnings (USD)</th></tr></thead>
              <tbody>
                @foreach($earnings as $row)
                <tr>
                  <td style="font-weight:600;">{{ $row['month'] ?? '—' }}</td>
                  <td style="color:rgba(26,45,61,.55);">{{ $row['sessions'] ?? '—' }}</td>
                  <td style="font-weight:700;color:#10B981;">${{ number_format($row['amount'] ?? 0, 2) }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <div style="text-align:center;padding:32px;color:rgba(26,45,61,.4);">
            <i class="fa-solid fa-dollar-sign" style="font-size:36px;display:block;margin-bottom:12px;opacity:.3;"></i>
            No earnings data yet. Complete sessions to see your earnings here.
          </div>
          @endif
        </div>
      </div>

      {{-- ══════════════════════════════════════ RATE TAB --}}
      <div x-show="tab==='rate'" x-cloak>
        <div class="intl-card" style="padding:28px;max-width:520px;">
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:6px;">Set Your Hourly Rate</h3>
          <p style="font-size:14px;color:rgba(26,45,61,.5);margin-bottom:24px;">Students are charged in USD. Set a competitive rate to attract more bookings.</p>

          <form method="POST" action="{{ route('intl.tutor.rate.update') }}">
            @method('PATCH') @csrf
            <label style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);display:block;margin-bottom:8px;">Your hourly rate (USD)</label>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
              <span style="font-size:24px;font-weight:700;color:#1A2D3D;">$</span>
              <input type="number" name="hourly_rate"
                     value="{{ $profile->hourly_rate ?? '' }}"
                     min="5" max="999" step="1"
                     placeholder="e.g. 25" required
                     class="intl-input" style="max-width:200px;font-size:18px;font-weight:700;height:52px;">
              <span style="font-size:16px;color:rgba(26,45,61,.5);">/hr</span>
            </div>
            <p style="font-size:12px;color:rgba(26,45,61,.4);margin-bottom:20px;">Minimum $5/hr — Maximum $999/hr</p>
            <button type="submit" class="intl-btn intl-btn-primary" style="font-size:14px;padding:12px 28px;">
              <i class="fa-solid fa-check"></i> Update Rate
            </button>
          </form>

          <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(26,45,61,.08);">
            <p style="font-size:16px;color:rgba(26,45,61,.65);">
              Current rate: <strong style="font-family:'Playfair Display',Georgia,serif;font-size:22px;color:#1A2D3D;">${{ number_format($profile->hourly_rate ?? 0, 0) }}/hr</strong>
            </p>
          </div>
        </div>
      </div>

    </div>{{-- /intl-content --}}
  </div>{{-- /intl-main --}}
</div>{{-- /intl-layout --}}

{{-- Go-online JS --}}
<script>
@if(isset($profile) && $profile && $profile->is_online && $profile->online_until)
// Check extension every 30 seconds
setInterval(checkExtensionNeeded, 30000);

function checkExtensionNeeded() {
    fetch('{{ route("tutor.check-extension") }}')
        .then(r => r.json())
        .then(data => {
            updateTimeRemaining(data.minutes_remaining);
            if (data.needs_prompt) showExtensionModal(data.minutes_remaining);
        })
        .catch(() => {});
}

function updateTimeRemaining(minutes) {
    const el = document.getElementById('intl-minutes-left');
    if (el) el.textContent = Math.max(0, minutes);
}

function showExtensionModal(minutesLeft) {
    const modal = document.getElementById('intl-extension-modal');
    const el = document.getElementById('intl-ext-minutes-left');
    if (el) el.textContent = minutesLeft;
    if (modal) modal.style.display = 'flex';
}

function closeExtensionModal() {
    const modal = document.getElementById('intl-extension-modal');
    if (modal) modal.style.display = 'none';
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("tutor.go-offline") }}';
    form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
    document.body.appendChild(form);
    form.submit();
}

function confirmExtension() {
    extendOnlineTime();
    const modal = document.getElementById('intl-extension-modal');
    if (modal) modal.style.display = 'none';
}
@endif

function extendOnlineTime() {
    fetch('{{ route("tutor.extend-online") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ additional_minutes: 30 })
    })
    .then(r => r.json())
    .then(data => { if (data.success) location.reload(); })
    .catch(() => {});
}
</script>

{{-- Extension modal --}}
<div id="intl-extension-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:32px;max-width:400px;width:90%;text-align:center;">
    <i class="fa-solid fa-clock" style="font-size:40px;color:#F59E0B;display:block;margin-bottom:16px;"></i>
    <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:8px;">Going offline soon</h3>
    <p style="font-size:14px;color:rgba(26,45,61,.6);margin-bottom:24px;">
      You have <strong id="intl-ext-minutes-left">5</strong> minutes left online. Would you like to extend by 30 minutes?
    </p>
    <div style="display:flex;gap:10px;justify-content:center;">
      <button onclick="closeExtensionModal()" class="intl-btn intl-btn-secondary" style="font-size:13px;">Go Offline</button>
      <button onclick="confirmExtension()" class="intl-btn intl-btn-primary" style="font-size:13px;">Extend +30min</button>
    </div>
  </div>
</div>

</body>
</html>
