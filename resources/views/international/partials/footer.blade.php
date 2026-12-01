<footer style="background:#1A2D3D;color:rgba(255,255,255,.65);">
  <div class="intl-container">
    <div style="padding:56px 0 40px;">

      {{-- Four-column grid --}}
      <div class="intl-footer-grid" style="display:grid;grid-template-columns:1fr;gap:36px;margin-bottom:40px;">

        {{-- Brand --}}
        <div>
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
            <i class="fa-solid fa-globe" style="font-size:20px;color:#F59E0B;"></i>
            <span style="font-family:'Playfair Display',Georgia,serif;font-size:20px;font-weight:700;color:#fff;">Mwalimu Global</span>
          </div>
          <p style="font-size:14px;color:rgba(255,255,255,.45);line-height:1.75;max-width:260px;">
            World-class tutors for international curricula.
          </p>
          <div style="display:flex;gap:12px;margin-top:20px;">
            <a href="#" style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);transition:color .15s;" onmouseover="this.style.color='#F59E0B'" onmouseout="this.style.color='rgba(255,255,255,.5)'"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);transition:color .15s;" onmouseover="this.style.color='#F59E0B'" onmouseout="this.style.color='rgba(255,255,255,.5)'"><i class="fa-brands fa-linkedin"></i></a>
            <a href="#" style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);transition:color .15s;" onmouseover="this.style.color='#F59E0B'" onmouseout="this.style.color='rgba(255,255,255,.5)'"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>

        {{-- Subjects --}}
        <div>
          <h4 style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.35);margin-bottom:14px;font-family:'Inter',sans-serif;">Subjects</h4>
          @foreach(['Mathematics','Physics','Chemistry','Biology','English','Economics'] as $subject)
            <a href="{{ route('intl.tutors.index') }}?subject={{ urlencode($subject) }}"
               style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;"
               onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">{{ $subject }}</a>
          @endforeach
        </div>

        {{-- Curricula --}}
        <div>
          <h4 style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.35);margin-bottom:14px;font-family:'Inter',sans-serif;">Curricula</h4>
          @foreach([
            ['cambridge', 'Cambridge IGCSE'],
            ['ib-diploma', 'IB Diploma'],
            ['edexcel', 'Edexcel A Level'],
            ['sat-act', 'SAT/ACT Prep'],
          ] as [$slug, $label])
            <a href="{{ route('intl.tutors.index') }}?exam_board={{ $slug }}"
               style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;"
               onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">{{ $label }}</a>
          @endforeach
        </div>

        {{-- Platform --}}
        <div>
          <h4 style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.35);margin-bottom:14px;font-family:'Inter',sans-serif;">Platform</h4>
          <a href="{{ route('intl.tutors.index') }}" style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">Find Tutors</a>
          <a href="{{ route('intl.how-it-works') }}" style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">How It Works</a>
          <a href="{{ route('login') }}" style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">Login</a>
          <a href="{{ route('register') }}" style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">Register</a>
          <a href="{{ route('register') }}" style="display:block;font-size:14px;color:rgba(255,255,255,.6);margin-bottom:9px;transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.6)'">Become a Tutor</a>
        </div>

      </div>

      {{-- Copyright bar --}}
      <div style="border-top:1px solid rgba(255,255,255,.08);padding-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;font-size:12px;color:rgba(255,255,255,.3);">
        <span>© {{ date('Y') }} Mwalimu Global. Expert tutors for international curricula.</span>
        <div style="display:flex;gap:16px;">
          <a href="{{ route('privacy-policy') }}" style="color:rgba(255,255,255,.3);transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.3)'">Privacy Policy</a>
          <a href="{{ route('terms-of-service') }}" style="color:rgba(255,255,255,.3);transition:color .15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.3)'">Terms of Service</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<style>
@media (min-width: 640px)  { .intl-footer-grid { grid-template-columns: repeat(2, 1fr) !important; } }
@media (min-width: 1024px) { .intl-footer-grid { grid-template-columns: 2fr 1fr 1fr 1fr !important; } }
</style>
