<!DOCTYPE html>
<html lang="en">
<head>
@php $pageTitle = 'Student Dashboard — Mwalimu Global'; @endphp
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
  .intl-sidebar {
    position: fixed; left: -256px; top: 0; bottom: 0;
  }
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

/* Stats grid */
.intl-stats-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px; margin-bottom: 20px;
}
@media (min-width: 768px) {
  .intl-stats-grid { grid-template-columns: repeat(4, 1fr); }
}

/* Table */
table { width: 100%; border-collapse: collapse; }
thead th {
  font-size: 11px; font-weight: 700; text-transform: uppercase;
  letter-spacing: .07em; color: rgba(26,45,61,.5);
  padding: 10px 14px; text-align: left;
  border-bottom: 1px solid rgba(26,45,61,.08);
  white-space: nowrap;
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

/* Tutor card in wishlist */
.wishlist-card {
  display: flex; align-items: center; gap: 12px;
  padding: 14px; border-radius: 12px;
  border: 1px solid rgba(26,45,61,.08);
  background: #fff; transition: all .2s;
}
.wishlist-card:hover {
  border-color: rgba(245,158,11,.4);
  box-shadow: 0 4px 16px rgba(26,45,61,.08);
}

.wishlist-grid {
  display: grid; grid-template-columns: 1fr; gap: 12px;
}
@media (min-width: 640px) { .wishlist-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .wishlist-grid { grid-template-columns: repeat(3, 1fr); } }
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
        <div style="font-size:10px;color:rgba(255,255,255,.35);margin-top:1px;">Student Portal</div>
      </div>
    </div>

    {{-- Nav --}}
    <nav class="intl-sb-nav">
      <button class="intl-sb-link" :class="tab==='overview' ? 'active' : ''"
              @click="tab='overview'; sidebarOpen=false">
        <i class="fa-solid fa-grid-2" style="width:16px;text-align:center;"></i> Overview
      </button>
      <button class="intl-sb-link" :class="tab==='bookings' ? 'active' : ''"
              @click="tab='bookings'; sidebarOpen=false">
        <i class="fa-solid fa-calendar" style="width:16px;text-align:center;"></i> My Bookings
        @if(isset($upcomingBookings) && $upcomingBookings->count() > 0)
          <span style="margin-left:auto;background:#F59E0B;color:#1A2D3D;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">{{ $upcomingBookings->count() }}</span>
        @endif
      </button>
      <a href="{{ route('intl.tutors.index') }}" class="intl-sb-link">
        <i class="fa-solid fa-magnifying-glass" style="width:16px;text-align:center;"></i> Find Tutors
      </a>
      <button class="intl-sb-link" :class="tab==='messages' ? 'active' : ''"
              @click="tab='messages'; sidebarOpen=false">
        <i class="fa-solid fa-comment-dots" style="width:16px;text-align:center;"></i> Messages
      </button>
      <button class="intl-sb-link" :class="tab==='settings' ? 'active' : ''"
              @click="tab='settings'; sidebarOpen=false">
        <i class="fa-solid fa-gear" style="width:16px;text-align:center;"></i> Settings
      </button>
    </nav>

    {{-- Sidebar footer --}}
    <div class="intl-sb-footer">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;border-radius:50%;background:#F59E0B;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:'Playfair Display',serif;font-weight:700;color:#1A2D3D;font-size:14px;">
          {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:13px;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->name }}</div>
          <div style="font-size:11px;color:rgba(255,255,255,.35);">Student</div>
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
              x-text="{ overview:'Student Dashboard', bookings:'My Bookings', messages:'Messages', settings:'Settings' }[tab] || 'Student Dashboard'">
        </span>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        @php $unreadCount = $unreadNotifs ?? 0; @endphp
        <div style="position:relative;">
          <button style="width:36px;height:36px;border-radius:10px;border:1px solid rgba(26,45,61,.12);background:#fff;display:flex;align-items:center;justify-content:center;color:rgba(26,45,61,.55);cursor:pointer;" title="Notifications">
            <i class="fa-solid fa-bell" style="font-size:14px;"></i>
          </button>
          @if($unreadCount > 0)
            <span style="position:absolute;top:-3px;right:-3px;width:16px;height:16px;background:#F59E0B;border-radius:50%;font-size:9px;font-weight:800;color:#1A2D3D;display:flex;align-items:center;justify-content:center;border:2px solid #F0F2F5;">{{ min($unreadCount, 9) }}</span>
          @endif
        </div>
        <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary" style="font-size:12px;padding:8px 16px;border-radius:10px;">
          <i class="fa-solid fa-plus" style="font-size:11px;"></i> Book a Tutor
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
            Hello, {{ explode(' ', auth()->user()->name)[0] }} 👋
          </h2>
          <p style="font-size:14px;color:rgba(26,45,61,.5);margin-top:4px;">{{ now()->format('l, F j, Y') }}</p>
        </div>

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
              <i class="fa-solid fa-clock" style="color:#10B981;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Upcoming</div>
            <div class="intl-stat-value">{{ isset($upcomingBookings) ? $upcomingBookings->count() : 0 }}</div>
          </div>
          <div class="intl-stat">
            <div class="intl-stat-icon" style="background:rgba(26,45,61,.08);">
              <i class="fa-solid fa-dollar-sign" style="color:#1A2D3D;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Amount Spent</div>
            <div class="intl-stat-value" style="font-size:20px;">${{ number_format($totalSpent ?? 0, 2) }}</div>
          </div>
          <div class="intl-stat">
            <div class="intl-stat-icon" style="background:rgba(59,130,246,.1);">
              <i class="fa-solid fa-comment-dots" style="color:#3B82F6;font-size:18px;"></i>
            </div>
            <div class="intl-stat-label">Unread Messages</div>
            <div class="intl-stat-value">{{ $unreadMessages ?? 0 }}</div>
          </div>
        </div>

        {{-- Upcoming Bookings --}}
        @if(isset($upcomingBookings) && $upcomingBookings->count())
        <div class="intl-card" style="margin-bottom:20px;overflow:hidden;">
          <div style="padding:16px 20px;border-bottom:1px solid rgba(26,45,61,.08);display:flex;align-items:center;justify-content:space-between;">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Upcoming Sessions</span>
            <button @click="tab='bookings'" class="intl-btn intl-btn-secondary" style="font-size:12px;padding:6px 14px;border-radius:8px;">View All</button>
          </div>
          @foreach($upcomingBookings->take(5) as $b)
          <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid rgba(26,45,61,.05);">
            <div style="width:44px;height:44px;border-radius:12px;background:#F59E0B;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;color:#1A2D3D;font-size:16px;flex-shrink:0;">
              {{ strtoupper(substr($b->tutor->name ?? 'T', 0, 1)) }}
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:600;font-size:14px;color:#1A2D3D;">{{ $b->tutor->name ?? '—' }}</div>
              <div style="font-size:12px;color:rgba(26,45,61,.5);">{{ $b->subject?->name ?? 'General' }} · {{ $b->duration_minutes ?? 60 }}min</div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
              <div style="font-weight:600;font-size:13px;color:#1A2D3D;">{{ $b->scheduled_at->format('M d') }}</div>
              <div style="font-size:12px;color:rgba(26,45,61,.45);">{{ $b->scheduled_at->format('H:i') }}</div>
            </div>
            @php $bsc = ['pending'=>'bdg-amber','confirmed'=>'bdg-blue','completed'=>'bdg-green','cancelled'=>'bdg-gray'][$b->status] ?? 'bdg-gray'; @endphp
            <span class="bdg {{ $bsc }}">{{ ucfirst($b->status) }}</span>
            @if(method_exists($b, 'canJoin') && $b->canJoin())
              <a href="{{ route('bookings.show', $b->uuid) }}" class="intl-btn intl-btn-primary" style="font-size:12px;padding:6px 14px;border-radius:8px;">Join</a>
            @endif
          </div>
          @endforeach
        </div>
        @else
        <div class="intl-card" style="text-align:center;padding:48px;margin-bottom:20px;">
          <i class="fa-solid fa-calendar-xmark" style="font-size:40px;color:rgba(26,45,61,.2);display:block;margin-bottom:12px;"></i>
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:19px;color:#1A2D3D;margin-bottom:8px;">No upcoming sessions</h3>
          <p style="font-size:14px;color:rgba(26,45,61,.5);margin-bottom:20px;">Book a session with an international tutor to get started.</p>
          <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary">Find a Tutor</a>
        </div>
        @endif

        {{-- Saved Tutors --}}
        @if(isset($wishlist) && count($wishlist) > 0)
        <div class="intl-card" style="padding:20px;">
          <div style="margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Saved Tutors ❤️</span>
          </div>
          <div class="wishlist-grid">
            @foreach($wishlist as $wt)
            <div class="wishlist-card">
              <div style="width:48px;height:48px;border-radius:50%;background:#1A2D3D;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <span style="font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:#F59E0B;">{{ strtoupper(substr($wt->user->name ?? 'T',0,1)) }}</span>
              </div>
              <div style="flex:1;min-width:0;">
                <div style="font-weight:700;font-size:14px;color:#1A2D3D;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $wt->user->name ?? '—' }}</div>
                <div style="font-size:12px;color:rgba(26,45,61,.5);">${{ number_format($wt->hourly_rate ?? 0, 0) }}/hr</div>
              </div>
              <a href="{{ route('intl.tutors.show', $wt->id) }}" class="intl-btn intl-btn-primary" style="font-size:11px;padding:6px 12px;border-radius:8px;">Book Again</a>
            </div>
            @endforeach
          </div>
        </div>
        @endif
      </div>

      {{-- ══════════════════════════════════════ MY BOOKINGS TAB --}}
      <div x-show="tab==='bookings'" x-cloak>
        <div style="margin-bottom:16px;display:flex;justify-content:flex-end;">
          <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary" style="font-size:13px;padding:9px 20px;">
            <i class="fa-solid fa-plus"></i> Book New Session
          </a>
        </div>

        {{-- Upcoming --}}
        <div class="intl-card" style="margin-bottom:20px;overflow:hidden;">
          <div style="padding:16px 20px;border-bottom:1px solid rgba(26,45,61,.08);">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Upcoming Sessions</span>
          </div>
          <div style="overflow-x:auto;">
            <table>
              <thead><tr>
                <th>Tutor</th><th>Subject</th><th>Date &amp; Time</th><th>Duration</th><th>Status</th><th></th>
              </tr></thead>
              <tbody>
                @forelse(isset($upcomingBookings) ? $upcomingBookings : [] as $b)
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <div style="width:34px;height:34px;border-radius:50%;background:#F59E0B;display:flex;align-items:center;justify-content:center;font-weight:700;color:#1A2D3D;font-size:12px;flex-shrink:0;">
                        {{ strtoupper(substr($b->tutor->name ?? 'T',0,1)) }}
                      </div>
                      <span style="font-weight:600;font-size:13.5px;">{{ $b->tutor->name ?? '—' }}</span>
                    </div>
                  </td>
                  <td style="color:rgba(26,45,61,.55);">{{ $b->subject?->name ?? 'General' }}</td>
                  <td style="white-space:nowrap;font-size:13px;">{{ $b->scheduled_at->format('M d, Y H:i') }}</td>
                  <td>{{ $b->duration_minutes ?? 60 }}min</td>
                  <td>
                    @php $bsc = ['pending'=>'bdg-amber','confirmed'=>'bdg-blue','completed'=>'bdg-green','cancelled'=>'bdg-gray'][$b->status] ?? 'bdg-gray'; @endphp
                    <span class="bdg {{ $bsc }}">{{ ucfirst($b->status) }}</span>
                  </td>
                  <td><a href="{{ route('bookings.show', $b->uuid) }}" class="intl-btn intl-btn-secondary" style="font-size:12px;padding:6px 12px;border-radius:8px;">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:32px;color:rgba(26,45,61,.4);">No upcoming sessions.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        {{-- Past --}}
        <div class="intl-card" style="overflow:hidden;">
          <div style="padding:16px 20px;border-bottom:1px solid rgba(26,45,61,.08);">
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:16px;font-weight:700;color:#1A2D3D;">Past Sessions</span>
          </div>
          <div style="overflow-x:auto;">
            <table>
              <thead><tr>
                <th>Tutor</th><th>Subject</th><th>Date</th><th>Duration</th><th>Status</th><th>Review</th><th></th>
              </tr></thead>
              <tbody>
                @forelse(isset($pastBookings) ? $pastBookings : [] as $b)
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <div style="width:34px;height:34px;border-radius:50%;background:#1A2D3D;display:flex;align-items:center;justify-content:center;font-weight:700;color:#F59E0B;font-size:12px;flex-shrink:0;">
                        {{ strtoupper(substr($b->tutor->name ?? 'T',0,1)) }}
                      </div>
                      <span style="font-weight:600;font-size:13.5px;">{{ $b->tutor->name ?? '—' }}</span>
                    </div>
                  </td>
                  <td style="color:rgba(26,45,61,.55);">{{ $b->subject?->name ?? 'General' }}</td>
                  <td style="white-space:nowrap;font-size:13px;">{{ $b->scheduled_at->format('M d, Y') }}</td>
                  <td>{{ $b->duration_minutes ?? 60 }}min</td>
                  <td>
                    @php $bsc2 = ['pending'=>'bdg-amber','confirmed'=>'bdg-blue','completed'=>'bdg-green','cancelled'=>'bdg-red','no_show'=>'bdg-gray'][$b->status] ?? 'bdg-gray'; @endphp
                    <span class="bdg {{ $bsc2 }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span>
                  </td>
                  <td>
                    @if($b->status === 'completed' && !$b->review)
                      <a href="{{ route('bookings.show', $b->uuid) }}" style="font-size:12px;color:#F59E0B;font-weight:600;">Leave Review</a>
                    @elseif($b->review)
                      <span style="color:#10B981;font-size:12px;">★ Reviewed</span>
                    @else
                      <span style="color:rgba(26,45,61,.3);font-size:12px;">—</span>
                    @endif
                  </td>
                  <td><a href="{{ route('bookings.show', $b->uuid) }}" class="intl-btn intl-btn-secondary" style="font-size:12px;padding:6px 12px;border-radius:8px;">View</a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:rgba(26,45,61,.4);">No past sessions yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {{-- ══════════════════════════════════════ MESSAGES TAB --}}
      <div x-show="tab==='messages'" x-cloak>
        <div class="intl-card" style="padding:48px;text-align:center;">
          <i class="fa-solid fa-comment-dots" style="font-size:40px;color:#F59E0B;display:block;margin-bottom:16px;"></i>
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:8px;">Your Messages</h3>
          <p style="font-size:14px;color:rgba(26,45,61,.55);margin-bottom:20px;">
          <button @click="tab='messages'" class="intl-sb-link" style="background:none;border:none;cursor:pointer;font-family:inherit;text-align:left;width:100%;">
            Visit your messages in the
            <strong style="color:#F59E0B;">Messages</strong> tab
            <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
          </button>
          </p>
          <button @click="tab='messages'" class="intl-btn intl-btn-primary">Open Messages</button>
        </div>
      </div>

      {{-- ══════════════════════════════════════ SETTINGS TAB --}}
      <div x-show="tab==='settings'" x-cloak>
        <div class="intl-card" style="padding:28px;max-width:560px;">
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:20px;color:#1A2D3D;margin-bottom:20px;">Profile</h3>
          <div style="margin-bottom:14px;">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);margin-bottom:4px;">Name</div>
            <div style="font-size:15px;font-weight:600;color:#1A2D3D;">{{ auth()->user()->name }}</div>
          </div>
          <div style="margin-bottom:20px;">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(26,45,61,.5);margin-bottom:4px;">Email</div>
            <div style="font-size:15px;color:rgba(26,45,61,.7);">{{ auth()->user()->email }}</div>
          </div>
          <button @click="tab='settings'" class="intl-btn intl-btn-primary" style="font-size:13px;padding:9px 20px;">
            <i class="fa-solid fa-pen"></i> Edit Profile
          </button>
        </div>
      </div>

    </div>{{-- /intl-content --}}
  </div>{{-- /intl-main --}}
</div>{{-- /intl-layout --}}

</body>
</html>
