@php $cr = request()->route()?->getName() ?? ''; @endphp

<nav style="position:sticky;top:0;z-index:100;background:#1A2D3D;box-shadow:0 2px 20px rgba(26,45,61,.18);"
     x-data="{ open: false }">
  <div class="intl-container">
    <div style="display:flex;align-items:center;justify-content:space-between;height:66px;gap:8px;">

      {{-- Logo --}}
      <a href="{{ route('intl.home') }}" style="display:flex;align-items:center;gap:8px;text-decoration:none;flex-shrink:0;">
        <i class="fa-solid fa-globe" style="font-size:20px;color:#F59E0B;"></i>
        <span style="font-family:'Playfair Display',Georgia,serif;font-size:21px;font-weight:700;color:#fff;white-space:nowrap;">Mwalimu Global</span>
      </a>

      {{-- Desktop nav links --}}
      <div class="intl-desklinks" style="display:none;align-items:center;gap:2px;flex:1;justify-content:center;">
        @foreach([
          ['intl.home',          'fa-house',            'Home'],
          ['intl.tutors.index',  'fa-magnifying-glass', 'Find Tutors'],
          ['intl.library.index', 'fa-book-open',        'Library'],
          ['intl.how-it-works',  'fa-circle-info',      'How It Works'],
        ] as [$route, $icon, $label])
          @php $active = $cr === $route; @endphp
          <a href="{{ route($route) }}"
             style="display:flex;align-items:center;gap:5px;padding:7px 13px;border-radius:999px;font-size:14px;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? '#F59E0B' : 'rgba(255,255,255,.8)' }};background:{{ $active ? 'rgba(245,158,11,.12)' : 'transparent' }};transition:all .15s;text-decoration:none;white-space:nowrap;border-bottom:{{ $active ? '2px solid #F59E0B' : '2px solid transparent' }};"
             onmouseover="this.style.color='#F59E0B';this.style.background='rgba(245,158,11,.1)'"
             onmouseout="this.style.color='{{ $active ? '#F59E0B' : 'rgba(255,255,255,.8)' }}';this.style.background='{{ $active ? 'rgba(245,158,11,.12)' : 'transparent' }}'">
            <i class="fa-solid {{ $icon }}" style="font-size:12px;"></i>{{ $label }}
          </a>
        @endforeach
      </div>

      {{-- Right side --}}
      <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">

        @auth
          {{-- Notification bell --}}
          @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
          <div x-data="{ nopen: false }" style="position:relative;">
            <button @click="nopen=!nopen" @click.outside="nopen=false"
                    style="position:relative;width:38px;height:38px;border-radius:999px;border:1.5px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;color:#fff;"
                    aria-label="Notifications">
              <i class="fa-solid fa-bell" style="font-size:14px;"></i>
              @if($unread > 0)
                <span style="position:absolute;top:-2px;right:-2px;width:16px;height:16px;background:#F59E0B;border-radius:50%;font-size:9px;font-weight:700;color:#1A2D3D;display:flex;align-items:center;justify-content:center;border:2px solid #1A2D3D;">{{ min($unread, 9) }}</span>
              @endif
            </button>
            <div x-show="nopen" x-transition x-cloak
                 style="position:absolute;right:0;top:calc(100% + 8px);width:300px;max-width:calc(100vw - 24px);background:#fff;border-radius:16px;border:1px solid rgba(26,45,61,.1);box-shadow:0 12px 40px rgba(26,45,61,.18);overflow:hidden;z-index:300;">
              <div style="padding:14px 16px;border-bottom:1px solid rgba(26,45,61,.08);display:flex;align-items:center;justify-content:space-between;">
                <span style="font-family:'Playfair Display',serif;font-size:15px;font-weight:700;color:#1A2D3D;">Notifications</span>
              </div>
              <div style="max-height:280px;overflow-y:auto;">
                @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $n)
                  @php $d = $n->data; @endphp
                  <div style="padding:12px 16px;border-bottom:1px solid rgba(26,45,61,.05);background:{{ is_null($n->read_at) ? 'rgba(245,158,11,.05)' : 'transparent' }};">
                    <p style="font-size:13px;font-weight:{{ is_null($n->read_at) ? '600' : '400' }};color:#1A2D3D;margin-bottom:3px;">{{ $d['message'] ?? 'New notification' }}</p>
                    <p style="font-size:11px;color:rgba(26,45,61,.45);">{{ $n->created_at->diffForHumans() }}</p>
                  </div>
                @empty
                  <div style="padding:24px;text-align:center;color:rgba(26,45,61,.45);font-size:13px;">No notifications yet</div>
                @endforelse
              </div>
            </div>
          </div>

          {{-- User dropdown (desktop) --}}
          <div x-data="{ uopen: false }" class="intl-usermenu" style="display:none;position:relative;">
            <button @click="uopen=!uopen" @click.outside="uopen=false"
                    style="display:flex;align-items:center;gap:7px;padding:4px 10px 4px 4px;border-radius:999px;border:1.5px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);cursor:pointer;"
                    aria-label="Account">
              <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;">
              <span style="font-size:13px;font-weight:600;color:#fff;max-width:90px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Str::limit(auth()->user()->name, 12) }}</span>
              <i class="fa-solid fa-chevron-down" style="font-size:10px;color:rgba(255,255,255,.5);"></i>
            </button>
            <div x-show="uopen" x-transition x-cloak
                 style="position:absolute;right:0;top:calc(100% + 8px);width:210px;background:#fff;border-radius:16px;border:1px solid rgba(26,45,61,.1);box-shadow:0 8px 32px rgba(26,45,61,.15);padding:6px;z-index:300;">
              @if(auth()->user()->isTutor())
                <a href="{{ route('intl.dashboard.tutor') }}"
                   style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-size:13.5px;color:#1A2D3D;text-decoration:none;transition:background .15s;"
                   onmouseover="this.style.background='#F8F9FA'" onmouseout="this.style.background='transparent'">
                  <i class="fa-solid fa-chart-bar" style="color:#F59E0B;"></i> Dashboard
                </a>
              @else
                <a href="{{ route('intl.dashboard.student') }}"
                   style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-size:13.5px;color:#1A2D3D;text-decoration:none;transition:background .15s;"
                   onmouseover="this.style.background='#F8F9FA'" onmouseout="this.style.background='transparent'">
                  <i class="fa-solid fa-chart-bar" style="color:#F59E0B;"></i> Dashboard
                </a>
              @endif
              <div style="height:1px;background:rgba(26,45,61,.08);margin:4px 0;"></div>
              <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" style="width:100%;display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-size:13.5px;color:#DC2626;background:none;border:none;cursor:pointer;font-family:inherit;text-align:left;" onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='transparent'">
                  <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                </button>
              </form>
            </div>
          </div>
        @else
          {{-- Guest CTAs (desktop) --}}
          <a href="{{ route('login', ['from' => 'intl']) }}" class="intl-signin"
             style="display:none;font-size:13.5px;font-weight:600;padding:8px 16px;border-radius:999px;color:#fff;border:1.5px solid rgba(255,255,255,.3);text-decoration:none;white-space:nowrap;transition:background .15s;"
             onmouseover="this.style.background='rgba(255,255,255,.1)'" onmouseout="this.style.background='transparent'">Sign In</a>
          <a href="{{ route('register', ['from' => 'intl']) }}" class="intl-getstarted"
             style="display:none;align-items:center;gap:6px;padding:9px 18px;border-radius:999px;background:#F59E0B;color:#1A2D3D;font-size:13.5px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .15s;"
             onmouseover="this.style.background='#D97706'" onmouseout="this.style.background='#F59E0B'">
            <i class="fa-solid fa-user" style="font-size:12px;"></i> Get Started
          </a>
        @endauth

        {{-- Hamburger (mobile only) --}}
        <button @click="open=!open" class="intl-ham"
                style="display:flex;width:40px;height:40px;border-radius:999px;border:1.5px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);cursor:pointer;align-items:center;justify-content:center;color:#fff;flex-shrink:0;"
                aria-label="Toggle menu" :aria-expanded="open.toString()">
          <i x-show="!open" class="fa-solid fa-bars" style="font-size:15px;"></i>
          <i x-show="open" x-cloak class="fa-solid fa-xmark" style="font-size:15px;"></i>
        </button>
      </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="open" x-cloak @click.outside="open=false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         style="position:absolute;left:0;right:0;top:100%;background:#1A2D3D;border-top:1px solid rgba(255,255,255,.08);box-shadow:0 16px 40px rgba(26,45,61,.3);z-index:99;max-height:calc(100vh - 66px);overflow-y:auto;">
      <div style="padding:8px 16px 20px;">

        @foreach([
          ['intl.home',         'fa-house',            'Home'],
          ['intl.tutors.index', 'fa-magnifying-glass', 'Find Tutors'],
          ['intl.library.index','fa-book-open',        'Library'],
          ['intl.how-it-works', 'fa-circle-info',      'How It Works'],
        ] as [$route, $icon, $label])
          @php $active = $cr === $route; @endphp
          <a href="{{ route($route) }}" @click="open=false"
             style="display:flex;align-items:center;gap:12px;padding:14px 8px;font-size:15px;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? '#F59E0B' : 'rgba(255,255,255,.8)' }};border-bottom:1px solid rgba(255,255,255,.07);text-decoration:none;">
            <i class="fa-solid {{ $icon }}" style="width:18px;text-align:center;color:{{ $active ? '#F59E0B' : 'rgba(255,255,255,.4)' }};"></i>
            {{ $label }}
          </a>
        @endforeach

        @auth
          <a href="{{ auth()->user()->isTutor() ? route('intl.dashboard.tutor') : route('intl.dashboard.student') }}" @click="open=false"
             style="display:flex;align-items:center;gap:12px;padding:14px 8px;font-size:15px;font-weight:500;color:rgba(255,255,255,.8);border-bottom:1px solid rgba(255,255,255,.07);text-decoration:none;">
            <i class="fa-solid fa-chart-bar" style="width:18px;text-align:center;color:rgba(255,255,255,.4);"></i>
            My Dashboard
          </a>
          <div style="display:flex;align-items:center;gap:12px;padding:14px 8px;border-bottom:1px solid rgba(255,255,255,.07);">
            <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
            <div style="flex:1;min-width:0;">
              <div style="font-size:14px;font-weight:700;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->name }}</div>
              <div style="font-size:12px;color:rgba(255,255,255,.45);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->email }}</div>
            </div>
          </div>
          <form method="POST" action="{{ route('logout') }}" style="padding:12px 8px 0;">
            @csrf
            <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:12px;border-radius:12px;background:rgba(220,38,38,.15);color:#FCA5A5;border:1.5px solid rgba(220,38,38,.25);font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;">
              <i class="fa-solid fa-right-from-bracket"></i> Sign Out
            </button>
          </form>
        @else
          <div style="display:flex;gap:10px;padding:16px 8px 0;">
            <a href="{{ route('login', ['from' => 'intl']) }}" @click="open=false"
               style="flex:1;display:flex;align-items:center;justify-content:center;padding:13px;border-radius:12px;border:1.5px solid rgba(255,255,255,.3);color:#fff;font-size:14px;font-weight:600;text-decoration:none;">
              Sign In
            </a>
            <a href="{{ route('register', ['from' => 'intl']) }}" @click="open=false"
               style="flex:1;display:flex;align-items:center;justify-content:center;gap:7px;padding:13px;border-radius:12px;background:#F59E0B;color:#1A2D3D;font-size:14px;font-weight:700;text-decoration:none;">
              <i class="fa-solid fa-user"></i> Get Started
            </a>
          </div>
        @endauth

      </div>
    </div>
  </div>
</nav>

<style>
@media (min-width: 1024px) {
  .intl-desklinks  { display: flex !important; }
  .intl-ham        { display: none !important; }
  .intl-usermenu   { display: block !important; }
  .intl-signin     { display: inline-flex !important; }
  .intl-getstarted { display: inline-flex !important; }
}
</style>
