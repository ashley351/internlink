<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('internlink-theme');
                var theme = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) { document.documentElement.setAttribute('data-theme', 'light'); }
        })();
    </script>
    <title>@yield('title', 'InternLink') · InternLink</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{color-scheme:light;--ink:#172b3a;--muted:#667988;--line:#e4ebee;--paper:#f6f9f8;--green:#167b62;--btn:#167b62;--mint:#e7f5ef;--gold:#e6ad58;--navy:#102d3a;--surface:#fff;--surface-2:#f8faf9;--tint:#eff5f3;--track:#edf2f0;--warn-bg:#fff3df;--warn-ink:#80541a;--tag-warn:#9b6418;--danger:#b42318;--hero-a:#edf7f2;--hero-b:#f8faf8;--hero-c:#fdf7ec;--shadow:#18394a08}[data-theme=dark]{color-scheme:dark;--ink:#e7eff2;--muted:#9fb3bc;--line:#2a4350;--paper:#0d1a21;--green:#3dc9a0;--btn:#167b62;--mint:#16372f;--gold:#e6ad58;--navy:#0a1a22;--surface:#13252e;--surface-2:#182f3a;--tint:#1b3340;--track:#223b48;--warn-bg:#3a2d17;--warn-ink:#f1c98a;--tag-warn:#f1c98a;--danger:#ff8a80;--hero-a:#10272b;--hero-b:#0d1a21;--hero-c:#1d1c17;--shadow:#00000040}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);transition:background .2s,color .2s;font:15px 'DM Sans',sans-serif}h1,h2,h3{font-family:Manrope,sans-serif;letter-spacing:-.03em}a{color:inherit;text-decoration:none}.wrap{max-width:1180px;margin:auto;padding:0 24px}.nav{height:76px;background:var(--surface);border-bottom:1px solid var(--line);display:flex;align-items:center}.navin{display:flex;align-items:center;justify-content:space-between;width:100%}.brand{display:flex;align-items:center;gap:11px;font:800 19px Manrope}.brandmark{width:37px;height:37px;border-radius:12px;background:var(--btn);color:white;display:grid;place-items:center;font-weight:800}.links{display:flex;align-items:center;gap:26px;color:var(--muted);font-size:14px}.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 17px;border-radius:10px;background:var(--btn);color:white;font-weight:700;border:0;cursor:pointer}.button.light{background:var(--surface);border:1px solid var(--line);color:var(--ink)}.button.small{font-size:13px;padding:9px 13px}.hero{padding:72px 0 52px;background:linear-gradient(135deg,var(--hero-a),var(--hero-b) 62%,var(--hero-c))}.hero-grid{display:grid;grid-template-columns:1.04fr .96fr;gap:56px;align-items:center}.hero-stack{display:grid;gap:18px}.hero-photo{min-height:260px;background-image:linear-gradient(135deg,rgba(16,45,58,.2),rgba(22,123,98,.15)),url('/assets/img/pexels-fauxels-3183152.jpg');background-size:cover;background-position:center;border-radius:24px;border:1px solid rgba(16,45,58,.08);box-shadow:0 22px 46px rgba(16,45,58,.14)}.community-photo{height:240px;border-radius:18px;margin-bottom:16px;background-image:linear-gradient(135deg,rgba(16,45,58,.18),rgba(22,123,98,.22)),url('/assets/img/pexels-rdne-7683694.jpg');background-size:cover;background-position:center;border:1px solid rgba(16,45,58,.08)}.eyebrow{color:var(--green);font-size:12px;text-transform:uppercase;letter-spacing:.14em;font-weight:800}.hero h1{font-size:clamp(38px,5vw,62px);line-height:1.06;margin:18px 0}.hero p,.muted{color:var(--muted);line-height:1.7}.hero-actions{display:flex;gap:12px;margin:26px 0}.panel,.card{background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:22px;box-shadow:0 10px 26px var(--shadow)}.season{background:linear-gradient(145deg,rgba(16,45,58,.96),rgba(16,45,58,.84)),url('/assets/img/pexels-rdne-7683694.jpg') center/cover no-repeat;color:white;border-radius:20px;padding:25px;box-shadow:0 20px 50px #122e3a20}.season .muted{color:#b4c6ca}.row{display:flex;align-items:center;justify-content:space-between;gap:12px}.season-stat{font:800 31px Manrope}.progress{height:7px;border-radius:9px;background:#ffffff25;overflow:hidden}.progress span{display:block;height:100%;border-radius:9px;background:#8dd3ad}.section{padding:64px 0}.section-head{max-width:690px;margin:0 auto 30px;text-align:center}.section-head h2{font-size:32px;margin:9px 0}.grid{display:grid;gap:18px}.four{grid-template-columns:repeat(4,1fr)}.three{grid-template-columns:repeat(3,1fr)}.two{grid-template-columns:repeat(2,1fr)}.card h3{margin:6px 0 8px;font-size:17px}.card p{margin:0;color:var(--muted);line-height:1.6}.role-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:13px;background:var(--mint);color:var(--green);font-weight:800}.tag{display:inline-flex;padding:5px 9px;border-radius:30px;background:var(--mint);color:var(--green);font-size:12px;font-weight:700}.tag.warn{background:var(--warn-bg);color:var(--tag-warn)}.internship{display:flex;flex-direction:column;gap:13px}.internship .row:last-child{margin-top:auto}.checklist{display:grid;gap:13px}.check{display:flex;gap:10px;align-items:flex-start;color:var(--muted)}.check b{color:var(--green)}.faq{border-bottom:1px solid var(--line);padding:17px 0}.footer{padding:38px 0;background:var(--navy);color:white}.footer p{color:#b4c6ca}.dash{padding:34px 0 64px}.dash-head{margin-bottom:25px}.dash-head h1{font-size:32px;margin:0 0 6px}.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:22px 0}.stat{background:var(--surface);padding:19px;border:1px solid var(--line);border-radius:14px}.stat strong{font:800 27px Manrope;display:block}.stat span{font-size:13px;color:var(--muted)}.dash-grid{display:grid;grid-template-columns:1.35fr .85fr;gap:18px;margin-top:18px}.list{display:grid;gap:12px}.item{padding:15px 0;border-bottom:1px solid var(--line)}.item:last-child{border:0}.item h3{font-size:15px;margin:0 0 5px}.item p{color:var(--muted);font-size:13px;margin:0}.slots{font-size:12px;color:var(--green);font-weight:700}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:13px 10px;border-bottom:1px solid var(--line);font-size:13px}.table th{color:var(--muted);font-weight:600}.bar-row{display:grid;grid-template-columns:110px 1fr 30px;gap:10px;align-items:center;margin:14px 0;font-size:13px}.bar{height:8px;background:var(--track);border-radius:8px}.bar i{display:block;height:100%;background:var(--btn);border-radius:8px}.chat{display:grid;gap:11px}.bubble{max-width:82%;background:var(--tint);border-radius:14px 14px 14px 4px;padding:12px;font-size:13px}.bubble.mine{justify-self:end;background:var(--btn);color:white;border-radius:14px 14px 4px 14px}.input{width:100%;border:1px solid var(--line);background:var(--surface);color:var(--ink);border-radius:9px;padding:12px;font:inherit}.field{display:grid;gap:7px;margin:15px 0}.field label{font-size:13px;font-weight:700}.auth{max-width:480px;margin:55px auto}.notice{padding:12px 14px;background:var(--warn-bg);color:var(--warn-ink);border-radius:10px;font-size:13px}.mobile-menu{display:none}.password-input-wrap{display:flex;align-items:stretch;width:100%}.password-input-wrap .input{flex:1;min-width:0;border-top-right-radius:0;border-bottom-right-radius:0}.password-visibility-toggle{flex:0 0 auto;padding:0 13px;border:1px solid var(--line);border-left:0;border-radius:0 9px 9px 0;background:var(--surface);color:var(--green);font:600 13px 'DM Sans',sans-serif;cursor:pointer}.password-visibility-toggle:focus-visible{outline:2px solid var(--green);outline-offset:2px;z-index:1}.theme-toggle{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border-radius:10px;border:1px solid var(--line);background:var(--surface);color:var(--ink);font:600 13px 'DM Sans',sans-serif;cursor:pointer}.theme-toggle:hover{border-color:var(--green)}.theme-toggle:focus-visible{outline:2px solid var(--green);outline-offset:2px}.button.danger{background:var(--danger);color:#fff}.button.outline-danger{background:var(--surface);border:1px solid var(--danger);color:var(--danger)}a:focus-visible,button:focus-visible{outline:2px solid var(--green);outline-offset:2px}.actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}.actions form{margin:0}.report-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:18px 0}.report-note{font-size:12px;color:var(--muted);margin:4px 0 0}.bar-row.wide{grid-template-columns:150px 1fr 54px}.bar i.alt{background:var(--gold)}[data-theme=dark] .hero-photo,[data-theme=dark] .community-photo{filter:brightness(.82)}[data-theme=dark] .home-page .art-card{background:rgba(19,37,46,.82);border-color:rgba(255,255,255,.14)}[data-theme=dark] .home-page .art-card span{color:var(--muted)}[data-theme=dark] .home-page .art-card .art-icon{background:var(--mint)}[data-theme=dark] .home-page .home-hero{background:radial-gradient(ellipse at 82% 12%,rgba(230,173,88,.1),transparent 30%),linear-gradient(135deg,var(--hero-a) 0%,var(--hero-b) 58%,var(--hero-c) 100%)}@media(max-width:850px){.report-grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:580px){.report-grid{grid-template-columns:1fr}.bar-row.wide{grid-template-columns:100px 1fr 46px}}@media(max-width:850px){.hero-grid,.dash-grid{grid-template-columns:1fr}.hero-stack{order:-1}.four{grid-template-columns:repeat(2,1fr)}.three{grid-template-columns:repeat(2,1fr)}.stats{grid-template-columns:repeat(2,1fr)}.links{gap:14px}}@media(max-width:580px){.wrap{padding:0 17px}.nav{height:66px}.links a:not(.button){display:none}.hero{padding:48px 0 35px}.hero-photo{min-height:220px}.four,.three,.two{grid-template-columns:1fr}.stats{gap:9px}.stat{padding:14px}.stat strong{font-size:23px}.hero-actions{flex-direction:column}.section{padding:48px 0}.table-wrap{overflow:auto}}
    </style>
    @stack('head')
</head>
<body>
<header class="nav"><div class="wrap navin"><a class="brand" href="{{ route('home') }}"><span class="brandmark">i</span> internlink</a><nav class="links"><button type="button" class="theme-toggle" id="theme-toggle" aria-label="Switch to dark mode" aria-pressed="false"><span id="theme-toggle-icon" aria-hidden="true">🌙</span><span id="theme-toggle-label">Dark</span></button><a href="{{ route('home') }}#how">How it works</a><a href="{{ route('internships.index') }}">Internships</a>@auth<a href="{{ route('dashboard') }}" class="button small">@switch(auth()->user()->role)@case(\App\Models\User::ROLE_SUPERVISOR)University support @break @case(\App\Models\User::ROLE_ORGANISATION)Organisation workspace @break @case(\App\Models\User::ROLE_ADMIN)Admin workspace @break @default Dashboard @endswitch</a>@if(auth()->user()->hasRole(\App\Models\User::ROLE_STUDENT))<a href="{{ route('dashboard.supervision') }}" class="button light small">University support</a>@endif<form method="POST" action="{{ route('logout', [], false) }}">@csrf<button class="button light small" type="submit">Log out</button></form>@else<a href="{{ route('login') }}">Sign in</a><a href="{{ route('register') }}" class="button small">Get started</a>@endauth</nav></div></header>
@if($errors->any())<div class="wrap" style="padding-top:16px"><div class="notice"><b>Please check the form:</b><ul style="padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
@yield('content')
@stack('scripts')
<script>
    document.querySelectorAll('input[type="password"]').forEach((passwordInput, index) => {
        if (!passwordInput.id) {
            passwordInput.id = `password-input-${index + 1}`;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'password-input-wrap';
        passwordInput.parentNode.insertBefore(wrapper, passwordInput);
        wrapper.appendChild(passwordInput);

        const toggle = document.createElement('button');
        toggle.className = 'password-visibility-toggle';
        toggle.type = 'button';
        toggle.textContent = 'Show';
        toggle.setAttribute('aria-label', 'Show password');
        toggle.setAttribute('aria-controls', passwordInput.id);
        toggle.setAttribute('aria-pressed', 'false');
        wrapper.appendChild(toggle);

        toggle.addEventListener('click', () => {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            toggle.textContent = isVisible ? 'Show' : 'Hide';
            toggle.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
            toggle.setAttribute('aria-pressed', String(!isVisible));
        });
    });
</script>
<script>
    (function () {
        var button = document.getElementById('theme-toggle');
        if (!button) { return; }
        var root = document.documentElement;

        function paint(theme) {
            var dark = theme === 'dark';
            root.setAttribute('data-theme', theme);
            button.setAttribute('aria-pressed', String(dark));
            button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
            document.getElementById('theme-toggle-icon').textContent = dark ? '☀️' : '🌙';
            document.getElementById('theme-toggle-label').textContent = dark ? 'Light' : 'Dark';
        }

        paint(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');

        button.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            paint(next);
            try { localStorage.setItem('internlink-theme', next); } catch (e) { /* storage unavailable */ }
        });
    })();
</script>
</body>
</html>
