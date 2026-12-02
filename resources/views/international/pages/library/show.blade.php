<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>{{ $resource->title }} — Mwalimu Global Library</title>
<style>
body { background: var(--off-white); }

/* Breadcrumb */
.lib-breadcrumb {
    background: var(--navy);
    padding: 14px 0;
}
.lib-breadcrumb-inner {
    max-width: 1100px; margin: 0 auto; padding: 0 24px;
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 500;
}
.lib-breadcrumb a {
    color: rgba(255,255,255,.55); text-decoration: none;
    transition: color .15s;
}
.lib-breadcrumb a:hover { color: #F59E0B; }
.lib-breadcrumb span { color: rgba(255,255,255,.25); font-size: 10px; }
.lib-breadcrumb strong { color: rgba(255,255,255,.85); }

/* Hero */
.lib-show-hero {
    background: linear-gradient(160deg, #0f1e2a 0%, var(--navy) 70%);
    padding: 52px 24px 48px;
}
.lib-show-hero-inner {
    max-width: 800px; margin: 0 auto;
}
.lib-show-type {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 5px 14px; border-radius: 999px;
    font-size: 12px; font-weight: 700;
    background: rgba(245,158,11,.2); color: #F59E0B;
    margin-bottom: 18px;
}
.lib-show-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 38px; font-weight: 700; line-height: 1.2;
    color: #fff; margin-bottom: 14px;
}
.lib-show-meta {
    display: flex; flex-wrap: wrap; align-items: center; gap: 16px;
    font-size: 13px; color: rgba(255,255,255,.55);
}
.lib-show-meta-item {
    display: flex; align-items: center; gap: 6px;
}
.lib-show-meta-item i { color: #F59E0B; font-size: 12px; }

/* Body layout */
.lib-show-wrap {
    max-width: 1100px; margin: 0 auto; padding: 36px 24px 60px;
    display: grid; grid-template-columns: 1fr 320px; gap: 32px;
    align-items: start;
}
@media(max-width: 900px) { .lib-show-wrap { grid-template-columns: 1fr; } }

/* Article body */
.lib-article {
    background: #fff; border-radius: 16px;
    border: 1px solid rgba(26,45,61,.08);
    padding: 36px 40px;
}
@media(max-width: 640px) { .lib-article { padding: 24px 20px; } }
.lib-article h2, .lib-article h3, .lib-article h4 {
    font-family: 'Playfair Display', serif;
    color: var(--navy); margin: 24px 0 10px;
}
.lib-article p {
    font-size: 16px; line-height: 1.8;
    color: rgba(26,45,61,.75); margin-bottom: 16px;
}
.lib-article ul, .lib-article ol {
    padding-left: 24px; margin-bottom: 16px;
}
.lib-article li {
    font-size: 15px; line-height: 1.7;
    color: rgba(26,45,61,.75); margin-bottom: 6px;
}
.lib-article img {
    max-width: 100%; border-radius: 10px; margin: 16px 0;
}
.lib-article a { color: #D97706; }
.lib-article blockquote {
    border-left: 3px solid #F59E0B;
    padding: 10px 20px; margin: 20px 0;
    background: rgba(245,158,11,.06); border-radius: 0 8px 8px 0;
    font-style: italic; color: rgba(26,45,61,.65);
}

/* Excerpt block (for non-article) */
.lib-excerpt {
    font-size: 17px; line-height: 1.75; color: rgba(26,45,61,.7);
    margin-bottom: 28px;
}

/* Video embed */
.lib-video-wrap {
    position: relative; padding-bottom: 56.25%; height: 0;
    overflow: hidden; border-radius: 12px; margin-bottom: 24px;
}
.lib-video-wrap iframe {
    position: absolute; top: 0; left: 0;
    width: 100%; height: 100%;
}

/* Sidebar */
.lib-sidebar-box {
    background: #fff; border-radius: 16px;
    border: 1px solid rgba(26,45,61,.08);
    padding: 24px; margin-bottom: 20px;
}
.lib-sidebar-box-title {
    font-family: 'Playfair Display', serif;
    font-size: 17px; font-weight: 700; color: var(--navy);
    margin-bottom: 16px;
}

/* Download button */
.lib-dl-btn {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; padding: 15px;
    background: #F59E0B; color: var(--navy);
    font-size: 15px; font-weight: 700;
    font-family: 'Inter', sans-serif;
    border: none; border-radius: 11px;
    cursor: pointer; text-decoration: none;
    transition: background .15s, transform .15s;
    box-shadow: 0 4px 16px rgba(245,158,11,.3);
    margin-bottom: 10px;
}
.lib-dl-btn:hover { background: #D97706; transform: translateY(-1px); }
.lib-dl-note {
    font-size: 12px; color: rgba(26,45,61,.45); text-align: center;
}

/* Resource meta list */
.lib-meta-list {
    list-style: none; display: flex; flex-direction: column; gap: 10px;
}
.lib-meta-list li {
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 10px; font-size: 13px;
}
.lib-meta-list .mk { color: rgba(26,45,61,.45); font-weight: 500; }
.lib-meta-list .mv { color: var(--navy); font-weight: 600; text-align: right; }

/* Related cards */
.lib-related-card {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 12px 0; border-bottom: 1px solid rgba(26,45,61,.07);
    text-decoration: none; color: inherit;
}
.lib-related-card:last-child { border-bottom: none; }
.lib-related-icon {
    width: 42px; height: 42px; border-radius: 9px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.lib-related-title {
    font-size: 13px; font-weight: 600; color: var(--navy);
    line-height: 1.4; margin-bottom: 3px;
}
.lib-related-meta { font-size: 11px; color: rgba(26,45,61,.45); }

.lib-back-link {
    display: inline-flex; align-items: center; gap: 7px;
    margin-top: 24px; padding: 10px 18px;
    border-radius: 9px; border: 1.5px solid rgba(26,45,61,.12);
    font-size: 14px; font-weight: 600; color: var(--navy);
    text-decoration: none; transition: border-color .15s, color .15s;
}
.lib-back-link:hover { border-color: #F59E0B; color: #D97706; }
</style>
</head>
<body>

@include('international.partials.nav')

{{-- Breadcrumb --}}
<div class="lib-breadcrumb">
    <div class="lib-breadcrumb-inner">
        <a href="{{ route('intl.home') }}">Home</a>
        <span>›</span>
        <a href="{{ route('intl.library.index') }}">Library</a>
        @if($resource->category)
        <span>›</span>
        <a href="{{ route('intl.library.index', ['category' => $resource->blog_category_id]) }}">{{ $resource->category->name }}</a>
        @endif
        <span>›</span>
        <strong>{{ Str::limit($resource->title, 48) }}</strong>
    </div>
</div>

{{-- Hero --}}
<div class="lib-show-hero">
    <div class="lib-show-hero-inner">
        <div class="lib-show-type">
            @php
                $icons = ['article' => 'fa-book', 'notes' => 'fa-note-sticky', 'past_paper' => 'fa-file-lines', 'video' => 'fa-video', 'pdf' => 'fa-file-pdf'];
                $labels = ['article' => 'Article', 'notes' => 'Study Notes', 'past_paper' => 'Past Paper', 'video' => 'Video', 'pdf' => 'PDF'];
            @endphp
            <i class="fa-solid {{ $icons[$resource->resource_type] ?? 'fa-book' }}"></i>
            {{ $labels[$resource->resource_type] ?? ucfirst($resource->resource_type) }}
        </div>

        <h1 class="lib-show-title">{{ $resource->title }}</h1>

        <div class="lib-show-meta">
            <div class="lib-show-meta-item">
                <i class="fa-solid fa-user"></i>
                {{ $resource->author->name }}
            </div>
            @if($resource->published_at)
            <div class="lib-show-meta-item">
                <i class="fa-regular fa-calendar"></i>
                {{ $resource->published_at->format('d M Y') }}
            </div>
            @endif
            @if($resource->download_count > 0)
            <div class="lib-show-meta-item">
                <i class="fa-solid fa-download"></i>
                {{ number_format($resource->download_count) }} downloads
            </div>
            @endif
            @if($resource->grade_level)
            <div class="lib-show-meta-item">
                <i class="fa-solid fa-graduation-cap"></i>
                {{ $resource->grade_level }}
            </div>
            @endif
            @if($resource->curriculum)
            <div class="lib-show-meta-item">
                <i class="fa-solid fa-globe"></i>
                {{ $resource->curriculum->name }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Main body --}}
<div class="lib-show-wrap">

    {{-- Article / content --}}
    <div>
        <div class="lib-article">

            {{-- Video embed --}}
            @if($resource->resource_type === 'video' && $resource->video_url)
            <div class="lib-video-wrap">
                @php
                    $url = $resource->video_url;
                    $embed = '';
                    if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $m) || preg_match('/youtube\.com.*[?&]v=([^&]+)/', $url, $m)) {
                        $embed = 'https://www.youtube.com/embed/'.$m[1];
                    } elseif (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
                        $embed = 'https://player.vimeo.com/video/'.$m[1];
                    }
                @endphp
                @if($embed)
                    <iframe src="{{ $embed }}" frameborder="0" allowfullscreen title="{{ $resource->title }}"></iframe>
                @else
                    <video controls style="width:100%;border-radius:12px;">
                        <source src="{{ $url }}">
                    </video>
                @endif
            </div>
            @endif

            {{-- Excerpt --}}
            @if($resource->excerpt)
            <p class="lib-excerpt">{{ $resource->excerpt }}</p>
            @endif

            {{-- Full content --}}
            @if($resource->content)
            <div>{!! $resource->content !!}</div>
            @endif

            @if(!$resource->excerpt && !$resource->content && $resource->resource_type !== 'video')
            <p style="color:rgba(26,45,61,.45);font-size:15px;">
                Download the file below to access this {{ $labels[$resource->resource_type] ?? 'resource' }}.
            </p>
            @endif
        </div>

        <a href="{{ route('intl.library.index') }}" class="lib-back-link">
            <i class="fa-solid fa-arrow-left" style="font-size:12px;"></i>
            Back to Library
        </a>
    </div>

    {{-- Sidebar --}}
    <div>

        {{-- Download / access box --}}
        @if($resource->file_path || $resource->video_url)
        <div class="lib-sidebar-box">
            <div class="lib-sidebar-box-title">
                @if($resource->resource_type === 'video') Watch @else Download @endif
            </div>

            @auth
                @if($resource->file_path)
                <a href="{{ route('intl.library.download', $resource->slug) }}" class="lib-dl-btn">
                    <i class="fa-solid fa-download"></i>
                    Download {{ $labels[$resource->resource_type] ?? 'File' }}
                </a>
                <p class="lib-dl-note">Free download — no charge</p>
                @endif
                @if($resource->resource_type === 'video' && $resource->video_url)
                <a href="{{ $resource->video_url }}" target="_blank" rel="noopener" class="lib-dl-btn" style="margin-top:8px;">
                    <i class="fa-solid fa-play"></i> Watch on YouTube
                </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="lib-dl-btn">
                    <i class="fa-solid fa-sign-in-alt"></i>
                    Sign In to Download
                </a>
                <p class="lib-dl-note">
                    <a href="{{ route('register') }}" style="color:#D97706;font-weight:600;">Create a free account</a>
                    to download
                </p>
            @endauth
        </div>
        @endif

        {{-- Resource details --}}
        <div class="lib-sidebar-box">
            <div class="lib-sidebar-box-title">Resource Details</div>
            <ul class="lib-meta-list">
                <li>
                    <span class="mk">Type</span>
                    <span class="mv">{{ $labels[$resource->resource_type] ?? ucfirst($resource->resource_type) }}</span>
                </li>
                @if($resource->category)
                <li>
                    <span class="mk">Category</span>
                    <span class="mv">{{ $resource->category->name }}</span>
                </li>
                @endif
                @if($resource->subject)
                <li>
                    <span class="mk">Subject</span>
                    <span class="mv">{{ $resource->subject->name }}</span>
                </li>
                @endif
                @if($resource->grade_level)
                <li>
                    <span class="mk">Level</span>
                    <span class="mv">{{ $resource->grade_level }}</span>
                </li>
                @endif
                @if($resource->curriculum)
                <li>
                    <span class="mk">Curriculum</span>
                    <span class="mv">{{ $resource->curriculum->name }}</span>
                </li>
                @endif
                @if($resource->published_at)
                <li>
                    <span class="mk">Published</span>
                    <span class="mv">{{ $resource->published_at->format('M Y') }}</span>
                </li>
                @endif
            </ul>
        </div>

        {{-- Related resources --}}
        @if($related->count())
        <div class="lib-sidebar-box">
            <div class="lib-sidebar-box-title">Related Resources</div>
            @foreach($related as $rel)
            @php [$bgr, $icr] = [['background:#1A2D3D;','#F59E0B'],['background:linear-gradient(135deg,#92400E,#D97706);','#FEF3C7'],['background:linear-gradient(135deg,#065F46,#059669);','#D1FAE5'],['background:linear-gradient(135deg,#4C1D95,#7C3AED);','#EDE9FE'],['background:linear-gradient(135deg,#991B1B,#DC2626);','#FEE2E2']][ array_search($rel->resource_type, ['article','notes','past_paper','video','pdf']) ?: 0 ]; @endphp
            <a href="{{ route('intl.library.show', $rel->slug) }}" class="lib-related-card">
                <div class="lib-related-icon" style="{{ $bgr }}">
                    <i class="fa-solid {{ $icons[$rel->resource_type] ?? 'fa-book' }}" style="color:{{ $icr }};"></i>
                </div>
                <div>
                    <div class="lib-related-title">{{ Str::limit($rel->title, 52) }}</div>
                    <div class="lib-related-meta">{{ $labels[$rel->resource_type] ?? '' }} &nbsp;·&nbsp; {{ $rel->published_at?->format('M Y') }}</div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        {{-- CTA --}}
        <div class="lib-sidebar-box" style="background:var(--navy);border-color:var(--navy);">
            <div class="lib-sidebar-box-title" style="color:#fff;">Need a tutor?</div>
            <p style="font-size:13px;color:rgba(255,255,255,.55);line-height:1.6;margin-bottom:16px;">
                Get 1-on-1 help from a verified international curriculum expert.
            </p>
            <a href="{{ route('intl.tutors.index') }}"
               style="display:flex;align-items:center;justify-content:center;gap:7px;padding:12px;border-radius:10px;background:#F59E0B;color:var(--navy);font-size:14px;font-weight:700;text-decoration:none;transition:background .15s;"
               onmouseover="this.style.background='#D97706'" onmouseout="this.style.background='#F59E0B'">
                <i class="fa-solid fa-user-graduate"></i>
                Find a Tutor
            </a>
        </div>

    </div>{{-- /sidebar --}}
</div>{{-- /lib-show-wrap --}}

@include('international.partials.footer')
</body>
</html>
