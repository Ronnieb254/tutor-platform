<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
<script src="//unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<title>{{ $pageTitle ?? 'Mwalimu Global' }}</title>
<style>
/* ── Mwalimu Global Design System ──────────────────────────────────────── */
:root {
  --navy:        #1A2D3D;
  --navy-light:  #243d52;
  --amber:       #F59E0B;
  --amber-dark:  #D97706;
  --white:       #FFFFFF;
  --off-white:   #F8F9FA;
  --muted:       rgba(26,45,61,.6);
  --border:      rgba(26,45,61,.12);
  --radius:      16px;
  --shadow:      0 4px 24px rgba(26,45,61,.08);
}

*,*::before,*::after { box-sizing: border-box; margin: 0; padding: 0; }

html { background: var(--off-white); scroll-behavior: smooth; }

body {
  font-family: 'Inter', system-ui, sans-serif;
  color: var(--navy);
  background: var(--off-white);
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
}

h1, h2, h3, h4 {
  font-family: 'Playfair Display', Georgia, serif;
  line-height: 1.15;
}

a { color: inherit; text-decoration: none; }
img { max-width: 100%; display: block; }
[x-cloak] { display: none !important; }
button { font-family: inherit; }

/* ── Layout ─────────────────────────────────────────────────────────────── */
.intl-container {
  max-width: 1360px;
  margin: 0 auto;
  padding: 0 24px;
}
@media (min-width: 1024px) { .intl-container { padding: 0 48px; } }

/* ── Buttons ─────────────────────────────────────────────────────────────── */
.intl-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 11px 24px;
  border-radius: 999px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all .18s;
  border: none;
  font-family: inherit;
  text-decoration: none;
  white-space: nowrap;
}

.intl-btn-primary {
  background: var(--amber);
  color: var(--navy);
}
.intl-btn-primary:hover { background: var(--amber-dark); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(245,158,11,.35); }

.intl-btn-secondary {
  background: transparent;
  color: var(--navy);
  border: 2px solid var(--navy);
}
.intl-btn-secondary:hover { background: var(--navy); color: var(--white); }

.intl-btn-navy {
  background: var(--navy);
  color: var(--white);
}
.intl-btn-navy:hover { background: var(--navy-light); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(26,45,61,.25); }

/* ── Cards ───────────────────────────────────────────────────────────────── */
.intl-card {
  background: var(--white);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  border: 1px solid var(--border);
}

/* ── Badge ───────────────────────────────────────────────────────────────── */
.intl-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 10px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 600;
}

/* ── Flash Messages ──────────────────────────────────────────────────────── */
.intl-flash {
  padding: 13px 18px;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 500;
  margin-bottom: 18px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.intl-flash-ok  { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
.intl-flash-err { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }

/* ── Form Inputs ─────────────────────────────────────────────────────────── */
.intl-input {
  width: 100%;
  height: 44px;
  padding: 0 14px;
  border-radius: 10px;
  border: 1.5px solid var(--border);
  background: var(--white);
  font-size: 14px;
  font-family: inherit;
  color: var(--navy);
  outline: none;
  transition: all .15s;
}
.intl-input:focus { border-color: var(--amber); box-shadow: 0 0 0 3px rgba(245,158,11,.12); }

/* ── Scrollbar ───────────────────────────────────────────────────────────── */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(26,45,61,.2); border-radius: 3px; }
</style>
