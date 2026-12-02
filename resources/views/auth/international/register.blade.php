<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account — Mwalimu Global</title>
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
.brand-logo-name { font-family:'Playfair Display',serif; font-size:26px; font-weight:700; color:#fff; }
.brand-logo-name span { color:var(--amber); }
.brand-tagline { margin-top:10px; font-size:14px; color:rgba(255,255,255,.45); font-weight:500; }

.brand-middle { position:relative; z-index:2; }
.brand-headline {
    font-family:'Playfair Display',serif; font-size:36px; font-weight:700; line-height:1.2;
    color:#fff; margin-bottom:14px;
}
.brand-headline em { color:var(--amber); font-style:normal; }
.brand-sub { font-size:15px; color:rgba(255,255,255,.5); line-height:1.7; max-width:360px; }

.brand-steps { display:flex; flex-direction:column; gap:20px; margin-top:36px; }
.step { display:flex; gap:16px; align-items:flex-start; }
.step-num {
    width:34px; height:34px; flex-shrink:0; border-radius:50%;
    background:var(--amber); display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:700; color:var(--navy);
}
.step-content h4 { font-size:14px; font-weight:600; color:#fff; margin-bottom:3px; }
.step-content p  { font-size:13px; color:rgba(255,255,255,.45); line-height:1.5; }

.brand-footer { position:relative; z-index:2; font-size:12px; color:rgba(255,255,255,.28); }

/* Right panel */
.form-panel {
    flex:1; display:flex; align-items:center; justify-content:center;
    padding:40px; background:var(--off-white); overflow-y:auto;
}
.form-container { width:100%; max-width:460px; padding:20px 0; }

.form-header { margin-bottom:24px; }
.form-header h2 { font-family:'Playfair Display',serif; font-size:34px; font-weight:700; color:var(--navy); margin-bottom:8px; }
.form-header p  { font-size:15px; color:var(--muted); }

.form-group { margin-bottom:18px; }
.form-label { display:block; font-size:13px; font-weight:600; color:var(--navy); margin-bottom:7px; }

.input-wrap { position:relative; }
.input-icon { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:var(--muted); pointer-events:none; }
.input-icon svg { width:17px; height:17px; stroke:currentColor; stroke-width:2; fill:none; }

.form-input, .form-select {
    width:100%; padding:13px 16px 13px 46px;
    border:1.5px solid var(--border); border-radius:10px;
    font-size:15px; font-family:'Inter',sans-serif;
    color:var(--navy); background:#fff; transition:border-color .2s, box-shadow .2s;
}
.form-select {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%231A2D3D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 16px center; padding-right:44px;
}
.form-input::placeholder { color:rgba(26,45,61,.28); }
.form-input:focus, .form-select:focus { outline:none; border-color:var(--amber); box-shadow:0 0 0 3px rgba(245,158,11,.12); }
.error-msg { display:block; margin-top:5px; font-size:12px; color:var(--error); }

/* Role cards */
.role-cards { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:4px; }
.role-card input { display:none; }
.role-card label {
    display:flex; flex-direction:column; align-items:center; gap:8px;
    padding:14px 10px; border:1.5px solid var(--border); border-radius:10px;
    cursor:pointer; transition:border-color .2s, background .2s; text-align:center;
}
.role-card label .role-icon { font-size:24px; }
.role-card label .role-name  { font-size:13px; font-weight:600; color:var(--navy); }
.role-card input:checked + label { border-color:var(--amber); background:rgba(245,158,11,.08); }
.role-card label:hover { border-color:var(--navy-light); }

/* Password strength */
.pw-bars { display:flex; gap:5px; margin-top:8px; }
.pw-bar  { flex:1; height:3px; border-radius:2px; background:var(--border); transition:background .3s; }
.pw-bar.weak   { background:var(--error); }
.pw-bar.fair   { background:var(--amber); }
.pw-bar.strong { background:#059669; }
.pw-hint { font-size:11px; color:var(--muted); margin-top:4px; }

/* Terms */
.terms-wrap { display:flex; gap:10px; align-items:flex-start; margin-bottom:22px; }
.terms-wrap input { width:17px; height:17px; cursor:pointer; accent-color:var(--amber); flex-shrink:0; margin-top:3px; }
.terms-wrap label { font-size:13px; color:var(--muted); line-height:1.6; cursor:pointer; }
.terms-wrap label a { color:var(--navy); font-weight:600; text-decoration:none; border-bottom:1px solid var(--amber); }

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

.divider { position:relative; text-align:center; margin:24px 0; }
.divider::before { content:''; position:absolute; left:0; top:50%; width:100%; height:1px; background:var(--border); }
.divider span { position:relative; background:var(--off-white); padding:0 14px; font-size:13px; color:var(--muted); font-weight:500; }

.alt-link { text-align:center; font-size:14px; color:var(--muted); }
.alt-link a { color:var(--navy); font-weight:700; text-decoration:none; border-bottom:2px solid var(--amber); padding-bottom:1px; }
.alt-link a:hover { color:var(--amber-dark); }

/* Kenyan switcher */
.ken-switch {
    display:flex; align-items:center; justify-content:center; gap:8px;
    margin-bottom:22px; padding:10px 16px; border-radius:10px;
    background:rgba(26,45,61,.05); border:1px solid rgba(26,45,61,.1);
    font-size:13px; color:var(--muted);
}
.ken-switch a { color:var(--navy); font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:4px; }
.ken-switch a:hover { text-decoration:underline; }

.flash-error {
    background:#FEF2F2; border:1px solid #FECACA; border-radius:8px;
    padding:12px 16px; margin-bottom:20px; font-size:14px; color:var(--error);
    display:flex; align-items:center; gap:10px;
}
.flash-error svg { width:16px; height:16px; stroke:var(--error); stroke-width:2; fill:none; flex-shrink:0; }

@media(max-width:1024px) { .brand-panel { display:none; } .form-panel { padding:24px; } }
@media(max-width:639px) {
    .form-panel { padding:20px; align-items:flex-start; padding-top:32px; }
    .form-container { max-width:100%; }
    .form-header h2 { font-size:28px; }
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
            <h2 class="brand-headline">Start learning<br>with the <em>right<br>tutor today</em></h2>
            <p class="brand-sub">Join thousands of students mastering Cambridge, IB, Edexcel, and SAT/ACT with expert tutors.</p>

            <div class="brand-steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <h4>Create your account</h4>
                        <p>Sign up as a student, parent, or tutor in under 2 minutes</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <h4>Find your tutor</h4>
                        <p>Browse by curriculum, subject, rating, and availability</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <h4>Book &amp; learn live</h4>
                        <p>Instant 1-on-1 video sessions powered by Jitsi</p>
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
                <h2>Create account</h2>
                <p>Start your Mwalimu Global journey today</p>
            </div>

            {{-- Kenyan switcher --}}
            <div class="ken-switch">
                🇰🇪 Studying the Kenyan curriculum?
                <a href="{{ route('register') }}">Use Mwalimu Kenya &rarr;</a>
            </div>

            @if($errors->any())
            <div class="flash-error">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full name</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                        <input type="text" id="name" name="name" class="form-input" placeholder="Your full name" value="{{ old('name') }}" required autocomplete="name">
                    </div>
                    @error('name')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                        <input type="email" id="email" name="email" class="form-input" placeholder="you@example.com" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                    @error('email')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone number</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="+1 555 000 0000" value="{{ old('phone') }}" autocomplete="tel">
                    </div>
                    @error('phone')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">I am a…</label>
                    <div class="role-cards">
                        <div class="role-card">
                            <input type="radio" id="role_student" name="role" value="student" {{ old('role','student') === 'student' ? 'checked' : '' }}>
                            <label for="role_student"><span class="role-icon">🎓</span><span class="role-name">Student</span></label>
                        </div>
                        <div class="role-card">
                            <input type="radio" id="role_parent" name="role" value="parent" {{ old('role') === 'parent' ? 'checked' : '' }}>
                            <label for="role_parent"><span class="role-icon">👨‍👩‍👧</span><span class="role-name">Parent</span></label>
                        </div>
                        <div class="role-card">
                            <input type="radio" id="role_tutor" name="role" value="tutor" {{ old('role') === 'tutor' ? 'checked' : '' }}>
                            <label for="role_tutor"><span class="role-icon">📚</span><span class="role-name">Tutor</span></label>
                        </div>
                    </div>
                    @error('role')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                        <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password" oninput="checkPw(this.value)">
                    </div>
                    <div class="pw-bars">
                        <div class="pw-bar" id="b1"></div><div class="pw-bar" id="b2"></div>
                        <div class="pw-bar" id="b3"></div><div class="pw-bar" id="b4"></div>
                    </div>
                    <div class="pw-hint" id="pw-hint"></div>
                    @error('password')<span class="error-msg">{{ $message }}</span>@enderror
                    @include('components.password-strength')
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm password</label>
                    <div class="input-wrap">
                        <div class="input-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required autocomplete="new-password">
                    </div>
                </div>

                <div class="terms-wrap">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        I agree to the
                        <a href="{{ route('terms-of-service') }}" target="_blank">Terms of Service</a>
                        and
                        <a href="{{ route('privacy-policy') }}" target="_blank">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-submit">Create Mwalimu Global Account</button>
            </form>

            <div class="divider"><span>Already have an account?</span></div>
            <div class="alt-link"><a href="{{ route('login', ['from' => 'intl']) }}">Sign in instead</a></div>

        </div>
    </div>

</div>
<script>
function checkPw(v) {
    const bars = [1,2,3,4].map(i => document.getElementById('b'+i));
    const hint = document.getElementById('pw-hint');
    bars.forEach(b => b.className = 'pw-bar');
    if (!v) { hint.textContent = ''; return; }
    let s = 0;
    if (v.length >= 8)             s++;
    if (/[A-Z]/.test(v))           s++;
    if (/[0-9]/.test(v))           s++;
    if (/[^A-Za-z0-9]/.test(v))   s++;
    const cls = s <= 1 ? 'weak' : s <= 2 ? 'fair' : 'strong';
    const lbl = s <= 1 ? 'Weak' : s <= 2 ? 'Fair' : s === 3 ? 'Good' : 'Strong';
    for (let i = 0; i < s; i++) bars[i].classList.add(cls);
    hint.textContent = lbl;
    hint.style.color = cls === 'weak' ? '#DC2626' : cls === 'fair' ? '#F59E0B' : '#059669';
}
</script>
</body>
</html>
