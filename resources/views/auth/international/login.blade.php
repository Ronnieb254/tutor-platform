<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — Mwalimu Global</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
:root {
    --navy:      #1A2D3D;
    --navy-deep: #0f1e2a;
    --navy-light:#243d52;
    --amber:     #F59E0B;
    --amber-dark:#D97706;
    --off-white: #F8F9FA;
    --muted:     rgba(26,45,61,.55);
    --border:    rgba(26,45,61,.12);
    --error:     #DC2626;
}
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
html,body { height:100%; font-family:'Inter',sans-serif; color:var(--navy); }

.auth-wrap { display:flex; min-height:100vh; }

/* Left panel */
.brand-panel {
    flex:1;
    background:linear-gradient(160deg, var(--navy-deep) 0%, var(--navy) 60%, var(--navy-light) 100%);
    padding:60px 56px;
    display:flex; flex-direction:column; justify-content:space-between;
    position:relative; overflow:hidden;
}
.brand-panel::before {
    content:''; position:absolute; top:-160px; right:-160px;
    width:480px; height:480px;
    background:radial-gradient(circle,rgba(245,158,11,.18) 0%,transparent 68%);
    border-radius:50%; pointer-events:none;
}
.brand-panel::after {
    content:''; position:absolute; bottom:-200px; left:-120px;
    width:440px; height:440px;
    background:radial-gradient(circle,rgba(245,158,11,.10) 0%,transparent 70%);
    border-radius:50%; pointer-events:none;
}

.brand-logo { position:relative; z-index:2; }
.brand-logo a { display:inline-flex; align-items:center; gap:12px; text-decoration:none; }
.brand-logo-icon {
    width:44px; height:44px; background:var(--amber); border-radius:10px;
    display:flex; align-items:center; justify-content:center; font-size:22px;
}
.brand-logo-name {
    font-family:'Playfair Display',serif; font-size:26px; font-weight:700; color:#fff;
}
.brand-logo-name span { color:var(--amber); }
.brand-tagline { margin-top:10px; font-size:14px; color:rgba(255,255,255,.45); font-weight:500; }

.brand-middle { position:relative; z-index:2; }
.brand-headline {
    font-family:'Playfair Display',serif; font-size:38px; font-weight:700; line-height:1.2;
    color:#fff; margin-bottom:14px;
}
.brand-headline em { color:var(--amber); font-style:normal; }
.brand-sub { font-size:16px; color:rgba(255,255,255,.5); line-height:1.7; max-width:360px; }

.brand-features { display:flex; flex-direction:column; gap:22px; margin-top:36px; }
.feature { display:flex; gap:16px; align-items:flex-start; }
.feature-icon {
    width:44px; height:44px; flex-shrink:0;
    background:rgba(245,158,11,.15); border:1px solid rgba(245,158,11,.25);
    border-radius:10px; display:flex; align-items:center; justify-content:center;
}
.feature-icon svg { width:20px; height:20px; stroke:var(--amber); stroke-width:2; fill:none; }
.feature-content h4 { font-size:15px; font-weight:600; color:#fff; margin-bottom:3px; }
.feature-content p  { font-size:13px; color:rgba(255,255,255,.45); line-height:1.5; }
.brand-footer { position:relative; z-index:2; font-size:12px; color:rgba(255,255,255,.28); }

/* Right panel */
.form-panel {
    flex:1; display:flex; align-items:center; justify-content:center;
    padding:40px; background:var(--off-white); overflow-y:auto;
}
.form-container { width:100%; max-width:440px; }

.form-header { margin-bottom:36px; }
.form-header h2 {
    font-family:'Playfair Display',serif; font-size:34px; font-weight:700;
    color:var(--navy); margin-bottom:8px;
}
.form-header p { font-size:15px; color:var(--muted); }

.form-group { margin-bottom:22px; }
.form-label { display:block; font-size:13px; font-weight:600; color:var(--navy); margin-bottom:7px; }

.input-wrap { position:relative; }
.input-icon { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:var(--muted); pointer-events:none; }
.input-icon svg { width:17px; height:17px; stroke:currentColor; stroke-width:2; fill:none; }

.form-input {
    width:100%; padding:13px 16px 13px 46px;
    border:1.5px solid var(--border); border-radius:10px;
    font-size:15px; font-family:'Inter',sans-serif;
    color:var(--navy); background:#fff; transition:border-color .2s, box-shadow .2s;
}
.form-input::placeholder { color:rgba(26,45,61,.28); }
.form-input:focus { outline:none; border-color:var(--amber); box-shadow:0 0 0 3px rgba(245,158,11,.12); }
.error-msg { display:block; margin-top:5px; font-size:12px; color:var(--error); }

.form-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:28px; }
.check-wrap { display:flex; align-items:center; gap:8px; cursor:pointer; }
.check-wrap input { width:16px; height:16px; cursor:pointer; accent-color:var(--amber); }
.check-wrap label { font-size:14px; color:var(--navy); cursor:pointer; user-select:none; }
.forgot-link { font-size:13px; font-weight:600; color:var(--navy-light); text-decoration:none; }
.forgot-link:hover { color:var(--amber); }

