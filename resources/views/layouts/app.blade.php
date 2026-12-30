<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Computer Lab Booking')</title>
    <style>
        /* ── Palette ──────────────────────────────────────────────── */
        :root {
            --navy:        #123458;
            --navy-dark:   #0d2440;
            --navy-light:  #1a4a7a;
            --teal:        #4E8D9C;
            --teal-dark:   #3a6e7c;
            --teal-light:  #6aadb9;
            --teal-pale:   #d6edf1;
            --mint:        #85C79A;
            --mint-dark:   #65a87c;
            --mint-pale:   #d4f0de;
            --bg:          #1b2838;
            --bg-dark:     #131c27;
            --white:       #ffffff;
            --grey-50:     #f8f9fa;
            --grey-100:    #f1f3f5;
            --grey-200:    #e9ecef;
            --grey-400:    #ced4da;
            --grey-600:    #6c757d;
            --grey-800:    #343a40;
            --text:        #1a2e45;
            --text-muted:  #5a7a90;
            --danger:      #d93f2e;
            --danger-pale: #fce8e6;
            --warning:     #c47d00;
            --warning-pale:#fff3cd;
            --shadow-sm:   0 1px 4px rgba(18,52,88,.10);
            --shadow:      0 2px 12px rgba(18,52,88,.12);
            --shadow-lg:   0 4px 24px rgba(18,52,88,.18);
            --radius:      10px;
            --radius-sm:   6px;
        }

        /* ── Reset ───────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { width: 100%; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Page fade transition ─────────────────────────────────── */
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .page-content {
            animation: pageFadeIn .22s ease both;
        }

        /* ── Navbar ──────────────────────────────────────────────── */
        .navbar {
            background: var(--navy);
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 0;
            z-index: 200;
            width: 100%;
        }

        .navbar-inner {
            width: 100%;
            padding: 0 32px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--white);
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: .2px;
            white-space: nowrap;
        }

        .navbar-brand .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--teal);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            color: rgba(255,255,255,.75);
            text-decoration: none;
            padding: 7px 14px;
            border-radius: var(--radius-sm);
            font-size: .9rem;
            font-weight: 500;
            transition: background .15s, color .15s;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,.12);
            color: var(--white);
        }

        .nav-btn {
            background: var(--teal);
            color: var(--white);
            text-decoration: none;
            padding: 7px 16px;
            border-radius: var(--radius-sm);
            font-size: .9rem;
            font-weight: 600;
            transition: background .15s;
            white-space: nowrap;
        }

        .nav-btn:hover { background: var(--teal-dark); color: var(--white); }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.18);
            padding: 5px 12px 5px 6px;
            border-radius: 20px;
        }

        .user-chip .av {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--mint);
            color: var(--navy);
            font-size: .78rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .user-chip .uname {
            color: var(--white);
            font-size: .88rem;
            font-weight: 500;
        }

        .btn-logout {
            background: transparent;
            color: rgba(255,255,255,.7);
            border: 1px solid rgba(255,255,255,.25);
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: all .15s;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,.12);
            color: var(--white);
        }

        /* ── Page wrapper ────────────────────────────────────────── */
        .page {
            flex: 1;
            width: 100%;
            padding: 28px 32px;
            background: var(--bg);
        }

        /* text on dark bg */
        .page-head h1       { color: #e8f0f8; }
        .page-head .subtitle{ color: #8aaac4; }
        .back               { color: var(--teal-light); }
        .back:hover         { color: var(--white); }
        .pager-info         { color: #8aaac4; }

        /* ── Page header ─────────────────────────────────────────── */
        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .page-head h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.2;
        }

        .page-head .subtitle {
            font-size: .92rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ── Buttons ─────────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border: none;
            border-radius: var(--radius-sm);
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            transition: all .15s;
            line-height: 1;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--navy);
            color: var(--white);
        }
        .btn-primary:hover { background: var(--navy-light); color: var(--white); }

        .btn-teal {
            background: var(--teal);
            color: var(--white);
        }
        .btn-teal:hover { background: var(--teal-dark); color: var(--white); }

        .btn-mint {
            background: var(--mint);
            color: var(--navy);
        }
        .btn-mint:hover { background: var(--mint-dark); color: var(--white); }

        .btn-outline {
            background: transparent;
            color: var(--navy);
            border: 1.5px solid var(--grey-400);
        }
        .btn-outline:hover { background: var(--grey-100); }

        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }
        .btn-danger:hover { background: #b83426; color: var(--white); }

        .btn-sm { padding: 6px 14px; font-size: .82rem; }

        /* ── Card ────────────────────────────────────────────────── */
        .card {
            background: var(--white);
            border: 1px solid var(--grey-200);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-head {
            background: linear-gradient(90deg, var(--navy) 0%, var(--navy-light) 100%);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-head h2 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--white);
        }

        .card-head .card-icon {
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,.15);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--white);
            flex-shrink: 0;
        }

        .card-body { padding: 24px 22px; }

        /* ── Alerts ──────────────────────────────────────────────── */
        .alert {
            padding: 13px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 22px;
            font-size: .9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid;
        }

        .alert-success {
            background: var(--mint-pale);
            color: #2d7a4a;
            border-color: var(--mint);
        }

        .alert-error {
            background: var(--danger-pale);
            color: var(--danger);
            border-color: var(--danger);
        }

        /* ── Filter bar ──────────────────────────────────────────── */
        .filter-bar {
            background: #243447;
            border: 1px solid #2f4460;
            border-radius: var(--radius);
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            align-items: flex-end;
            box-shadow: var(--shadow-sm);
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .filter-group label {
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #c8daea;
        }

        .filter-group input,
        .filter-group select {
            padding: 8px 12px;
            border: 1.5px solid #2f4460;
            border-radius: var(--radius-sm);
            font-size: .88rem;
            color: #e0eaf4;
            background: #1b2f45;
            font-family: inherit;
            transition: border-color .15s;
            min-width: 150px;
        }

        .filter-group input    { min-width: 200px; }
        .filter-group select option { background: #1b2838; }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: var(--teal);
            background: #1f3450;
        }

        .filter-actions { display: flex; gap: 8px; align-items: flex-end; }

        .btn-clear {
            background: transparent;
            color: #c8daea;
            border: 1.5px solid #2f4460;
        }
        .btn-clear:hover { background: #2f4460; color: var(--white); }

        /* ── Table ───────────────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: .9rem; }

        thead th {
            background: var(--navy);
            color: rgba(255,255,255,.85);
            text-align: left;
            padding: 13px 16px;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            white-space: nowrap;
        }

        tbody tr { border-bottom: 1px solid var(--grey-200); }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 13px 16px;
            vertical-align: middle;
            color: var(--text);
        }

        tbody tr:nth-child(even) { background: var(--grey-50); }
        tbody tr:hover { background: var(--teal-pale); }

        .td-name { font-weight: 600; color: var(--navy); }
        .td-sub  { font-size: .78rem; color: var(--text-muted); margin-top: 2px; }

        /* ── Badges ──────────────────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: .2px;
        }

        .badge-pending  { background: var(--warning-pale); color: var(--warning); }
        .badge-approved { background: var(--mint-pale);    color: #2a7a48; }
        .badge-rejected { background: var(--danger-pale);  color: var(--danger); }
        .badge-completed{ background: var(--teal-pale);    color: var(--teal-dark); }
        .badge-student  { background: rgba(78,141,156,.2); color: var(--teal-light); }
        .badge-faculty  { background: rgba(133,199,154,.2);color: var(--mint); }

        /* ── Action icons ────────────────────────────────────────── */
        .row-actions { display: flex; gap: 6px; }

        .act {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .15s;
            background: transparent;
            font-family: inherit;
        }

        .act-view  { color: var(--teal);  background: var(--teal-pale); }
        .act-edit  { color: var(--navy);  background: var(--grey-100); }
        .act-del   { color: var(--danger); background: var(--danger-pale); }

        .act-view:hover  { background: #b8dde5; }
        .act-edit:hover  { background: var(--grey-200); }
        .act-del:hover   { background: #f9c9c5; }

        /* ── Forms ───────────────────────────────────────────────── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .form-group { display: flex; flex-direction: column; gap: 6px; }

        .form-group label {
            font-size: .84rem;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: .1px;
        }

        .form-group label .req { color: var(--danger); margin-left: 2px; }

        .form-control {
            padding: 10px 14px;
            border: 1.5px solid var(--grey-200);
            border-radius: var(--radius-sm);
            font-size: .95rem;
            color: var(--text);
            background: var(--grey-50);
            font-family: inherit;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--teal);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(78,141,156,.18);
        }

        textarea.form-control { resize: vertical; min-height: 90px; }
        select.form-control   { cursor: pointer; }

        .form-hint  { font-size: .78rem; color: var(--text-muted); }
        .form-error { font-size: .78rem; color: var(--danger); font-weight: 600; }

        .form-actions { display: flex; gap: 10px; margin-top: 6px; flex-wrap: wrap; }

        /* ── Detail grid ─────────────────────────────────────────── */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .detail-cell {
            padding: 16px 0;
            border-bottom: 1px solid var(--grey-200);
        }

        .detail-cell:nth-last-child(-n+2) { border-bottom: none; }

        .detail-cell .dc-label {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 4px;
        }

        .detail-cell .dc-val {
            font-size: .97rem;
            color: var(--text);
            font-weight: 500;
        }

        .detail-cell.span2 { grid-column: 1 / -1; }

        /* ── Pagination ──────────────────────────────────────────── */
        .pager-wrap {
            margin-top: 20px;
        }

        .pager-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .pager-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border: 1.5px solid var(--grey-200);
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: .85rem;
            font-weight: 600;
            color: var(--navy);
            background: var(--white);
            transition: all .15s;
            cursor: pointer;
            line-height: 1;
            white-space: nowrap;
        }

        .pager-btn:hover {
            background: var(--teal-pale);
            border-color: var(--teal);
            color: var(--teal-dark);
        }

        .pager-active {
            background: var(--navy) !important;
            color: var(--white) !important;
            border-color: var(--navy) !important;
        }

        .pager-disabled {
            color: var(--grey-400);
            background: var(--grey-50);
            cursor: default;
        }

        .pager-disabled:hover {
            background: var(--grey-50);
            border-color: var(--grey-200);
            color: var(--grey-400);
        }

        .pager-dots {
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: default;
            padding: 0 4px;
        }

        .pager-info {
            text-align: center;
            margin-top: 8px;
            font-size: .82rem;
            color: var(--text-muted);
        }

        /* ── Empty state ─────────────────────────────────────────── */
        .empty {
            text-align: center;
            padding: 56px 24px;
        }

        .empty .empty-icon { font-size: 3rem; margin-bottom: 14px; }

        .empty p { font-size: 1rem; color: var(--text-muted); margin-bottom: 6px; }

        /* ── Back link ───────────────────────────────────────────── */
        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--teal-dark);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 600;
            margin-bottom: 20px;
            transition: color .15s;
        }

        .back:hover { color: var(--navy); }

        /* ── Stats row ───────────────────────────────────────────── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #243447;
            border: 1px solid #2f4460;
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .stat-icon.navy  { background: rgba(78,141,156,.2);  color: var(--teal-light); }
        .stat-icon.teal  { background: rgba(78,141,156,.2);  color: var(--teal-light); }
        .stat-icon.mint  { background: rgba(133,199,154,.2); color: var(--mint); }
        .stat-icon.warn  { background: rgba(196,125,0,.2);   color: #f0a832; }

        .stat-info .stat-num {
            font-size: 1.5rem;
            font-weight: 800;
            color: #e8f0f8;
            line-height: 1;
        }

        .stat-info .stat-label {
            font-size: .78rem;
            color: #8aaac4;
            margin-top: 3px;
        }

        .footer {
            background: #131c27;
            color: rgba(255,255,255,.35);
            text-align: center;
            padding: 16px;
            font-size: .82rem;
        }

        /* ── Responsive ──────────────────────────────────────────── */
        @media (max-width: 900px) {
            .stats-row { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 680px) {
            .navbar-inner { padding: 0 16px; }
            .page { padding: 16px; }
            .form-grid { grid-template-columns: 1fr; }
            .detail-grid { grid-template-columns: 1fr; }
            .stats-row { grid-template-columns: 1fr 1fr; }
            .user-chip .uname { display: none; }
            .navbar-brand span:not(.brand-icon) { display: none; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('bookings.index') }}" class="navbar-brand">
            <span class="brand-icon">&#128187;</span>
            <span>Computer Lab Booking</span>
        </a>
        <div class="nav-right">
            @auth
                <a href="{{ route('bookings.index') }}"
                   class="nav-link {{ request()->routeIs('bookings.index') ? 'active' : '' }}">
                    &#128197; Bookings
                </a>
                <a href="{{ route('bookings.create') }}" class="nav-btn">
                    + New Booking
                </a>
                <div class="user-chip">
                    <span class="av">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                    <span class="uname">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}" class="nav-btn">Register</a>
            @endauth
        </div>
    </div>
</nav>

<main class="page">
    @if(session('success'))
        <div class="alert alert-success">&#10003; {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">&#9888; {{ session('error') }}</div>
    @endif

    <div class="page-content">
        @yield('content')
    </div>
</main>

<footer class="footer">
    &copy; {{ date('Y') }} Computer Lab Booking System
</footer>

@yield('scripts')

<script>
/* Smooth page-exit fade before navigating away */
(function () {
    var style = document.createElement('style');
    style.textContent = '.page-leaving { animation: pageFadeOut .18s ease forwards; } @keyframes pageFadeOut { to { opacity:0; transform:translateY(-5px); } }';
    document.head.appendChild(style);

    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href]');
        if (!a) return;
        var href = a.getAttribute('href');
        // Skip external, hash, mailto, javascript links
        if (!href || href.startsWith('#') || href.startsWith('mailto') || href.startsWith('javascript') || a.target === '_blank') return;
        // Skip same-page anchors
        if (href === window.location.href) return;

        e.preventDefault();
        var dest = href;
        var content = document.querySelector('.page-content');
        if (content) {
            content.classList.add('page-leaving');
            setTimeout(function () { window.location.href = dest; }, 160);
        } else {
            window.location.href = dest;
        }
    });
})();
</script>
</body>
</html>
