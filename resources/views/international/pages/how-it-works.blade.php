<!DOCTYPE html>
<html lang="en">
<head>
@php $pageTitle = 'How It Works — Mwalimu Global'; @endphp
@include('international.partials.head')
<style>
/* Steps */
.step-card {
  background:#fff; border-radius:20px; border:1px solid rgba(26,45,61,.08);
  padding:28px; display:flex; gap:20px; align-items:flex-start;
  box-shadow:0 2px 16px rgba(26,45,61,.05); transition:transform .2s,box-shadow .2s;
}
.step-card:hover { transform:translateY(-3px); box-shadow:0 10px 32px rgba(26,45,61,.1); }

.step-num {
  width:52px; height:52px; border-radius:50%; display:flex;
  align-items:center; justify-content:center; flex-shrink:0;
  font-family:'Playfair Display',Georgia,serif; font-size:22px; font-weight:800;
}

.steps-grid { display:grid; grid-template-columns:1fr; gap:16px; }
@media(min-width:768px) { .steps-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:1024px) { .steps-grid { grid-template-columns:repeat(3,1fr); } }

/* FAQ */
.faq-item { border-radius:14px; border:1.5px solid rgba(26,45,61,.1); background:#fff; overflow:hidden; margin-bottom:10px; }
.faq-trigger { width:100%; display:flex; align-items:center; justify-content:space-between; padding:18px 22px; font-weight:600; font-size:15px; color:#1A2D3D; background:none; border:none; cursor:pointer; font-family:inherit; text-align:left; transition:background .15s; }
.faq-trigger:hover { background:rgba(26,45,61,.03); }
.faq-answer { font-size:14px; color:rgba(26,45,61,.65); line-height:1.85; padding:0 22px 18px; }
.faq-chevron { transition:transform .2s; flex-shrink:0; }
</style>
</head>
<body>
@include('international.partials.nav')

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ HERO --}}
<section style="background:linear-gradient(135deg,#1A2D3D,#243d52);padding:80px 0 64px;text-align:center;position:relative;overflow:hidden;">
  <div style="position:absolute;top:-100px;left:50%;transform:translateX(-50%);width:600px;height:600px;background:rgba(245,158,11,.06);border-radius:50%;pointer-events:none;"></div>
  <div class="intl-container" style="position:relative;z-index:1;">
    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(245,158,11,.18);color:#F59E0B;padding:6px 18px;border-radius:999px;font-size:13px;font-weight:600;margin-bottom:22px;">
      <i class="fa-solid fa-circle-info"></i> Simple · Secure · Effective
    </div>
    <h1 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(34px,6vw,60px);color:#fff;margin-bottom:16px;line-height:1.1;">
      International exams, <span style="color:#F59E0B;">simplified.</span>
    </h1>
    <p style="font-size:18px;color:rgba(255,255,255,.65);max-width:580px;margin:0 auto 36px;line-height:1.8;">
      Mwalimu Global connects students and families with expert tutors for Cambridge, IB, Edexcel, and American curricula — anywhere in the world.
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:48px;">
      <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-primary" style="font-size:15px;padding:14px 36px;">
        <i class="fa-solid fa-magnifying-glass"></i> Find a Tutor
      </a>
    </div>

    {{-- Stats --}}
    <div style="display:flex;flex-wrap:wrap;gap:36px;justify-content:center;padding-top:36px;border-top:1px solid rgba(255,255,255,.1);">
      @foreach([['500+','Expert Tutors'],['4',['Exam Boards']],['10,000+','Sessions Done'],['48hr','Max Approval']] as [$n,$l])
      <div style="text-align:center;">
        <div style="font-family:'Playfair Display',Georgia,serif;font-size:28px;font-weight:800;color:#fff;">{{ $n }}</div>
        <div style="font-size:12px;color:rgba(255,255,255,.45);margin-top:4px;">{{ is_array($l) ? $l[0] : $l }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ FOR STUDENTS --}}
