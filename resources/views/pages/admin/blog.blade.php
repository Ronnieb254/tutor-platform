@extends('layouts.admin')
@section('title', 'Learning Resource Hub')

@section('content')
@php
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Subject;

$activeType = request('type', '');
$posts      = BlogPost::with(['author','category','subject'])
                ->when($activeType, fn($q) => $q->where('resource_type', $activeType))
                ->latest()->paginate(15)->withQueryString();
$categories = BlogCategory::all();
$subjects   = Subject::where('is_active', true)->orderBy('name')->get();

$typeCounts = [
    ''           => BlogPost::count(),
    'article'    => BlogPost::where('resource_type','article')->count(),
    'video'      => BlogPost::where('resource_type','video')->count(),
    'notes'      => BlogPost::where('resource_type','notes')->count(),
    'past_paper' => BlogPost::where('resource_type','past_paper')->count(),
];

$typeIcons = [
    ''           => 'fa-layer-group',
    'article'    => 'fa-newspaper',
    'video'      => 'fa-circle-play',
    'notes'      => 'fa-file-lines',
    'past_paper' => 'fa-file-alt',
];

$typeLabels = [
    ''           => 'All Resources',
    'article'    => 'Articles',
    'video'      => 'Videos',
    'notes'      => 'Notes',
    'past_paper' => 'Past Papers',
];

$typeColors = [
    ''           => '#0A64BC',
    'article'    => '#10B981',
    'video'      => '#E8522A',
    'notes'      => '#EEBE15',
    'past_paper' => '#8B5CF6',
];
@endphp

{{-- Hero --}}
<div style="background:linear-gradient(135deg,#111C16,#15281F);border-radius:20px;padding:32px 36px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(10,100,188,.12);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-30px;left:20%;width:120px;height:120px;background:rgba(16,185,129,.06);border-radius:50%;pointer-events:none;"></div>
    <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div>
            <div style="display:inline-flex;align-items:center;gap:7px;background:rgba(10,100,188,.3);color:rgba(255,255,255,.9);padding:5px 14px;border-radius:999px;font-size:12px;font-weight:600;margin-bottom:12px;">
                <i class="fa-solid fa-book-open"></i> Learning Resource Hub
            </div>
            <h1 style="font-family:'Fraunces',serif;font-size:28px;font-weight:800;color:#fff;margin-bottom:6px;">The Mwalimu Library</h1>
            <p style="font-size:14px;color:rgba(255,255,255,.55);margin:0;">Curated past papers, study notes in PDF, and top-rated video lessons — all in one place.</p>
        </div>
        <button onclick="document.getElementById('new-post-modal').style.display='flex'"
            style="display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;background:#0A64BC;color:#fff;font-size:14px;font-weight:700;border:none;cursor:pointer;transition:all .2s;white-space:nowrap;font-family:inherit;"
            onmouseover="this.style.background='#120A8F'" onmouseout="this.style.background='#0A64BC'">
            <i class="fa-solid fa-plus"></i> Add Resource
        </button>
    </div>
</div>

@if(session('success'))
<div style="background:#DCFCE7;border:1px solid #BBF7D0;border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#166534;font-size:14px;font-weight:500;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