.btn-submit {
    width:100%; padding:15px;
    background:var(--amber); color:var(--navy);
    font-size:16px; font-weight:700; font-family:'Inter',sans-serif;
    border:none; border-radius:10px; cursor:pointer;
    transition:background .2s, transform .15s, box-shadow .2s;
    box-shadow:0 4px 16px rgba(245,158,11,.3);
}
.btn-submit:hover { background:var(--amber-dark); transform:translateY(-1px); box-shadow:0 6px 22px rgba(245,158,11,.4); }
.btn-submit:active { transform:translateY(0); }

.divider { position:relative; text-align:center; margin:28px 0; }
.divider::before { content:''; position:absolute; left:0; top:50%; width:100%; height:1px; background:var(--border); }
.divider span { position:relative; background:var(--off-white); padding:0 14px; font-size:13px; color:var(--muted); font-weight:500; }

.alt-link { text-align:center; font-size:14px; color:var(--muted); }
.alt-link a {
    color:var(--navy); font-weight:700; text-decoration:none;
    border-bottom:2px solid var(--amber); padding-bottom:1px;
}
.alt-link a:hover { color:var(--amber-dark); }

/* Kenyan switcher */
.ken-switch {
    display:flex; align-items:center; justify-content:center; gap:8px;
    margin-bottom:28px; padding:10px 16px; border-radius:10px;
    background:rgba(26,45,61,.05); border:1px solid rgba(26,45,61,.1);
    font-size:13px; color:var(--muted);
}
.ken-switch a { color:var(--navy); font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:4px; }
.ken-switch a:hover { text-decoration:underline; }

.flash-error {
    background:#FEF2F2; border:1px solid #FECACA; border-radius:8px;
    padding:12px 16px; margin-bottom:24px; font-size:14px; color:var(--error);
    display:flex; align-items:center; gap:10px;
}
.flash-error svg { width:16px; height:16px; stroke:var(--error); stroke-width:2; fill:none; flex-shrink:0; }

@media(max-width:1024px) { .brand-panel { display:none; } .form-panel { padding:24px; } }
@media(max-width:639px) {
    .form-panel { padding:20px; align-items:flex-start; padding-top:36px; }
    .form-container { max-width:100%; }
    .form-header h2 { font-size:28px; }
    .form-row { flex-direction:column; align-items:flex-start; gap:12px; }
}
svg { stroke-linecap:round; stroke-linejoin:round; }
    </style>
</head>
<body>
<div class="auth-wrap">

    {{-- Left panel --}}
    <div class="brand-panel">
        <div class="brand-logo">
            <a href="{{ route('intl.home') }}">
                <div class="brand-logo-icon">🌍</div>
                <div>
                    <div class="brand-logo-name">Mwalimu <span>Global</span></div>
                </div>
            </a>
            <p class="brand-tagline">World-class tutors for international curricula</p>
        </div>

        <div class="brand-middle">
            <h2 class="brand-headline">Learn from the<br><em>world's best</em><br>tutors</h2>
            <p class="brand-sub">Cambridge, IB, Edexcel, SAT/ACT — connect with verified expert tutors for every international curriculum.</p>

            <div class="brand-features">
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <div class="feature-content">
                        <h4>International Curricula</h4>
                        <p>Cambridge, IB Diploma, Edexcel A Level, SAT &amp; ACT preparation</p>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feature-content">
                        <h4>Verified Tutors</h4>
                        <p>TSC-registered educators with document verification and rated reviews</p>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="feature-content">
                        <h4>Instant Booking</h4>
                        <p>Book live 1-on-1 sessions with available tutors in seconds</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="brand-footer">&copy; {{ date('Y') }} Mwalimu Global. Expert tutors for international curricula.</div>
    </div>

    {{-- Right panel --}}
    <div class="form-panel">
        <div class="form-container">

            <div class="form-header">
                <h2>Welcome back</h2>
                <p>Sign in to your Mwalimu Global account</p>
            </div>

            {{-- Kenyan switcher --}}
            <div class="ken-switch">
                🇰🇪 Looking for Kenyan curriculum?
                <a href="{{ route('login') }}">Mwalimu Kenya &rarr;</a>
            </div>

            @if($errors->any())
            <div class="flash-error">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                        <input type="email" id="email" name="email" class="form-input" placeholder="you@example.com" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                    @error('email')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                        <input type="password" id="password" name="password" class="form-input" required autocomplete="current-password">
                    </div>
                    @error('password')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="check-wrap">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-submit">Sign In to Mwalimu Global</button>
            </form>

            <div class="divider"><span>New to Mwalimu Global?</span></div>
            <div class="alt-link">Don't have an account? <a href="{{ route('register', ['from' => 'intl']) }}">Create one now</a></div>

        </div>
    </div>

</div>
</body>
</html>