<section style="padding:80px 0;">
  <div class="intl-container">
    <div style="text-align:center;margin-bottom:48px;">
      <span style="display:inline-flex;align-items:center;gap:7px;background:rgba(26,45,61,.08);color:#1A2D3D;padding:6px 16px;border-radius:999px;font-size:13px;font-weight:600;margin-bottom:14px;">
        <i class="fa-solid fa-graduation-cap"></i> For Students
      </span>
      <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(26px,4vw,38px);color:#1A2D3D;">Start learning in 3 steps</h2>
    </div>

    <div class="steps-grid">
      @php
      $studentSteps = [
        ['1', '#F59E0B', '#1A2D3D', 'fa-magnifying-glass', 'Search & Filter',
         'Browse tutors by subject, exam board, rating, price, and availability. Toggle "Online Now" to find tutors ready immediately.',
         ['Filter by exam board','View ratings & reviews','Check availability','Online Now filter']],
        ['2', '#F59E0B', '#1A2D3D', 'fa-credit-card', 'Book & Pay',
         'Choose your session duration, pick a convenient date and time, and pay securely in USD via Paystack. No hidden fees.',
         ['Choose 30, 60 or 90 min','Secure Paystack payment','Instant confirmation','USD pricing']],
        ['3', '#F59E0B', '#1A2D3D', 'fa-video', 'Learn Live',
         'Join your private 1-on-1 Jitsi video session directly in your browser. No download needed. Available from anywhere in the world.',
         ['Private video room','No app download','Screen sharing','1-on-1 instruction']],
      ];
      @endphp
      @foreach($studentSteps as [$num, $bg, $text, $icon, $title, $desc, $pts])
      <div class="step-card">
        <div>
          <div class="step-num" style="background:{{ $bg }};color:{{ $text }};margin-bottom:14px;">{{ $num }}</div>
          <i class="fa-solid {{ $icon }}" style="font-size:22px;color:{{ $bg }};display:block;margin-bottom:12px;"></i>
          <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:19px;color:#1A2D3D;margin-bottom:8px;">{{ $title }}</h3>
          <p style="font-size:14px;color:rgba(26,45,61,.6);line-height:1.75;margin-bottom:14px;">{{ $desc }}</p>
          <div style="display:flex;flex-direction:column;gap:5px;">
            @foreach($pts as $pt)
            <div style="display:flex;align-items:center;gap:7px;font-size:13px;color:#1A2D3D;">
              <i class="fa-solid fa-check" style="color:#F59E0B;font-size:11px;flex-shrink:0;"></i> {{ $pt }}
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ FOR TUTORS --}}
<section style="padding:80px 0;background:#1A2D3D;">
  <div class="intl-container">
    <div style="text-align:center;margin-bottom:48px;">
      <span style="display:inline-flex;align-items:center;gap:7px;background:rgba(245,158,11,.18);color:#F59E0B;padding:6px 16px;border-radius:999px;font-size:13px;font-weight:600;margin-bottom:14px;">
        <i class="fa-solid fa-chalkboard-user"></i> For Tutors
      </span>
      <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(26px,4vw,38px);color:#fff;">Start earning in 3 steps</h2>
    </div>

    <div class="steps-grid">
      @php
      $tutorSteps = [
        ['1', 'fa-user-pen', 'Create Profile',
         'Sign up, complete your profile, upload your documents (ID, degree, certificates), add your subjects, and set your USD hourly rate.',
         ['Free to join','Set your own rate','Upload documents','Add subjects you teach']],
        ['2', 'fa-shield-halved', 'Get Approved',
         'Our admin team reviews your documents within 48 hours. You receive an email once your profile is approved and goes live.',
         ['Document review within 48hr','Email notification','TSC Verified badge','Profile goes live globally']],
        ['3', 'fa-circle-dot', 'Go Online & Earn',
         'Toggle your online status from your dashboard to start receiving instant booking requests. Set your availability and earn in USD.',
         ['Toggle online anytime','Instant booking requests','USD earnings','Weekly payouts']],
      ];
      @endphp
      @foreach($tutorSteps as [$num, $icon, $title, $desc, $pts])
      <div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:28px;transition:background .2s;"
           onmouseover="this.style.background='rgba(255,255,255,.12)'" onmouseout="this.style.background='rgba(255,255,255,.07)'">
        <div style="width:52px;height:52px;border-radius:50%;background:#F59E0B;display:flex;align-items:center;justify-content:center;margin-bottom:16px;position:relative;">
          <i class="fa-solid {{ $icon }}" style="font-size:20px;color:#1A2D3D;"></i>
          <span style="position:absolute;top:-6px;right:-6px;width:20px;height:20px;background:#1A2D3D;border:2px solid #F59E0B;border-radius:50%;font-size:10px;font-weight:800;color:#F59E0B;display:flex;align-items:center;justify-content:center;">{{ $num }}</span>
        </div>
        <h3 style="font-family:'Playfair Display',Georgia,serif;font-size:19px;color:#fff;margin-bottom:8px;">{{ $title }}</h3>
        <p style="font-size:14px;color:rgba(255,255,255,.55);line-height:1.75;margin-bottom:14px;">{{ $desc }}</p>
        <div style="display:flex;flex-direction:column;gap:5px;">
          @foreach($pts as $pt)
          <div style="display:flex;align-items:center;gap:7px;font-size:13px;color:rgba(255,255,255,.75);">
            <i class="fa-solid fa-check" style="color:#F59E0B;font-size:11px;flex-shrink:0;"></i> {{ $pt }}
          </div>
          @endforeach
        </div>
      </div>
      @endforeach
    </div>

    <div style="text-align:center;margin-top:40px;">
      <a href="{{ route('register') }}?role=tutor" class="intl-btn intl-btn-primary" style="font-size:15px;padding:14px 36px;">
        <i class="fa-solid fa-user"></i> Become a Tutor
      </a>
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ FAQ --}}
<section style="padding:80px 0;">
  <div style="max-width:760px;margin:0 auto;padding:0 24px;">
    <div style="text-align:center;margin-bottom:44px;">
      <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(26px,4vw,38px);color:#1A2D3D;margin-bottom:10px;">
        Frequently Asked Questions
      </h2>
    </div>

    @php
    $faqs = [
      ['What curricula do you support?',
       'Mwalimu Global supports Cambridge IGCSE, IB Diploma, Edexcel A Level/GCSE, and SAT/ACT preparation. All tutors are vetted specialists in their curriculum.'],
      ['How is payment handled?',
       'Payments are processed securely in USD via Paystack. You will be prompted to enter your card details at checkout. No funds are released to the tutor until after the session is completed.'],
      ['Can I cancel a session?',
       'Yes. You can cancel a confirmed session from your dashboard before the session start time. Cancellation policies depend on how close to the session you cancel — full details are on your booking page.'],
      ['How do I become a tutor?',
       'Register with the tutor role, complete your profile, upload your required documents (ID, degree, certificates), add your subjects, and set your USD hourly rate. Our team reviews documents within 48 hours.'],
      ['What if the tutor doesn\'t show up?',
       'If a tutor fails to attend a confirmed session, contact our support team within 24 hours and you will receive a full refund. Tutors who repeatedly miss sessions are removed from the platform.'],
    ];
    @endphp

    <div x-data="{ open: null }">
      @foreach($faqs as $i => [$question, $answer])
      <div class="faq-item">
        <button class="faq-trigger" @click="open === {{ $i }} ? open = null : open = {{ $i }}">
          <span>{{ $question }}</span>
          <i class="fa-solid fa-chevron-down faq-chevron" :style="open === {{ $i }} ? 'transform:rotate(180deg)' : ''"></i>
        </button>
        <div class="faq-answer" x-show="open === {{ $i }}" x-transition>{{ $answer }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ CTA --}}
<section style="background:#F59E0B;padding:72px 0;text-align:center;">
  <div class="intl-container">
    <h2 style="font-family:'Playfair Display',Georgia,serif;font-size:clamp(28px,4vw,44px);color:#1A2D3D;margin-bottom:14px;">
      Find your international tutor today.
    </h2>
    <p style="font-size:17px;color:rgba(26,45,61,.65);margin-bottom:32px;max-width:460px;margin-left:auto;margin-right:auto;">
      Join thousands of students reaching their international exam goals with Mwalimu Global.
    </p>
    <a href="{{ route('intl.tutors.index') }}" class="intl-btn intl-btn-navy" style="font-size:16px;padding:15px 40px;">
      <i class="fa-solid fa-magnifying-glass"></i> Browse Tutors
    </a>
  </div>
</section>

@include('international.partials.footer')
</body>
</html>
