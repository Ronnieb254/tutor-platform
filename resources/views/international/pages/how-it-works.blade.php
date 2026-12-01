<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>How It Works — Mwalimu Global</title>
</head>
<body>
@include('international.partials.nav')

<div style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:72px 0;">
  <div class="intl-container" style="text-align:center;">
    <h1 style="font-size:clamp(28px,5vw,52px);color:#fff;margin-bottom:12px;">International exams, simplified.</h1>
    <p style="font-size:18px;color:rgba(255,255,255,.65);max-width:540px;margin:0 auto;">Everything you need to succeed at Cambridge, IB, Edexcel, SAT/ACT and beyond.</p>
  </div>
</div>

<section style="padding:72px 0;">
  <div class="intl-container">
    <h2 style="font-size:clamp(22px,3.5vw,34px);color:#1A2D3D;margin-bottom:8px;">For Students</h2>
    <p style="color:rgba(26,45,61,.6);margin-bottom:40px;">Start learning in three simple steps.</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
      @foreach([
        ['1','fa-search','#F59E0B','Search & Filter','Browse tutors by subject, exam board, rating, price, and live availability. Use filters to narrow down to the perfect match.'],
        ['2','fa-credit-card','#1A2D3D','Book & Pay','Choose your session duration and pay securely in USD via Paystack. Instant confirmation and calendar invite.'],
        ['3','fa-video','#10B981','Learn Live','Join a Jitsi-powered 1-on-1 video session from anywhere in the world. No downloads required.'],
      ] as [$num, $icon, $color, $title, $desc])
        <div class="intl-card" style="padding:32px;text-align:center;">
          <div style="width:60px;height:60px;border-radius:50%;background:{{ $color }};display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#fff;">{{ $num }}</div>
          <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">{{ $title }}</h3>
          <p style="font-size:14px;color:rgba(26,45,61,.65);line-height:1.7;">{{ $desc }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section style="padding:72px 0;background:#f1f5f9;">
  <div class="intl-container">
    <h2 style="font-size:clamp(22px,3.5vw,34px);color:#1A2D3D;margin-bottom:8px;">For Tutors</h2>
    <p style="color:rgba(26,45,61,.6);margin-bottom:40px;">Start earning in three steps.</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
      @foreach([
        ['1','fa-user-pen','Create Profile','Upload your documents, add your subjects and exam boards, and set your USD hourly rate.'],
        ['2','fa-shield-halved','Get Approved','Our admin team reviews your documents within 48 hours and verifies your credentials.'],
        ['3','fa-wifi','Go Online & Earn','Toggle your online status, receive instant booking requests, and earn in USD.'],
      ] as [$num, $icon, $title, $desc])
        <div class="intl-card" style="padding:32px;border-top:4px solid #1A2D3D;">
          <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(26,45,61,.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fa-solid {{ $icon }}" style="font-size:18px;color:#1A2D3D;"></i>
            </div>
            <span style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:rgba(26,45,61,.15);">{{ $num }}</span>
          </div>
          <h3 style="font-size:18px;font-weight:700;color:#1A2D3D;margin-bottom:8px;">{{ $title }}</h3>
          <p style="font-size:14px;color:rgba(26,45,61,.65);line-height:1.7;">{{ $desc }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section style="padding:72px 0;">
  <div class="intl-container" style="max-width:720px;">
    <h2 style="font-size:clamp(22px,3.5vw,34px);color:#1A2D3D;margin-bottom:32px;text-align:center;">Frequently Asked Questions</h2>
    <div x-data="{ open: null }">
      @foreach([
        ['What curricula do you support?','We support Cambridge IGCSE, Cambridge A Level, IB Diploma, Edexcel A Level, GCSE, and SAT/ACT preparation. More curricula are added regularly.'],
        ['How is payment handled?','Payments are processed securely via Paystack in USD. Your card is charged only after you confirm a session booking.'],
        ['Can I cancel a session?','Yes. Sessions can be cancelled up to 24 hours before the scheduled time for a full refund. Late cancellations may be subject to a fee.'],
        ['How do I become a tutor?','Register, complete your tutor profile, upload your documents, and set your hourly rate. Our team reviews and approves profiles within 48 hours.'],
        ["What if the tutor doesn't show up?",'We offer a full refund if your tutor does not join within the first 10 minutes of a session. Contact support immediately.'],
      ] as $i => [$q, $a])
        <div class="intl-card" style="margin-bottom:12px;overflow:hidden;" x-data="{ open: false }">
          <button @click="open = !open" style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:18px 22px;background:none;border:none;cursor:pointer;font-family:inherit;text-align:left;">
            <span style="font-size:15px;font-weight:600;color:#1A2D3D;">{{ $q }}</span>
            <i class="fa-solid" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" style="font-size:12px;color:rgba(26,45,61,.4);flex-shrink:0;margin-left:12px;"></i>
          </button>
          <div x-show="open" x-collapse style="padding:0 22px 18px;">
            <p style="font-size:14px;color:rgba(26,45,61,.7);line-height:1.75;">{{ $a }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section style="padding:64px 0;background:#F59E0B;">
  <div class="intl-container" style="text-align:center;">
    <h2 style="font-size:clamp(22px,3.5vw,34px);color:#1A2D3D;margin-bottom:12px;">Find your international tutor today</h2>
    <p style="color:rgba(26,45,61,.65);margin-bottom:28px;font-size:16px;">World-class expertise, one session away.</p>
    <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-navy" style="padding:14px 36px;font-size:16px;">Browse Tutors</a>
  </div>
</section>

@include('international.partials.footer')
</body>
</html>
