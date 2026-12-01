<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>Mwalimu Global — World-class Tutors for International Curricula</title>
</head>
<body>
@include('international.partials.nav')
<main>
  <section style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:96px 0 72px;">
    <div class="intl-container" style="text-align:center;">
      <h1 style="font-size:clamp(32px,5vw,56px);color:#fff;margin-bottom:16px;">World-class tutors for<br>international curricula.</h1>
      <p style="font-size:18px;color:rgba(255,255,255,.65);max-width:560px;margin:0 auto 36px;">Expert one-on-one tutoring for Cambridge, IB, Edexcel, and more.</p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary" style="padding:14px 32px;font-size:16px;">
          <i class="fa-solid fa-magnifying-glass"></i> Find a Tutor
        </a>
        <a href="{{ route('intl.how-it-works') }}" class="intl-btn intl-btn-secondary" style="padding:14px 32px;font-size:16px;color:#fff;border-color:rgba(255,255,255,.4);">
          How It Works
        </a>
      </div>
      <div style="display:flex;gap:40px;justify-content:center;margin-top:48px;flex-wrap:wrap;">
        <div style="text-align:center;">
          <div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:700;color:#F59E0B;">{{ number_format($tutorCount) }}+</div>
          <div style="font-size:13px;color:rgba(255,255,255,.5);margin-top:4px;">Verified Tutors</div>
        </div>
        <div style="text-align:center;">
          <div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:700;color:#F59E0B;">{{ number_format($sessionCount) }}+</div>
          <div style="font-size:13px;color:rgba(255,255,255,.5);margin-top:4px;">Sessions Completed</div>
        </div>
        <div style="text-align:center;">
          <div style="font-family:'Playfair Display',serif;font-size:36px;font-weight:700;color:#F59E0B;">{{ number_format($avgRating, 1) }}★</div>
          <div style="font-size:13px;color:rgba(255,255,255,.5);margin-top:4px;">Average Rating</div>
        </div>
      </div>
    </div>
  </section>

  <section style="padding:72px 0;">
    <div class="intl-container">
      <h2 style="text-align:center;font-size:clamp(24px,3.5vw,36px);color:#1A2D3D;margin-bottom:8px;">Exam Boards We Cover</h2>
      <p style="text-align:center;color:rgba(26,45,61,.6);margin-bottom:40px;">Expert tutors for every international curriculum</p>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;">
        @foreach([
          ['cambridge','fa-graduation-cap','#0066B3','Cambridge IGCSE','O-Level & A-Level curriculum','IGCSE · A Level · AS Level'],
          ['ib-diploma','fa-globe','#009EDB','IB Diploma','International Baccalaureate programme','HL · SL · Theory of Knowledge'],
          ['edexcel','fa-book-open','#D4181E','Edexcel A Level','Pearson international qualification','AS Level · A Level · GCSE'],
          ['sat-act','fa-star','#F59E0B','SAT/ACT Prep','US university admissions tests','SAT · ACT · Subject Tests'],
        ] as [$slug, $icon, $color, $name, $desc, $tags])
          <div class="intl-card" style="padding:28px;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(26,45,61,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="width:48px;height:48px;border-radius:12px;background:{{ $color }}1a;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
              <i class="fa-solid {{ $icon }}" style="font-size:20px;color:{{ $color }};"></i>
            </div>
            <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:6px;">{{ $name }}</h3>
            <p style="font-size:13px;color:rgba(26,45,61,.6);margin-bottom:14px;">{{ $desc }}</p>
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:20px;">
              @foreach(explode(' · ', $tags) as $tag)
                <span style="font-size:11px;font-weight:600;padding:3px 10px;border-radius:999px;background:rgba(26,45,61,.06);color:rgba(26,45,61,.7);">{{ $tag }}</span>
              @endforeach
            </div>
            <a href="{{ route('intl.tutors.index') }}?exam_board={{ $slug }}" class="intl-btn intl-btn-navy" style="font-size:13px;padding:9px 18px;">Browse Tutors</a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <section style="padding:72px 0;background:#f1f5f9;">
    <div class="intl-container">
      <h2 style="text-align:center;font-size:clamp(24px,3.5vw,36px);color:#1A2D3D;margin-bottom:32px;">Browse by Subject</h2>
      <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
        @foreach(['Mathematics','Physics','Chemistry','Biology','English Language','Business Studies','Economics','Computer Science','History','Geography','French'] as $subject)
          <a href="{{ route('intl.tutors.index') }}?subject={{ urlencode($subject) }}"
             style="padding:10px 20px;border-radius:999px;background:#1A2D3D;color:#fff;font-size:14px;font-weight:600;text-decoration:none;transition:background .15s;"
             onmouseover="this.style.background='#F59E0B';this.style.color='#1A2D3D'" onmouseout="this.style.background='#1A2D3D';this.style.color='#fff'">
            {{ $subject }}
          </a>
        @endforeach
      </div>
    </div>
  </section>

  @if($featuredTutors->isNotEmpty())
  <section style="padding:72px 0;">
    <div class="intl-container">
      <h2 style="text-align:center;font-size:clamp(24px,3.5vw,36px);color:#1A2D3D;margin-bottom:8px;">Featured Tutors</h2>
      <p style="text-align:center;color:rgba(26,45,61,.6);margin-bottom:40px;">Top-rated international curriculum specialists</p>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
        @foreach($featuredTutors as $tutor)
          <div class="intl-card" style="padding:24px;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(26,45,61,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
              <div style="position:relative;flex-shrink:0;">
                <img src="{{ $tutor->user->avatar_url }}" alt="{{ $tutor->user->name }}"
                     style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
                @if($tutor->is_online && $tutor->online_until && $tutor->online_until > now())
                  <span style="position:absolute;bottom:2px;right:2px;width:12px;height:12px;background:#10B981;border-radius:50%;border:2px solid #fff;"></span>
                @endif
              </div>
              <div>
                <h3 style="font-size:16px;font-weight:700;color:#1A2D3D;margin-bottom:2px;">{{ $tutor->user->name }}</h3>
                <p style="font-size:12px;color:rgba(26,45,61,.55);">{{ $tutor->subjects->pluck('name')->take(3)->implode(', ') }}</p>
              </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
              <span style="color:#F59E0B;font-size:14px;font-weight:600;">
                @for($i=1;$i<=5;$i++)
                  <i class="fa-{{ $i <= round($tutor->rating_avg ?? 0) ? 'solid' : 'regular' }} fa-star" style="font-size:12px;"></i>
                @endfor
                {{ number_format($tutor->rating_avg ?? 0, 1) }}
              </span>
              <span style="font-size:16px;font-weight:700;color:#1A2D3D;">${{ number_format($tutor->hourly_rate ?? 0, 0) }}/hr</span>
            </div>
            <div style="display:flex;gap:8px;">
              <a href="{{ route('intl.tutors.show', $tutor->id) }}" class="intl-btn intl-btn-secondary" style="flex:1;font-size:13px;padding:9px 12px;">View Profile</a>
              <a href="{{ route('tutors.show', $tutor->id) }}" class="intl-btn intl-btn-primary" style="flex:1;font-size:13px;padding:9px 12px;">Book Now</a>
            </div>
          </div>
        @endforeach
      </div>
      <div style="text-align:center;margin-top:36px;">
        <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-navy" style="padding:14px 32px;font-size:15px;">View All Tutors</a>
      </div>
    </div>
  </section>
  @endif

  <section style="padding:72px 0;background:#f1f5f9;">
    <div class="intl-container">
      <h2 style="text-align:center;font-size:clamp(24px,3.5vw,36px);color:#1A2D3D;margin-bottom:48px;">How It Works</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
        @foreach([
          ['1','fa-search','Search & Filter','Find tutors by subject, curriculum, rating, and availability.'],
          ['2','fa-credit-card','Book a Session','Choose your duration and pay securely online.'],
          ['3','fa-video','Learn Live','Join a Jitsi-powered 1-on-1 video session from anywhere.'],
        ] as [$num, $icon, $title, $desc])
          <div style="text-align:center;padding:28px;">
            <div style="width:56px;height:56px;border-radius:50%;background:#F59E0B;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#1A2D3D;">{{ $num }}</div>
            <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">{{ $title }}</h3>
            <p style="font-size:14px;color:rgba(26,45,61,.6);line-height:1.6;">{{ $desc }}</p>
          </div>
        @endforeach
      </div>
      <div style="text-align:center;margin-top:32px;">
        <a href="{{ route('intl.how-it-works') }}" class="intl-btn intl-btn-navy">Learn More</a>
      </div>
    </div>
  </section>
</main>
@include('international.partials.footer')
</body>
</html>
