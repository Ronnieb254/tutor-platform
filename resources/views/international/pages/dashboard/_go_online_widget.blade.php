{{--
  Go Online / Go Offline widget — amber/navy restyled version
  Requires: $profile (TutorProfile|null)
--}}
<div class="go-online-widget" style="background:linear-gradient(135deg,#1A2D3D,#243d52);">
  {{-- Decorative circle --}}
  <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(245,158,11,.08);border-radius:50%;pointer-events:none;"></div>

  @if(!$profile || !$profile->is_online || !$profile->online_until || $profile->online_until < now())

    {{-- ─────────── OFFLINE STATE ─────────── --}}
    <div style="position:relative;z-index:1;">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="fa-solid fa-power-off" style="font-size:22px;color:rgba(255,255,255,.45);"></i>
        </div>
        <div>
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:19px;font-weight:700;color:#fff;margin:0;">You're Offline</h3>
          <p style="font-size:13px;color:rgba(255,255,255,.5);margin:0;">Go online to receive instant booking requests</p>
        </div>
      </div>

      <form method="POST" action="{{ route('tutor.go-online') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        @csrf
        <div style="flex:1;min-width:200px;">
          <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(255,255,255,.4);margin-bottom:6px;display:block;">
            How long will you be available?
          </label>
          <select name="duration" required
                  style="width:100%;height:44px;padding:0 14px;border-radius:10px;border:1.5px solid rgba(255,255,255,.15);background:rgba(255,255,255,.08);color:#fff;font-size:14px;font-weight:500;font-family:inherit;outline:none;">
            <option value="30">30 minutes</option>
            <option value="60" selected>1 hour</option>
            <option value="120">2 hours</option>
            <option value="180">3 hours</option>
          </select>
        </div>
        <button type="submit"
                style="height:44px;padding:0 28px;background:#F59E0B;color:#1A2D3D;font-weight:700;font-size:14px;border:none;border-radius:10px;cursor:pointer;font-family:inherit;display:flex;align-items:center;gap:8px;white-space:nowrap;box-shadow:0 4px 16px rgba(245,158,11,.35);transition:all .15s;"
                onmouseover="this.style.background='#D97706'" onmouseout="this.style.background='#F59E0B'">
          <i class="fa-solid fa-circle-check"></i> Go Online
        </button>
      </form>
    </div>

  @else

    {{-- ─────────── ONLINE STATE ─────────── --}}
    <div style="position:relative;z-index:1;">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">

        <div style="display:flex;align-items:center;gap:14px;">
          <div style="width:48px;height:48px;border-radius:12px;background:rgba(16,185,129,.2);display:flex;align-items:center;justify-content:center;position:relative;flex-shrink:0;">
            <span style="position:absolute;top:4px;right:4px;width:10px;height:10px;background:#10B981;border-radius:50%;border:2px solid rgba(16,185,129,.3);animation:intl-pulse 2s infinite;"></span>
            <i class="fa-solid fa-broadcast-tower" style="font-size:20px;color:#10B981;"></i>
          </div>
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
              <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:19px;font-weight:700;color:#fff;margin:0;">You're Online</h3>
              <span style="background:rgba(16,185,129,.2);color:#10B981;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-flex;align-items:center;gap:4px;">
                <i class="fa-solid fa-circle" style="font-size:7px;"></i> LIVE
              </span>
            </div>
            <p style="font-size:13px;color:rgba(255,255,255,.65);margin:0;">
              Online until <strong>{{ $profile->online_until->format('H:i') }}</strong>
              (<span id="intl-minutes-left">{{ now()->diffInMinutes($profile->online_until) }}</span> min left)
            </p>
          </div>
        </div>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" onclick="extendOnlineTime()"
                  style="height:40px;padding:0 18px;background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.2);border-radius:10px;cursor:pointer;font-family:inherit;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;transition:background .15s;"
                  onmouseover="this.style.background='rgba(255,255,255,.2)'" onmouseout="this.style.background='rgba(255,255,255,.12)'">
            <i class="fa-solid fa-clock-rotate-left"></i> Extend +30min
          </button>
          <form method="POST" action="{{ route('tutor.go-offline') }}" style="display:inline;">
            @csrf
            <button type="submit"
                    style="height:40px;padding:0 18px;background:rgba(232,82,42,.2);color:#FCA5A5;border:1px solid rgba(232,82,42,.3);border-radius:10px;cursor:pointer;font-family:inherit;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;transition:background .15s;"
                    onmouseover="this.style.background='rgba(232,82,42,.35)'" onmouseout="this.style.background='rgba(232,82,42,.2)'">
              <i class="fa-solid fa-power-off"></i> Go Offline
            </button>
          </form>
        </div>
      </div>
    </div>

  @endif
</div>

<style>
@keyframes intl-pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50%      { opacity:.5; transform:scale(1.15); }
}
</style>
