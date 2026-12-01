<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>Student Dashboard — Mwalimu Global</title>
<style>
.intl-layout { display:flex; min-height:100vh; }
.intl-sidebar { width:256px; background:#1A2D3D; flex-shrink:0; display:flex; flex-direction:column; }
.intl-main { flex:1; min-width:0; background:#F8F9FA; }
.intl-sidebar-link { display:flex; align-items:center; gap:10px; padding:11px 20px; font-size:14px; font-weight:500; color:rgba(255,255,255,.65); border-radius:10px; margin:2px 10px; transition:all .15s; text-decoration:none; }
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
        ['bookings','fa-calendar','My Bookings'],
        ['find','fa-magnifying-glass','Find Tutors'],
        ['messages','fa-envelope','Messages'],
        ['settings','fa-gear','Settings'],
      ] as [$t,$icon,$label])
        <a href="#" @click.prevent="tab='{{ $t }}';sidebarOpen=false"
           :class="tab==='{{ $t }}' ? 'active' : ''"
           class="intl-sidebar-link">
          <i class="fa-solid {{ $icon }}"></i> {{ $label }}
        </a>
      @endforeach
    </nav>
    <div style="padding:16px;border-top:1px solid rgba(255,255,255,.08);">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <img src="{{ $user->avatar_url }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
        <div style="min-width:0;">
          <div style="font-size:13px;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $user->name }}</div>
          <div style="font-size:11px;color:rgba(255,255,255,.4);">Student</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">@csrf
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
        <h1 style="font-size:17px;font-weight:700;color:#1A2D3D;" x-text="tab === 'overview' ? 'Overview' : tab.charAt(0).toUpperCase() + tab.slice(1)"></h1>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        @if($unreadNotifs > 0)
          <span style="display:flex;align-items:center;gap:5px;padding:4px 11px;border-radius:999px;background:rgba(245,158,11,.12);color:#D97706;font-size:13px;font-weight:600;">
            <i class="fa-solid fa-bell" style="font-size:11px;"></i> {{ $unreadNotifs }}
          </span>
        @endif
        <span style="font-size:14px;font-weight:500;color:#1A2D3D;">{{ Str::limit($user->name, 20) }}</span>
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
            ['fa-calendar-check','#10B981','Upcoming',$upcomingBookings->count()],
            ['fa-dollar-sign','#1A2D3D','Amount Spent','$'.number_format($totalSpent/100,2)],
            ['fa-envelope','#6366F1','Unread Msgs',$unreadMessages],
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

        <div class="intl-card" style="padding:24px;margin-bottom:20px;">
          <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Upcoming Bookings</h2>
          @if($upcomingBookings->isEmpty())
            <p style="color:rgba(26,45,61,.5);font-size:14px;">No upcoming sessions.</p>
          @else
            <div style="overflow-x:auto;">
              <table style="width:100%;border-collapse:collapse;">
                <thead>
                  <tr>
                    @foreach(['Tutor','Subject','Date & Time','Duration','Status'] as $h)
                      <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(26,45,61,.5);padding:9px 12px;text-align:left;border-bottom:1.5px solid rgba(26,45,61,.08);white-space:nowrap;">{{ $h }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  @foreach($upcomingBookings as $booking)
                    <tr style="border-bottom:1px solid rgba(26,45,61,.05);">
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->tutor->user->name ?? '—' }}</td>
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

        @if($wishlist->isNotEmpty())
          <div class="intl-card" style="padding:24px;">
            <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Saved Tutors</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;">
              @foreach($wishlist as $saved)
                <div style="display:flex;align-items:center;gap:10px;padding:12px;border-radius:12px;border:1px solid rgba(26,45,61,.08);">
                  <img src="{{ $saved->user->avatar_url }}" alt="" style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                  <div style="min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:#1A2D3D;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $saved->user->name }}</div>
                    <a href="{{ route('tutors.show', $saved->id) }}" style="font-size:12px;color:#F59E0B;font-weight:600;">Book Again</a>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      {{-- Bookings Tab --}}
      <div x-show="tab === 'bookings'" x-cloak>
        <div class="intl-card" style="padding:24px;">
          <h2 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:16px;">Past Bookings</h2>
          @if($pastBookings->isEmpty())
            <p style="color:rgba(26,45,61,.5);font-size:14px;">No past bookings yet.</p>
          @else
            <div style="overflow-x:auto;">
              <table style="width:100%;border-collapse:collapse;">
                <thead>
                  <tr>
                    @foreach(['Tutor','Subject','Date','Status','Action'] as $h)
                      <th style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:rgba(26,45,61,.5);padding:9px 12px;text-align:left;border-bottom:1.5px solid rgba(26,45,61,.08);">{{ $h }}</th>
                    @endforeach
                  </tr>
                </thead>
                <tbody>
                  @foreach($pastBookings as $booking)
                    <tr style="border-bottom:1px solid rgba(26,45,61,.05);">
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->tutor->user->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;">{{ $booking->subject->name ?? '—' }}</td>
                      <td style="padding:12px;font-size:13.5px;color:#1A2D3D;white-space:nowrap;">{{ $booking->scheduled_at->format('M j, Y') }}</td>
                      <td style="padding:12px;">
                        <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:rgba(26,45,61,.07);color:rgba(26,45,61,.65);">{{ ucfirst($booking->status) }}</span>
                      </td>
                      <td style="padding:12px;">
                        @if($booking->status === 'completed' && !$booking->review)
                          <a href="{{ route('bookings.show', $booking->uuid) }}" style="font-size:12px;color:#F59E0B;font-weight:600;">Leave Review</a>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      {{-- Find Tutors Tab --}}
      <div x-show="tab === 'find'" x-cloak>
        <div class="intl-card" style="padding:32px;text-align:center;">
          <i class="fa-solid fa-magnifying-glass" style="font-size:36px;color:rgba(26,45,61,.2);margin-bottom:16px;"></i>
          <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">Find International Tutors</h3>
          <p style="color:rgba(26,45,61,.55);margin-bottom:20px;">Browse our full directory of international curriculum specialists.</p>
          <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary">Browse Tutors</a>
        </div>
      </div>

      {{-- Messages Tab --}}
      <div x-show="tab === 'messages'" x-cloak>
        <div class="intl-card" style="padding:32px;text-align:center;">
          <i class="fa-solid fa-envelope" style="font-size:36px;color:rgba(26,45,61,.2);margin-bottom:16px;"></i>
          <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">Messages</h3>
          <a href="{{ route('inbox.index') }}" class="intl-btn intl-btn-navy">Open Inbox</a>
        </div>
      </div>

      {{-- Settings Tab --}}
      <div x-show="tab === 'settings'" x-cloak>
        <div class="intl-card" style="padding:32px;text-align:center;">
          <i class="fa-solid fa-gear" style="font-size:36px;color:rgba(26,45,61,.2);margin-bottom:16px;"></i>
          <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">Account Settings</h3>
          <a href="{{ route('dashboard') }}" class="intl-btn intl-btn-navy">Manage Settings</a>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
@media(max-width:1023px){ .intl-ham-dash{ display:flex !important; } }
</style>
</body>
</html>