{{-- Stats row --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:24px;" class="lib-stats-row">
    @foreach($typeLabels as $type => $label)
    <a href="{{ request()->fullUrlWithQuery(['type' => $type, 'page' => 1]) }}"
       style="background:#fff;border:2px solid {{ $activeType === $type ? $typeColors[$type] : 'rgba(21,40,31,.08)' }};border-radius:16px;padding:16px;text-align:center;text-decoration:none;transition:all .2s;display:block;"
       onmouseover="this.style.borderColor='{{ $typeColors[$type] }}'" onmouseout="this.style.borderColor='{{ $activeType === $type ? $typeColors[$type] : 'rgba(21,40,31,.08)' }}'">
        <div style="width:36px;height:36px;border-radius:10px;background:{{ $activeType === $type ? $typeColors[$type] : 'rgba(21,40,31,.06)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
            <i class="fa-solid {{ $typeIcons[$type] }}" style="color:{{ $activeType === $type ? '#fff' : $typeColors[$type] }};font-size:14px;"></i>
        </div>
        <div style="font-family:'Fraunces',serif;font-size:22px;font-weight:800;color:{{ $activeType === $type ? $typeColors[$type] : '#15281F' }};">{{ $typeCounts[$type] }}</div>
        <div style="font-size:11px;font-weight:600;color:rgba(21,40,31,.5);margin-top:2px;text-transform:uppercase;letter-spacing:.05em;">{{ $label }}</div>
    </a>
    @endforeach
</div>
<style>.lib-stats-row{grid-template-columns:repeat(2,1fr)!important;}@media(min-width:640px){.lib-stats-row{grid-template-columns:repeat(3,1fr)!important;}}@media(min-width:1024px){.lib-stats-row{grid-template-columns:repeat(5,1fr)!important;}}</style>

{{-- Table --}}
<div class="card">
    <div style="padding:16px 20px;border-bottom:1px solid var(--hairline);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="font-size:14px;font-weight:600;color:var(--ink);">
            @if($activeType)
                <i class="fa-solid {{ $typeIcons[$activeType] }}" style="color:{{ $typeColors[$activeType] }};margin-right:6px;"></i>
                {{ $typeLabels[$activeType] }}
            @else
                <i class="fa-solid fa-layer-group" style="color:#0A64BC;margin-right:6px;"></i>
                All Resources
            @endif
            <span style="font-size:12px;font-weight:400;color:var(--muted);margin-left:6px;">({{ $posts->total() }} total)</span>
        </div>
        @if($activeType)
        <a href="{{ request()->fullUrlWithQuery(['type' => '', 'page' => 1]) }}"
           style="font-size:12px;color:var(--muted);text-decoration:none;display:inline-flex;align-items:center;gap:5px;"
           onmouseover="this.style.color='var(--trust-blue)'" onmouseout="this.style.color='var(--muted)'">
            <i class="fa-solid fa-xmark"></i> Clear filter
        </a>
        @endif
    </div>
    <div class="table-wrap">
        <table id="blog-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Subject</th>
                    <th>Author</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="no-export">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($posts as $post)
            <tr>
                <td>
                    <div style="font-weight:600;font-size:13.5px;max-width:260px;">{{ Str::limit($post->title,55) }}</div>
                    @if($post->excerpt)
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">{{ Str::limit($post->excerpt,70) }}</div>
                    @endif
                </td>
                <td>
                    @php $rt = $post->resource_type ?? 'article'; @endphp
                    <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ ($typeColors[$rt] ?? '#0A64BC') }}18;color:{{ $typeColors[$rt] ?? '#0A64BC' }};">
                        <i class="fa-solid {{ $typeIcons[$rt] ?? 'fa-file' }}"></i>
                        {{ $typeLabels[$rt] ?? ucfirst($rt) }}
                    </span>
                </td>
                <td>
                    @if($post->category)
                    <span class="badge badge-trust-blue">{{ $post->category->name }}</span>
                    @else
                    <span style="color:var(--muted);font-size:13px;">—</span>
                    @endif
                </td>
                <td style="color:var(--muted);font-size:13px;">{{ $post->subject?->name ?? '—' }}</td>
                <td style="color:var(--muted);font-size:13px;">{{ $post->author->name }}</td>
                <td data-order="{{ $post->created_at->timestamp }}" style="color:var(--muted);font-size:13px;white-space:nowrap;">{{ $post->created_at->setTimezone('Africa/Nairobi')->format('M j, Y') }}</td>
                <td>
                    <span class="badge {{ $post->is_published ? 'badge-green' : 'badge-amber' }}">
                        {{ $post->is_published ? 'Published' : 'Draft' }}
                    </span>
                    @if(!$post->is_approved)
                    <span class="badge" style="background:#FEF3C7;color:#92400E;margin-top:3px;display:inline-block;">Pending</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;align-items:center;">
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-outline btn-sm">View</a>
                        <button type="button" class="btn btn-sm btn-outline"
                            onclick="openEditModal({{ json_encode([
                                'id'               => $post->id,
                                'title'            => $post->title,
                                'resource_type'    => $post->resource_type ?? 'article',
                                'blog_category_id' => $post->blog_category_id,
                                'subject_id'       => $post->subject_id,
                                'grade_level'      => $post->grade_level,
                                'excerpt'          => $post->excerpt,
                                'content'          => $post->content,
                                'is_published'     => $post->is_published,
                            ]) }})">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <form method="POST" action="{{ route('admin.library.toggle', $post->id) }}" style="display:inline;">
                            @csrf
                            <button class="btn btn-sm {{ $post->is_published ? 'btn-danger' : 'btn-success' }}">
                                {{ $post->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.library.destroy', $post->id) }}" style="display:inline;" onsubmit="return confirm('Delete this resource?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--muted);">No resources found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--hairline);">{{ $posts->links() }}</div>
    @endif
</div>

{{-- New Resource Modal --}}
<div id="new-post-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9999;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:20px;padding:32px;width:100%;max-width:620px;max-height:92vh;overflow-y:auto;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <div>
                <h3 style="font-family:'Fraunces',serif;font-size:22px;font-weight:800;color:#15281F;margin:0;">Add Resource</h3>
                <p style="font-size:13px;color:rgba(21,40,31,.5);margin:4px 0 0;">Upload to the Mwalimu Library</p>
            </div>
            <button onclick="document.getElementById('new-post-modal').style.display='none'"
                style="width:34px;height:34px;border-radius:50%;background:rgba(21,40,31,.07);border:none;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:rgba(21,40,31,.5);">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.library.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Resource type picker --}}
            <div style="margin-bottom:18px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:8px;">Resource Type <span style="color:#E8522A;">*</span></label>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;">
                    @foreach(['article'=>['fa-newspaper','Article','#10B981'],'video'=>['fa-circle-play','Video','#E8522A'],'notes'=>['fa-file-lines','Notes','#EEBE15'],'past_paper'=>['fa-file-alt','Past Paper','#8B5CF6']] as $type=>[$icon,$label,$color])
                    <label style="cursor:pointer;">
                        <input type="radio" name="resource_type" value="{{ $type }}" style="display:none;" {{ old('resource_type','article')===$type ? 'checked' : '' }}
                            onchange="document.querySelectorAll('.type-card').forEach(c=>c.style.borderColor='rgba(21,40,31,.12)');this.closest('label').querySelector('.type-card').style.borderColor='{{ $color }}'">
                        <div class="type-card" style="text-align:center;padding:12px 8px;border-radius:12px;border:2px solid {{ old('resource_type','article')===$type ? $color : 'rgba(21,40,31,.12)' }};transition:all .15s;">
                            <i class="fa-solid {{ $icon }}" style="font-size:20px;color:{{ $color }};display:block;margin-bottom:6px;"></i>
                            <span style="font-size:12px;font-weight:600;color:#15281F;">{{ $label }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Title --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Title <span style="color:#E8522A;">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. KCSE 2023 Mathematics Paper 1" required
                    style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;"
                    onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
            </div>

            {{-- Category + Subject --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                <div>
                    <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Category</label>
                    <select name="blog_category_id"
                        style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;background:#fff;appearance:none;"
                        onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('blog_category_id')==$cat->id ? 'selected':'' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Subject</label>
                    <select name="subject_id"
                        style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;background:#fff;appearance:none;"
                        onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
                        <option value="">Any subject</option>
                        @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}" {{ old('subject_id')==$sub->id ? 'selected':'' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Grade level --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Grade / Form Level</label>
                <select name="grade_level"
                    style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;background:#fff;appearance:none;"
                    onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
                    <option value="">All levels</option>
                    @foreach(['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6','Grade 7','Grade 8','Grade 9','Form 1','Form 2','Form 3','Form 4','PP1','PP2','University'] as $g)
                    <option value="{{ $g }}" {{ old('grade_level')===$g?'selected':'' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Excerpt --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Short Description</label>
                <input type="text" name="excerpt" value="{{ old('excerpt') }}" placeholder="One-line summary shown in the library"
                    style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;"
                    onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
            </div>

            {{-- Content --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Content / Body <span style="font-weight:400;text-transform:none;">(optional for PDFs)</span></label>
                {{-- Hidden textarea carries the value on submit --}}
                <textarea name="content" id="content-hidden" style="display:none;"></textarea>
                {{-- Quill editor mounts here --}}
                <div data-quill="content" data-placeholder="Article body, notes text, or video description..."></div>
            </div>

            {{-- File upload --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">
                    Upload File <span style="font-weight:400;text-transform:none;">(PDF, DOCX, MP4 — max 50 MB)</span>
                </label>
                <div style="border:2px dashed rgba(21,40,31,.15);border-radius:12px;padding:20px;text-align:center;transition:border-color .2s;"
                    ondragover="this.style.borderColor='#0A64BC'" ondragleave="this.style.borderColor='rgba(21,40,31,.15)'">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:28px;color:rgba(21,40,31,.25);display:block;margin-bottom:8px;"></i>
                    <label style="cursor:pointer;font-size:13px;font-weight:600;color:#0A64BC;">
                        Choose file or drag & drop
                        <input type="file" name="file" accept=".pdf,.doc,.docx,.mp4,.ppt,.pptx" style="display:none;" onchange="document.getElementById('file-name-label').textContent=this.files[0]?.name||''">
                    </label>
                    <p id="file-name-label" style="font-size:12px;color:rgba(21,40,31,.45);margin:6px 0 0;"></p>
                </div>
            </div>

            {{-- Thumbnail --}}
            <div style="margin-bottom:20px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Thumbnail Image <span style="font-weight:400;text-transform:none;">(optional)</span></label>
                <input type="file" name="thumbnail" accept="image/*"
                    style="font-size:13px;color:rgba(21,40,31,.6);width:100%;padding:10px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);">
            </div>

            {{-- Publish toggle --}}
            <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;background:#F9FAF9;border-radius:12px;margin-bottom:20px;">
                <input type="checkbox" name="is_published" id="pub_now" value="1" style="width:16px;height:16px;accent-color:#0A64BC;" {{ old('is_published') ? 'checked' : '' }}>
                <label for="pub_now" style="font-size:14px;font-weight:600;color:#15281F;cursor:pointer;">Publish immediately</label>
                <span style="font-size:12px;color:rgba(21,40,31,.45);margin-left:auto;">Unchecked = saved as draft</span>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="button" onclick="document.getElementById('new-post-modal').style.display='none'"
                    style="flex:1;height:46px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);background:#fff;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;color:#15281F;">
                    Cancel
                </button>
                <button type="submit"
                    style="flex:2;height:46px;border-radius:11px;border:none;background:#0A64BC;color:#fff;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:background .2s;display:flex;align-items:center;justify-content:center;gap:7px;"
                    onmouseover="this.style.background='#120A8F'" onmouseout="this.style.background='#0A64BC'">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Save Resource
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Resource Modal --}}
<div id="edit-post-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9999;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:20px;padding:32px;width:100%;max-width:620px;max-height:92vh;overflow-y:auto;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <div>
                <h3 style="font-family:'Fraunces',serif;font-size:22px;font-weight:800;color:#15281F;margin:0;">Edit Resource</h3>
                <p style="font-size:13px;color:rgba(21,40,31,.5);margin:4px 0 0;">Update resource details</p>
            </div>
            <button onclick="document.getElementById('edit-post-modal').style.display='none'"
                style="width:34px;height:34px;border-radius:50%;background:rgba(21,40,31,.07);border:none;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:rgba(21,40,31,.5);">&times;</button>
        </div>

        <form id="edit-form" method="POST" action="" enctype="multipart/form-data">
            @csrf

            {{-- Resource type picker --}}
            <div style="margin-bottom:18px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:8px;">Resource Type <span style="color:#E8522A;">*</span></label>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;">
                    @foreach(['article'=>['fa-newspaper','Article','#10B981'],'video'=>['fa-circle-play','Video','#E8522A'],'notes'=>['fa-file-lines','Notes','#EEBE15'],'past_paper'=>['fa-file-alt','Past Paper','#8B5CF6']] as $type=>[$icon,$label,$color])
                    <label style="cursor:pointer;">
                        <input type="radio" name="resource_type" value="{{ $type }}" id="edit_type_{{ $type }}" style="display:none;"
                            onchange="document.querySelectorAll('.edit-type-card').forEach(c=>c.style.borderColor='rgba(21,40,31,.12)');this.closest('label').querySelector('.edit-type-card').style.borderColor='{{ $color }}'">
                        <div class="edit-type-card" style="text-align:center;padding:12px 8px;border-radius:12px;border:2px solid rgba(21,40,31,.12);transition:all .15s;">
                            <i class="fa-solid {{ $icon }}" style="font-size:20px;color:{{ $color }};display:block;margin-bottom:6px;"></i>
                            <span style="font-size:12px;font-weight:600;color:#15281F;">{{ $label }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Title --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Title <span style="color:#E8522A;">*</span></label>
                <input type="text" name="title" id="edit_title" required
                    style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;"
                    onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
            </div>

            {{-- Category + Subject --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                <div>
                    <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Category</label>
                    <select name="blog_category_id" id="edit_category"
                        style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;background:#fff;appearance:none;"
                        onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Subject</label>
                    <select name="subject_id" id="edit_subject"
                        style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;background:#fff;appearance:none;"
                        onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
                        <option value="">Any subject</option>
                        @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Grade level --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Grade / Form Level</label>
                <select name="grade_level" id="edit_grade"
                    style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;background:#fff;appearance:none;"
                    onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
                    <option value="">All levels</option>
                    @foreach(['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6','Grade 7','Grade 8','Grade 9','Form 1','Form 2','Form 3','Form 4','PP1','PP2','University'] as $g)
                    <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Excerpt --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Short Description</label>
                <input type="text" name="excerpt" id="edit_excerpt"
                    style="width:100%;height:44px;padding:0 14px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);font-size:14px;font-family:inherit;outline:none;"
                    onfocus="this.style.borderColor='#0A64BC'" onblur="this.style.borderColor='rgba(21,40,31,.15)'">
            </div>

            {{-- Content with Quill --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Content / Body</label>
                <textarea name="content" id="edit_content_hidden" style="display:none;"></textarea>
                {{-- No data-quill attribute — manually inited in openEditModal() to avoid double init --}}
                <div id="edit-quill-editor"></div>
            </div>

            {{-- Replace file (optional) --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">
                    Replace File <span style="font-weight:400;text-transform:none;">(leave blank to keep existing)</span>
                </label>
                <input type="file" name="file" accept=".pdf,.doc,.docx,.mp4,.ppt,.pptx"
                    style="font-size:13px;color:rgba(21,40,31,.6);width:100%;padding:10px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);">
            </div>

            {{-- Replace thumbnail (optional) --}}
            <div style="margin-bottom:20px;">
                <label style="font-size:12px;font-weight:700;color:rgba(21,40,31,.5);text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Replace Thumbnail <span style="font-weight:400;text-transform:none;">(optional)</span></label>
                <input type="file" name="thumbnail" accept="image/*"
                    style="font-size:13px;color:rgba(21,40,31,.6);width:100%;padding:10px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);">
            </div>

            {{-- Publish toggle --}}
            <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;background:#F9FAF9;border-radius:12px;margin-bottom:20px;">
                <input type="checkbox" name="is_published" id="edit_published" value="1" style="width:16px;height:16px;accent-color:#0A64BC;">
                <label for="edit_published" style="font-size:14px;font-weight:600;color:#15281F;cursor:pointer;">Published</label>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="button" onclick="document.getElementById('edit-post-modal').style.display='none'"
                    style="flex:1;height:46px;border-radius:11px;border:1.5px solid rgba(21,40,31,.15);background:#fff;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;color:#15281F;">
                    Cancel
                </button>
                <button type="submit"
                    style="flex:2;height:46px;border-radius:11px;border:none;background:#0A64BC;color:#fff;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:background .2s;display:flex;align-items:center;justify-content:center;gap:7px;"
                    onmouseover="this.style.background='#120A8F'" onmouseout="this.style.background='#0A64BC'">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
var editQuill = null;

function openEditModal(data) {
    // Set form action
    document.getElementById('edit-form').action = '/admin/library/' + data.id + '/update';

    // Populate fields
    document.getElementById('edit_title').value   = data.title || '';
    document.getElementById('edit_excerpt').value = data.excerpt || '';

    // Category
    var catSel = document.getElementById('edit_category');
    catSel.value = data.blog_category_id || '';

    // Subject
    var subSel = document.getElementById('edit_subject');
    subSel.value = data.subject_id || '';

    // Grade
    var gradeSel = document.getElementById('edit_grade');
    gradeSel.value = data.grade_level || '';

    // Resource type radio
    var typeInput = document.getElementById('edit_type_' + (data.resource_type || 'article'));
    if (typeInput) {
        typeInput.checked = true;
        document.querySelectorAll('.edit-type-card').forEach(c => c.style.borderColor = 'rgba(21,40,31,.12)');
        var colors = {article:'#10B981',video:'#E8522A',notes:'#EEBE15',past_paper:'#8B5CF6'};
        typeInput.closest('label').querySelector('.edit-type-card').style.borderColor = colors[data.resource_type] || '#0A64BC';
    }

    // Published checkbox
    document.getElementById('edit_published').checked = !!data.is_published;

    // Quill editor — init once, then set content
    var editorEl = document.getElementById('edit-quill-editor');
    if (!editQuill) {
        editQuill = new Quill(editorEl, {
            theme: 'snow',
            placeholder: 'Article body, notes text, or video description...',
            modules: {
                toolbar: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['blockquote', 'code-block'],
                    ['link'],
                    ['clean']
                ]
            }
        });
        editQuill.on('text-change', function () {
            document.getElementById('edit_content_hidden').value =
                editQuill.root.innerHTML === '<p><br></p>' ? '' : editQuill.root.innerHTML;
        });
        document.getElementById('edit-form').addEventListener('submit', function () {
            document.getElementById('edit_content_hidden').value =
                editQuill.root.innerHTML === '<p><br></p>' ? '' : editQuill.root.innerHTML;
        });
    }
    editQuill.root.innerHTML = data.content || '';
    document.getElementById('edit_content_hidden').value = data.content || '';

    // Show modal
    document.getElementById('edit-post-modal').style.display = 'flex';
}

// Close on backdrop click
document.getElementById('edit-post-modal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
<script>
$(document).ready(function() {
    // Only init DataTables if the table has data rows
    if ($('#blog-table tbody tr').length > 0 && !$('#blog-table tbody tr td[colspan]').length) {
        initDataTable('#blog-table', {
            order: [[5, 'desc']],
            columnDefs: [
                { orderable: false, targets: [1, 7] }
            ]
        });
    }
});
// Close modal on backdrop click
document.getElementById('new-post-modal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endpush
@push('styles')
<style>
@media(max-width:479px){
    #new-post-modal > div { width:95vw !important; max-width:95vw !important; padding:20px !important; }
    #new-post-modal div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr !important; }
    #new-post-modal div[style*="repeat(4,1fr)"] { grid-template-columns:repeat(2,1fr) !important; }
}
</style>
@endpush
@endsection
