<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — Mwalimu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
:root {
    --ink:   #15281F;
    --cream: #FBF5E6;
    --blue:  #0A64BC;
    --coral: #E8522A;
    --mint:  #10B981;
    --muted: rgba(21,40,31,.55);
    --hair:  rgba(21,40,31,.1);
}
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
html,body { height:100%; font-family:'DM Sans',sans-serif; color:var(--ink); }

.auth-wrap { display:flex; min-height:100vh; }

/* Left panel */
.brand-panel {
    flex:1;
    background:linear-gradient(160deg,var(--ink) 0%,#0a1a10 60%,#1a3a2a 100%);
    padding:60px 56px;
    display:flex; flex-direction:column; justify-content:space-between;
    position:relative; overflow:hidden;
}
.brand-panel::before {
    content:''; position:absolute; top:-160px; right:-160px;
    width:480px; height:480px;
    background:radial-gradient(circle,rgba(16,185,129,.18) 0%,transparent 68%);
    border-radius:50%; pointer-events:none;
}
.brand-panel::after {
    content:''; position:absolute; bottom:-200px; left:-120px;
    width:440px; height:440px;
    background:radial-gradient(circle,rgba(10,100,188,.12) 0%,transparent 70%);
    border-radius:50%; pointer-events:none;
}

.brand-logo { position:relative; z-index:2; }
.brand-logo a { display:inline-flex; align-items:center; gap:12px; text-decoration:none; }
.brand-logo img { height:48px; width:auto; filter:drop-shadow(0 2px 8px rgba(0,0,0,.4)); }
.brand-tagline { margin-top:10px; font-size:14px; color:rgba(255,255,255,.45); font-weight:500; }

.brand-middle { position:relative; z-index:2; }
.brand-headline {
    font-family:'Fraunces',serif; font-size:38px; font-weight:800; line-height:1.2;
    color:#fff; margin-bottom:14px;
}
.brand-headline em { color:var(--mint); font-style:normal; }
.brand-sub { font-size:15px; color:rgba(255,255,255,.5); line-height:1.7; max-width:360px; }

.brand-features { display:flex; flex-direction:column; gap:22px; margin-top:36px; }
.feature { display:flex; gap:16px; align-items:flex-start; }
.feature-icon {
    width:44px; height:44px; flex-shrink:0;
    background:rgba(16,185,129,.15); border:1px solid rgba(16,185,129,.25);
    border-radius:10px; display:flex; align-items:center; justify-content:center;
}
.feature-icon svg { width:20px; height:20px; stroke:var(--mint); stroke-width:2; fill:none; }
.feature-content h4 { font-size:15px; font-weight:600; color:#fff; margin-bottom:3px; }
.feature-content p  { font-size:13px; color:rgba(255,255,255,.45); line-height:1.5; }
.brand-footer { position:relative; z-index:2; font-size:12px; color:rgba(255,255,255,.28); }

/* Right panel */
.form-panel {
    flex:1; display:flex; align-items:center; justify-content:center;
    padding:40px; background:linear-gradient(135deg,#F2F5F2 0%,#E8F0E8 100%); overflow-y:auto;
}
.form-container { width:100%; max-width:440px; }

.form-header { margin-bottom:44px; text-align:center; }
.form-header h2 {
    font-family:'Fraunces',serif; font-size:34px; font-weight:800; color:var(--ink); margin-bottom:8px;
}
.form-header p { font-size:15px; color:var(--muted); }

.form-group { margin-bottom:22px; }
.form-label { display:block; font-size:14px; font-weight:600; color:var(--ink); margin-bottom:8px; }

.input-wrap { position:relative; }
.input-icon { position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--muted); pointer-events:none; }
.input-icon svg { width:17px; height:17px; stroke:currentColor; stroke-width:2; fill:none; }

.form-input {
    width:100%; padding:14px 16px 14px 48px;
    border:2px solid var(--hair); border-radius:12px;
    font-size:15px; font-family:'DM Sans',sans-serif;
    color:var(--ink); background:#fff; transition:all .2s;
}
.form-input::placeholder { color:rgba(21,40,31,.3); }
.form-input:focus { outline:none; border-color:var(--blue); box-shadow:0 0 0 4px rgba(10,100,188,.08); }
.error-msg { display:block; margin-top:6px; font-size:13px; color:var(--coral); }

.form-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:28px; }
.check-wrap { display:flex; align-items:center; gap:8px; cursor:pointer; }
.check-wrap input { width:18px; height:18px; cursor:pointer; accent-color:var(--blue); }
.check-wrap label { font-size:14px; color:var(--ink); cursor:pointer; user-select:none; }
.forgot-link { font-size:14px; font-weight:600; color:var(--blue); text-decoration:none; }
.forgot-link:hover { color:#5B21B6; }

.btn-submit {
    width:100%; padding:16px;
    background:linear-gradient(135deg,var(--blue) 0%,#5B21B6 100%);
    color:#fff; font-size:16px; font-weight:700;
    font-family:'DM Sans',sans-serif; border:none; border-radius:12px;
    cursor:pointer; transition:all .2s;
    box-shadow:0 4px 14px rgba(10,100,188,.25);
}
.btn-submit:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(10,100,188,.35); }
.btn-submit:active { transform:translateY(0); }

.divider { position:relative; text-align:center; margin:34px 0; }
.divider::before { content:''; position:absolute; left:0; top:50%; width:100%; height:1px; background:var(--hair); }
.divider span {
    position:relative; background:linear-gradient(135deg,#F2F5F2 0%,#E8F0E8 100%);
    padding:0 16px; font-size:13px; color:var(--muted); font-weight:500;
}

.alt-link { text-align:center; font-size:14px; color:var(--muted); }
.alt-link a { color:var(--blue); font-weight:700; text-decoration:none; }
.alt-link a:hover { color:#5B21B6; }

/* intl switcher */
.intl-switch {
    display:flex; align-items:center; justify-content:center; gap:8px;
    margin-bottom:28px; padding:10px 16px; border-radius:10px;
    background:rgba(10,100,188,.06); border:1px solid rgba(10,100,188,.12);
    font-size:13px; color:var(--muted);
}
.intl-switch a {
    color:var(--blue); font-weight:700; text-decoration:none;
    display:inline-flex; align-items:center; gap:5px;
}
.intl-switch a:hover { text-decoration:underline; }

.flash-error {
    background:#FEF2F2; border:1px solid #FECACA; border-radius:8px;
    padding:12px 16px; margin-bottom:24px; font-size:14px; color:#DC2626;
    display:flex; align-items:center; gap:10px;
}
.flash-error svg { width:16px; height:16px; stroke:#DC2626; stroke-width:2; fill:none; flex-shrink:0; }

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

    {{-- Left brand panel --}}
    <div class="brand-panel">
        <div class="brand-logo">
            <a href="{{ route('home') }}">
                <img src="/images/logo.svg" alt="Mwalimu">
            </a>
            <p class="brand-tagline">Connecting students with expert tutors across Kenya</p>
        </div>

        <div class="brand-middle">
            <h2 class="brand-headline">Kenya's leading<br><em>tutoring</em> platform</h2>
            <p class="brand-sub">TSC-verified tutors for CBC, KCPE, KCSE and beyond — 1-on-1 or group exam clinics.</p>

            <div class="brand-features">
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div class="feature-content">
                        <h4>TSC-Verified Tutors</h4>
                        <p>Every tutor is document-verified and approved by our admin team</p>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <div class="feature-content">
                        <h4>Secure Platform</h4>
                        <p>End-to-end encrypted sessions with M-Pesa / Paystack payments</p>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="feature-content">
                        <h4>Instant Booking</h4>
                        <p>Book 1-on-1 sessions or join exam clinics in a few clicks</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="brand-footer">&copy; {{ date('Y') }} Mwalimu. Trusted by thousands of students across Kenya.</div>
    </div>

    {{-- Right form panel --}}
    <div class="form-panel">
        <div class="form-container">

            <div class="form-header">
                <h2>Welcome back</h2>
                <p>Sign in to your Mwalimu account</p>
            </div>

            {{-- Intl switcher --}}
            <div class="intl-switch">
                🌍 Looking for international curricula?
                <a href="{{ route('login', ['from' => 'intl']) }}">
                    Mwalimu Global &rarr;
                </a>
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

                <button type="submit" class="btn-submit">Sign In to Mwalimu</button>
            </form>

            <div class="divider"><span>New to Mwalimu?</span></div>
            <div class="alt-link">Don't have an account? <a href="{{ route('register') }}">Create one now</a></div>

        </div>
    </div>

</div>
</body>
</html>
