<!DOCTYPE html>
<html lang="en">
<head>
@include('partials.head')
<title>Find a Tutor - Mwalimu</title>
<meta name="description" content="Browse TSC-registered tutors across all Kenyan curriculum subjects. Book sessions from KSh 300.">
<style>
.hero-band{background:var(--ink);padding:52px 0;position:relative;overflow:hidden;}
.hero-band::after{content:'';position:absolute;bottom:-60px;right:-60px;width:280px;height:280px;background:rgba(10,100,188,.15);border-radius:50%;}
.filter-card{background:#fff;border-radius:20px;border:1px solid var(--hair);padding:20px;margin-bottom:20px;box-shadow:0 2px 16px rgba(21,40,31,.06);}
.f-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-bottom:5px;display:block;}
.f-input{height:42px;padding:0 13px;border-radius:10px;border:1.5px solid var(--hair);background:#fff;font-size:13.5px;font-family:inherit;color:var(--ink);outline:none;transition:border-color .15s;width:100%;}
.f-input:focus{border-color:var(--trust-blue);}
select.f-input{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' fill='none'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%2315281F' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:32px;}
.tc{background:#fff;border-radius:20px;border:1px solid var(--hair);padding:20px;transition:all .2s;}
.tc:hover{transform:translateY(-4px);box-shadow:0 12px 36px rgba(21,40,31,.1);border-color:rgba(10,100,188,.2);}
.level-tag{display:inline-flex;align-items:center;gap:4px;padding:2px 9px;border-radius:999px;font-size:10px;font-weight:700;background:rgba(21,40,31,.06);color:var(--muted);}
.dur-pills{display:grid;grid-template-columns:repeat(4,1fr);gap:5px;margin:12px 0;}
.dp{text-align:center;border:1.5px solid var(--hair);border-radius:9px;padding:5px 3px;transition:all .15s;cursor:pointer;}
.dp:hover{border-color:var(--trust-blue);background:rgba(10,100,188,.04);}
.dp-min{font-size:11px;font-weight:700;color:var(--ink);}
.dp-price{font-size:10px;color:var(--muted);}
.filter-tag{display:inline-flex;align-items:center;gap:5px;background:rgba(10,100,188,.1);color:var(--trust-blue);padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;}
@keyframes blink{0%,100%{opacity:1;}50%{opacity:.4;}}
</style>
</head>
<body>
@php
use App\Models\Category; use App\Models\Subject; use App\Models\TutorProfile;
$search=$req=request('search',''); $catId=request('category',''); $subjId=request('subject','');
$minP=request('min_price',''); $maxP=request('max_price',''); $minR=request('min_rating','');
$sort=request('sort','rating_avg');
$track=request('track', session('curriculum_variant', session('curriculum_track', 'kenyan')));
if(!in_array($track,['kenyan','international'])){$track='kenyan';}
if($track && in_array($track,['kenyan','international'])){session(['curriculum_track'=>$track,'curriculum_variant'=>$track]);}
$categories=Category::active()->with(['subjects'=>fn($q)=>$q->where('is_active',true)->whereHas('curriculum',fn($c)=>$c->where('track',$track))->orWhere(fn($q2)=>$q2->where('is_active',true)->whereNull('curriculum_id'))])->get();
$subjects=$catId?Subject::where('category_id',$catId)->active()->where(fn($q)=>$q->whereHas('curriculum',fn($c)=>$c->where('track',$track))->orWhereNull('curriculum_id'))->get():collect();
$q=TutorProfile::approved()->with(['user','subjects','approvedCurricula','documents' => function($query) {
    $query->where('type', 'passport_photo')->where('status', 'approved');
}])
 ->when($search,fn($x)=>$x->search($search))
 ->when($subjId,fn($x)=>$x->whereHas('subjects',fn($s)=>$s->where('subjects.id',$subjId)))
 ->when($catId&&!$subjId,fn($x)=>$x->whereHas('subjects',fn($s)=>$s->where('category_id',$catId)))
 ->when($minP,fn($x)=>$x->where('hourly_rate','>=',$minP))
 ->when($maxP,fn($x)=>$x->where('hourly_rate','<=',$maxP))
 ->when($minR,fn($x)=>$x->where('rating_avg','>=',$minR))
 ->when($track,fn($x)=>$x->where(fn($q)=>$q->whereHas('approvedCurricula',fn($c)=>$c->where('track',$track))->orWhereDoesntHave('approvedCurricula')));
$q=$sort==='price_asc'?$q->orderBy('hourly_rate'):($sort==='sessions'?$q->orderByDesc('total_sessions'):$q->orderByDesc('rating_avg'));
$tutors=$q->paginate(12)->withQueryString();
$colors=['#0A64BC','#10B981','#E8522A','#EEBE15','#3B82F6','#EC4899','#0EA5E9','#8B5CF6'];
$prices=[20=>300,40=>600,60=>900];
$sessionNames=[20=>'Quick Help',40=>'Guided Practice',60=>'Deep Dive'];
@endphp

@include('partials.nav')

{{-- HERO --}}
<div class="hero-band">
 <div class="w" style="position:relative;z-index:1;">
 <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:32px;flex-wrap:wrap;">
 <div>
 <div class="badge badge-white" style="margin-bottom:16px;"><i class="fa-solid fa-scroll"></i> TSC-Registered Tutors Only</div>
 <h1 style="font-size:clamp(30px,5vw,52px);color:#fff;margin-bottom:12px;">Find your perfect tutor</h1>
 <p style="font-size:14px;color:rgba(255,255,255,.6);max-width:460px;">Personalised Learning, Proven Teaching Expertise, Affordable Prices.</p>
 {{-- Available Now tab --}}
 @php $onlineCount = \App\Models\TutorProfile::where('is_online',true)->where('online_until','>',now())->count(); @endphp
 @if($onlineCount > 0)
 <div style="display:inline-flex;align-items:center;gap:8px;margin-top:14px;background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);padding:8px 16px;border-radius:999px;">
     <span style="width:8px;height:8px;background:#10B981;border-radius:50%;display:inline-block;animation:blink 1.5s infinite;"></span>
     <span style="font-size:13px;font-weight:700;color:#10B981;">{{ $onlineCount }} tutor{{ $onlineCount > 1 ? 's' : '' }} available right now</span>
 </div>
 @endif
 </div>
 </div>

 {{-- Curriculum Track Tabs --}}
 <!-- <div style="display:flex;gap:8px;margin-top:24px;flex-wrap:wrap;">
 <a href="{{ route('tutors.index') }}"
 style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:999px;font-size:13px;font-weight:600;transition:all .15s;
 {{ !$track ? 'background:rgba(255,255,255,.9);color:var(--ink);' : 'background:rgba(255,255,255,.12);color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.2);' }}">
 <span style="font-size:inherit;"><i class="fa-solid fa-clipboard"></i></span> All Tutors
 </a>
 <a href="{{ route('tutors.index') }}?track=kenyan"
 style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:999px;font-size:13px;font-weight:600;transition:all .15s;
 {{ $track==='kenyan' ? 'background:#10B981;color:#fff;' : 'background:rgba(255,255,255,.12);color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.2);' }}">
 <span style="font-size:inherit;"><i class="fa-solid fa-flag"></i></span> Kenyan Curriculum
 </a>
 <a href="{{ route('tutors.index') }}?track=international"
 style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:999px;font-size:13px;font-weight:600;transition:all .15s;
 {{ $track==='international' ? 'background:#6366F1;color:#fff;' : 'background:rgba(255,255,255,.12);color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.2);' }}">
 <i class="fa-solid fa-globe"></i> International
 </a>
 </div> -->
 </div>
</div>

<div class="w" style="padding-top:28px;padding-bottom:60px;">

 {{-- FILTER BAR --}}
 <form method="GET" action="{{ route('tutors.index') }}">
 <div class="filter-card">
 <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
 <div style="flex:2;min-width:190px;">
 <span class="f-label"><i class="fa-solid fa-magnifying-glass"></i> Search</span>
 <div style="position:relative;">
 <i class="fa-solid fa-magnifying-glass"></i>
 <input type="text" name="search" value="{{ $search }}" class="f-input" placeholder="Tutor name or subject" style="padding-left:34px;">
 </div>
 </div>
 <div style="min-width:160px;">
 <span class="f-label"><i class="fa-solid fa-filter"></i> Category</span>
 <select name="category" class="f-input" onchange="this.form.submit()">
 <option value="">All categories</option>
 @foreach($categories as $cat)
 <option value="{{ $cat->id }}" {{ $catId==$cat->id?'selected':'' }}>{{ $cat->icon }} {{ $cat->name }}</option>
 @endforeach
 </select>
 </div>
 @if($subjects->isNotEmpty())
 <div style="min-width:150px;">
 <span class="f-label"><span style="font-size:inherit;"><i class="fa-solid fa-book-open"></i></span> Subject</span>
 <select name="subject" class="f-input">
 <option value="">All subjects</option>
 @foreach($subjects as $s)
 <option value="{{ $s->id }}" {{ $subjId==$s->id?'selected':'' }}>{{ $s->name }}</option>
 @endforeach
 </select>
 </div>
 @endif
 
 <div style="display:flex;gap:6px;align-items:flex-end;">
 <button type="submit" class="btn btn-v btn-sm" style="height:42px;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
 @if($search||$catId||$subjId||$minP||$maxP||$minR)
 <a href="{{ route('tutors.index') }}" class="btn btn-sm" style="background:#F4F6F4;color:var(--ink);border:none;height:42px;"><i class="fa-solid fa-circle-xmark"></i> Clear</a>
 @endif
 </div>
 </div>
 </div>
 </form>

 {{-- Active tags --}}
 @if($search||$catId||$subjId||$minP||$maxP||$minR)
 <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
 @if($search)<span class="filter-tag"><i class="fa-solid fa-magnifying-glass"></i>"{{ $search }}"</span>@endif
 @if($catId)<span class="filter-tag"><i class="fa-solid fa-tag"></i>{{ $categories->find($catId)?->name }}</span>@endif
 @if($minR)<span class="filter-tag"><i class="fa-solid fa-star"></i> {{ $minR }}+</span>@endif
 @if($minP)<span class="filter-tag">From KSh {{ number_format($minP) }}</span>@endif
 @if($maxP)<span class="filter-tag">To KSh {{ number_format($maxP) }}</span>@endif
 </div>
 @endif

 {{-- Tutors grid --}}
 @if($tutors->isEmpty())
 <div class="card" style="padding:64px;text-align:center;">
 <div style="font-size:48px;margin-bottom:14px;"><i class="fa-solid fa-magnifying-glass"></i></div>
 <h3 style="font-size:22px;color:var(--ink);margin-bottom:8px;">No tutors found</h3>
 <p style="color:var(--muted);margin-bottom:20px;">Try adjusting your filters or search term.</p>
 <a href="{{ route('tutors.index') }}" class="btn btn-v"><span style="font-size:inherit;"></span> Clear Filters</a>
 </div>
 @else
 <div style="display:grid;grid-template-columns:1fr;gap:16px;" class="tgrid">
 @foreach($tutors as $tutor)
 @php 
 $col=$colors[($tutor->id-1)%count($colors)];
 $passportPhoto = $tutor->documents->first();
 $isOnline = $tutor->is_online && $tutor->online_until && $tutor->online_until > now();
 @endphp
 <div class="tc" style="{{ $isOnline ? 'border-color:rgba(16,185,129,.35);box-shadow:0 0 0 1px rgba(16,185,129,.15);' : '' }}">
 <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:10px;">
 {{-- Avatar with online dot --}}
 <div style="position:relative;flex-shrink:0;">
 @if($passportPhoto && $passportPhoto->file_path)
 <img src="{{ route('tutor.documents.view', $passportPhoto->id) }}" 
      alt="{{ $tutor->user->name }}" 
      style="width:56px;height:56px;border-radius:50%;object-fit:cover;display:block;"
      onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
 <div style="width:56px;height:56px;border-radius:50%;background:{{ $col }};display:none;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:#fff;">{{ substr($tutor->user->name,0,1) }}</div>
 @else
 <div style="width:56px;height:56px;border-radius:50%;background:{{ $col }};display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:#fff;">{{ substr($tutor->user->name,0,1) }}</div>
 @endif
 @if($isOnline)
 <span style="position:absolute;bottom:1px;right:1px;width:14px;height:14px;background:#10B981;border-radius:50%;border:2.5px solid #fff;display:block;"></span>
 @endif
 </div>

 {{-- Info --}}
 <div style="flex:1;min-width:0;">
 {{-- Name --}}
 <div style="font-family:'Fraunces',serif;font-size:17px;font-weight:700;color:var(--ink);margin-bottom:4px;">
 {{ implode(' ', array_slice(explode(' ', trim($tutor->user->name)), 0, 2)) }}
 </div>
 {{-- Verified + Available Now --}}
 <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
 <span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:#D97706;background:#FEF3C7;padding:2px 8px;border-radius:999px;border:1px solid #FDE68A;">
     <i class="fa-solid fa-scroll" style="font-size:9px;"></i> TSC Verified
 </span>
 @if($isOnline)
 <span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;color:#10B981;">
     <span style="width:7px;height:7px;background:#10B981;border-radius:50%;display:inline-block;animation:blink 1.5s infinite;flex-shrink:0;"></span> Available now
 </span>
 @endif
 </div>
 {{-- Rating + Reviews + Sessions --}}
 <div style="display:flex;align-items:center;gap:5px;margin-top:5px;font-size:12px;color:var(--muted);">
 <i class="fa-solid fa-star" style="color:#EEBE15;font-size:12px;"></i>
 <span style="font-weight:700;color:var(--ink);">{{ number_format($tutor->rating_avg,1) }}</span>
 <span>({{ $tutor->total_reviews }} reviews · {{ $tutor->total_sessions }} lessons)</span>
 </div>
 </div>
 </div>

 {{-- Bio / specialisation --}}
 @if($tutor->bio)
 <p style="font-size:13px;color:var(--muted);margin-bottom:8px;line-height:1.6;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;">{{ $tutor->bio }}</p>
 @endif

 {{-- Subjects --}}
 <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px;">
 @foreach($tutor->subjects->take(3) as $s)
 <span class="badge badge-v" style="font-size:10px;">{{ $s->name }}</span>
 @endforeach
 @if($tutor->subjects->count()>3)<span class="badge badge-dark" style="font-size:10px;">+{{ $tutor->subjects->count()-3 }}</span>@endif
 </div>

 {{-- Bottom row: time hint + buttons --}}
 <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;border-top:1px solid var(--hair);padding-top:10px;">
 <div style="font-size:12px;color:var(--muted);">
 @if($isOnline)
 <i class="fa-regular fa-clock"></i> Today, {{ now()->addMinutes(5)->format('g:i A') }}
 @else
 <i class="fa-solid fa-chalkboard-user"></i> {{ $tutor->total_sessions }} sessions
 @endif
 </div>
 <div style="display:flex;gap:7px;align-items:center;">
 @if($isOnline)
 <a href="{{ route('tutors.show', $tutor->id) }}#book" class="btn btn-sm btn-v" style="padding:6px 16px;">Book now</a>
 @else
 <a href="{{ route('tutors.show', $tutor->id) }}" class="btn btn-sm btn-v" style="padding:6px 16px;">View & Book</a>
 @endif
 @auth
 @php $isSaved = auth()->user()->wishlist()->where('tutor_profiles.id', $tutor->id)->exists(); @endphp
 <form method="POST" action="{{ route('tutors.save', $tutor->id) }}" style="display:inline;">
     @csrf
     <button type="submit" title="{{ $isSaved ? 'Saved' : 'Save tutor' }}" style="width:34px;height:34px;border-radius:9px;border:1.5px solid {{ $isSaved ? '#E8522A' : 'var(--hair)' }};background:{{ $isSaved ? '#FEE2E2' : '#fff' }};cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;transition:all .15s;">
         {{ $isSaved ? '❤️' : '🤍' }}
     </button>
 </form>
 @endauth
 </div>
 </div>
 </div>
 @endforeach
 </div>

 {{-- Pagination --}}
 @if($tutors->hasPages())
 <div style="margin-top:32px;display:flex;justify-content:center;gap:5px;flex-wrap:wrap;">
 @if($tutors->onFirstPage())
 <span class="btn btn-sm" style="background:#F4F6F4;color:var(--muted);border:none;pointer-events:none;"><i class="fa-solid fa-chevron-left"></i> Prev</span>
 @else
 <a href="{{ $tutors->previousPageUrl() }}" class="btn btn-sm btn-o"><i class="fa-solid fa-chevron-left"></i> Prev</a>
 @endif
 @foreach($tutors->getUrlRange(max(1,$tutors->currentPage()-2),min($tutors->lastPage(),$tutors->currentPage()+2)) as $page=>$url)
 <a href="{{ $url }}" class="btn btn-sm" style="background:{{ $page==$tutors->currentPage()?'var(--trust-blue)':'#fff' }};color:{{ $page==$tutors->currentPage()?'#fff':'var(--ink)' }};border:1.5px solid {{ $page==$tutors->currentPage()?'var(--trust-blue)':'var(--hair)' }};">{{ $page }}</a>
 @endforeach
 @if($tutors->hasMorePages())
 <a href="{{ $tutors->nextPageUrl() }}" class="btn btn-sm btn-o">Next <i class="fa-solid fa-chevron-right"></i></a>
 @else
 <span class="btn btn-sm" style="background:#F4F6F4;color:var(--muted);border:none;pointer-events:none;">Next <i class="fa-solid fa-chevron-right"></i></span>
 @endif
 </div>
 @endif
 @endif
</div>
<style>.tgrid{grid-template-columns:1fr!important;}@media(min-width:640px){.tgrid{grid-template-columns:repeat(2,1fr)!important;}}@media(min-width:1024px){.tgrid{grid-template-columns:repeat(3,1fr)!important;}}@media(max-width:400px){.dur-pills{grid-template-columns:repeat(2,1fr);}}</style>

@include('partials.footer')
@livewireScripts
</body>
</html>
