<!DOCTYPE html>
<html lang="en">
<head>
@include('international.partials.head')
<title>Library — Mwalimu Global</title>
<style>
/* ── Library-specific overrides ── */
body { background: var(--off-white); }

/* Hero */
.lib-hero {
    background: linear-gradient(160deg, #0f1e2a 0%, var(--navy) 55%, var(--navy-light, #243d52) 100%);
    padding: 72px 24px 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.lib-hero::before {
    content: '';
    position: absolute; top: -120px; right: -120px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(245,158,11,.18) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none;
}
.lib-hero::after {
    content: '';
    position: absolute; bottom: -100px; left: -80px;
    width: 320px; height: 320px;
    background: radial-gradient(circle, rgba(245,158,11,.10) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none;
}
.lib-hero-inner {
    position: relative; z-index: 2;
    max-width: 640px; margin: 0 auto;
}
.lib-hero-pill {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(245,158,11,.15);
    border: 1px solid rgba(245,158,11,.3);
    border-radius: 999px; padding: 6px 16px;
    margin-bottom: 20px;
    font-size: 13px; font-weight: 600; color: #F59E0B;
}
.lib-hero h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 46px; font-weight: 700; line-height: 1.1;
    color: #fff; margin-bottom: 14px;
}
.lib-hero h1 em { color: #F59E0B; font-style: normal; }
.lib-hero p {
    font-size: 17px; color: rgba(255,255,255,.65);
    line-height: 1.65; margin-bottom: 32px;
}
.lib-search-wrap {
    display: flex; max-width: 500px; margin: 0 auto; gap: 0;
}
.lib-search-wrap input {
    flex: 1; height: 52px; padding: 0 20px;
    border-radius: 12px 0 0 12px; border: none;
    font-size: 15px; font-family: 'Inter', sans-serif; outline: none;
    color: var(--navy);
}
.lib-search-wrap button {
    height: 52px; padding: 0 24px;
    border-radius: 0 12px 12px 0; border: none;
    background: #F59E0B; color: var(--navy);
    font-weight: 700; font-size: 14px;
    font-family: 'Inter', sans-serif; cursor: pointer;
    transition: background .15s;
}
.lib-search-wrap button:hover { background: #D97706; }

/* Stats strip */
.lib-stats {
    display: flex; justify-content: center; gap: 40px;
    padding: 20px 24px 0; flex-wrap: wrap;
}
.lib-stat {
    text-align: center;
}
.lib-stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 28px; font-weight: 700; color: #F59E0B;
    display: block;
}
.lib-stat-lbl {
    font-size: 12px; color: rgba(255,255,255,.5); font-weight: 500;
}

/* Layout */
.lib-wrap {
    max-width: 1280px; margin: 0 auto; padding: 36px 24px 60px;
    display: grid; grid-template-columns: 260px 1fr; gap: 28px;
    align-items: start;
}
@media(max-width: 900px) { .lib-wrap { grid-template-columns: 1fr; } }

/* Sidebar */
.lib-sidebar {
    background: #fff; border-radius: 16px;
    border: 1px solid rgba(26,45,61,.1);
    padding: 20px; position: sticky; top: 20px;
}
.lib-sidebar-title {
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .07em;
    color: rgba(26,45,61,.45); margin-bottom: 10px;
}
.lib-filter-link {
    display: flex; align-items: center; justify-content: space-between;
    padding: 9px 10px; border-radius: 9px;
    font-size: 14px; font-weight: 500; color: var(--navy);
    text-decoration: none; margin-bottom: 2px;
    transition: background .12s, color .12s;
}
.lib-filter-link:hover { background: rgba(245,158,11,.08); color: #D97706; }
.lib-filter-link.active {
    background: rgba(245,158,11,.1);
    color: #D97706; font-weight: 700;
}
.lib-filter-icon {
    width: 26px; height: 26px; border-radius: 7px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; flex-shrink: 0;
}
.fi-all    { background: #F3F4F6; color: #6B7280; }
.fi-article{ background: #DBEAFE; color: #2563EB; }
.fi-notes  { background: #FEF3C7; color: #D97706; }
.fi-paper  { background: #D1FAE5; color: #059669; }
.fi-video  { background: #EDE9FE; color: #7C3AED; }
.fi-pdf    { background: #FEE2E2; color: #DC2626; }
.lib-count {
    font-size: 11px; font-weight: 700;
    color: rgba(26,45,61,.35);
}
.lib-divider { height: 1px; background: rgba(26,45,61,.08); margin: 12px 0; }

/* Toolbar */
.lib-toolbar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 20px; flex-wrap: wrap; gap: 10px;
}
.lib-result-txt {
    font-size: 14px; color: rgba(26,45,61,.55);
}
.lib-result-txt strong { color: var(--navy); }
.lib-clear-link {
    color: #D97706; font-weight: 600; text-decoration: none;
    font-size: 13px; margin-left: 8px;
}
.lib-sort {
    height: 38px; padding: 0 12px;
    border: 1.5px solid rgba(26,45,61,.12); border-radius: 9px;
    font-size: 13px; font-family: 'Inter', sans-serif;
    color: var(--navy); background: #fff; cursor: pointer; outline: none;
}

/* Grid */
.lib-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

/* Card */
.lib-card {
    background: #fff; border-radius: 16px;
    border: 1px solid rgba(26,45,61,.08);
    overflow: hidden; display: flex; flex-direction: column;
    transition: box-shadow .2s, transform .2s, border-color .2s;
    text-decoration: none; color: inherit;
}
.lib-card:hover {
    box-shadow: 0 8px 32px rgba(26,45,61,.12);
    transform: translateY(-3px);
    border-color: rgba(245,158,11,.3);
}

/* Card thumb */
.lib-thumb {
    height: 156px; position: relative;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
}
.lib-thumb img {
    width: 100%; height: 100%; object-fit: cover;
}
.lib-thumb-icon {
    display: flex; flex-direction: column; align-items: center; gap: 8px;
}
.lib-thumb-icon i { font-size: 42px; }
.lib-thumb-icon span {
    font-size: 11px; font-weight: 600;
    text-transform: uppercase; letter-spacing: .06em;
    opacity: .7;
}
.lib-type-pill {
    position: absolute; top: 12px; left: 12px;
    padding: 3px 10px; border-radius: 999px;
    font-size: 11px; font-weight: 700;
}
.tp-article    { background: #DBEAFE; color: #1E40AF; }
.tp-notes      { background: #FEF3C7; color: #92400E; }
.tp-past_paper { background: #D1FAE5; color: #065F46; }
.tp-video      { background: #EDE9FE; color: #5B21B6; }
.tp-pdf        { background: #FEE2E2; color: #991B1B; }

/* Curriculum pill on card */
.lib-curriculum-pill {
    position: absolute; top: 12px; right: 12px;
    background: rgba(245,158,11,.9);
    color: #1A2D3D; padding: 3px 9px; border-radius: 999px;
    font-size: 10px; font-weight: 700;
}

/* Card body */
.lib-card-body {
    padding: 16px; flex: 1; display: flex; flex-direction: column;
}
.lib-card-cat {
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .06em;
    color: #D97706; margin-bottom: 5px;
}
.lib-card-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 16px; font-weight: 700; line-height: 1.4;
    color: var(--navy); margin-bottom: 6px;
}
.lib-card-excerpt {
    font-size: 13px; color: rgba(26,45,61,.55);
    line-height: 1.55; margin-bottom: 12px; flex: 1;
}
.lib-card-meta {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 12px; color: rgba(26,45,61,.45);
    border-top: 1px solid rgba(26,45,61,.07);
    padding-top: 10px; margin-top: auto;
}
.lib-card-author {
    display: flex; align-items: center; gap: 7px;
}
.lib-card-avatar {
    width: 22px; height: 22px; border-radius: 50%;
    background: var(--navy);
    display: flex; align-items: center; justify-content: center;
    color: #F59E0B; font-size: 9px; font-weight: 700;
    flex-shrink: 0;
}
.lib-card-meta-right {
    display: flex; align-items: center; gap: 8px;
}
.lib-dl-count {
    display: flex; align-items: center; gap: 3px;
}

/* Type badge (small pill, used for grade) */
.lib-badge {
    display: inline-flex; align-items: center; gap: 3px;
    padding: 2px 8px; border-radius: 999px;
    font-size: 10px; font-weight: 700;
    background: rgba(26,45,61,.07); color: rgba(26,45,61,.55);
}

/* Empty state */
.lib-empty {
    grid-column: 1 / -1;
    text-align: center; padding: 80px 24px;
}
.lib-empty-icon {
    font-size: 60px; color: rgba(26,45,61,.12); margin-bottom: 16px;
}
.lib-empty h3 {
    font-family: 'Playfair Display', serif;
    font-size: 22px; font-weight: 700; color: var(--navy); margin-bottom: 8px;
}
.lib-empty p { font-size: 14px; color: rgba(26,45,61,.5); }

/* Pagination */
.lib-pagination {
    display: flex; align-items: center; justify-content: center;
    gap: 6px; margin-top: 36px;
}
.lib-pagination a,
.lib-pagination span {
    width: 38px; height: 38px; display: flex;
    align-items: center; justify-content: center;
    border-radius: 10px; font-size: 14px; font-weight: 600;
    text-decoration: none; transition: all .15s;
}
.lib-pagination a {
    background: #fff; border: 1.5px solid rgba(26,45,61,.12); color: var(--navy);
}
.lib-pagination a:hover { border-color: #F59E0B; color: #D97706; }
.lib-pagination .pg-active {
    background: var(--navy); color: #F59E0B;
    border: 1.5px solid var(--navy);
}
.lib-pagination .pg-disabled { opacity: .28; cursor: default; pointer-events: none; }

@media(max-width: 640px) {
    .lib-hero h1 { font-size: 34px; }
    .lib-search-wrap { flex-direction: column; gap: 8px; }
    .lib-search-wrap input  { border-radius: 12px; }
    .lib-search-wrap button { border-radius: 12px; height: 46px; width: 100%; }
    .lib-stats { gap: 24px; }
    .lib-sidebar { position: static; }
}
</style>
</head>
<body>

@include('international.partials.nav')

{{-- ── Hero ── --}}
<section class="lib-hero">
    <div class="lib-hero-inner">
        <div class="lib-hero-pill">
            <i class="fa-solid fa-book-open"></i>
            Resource Library
        </div>
        <h1>Study smarter<br>for <em>international</em> exams</h1>
        <p>Past papers, revision notes, videos and articles — curated for Cambridge, IB, Edexcel and SAT/ACT students.</p>

        <form method="GET" action="{{ route('intl.library.index') }}" class="lib-search-wrap">
            <input type="text" name="search"
                   placeholder="Search resources, subjects, topics…"
                   value="{{ request('search') }}">
            <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i> Search
            </button>
        </form>

        <div class="lib-stats">
            <div class="lib-stat">
                <span class="lib-stat-num">{{ $resources->total() }}</span>
                <span class="lib-stat-lbl">Resources</span>
            </div>
            <div class="lib-stat">
                <span class="lib-stat-num">{{ $categories->count() }}</span>
                <span class="lib-stat-lbl">Categories</span>
            </div>
            <div class="lib-stat">
                <span class="lib-stat-num">Free</span>
                <span class="lib-stat-lbl">Always</span>
            </div>
        </div>
    </div>
</section>

<div class="lib-wrap">

    {{-- ── Sidebar ── --}}
    <aside class="lib-sidebar">
        <div class="lib-sidebar-title">Resource Type</div>

        <a href="{{ route('intl.library.index', request()->except('type', 'page')) }}"
           class="lib-filter-link {{ !request('type') ? 'active' : '' }}">
            <span style="display:flex;align-items:center;gap:9px;">
                <span class="lib-filter-icon fi-all"><i class="fa-solid fa-layer-group"></i></span>
                All Resources
            </span>
            <span class="lib-count">{{ $resources->total() }}</span>
        </a>

        @php
            $typeConfig = [
                'article'    => ['fi-article', 'fa-book',        'Articles'],
                'notes'      => ['fi-notes',   'fa-note-sticky', 'Study Notes'],
                'past_paper' => ['fi-paper',   'fa-file-lines',  'Past Papers'],
                'video'      => ['fi-video',   'fa-video',       'Videos'],
                'pdf'        => ['fi-pdf',     'fa-file-pdf',    'PDF Files'],
            ];
        @endphp

        @foreach($resourceTypes as $type)
        @if(isset($typeConfig[$type]))
        @php [$iconCls, $fa, $label] = $typeConfig[$type]; @endphp
        <a href="{{ route('intl.library.index', array_merge(request()->all(), ['type' => $type, 'page' => 1])) }}"
           class="lib-filter-link {{ request('type') === $type ? 'active' : '' }}">
            <span style="display:flex;align-items:center;gap:9px;">
                <span class="lib-filter-icon {{ $iconCls }}"><i class="fa-solid {{ $fa }}"></i></span>
                {{ $label }}
            </span>
        </a>
        @endif
        @endforeach

        <div class="lib-divider"></div>

        <div class="lib-sidebar-title">Category</div>

        <a href="{{ route('intl.library.index', request()->except('category', 'page')) }}"
           class="lib-filter-link {{ !request('category') ? 'active' : '' }}">
            All Categories
        </a>

        @foreach($categories as $cat)
        <a href="{{ route('intl.library.index', array_merge(request()->all(), ['category' => $cat->id, 'page' => 1])) }}"
           class="lib-filter-link {{ request('category') == $cat->id ? 'active' : '' }}">
            <span>{{ $cat->icon ? $cat->icon.' ' : '' }}{{ $cat->name }}</span>
            <span class="lib-count">{{ $cat->posts_count }}</span>
        </a>
        @endforeach

        @if(request()->hasAny(['search','type','category','grade']))
        <div class="lib-divider"></div>
        <a href="{{ route('intl.library.index') }}"
           style="display:flex;align-items:center;justify-content:center;gap:7px;padding:10px;border-radius:9px;background:rgba(245,158,11,.1);color:#D97706;font-size:13px;font-weight:600;text-decoration:none;">
            <i class="fa-solid fa-xmark"></i> Clear filters
        </a>
        @endif
    </aside>

    {{-- ── Main ── --}}
    <div>
        {{-- Toolbar --}}
        <div class="lib-toolbar">
            <div class="lib-result-txt">
                <strong>{{ $resources->total() }}</strong>
                resource{{ $resources->total() != 1 ? 's' : '' }} found
                @if(request()->hasAny(['search','type','category','grade']))
                    &nbsp;—&nbsp;<a href="{{ route('intl.library.index') }}" class="lib-clear-link">
                        <i class="fa-solid fa-xmark" style="font-size:11px;"></i> Clear
                    </a>
                @endif
            </div>
            <a href="{{ route('intl.tutors.index') }}"
               style="display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:9px;background:var(--navy);color:#F59E0B;font-size:13px;font-weight:700;text-decoration:none;transition:background .15s;"
               onmouseover="this.style.background='#243d52'" onmouseout="this.style.background='var(--navy)'">
                <i class="fa-solid fa-calendar-plus"></i>
                Book a Tutor
            </a>
        </div>

        {{-- Cards --}}
        @php
            $thumbBg = [
                'article'    => ['background:#1A2D3D;', '#F59E0B', 'fa-book'],
                'notes'      => ['background:linear-gradient(135deg,#92400E,#D97706);', '#FEF3C7', 'fa-note-sticky'],
                'past_paper' => ['background:linear-gradient(135deg,#065F46,#059669);', '#D1FAE5', 'fa-file-lines'],
                'video'      => ['background:linear-gradient(135deg,#4C1D95,#7C3AED);', '#EDE9FE', 'fa-video'],
                'pdf'        => ['background:linear-gradient(135deg,#991B1B,#DC2626);', '#FEE2E2', 'fa-file-pdf'],
            ];
            $typePillClass = [
                'article'    => 'tp-article',
                'notes'      => 'tp-notes',
                'past_paper' => 'tp-past_paper',
                'video'      => 'tp-video',
                'pdf'        => 'tp-pdf',
            ];
            $typeLabel = [
                'article'    => 'Article',
                'notes'      => 'Notes',
                'past_paper' => 'Past Paper',
                'video'      => 'Video',
                'pdf'        => 'PDF',
            ];
        @endphp

        <div class="lib-grid">
            @forelse($resources as $resource)
            @php
                [$bgStyle, $iconColor, $faIcon] = $thumbBg[$resource->resource_type] ?? ['background:#1A2D3D;', '#F59E0B', 'fa-book'];
            @endphp
            <a href="{{ route('intl.library.show', $resource->slug) }}" class="lib-card">

                {{-- Thumb --}}
                <div class="lib-thumb" style="{{ $bgStyle }}">
                    @if($resource->thumbnail)
                        <img src="{{ asset('storage/'.$resource->thumbnail) }}" alt="{{ $resource->title }}">
                    @else
                        <div class="lib-thumb-icon">
                            <i class="fa-solid {{ $faIcon }}" style="color:{{ $iconColor }};"></i>
                        </div>
                    @endif

                    {{-- Type pill --}}
                    <span class="lib-type-pill {{ $typePillClass[$resource->resource_type] ?? '' }}">
                        {{ $typeLabel[$resource->resource_type] ?? ucfirst($resource->resource_type) }}
                    </span>

                    {{-- Curriculum pill if attached --}}
                    @if($resource->curriculum_id && $resource->curriculum)
                    <span class="lib-curriculum-pill">{{ $resource->curriculum->name }}</span>
                    @endif
                </div>

                {{-- Body --}}
                <div class="lib-card-body">
                    @if($resource->category)
                    <div class="lib-card-cat">{{ $resource->category->name }}</div>
                    @endif

                    <div class="lib-card-title">{{ $resource->title }}</div>

                    @if($resource->excerpt)
                    <div class="lib-card-excerpt">{{ Str::limit($resource->excerpt, 90) }}</div>
                    @endif

                    <div class="lib-card-meta">
                        <div class="lib-card-author">
                            <div class="lib-card-avatar">{{ strtoupper(substr($resource->author->name, 0, 1)) }}</div>
                            <span>{{ $resource->author->name }}</span>
                        </div>
                        <div class="lib-card-meta-right">
                            @if($resource->grade_level)
                            <span class="lib-badge">{{ $resource->grade_level }}</span>
                            @endif
                            @if($resource->download_count > 0)
                            <span class="lib-dl-count">
                                <i class="fa-solid fa-download" style="font-size:10px;"></i>
                                {{ $resource->download_count }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

            </a>
            @empty
            <div class="lib-empty">
                <div class="lib-empty-icon"><i class="fa-solid fa-book-open"></i></div>
                <h3>No resources found</h3>
                <p>Try adjusting your filters or search terms.</p>
                @if(request()->hasAny(['search','type','category','grade']))
                <a href="{{ route('intl.library.index') }}"
                   style="display:inline-flex;align-items:center;gap:7px;margin-top:20px;padding:10px 20px;border-radius:10px;background:var(--navy);color:#F59E0B;font-size:14px;font-weight:600;text-decoration:none;">
                    Clear Filters
                </a>
                @endif
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($resources->hasPages())
        <div class="lib-pagination">
            @if($resources->onFirstPage())
                <span class="pg-disabled">&larr;</span>
            @else
                <a href="{{ $resources->previousPageUrl() }}">&larr;</a>
            @endif

            @foreach($resources->getUrlRange(max(1, $resources->currentPage()-2), min($resources->lastPage(), $resources->currentPage()+2)) as $page => $url)
                @if($page == $resources->currentPage())
                    <span class="pg-active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($resources->hasMorePages())
                <a href="{{ $resources->nextPageUrl() }}">&rarr;</a>
            @else
                <span class="pg-disabled">&rarr;</span>
            @endif
        </div>
        @endif

    </div>{{-- /main --}}
</div>{{-- /lib-wrap --}}

@include('international.partials.footer')
</body>
</html>
