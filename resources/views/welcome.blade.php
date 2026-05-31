<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'IT Inventory') }} PAMIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue:    #0d6efd;
            --blue-dk: #0a58ca;
            --blue-lt: #eaf2ff;
            --ink:     #0a1020;
            --slate:   #586173;
            --line:    #e6ebf2;
            --white:   #ffffff;
            --off:     #f6f8fc;

            --shadow-sm: 0 1px 2px rgba(16,24,40,.04), 0 1px 3px rgba(16,24,40,.05);
            --shadow-md: 0 8px 24px rgba(16,24,40,.06), 0 2px 8px rgba(16,24,40,.04);
            --shadow-lg: 0 28px 70px rgba(13,110,253,.14), 0 10px 28px rgba(16,24,40,.07);

            --radius:    12px;
            --radius-lg: 18px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--off);
            color: var(--ink);
            overflow-x: hidden;
            position: relative;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
            line-height: 1.6;
        }

        /* Soft ambient glow behind the hero */
        body::before {
            content: '';
            position: absolute;
            top: -240px; right: -180px;
            width: 680px; height: 680px;
            background: radial-gradient(circle, rgba(13,110,253,.12), transparent 68%);
            pointer-events: none;
            z-index: 0;
        }

        /* Shared display font */
        .hero-title, .stat-num, .section-title, .cta-title,
        .feature-title, .module-num, .module-title, .role-name,
        .nav-brand span, .mockup-sidebar-logo, .mockup-kpi-num {
            font-family: 'Sora', sans-serif;
        }

        /* ── NAV ─────────────────────────────────────── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid transparent;
            padding: 0 2rem;
            height: 66px;
            display: flex; align-items: center; justify-content: space-between;
            transition: border-color .25s ease, box-shadow .25s ease, background .25s ease;
        }
        nav.scrolled {
            border-bottom-color: var(--line);
            box-shadow: var(--shadow-md);
            background: rgba(255,255,255,0.92);
        }

        .nav-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .nav-brand img { height: 36px; width: auto; }
        .nav-brand span {
            font-weight: 800; font-size: 1.05rem;
            color: var(--blue);
            letter-spacing: -0.4px;
        }

        .nav-actions { display: flex; align-items: center; gap: 12px; }

        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 10px 22px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem; font-weight: 600;
            border-radius: 10px; cursor: pointer;
            text-decoration: none; transition: all 0.18s ease;
            border: none; letter-spacing: -0.1px;
        }
        .btn-outline {
            border: 1.5px solid var(--line);
            color: var(--ink); background: var(--white);
        }
        .btn-outline:hover { border-color: var(--blue); color: var(--blue); }
        .btn-solid {
            background: var(--blue); color: #fff;
            box-shadow: 0 4px 14px rgba(13,110,253,0.28);
        }
        .btn-solid:hover { background: var(--blue-dk); box-shadow: 0 8px 22px rgba(13,110,253,0.36); transform: translateY(-1px); }

        /* ── HERO ────────────────────────────────────── */
        .hero {
            position: relative; z-index: 1;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 100px 2rem 60px;
            max-width: 1200px; margin: 0 auto;
            gap: 4rem;
        }

        .hero-text { animation: fadeUp 0.7s ease both; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--blue-lt); color: var(--blue);
            font-size: 0.72rem; font-weight: 600;
            padding: 6px 13px; border-radius: 20px;
            letter-spacing: 0.6px; text-transform: uppercase;
            margin-bottom: 22px;
            border: 1px solid rgba(13,110,253,.12);
        }
        .hero-badge i { font-size: 0.55rem; animation: pulse 2s ease-in-out infinite; }
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.35;} }

        .hero-title {
            font-size: clamp(2.5rem, 4.6vw, 3.7rem);
            font-weight: 800;
            line-height: 1.06;
            letter-spacing: -1.6px;
            color: var(--ink);
            margin-bottom: 22px;
        }
        .hero-title .accent { color: var(--blue); }

        .hero-desc {
            font-size: 1.05rem;
            line-height: 1.7;
            color: var(--slate);
            max-width: 480px;
            margin-bottom: 36px;
        }

        .hero-ctas { display: flex; gap: 12px; flex-wrap: wrap; }

        .hero-stats {
            display: flex; gap: 36px; margin-top: 52px;
            padding-top: 32px;
            border-top: 1px solid var(--line);
        }
        .stat-num {
            font-size: 1.9rem; font-weight: 800;
            color: var(--blue); line-height: 1;
            letter-spacing: -0.5px;
        }
        .stat-label {
            font-size: 0.78rem; color: var(--slate);
            margin-top: 6px; font-weight: 500;
        }

        /* ── HERO VISUAL ─────────────────────────────── */
        .hero-visual {
            animation: fadeUp 0.7s 0.15s ease both;
            position: relative; z-index: 1;
        }

        .dashboard-mockup {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .mockup-topbar {
            background: #131c2b;
            padding: 11px 16px;
            display: flex; align-items: center; gap: 8px;
        }
        .mockup-dot { width: 10px; height: 10px; border-radius: 50%; }

        .mockup-body {
            display: grid;
            grid-template-columns: 180px 1fr;
            min-height: 340px;
        }

        .mockup-sidebar { background: #131c2b; padding: 16px 0; }
        .mockup-sidebar-logo {
            padding: 0 16px 16px;
            font-size: 0.75rem; font-weight: 700;
            color: #fff; letter-spacing: 1px;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 12px;
        }
        .mockup-nav-item {
            padding: 8px 16px;
            font-size: 0.72rem; color: rgba(255,255,255,0.55);
            display: flex; align-items: center; gap: 8px;
            transition: all 0.15s;
        }
        .mockup-nav-item.active {
            background: rgba(13,110,253,0.2);
            color: #fff; border-left: 3px solid var(--blue);
        }
        .mockup-nav-item i { font-size: 0.65rem; width: 12px; }

        .mockup-content { padding: 16px; background: #f6f8fc; }

        .mockup-kpi-row {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 8px; margin-bottom: 12px;
        }
        .mockup-kpi { border-radius: 10px; padding: 11px; color: #fff; }
        .mockup-kpi-num { font-size: 1.1rem; font-weight: 800; }
        .mockup-kpi-label { font-size: 0.6rem; opacity: 0.85; margin-top: 2px; }

        .mockup-charts { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .mockup-chart-card {
            background: #fff; border-radius: 10px;
            border: 1px solid #e6ebf2; padding: 11px;
        }
        .mockup-chart-title {
            font-size: 0.62rem; font-weight: 600;
            color: #586173; margin-bottom: 8px;
        }
        .mockup-bar-chart { display: flex; align-items: flex-end; gap: 4px; height: 60px; }
        .mockup-bar {
            flex: 1; border-radius: 3px 3px 0 0;
            background: var(--blue); opacity: 0.85;
            animation: growBar 1s ease both;
        }
        @keyframes growBar {
            from { transform: scaleY(0); transform-origin: bottom; }
            to   { transform: scaleY(1); transform-origin: bottom; }
        }

        .mockup-donut {
            width: 60px; height: 60px; margin: 0 auto;
            border-radius: 50%;
            background: conic-gradient(#28a745 0% 35%, #dc3545 35% 65%, #17a2b8 65% 100%);
            position: relative;
        }
        .mockup-donut::after {
            content: ''; position: absolute;
            inset: 15px; border-radius: 50%; background: #fff;
        }

        /* ── SECTIONS ────────────────────────────────── */
        .section { padding: 100px 2rem; max-width: 1200px; margin: 0 auto; }

        .section-label {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 0.72rem; font-weight: 700;
            color: var(--blue); letter-spacing: 1.6px;
            text-transform: uppercase; margin-bottom: 14px;
        }
        .section-title {
            font-size: clamp(1.9rem, 3vw, 2.7rem);
            font-weight: 800; letter-spacing: -1.1px;
            line-height: 1.14; margin-bottom: 16px;
        }
        .section-sub {
            color: var(--slate); font-size: 1rem;
            line-height: 1.65; max-width: 540px;
        }

        .features-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 24px; margin-top: 56px;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 30px;
            transition: all 0.22s ease;
            position: relative; overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .feature-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px; background: var(--blue);
            transform: scaleX(0); transform-origin: left;
            transition: transform 0.25s ease;
        }
        .feature-card:hover { box-shadow: var(--shadow-md); transform: translateY(-4px); border-color: #d9e2f0; }
        .feature-card:hover::before { transform: scaleX(1); }

        .feature-icon {
            width: 50px; height: 50px;
            background: var(--blue-lt);
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            color: var(--blue); font-size: 1.15rem;
            margin-bottom: 20px;
        }
        .feature-title { font-size: 1.05rem; font-weight: 700; margin-bottom: 10px; letter-spacing: -0.3px; }
        .feature-desc { font-size: 0.875rem; color: var(--slate); line-height: 1.65; }

        /* ── MODULES ─────────────────────────────────── */
        .modules-section { background: var(--ink); padding: 100px 2rem; color: #fff; }
        .modules-inner { max-width: 1200px; margin: 0 auto; }
        .modules-inner .section-label { color: #93c5fd; }
        .modules-inner .section-title { color: #fff; }
        .modules-inner .section-sub { color: #94a3b8; }

        .modules-grid {
            display: grid; grid-template-columns: repeat(2, 1fr);
            gap: 16px; margin-top: 48px;
        }
        .module-item {
            display: flex; align-items: flex-start; gap: 16px;
            padding: 22px 26px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: var(--radius);
            transition: all 0.2s;
        }
        .module-item:hover { background: rgba(13,110,253,0.14); border-color: rgba(13,110,253,0.35); transform: translateY(-2px); }
        .module-num {
            font-size: 1.5rem; font-weight: 800;
            color: rgba(13,110,253,0.45);
            line-height: 1; min-width: 34px; letter-spacing: -1px;
        }
        .module-title { font-size: 0.96rem; font-weight: 700; color: #fff; margin-bottom: 5px; }
        .module-desc { font-size: 0.82rem; color: #94a3b8; line-height: 1.55; }

        /* ── ROLES ───────────────────────────────────── */
        .roles-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 24px; margin-top: 56px;
        }
        .role-card {
            border-radius: var(--radius-lg); padding: 34px 30px;
            border: 1px solid var(--line);
            background: var(--white);
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .role-card:not(.highlight):hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
        .role-card.highlight {
            background: var(--blue); color: #fff;
            border-color: var(--blue);
            box-shadow: 0 20px 48px rgba(13,110,253,0.34);
        }
        .role-icon {
            width: 62px; height: 62px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.45rem; margin: 0 auto 20px;
        }
        .role-card:not(.highlight) .role-icon { background: var(--blue-lt); color: var(--blue); }
        .role-card.highlight .role-icon { background: rgba(255,255,255,0.2); color: #fff; }
        .role-name { font-size: 1.1rem; font-weight: 700; margin-bottom: 14px; letter-spacing: -0.3px; }
        .role-card.highlight .role-name { color: #fff; }
        .role-perms { list-style: none; text-align: left; }
        .role-perms li {
            font-size: 0.82rem; color: var(--slate);
            padding: 8px 0; display: flex; align-items: center; gap: 9px;
            border-bottom: 1px solid var(--line);
        }
        .role-card.highlight .role-perms li { color: rgba(255,255,255,0.88); border-color: rgba(255,255,255,0.15); }
        .role-perms li:last-child { border-bottom: none; }
        .role-perms li i { color: #28a745; font-size: 0.7rem; }
        .role-card.highlight .role-perms li i { color: #86efac; }

        /* ── TECH STACK ──────────────────────────────── */
        .tech-section {
            background: var(--white);
            padding: 76px 2rem;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }
        .tech-inner { max-width: 1200px; margin: 0 auto; text-align: center; }
        .tech-label {
            font-size: 0.72rem; font-weight: 700;
            color: var(--slate); letter-spacing: 2px;
            text-transform: uppercase; margin-bottom: 34px;
        }
        .tech-pills { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        .tech-pill {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 19px;
            background: var(--off);
            border: 1px solid var(--line);
            border-radius: 40px;
            font-size: 0.85rem; font-weight: 500;
            color: var(--ink);
            transition: all 0.15s;
        }
        .tech-pill:hover { border-color: var(--blue); color: var(--blue); box-shadow: var(--shadow-sm); transform: translateY(-2px); }
        .tech-pill i { font-size: 1rem; }

        /* ── CTA ─────────────────────────────────────── */
        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800; letter-spacing: -1.1px;
            margin-bottom: 16px;
        }
        .cta-sub { color: var(--slate); font-size: 1rem; margin-bottom: 36px; line-height: 1.65; }

        /* ── FOOTER ──────────────────────────────────── */
        footer { background: var(--ink); color: #94a3b8; padding: 36px 2rem; }
        .footer-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px;
        }
        .footer-brand {
            display: flex; align-items: center; gap: 9px;
            font-family: 'Sora', sans-serif;
            font-size: 0.9rem; font-weight: 700; color: #fff;
        }
        .footer-brand img { height: 28px; filter: brightness(0) invert(1); opacity: 0.8; }
        footer .version {
            font-size: 0.78rem;
            background: rgba(255,255,255,0.07);
            padding: 5px 11px; border-radius: 20px;
        }

        /* ── ANIMATIONS ──────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            *, *::before, *::after { animation: none !important; }
        }

        .full-divider { border: none; border-top: 1px solid var(--line); }

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; padding-top: 120px; }
            .hero-visual { display: none; }
            .features-grid, .roles-grid { grid-template-columns: 1fr 1fr; }
            .modules-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .features-grid, .roles-grid { grid-template-columns: 1fr; }
            .mockup-kpi-row { grid-template-columns: repeat(2, 1fr); }
            nav { padding: 0 1.25rem; }
            .section { padding: 72px 1.25rem; }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav>
        <a href="/" class="nav-brand">
            <img src="{{ asset('images/pamin-logo-no-bg.png') }}" alt="PAMIN">
            <span>IT Inventory</span>
        </a>
        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-solid">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('login') }}" class="btn btn-solid">
                    <i class="fas fa-sign-in-alt"></i> Access System
                </a>
            @endauth
        </div>
    </nav>

    <!-- HERO -->
    <div style="max-width:1200px; margin:0 auto; padding:0 2rem;">
        <div class="hero">

            <div class="hero-text">
                <div class="hero-badge">
                    <i class="fas fa-circle"></i>
                    Live System · v1.1.0
                </div>
                <h1 class="hero-title">
                    Centralized <span class="accent">IT Asset</span><br>
                    Management<br>for PAMIN
                </h1>
                <p class="hero-desc">
                    A full-stack web system built on Laravel MVC to track, manage,
                    and visualize all IT equipment from laptops to storage locations
                    across the entire organization.
                </p>
                <div class="hero-ctas">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-solid">
                            <i class="fas fa-th-large"></i> Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-solid">
                            <i class="fas fa-sign-in-alt"></i> Access System
                        </a>
                    @endauth
                    <a href="#features" class="btn btn-outline">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-num">6</div>
                        <div class="stat-label">Core Modules</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">3</div>
                        <div class="stat-label">User Roles</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">MVC</div>
                        <div class="stat-label">Architecture</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Mockup -->
            <div class="hero-visual">
                <div class="dashboard-mockup">
                    <div class="mockup-topbar">
                        <div class="mockup-dot" style="background:#ff5f57;"></div>
                        <div class="mockup-dot" style="background:#ffbd2e;"></div>
                        <div class="mockup-dot" style="background:#28c840;"></div>
                        <span style="margin-left:8px; font-size:0.65rem; color:rgba(255,255,255,0.4); font-family:'DM Sans',sans-serif;">
                            IT Inventory · Dashboard
                        </span>
                    </div>
                    <div class="mockup-body">
                        <div class="mockup-sidebar">
                            <div class="mockup-sidebar-logo">IT Inventory</div>
                            <div class="mockup-nav-item active"><i class="fas fa-th-large"></i> Dashboard</div>
                            <div class="mockup-nav-item"><i class="fas fa-boxes"></i> Assets</div>
                            <div class="mockup-nav-item"><i class="fas fa-tags"></i> Categories</div>
                            <div class="mockup-nav-item"><i class="fas fa-check-circle"></i> Conditions</div>
                            <div class="mockup-nav-item"><i class="fas fa-map-marker-alt"></i> Locations</div>
                            <div class="mockup-nav-item"><i class="fas fa-users"></i> Users</div>
                        </div>
                        <div class="mockup-content">
                            <div class="mockup-kpi-row">
                                <div class="mockup-kpi" style="background:#0d6efd;">
                                    <div class="mockup-kpi-num">302</div>
                                    <div class="mockup-kpi-label">Total Assets</div>
                                </div>
                                <div class="mockup-kpi" style="background:#28a745;">
                                    <div class="mockup-kpi-num">195</div>
                                    <div class="mockup-kpi-label">Good</div>
                                </div>
                                <div class="mockup-kpi" style="background:#dc3545;">
                                    <div class="mockup-kpi-num">107</div>
                                    <div class="mockup-kpi-label">Damaged</div>
                                </div>
                                <div class="mockup-kpi" style="background:#17a2b8;">
                                    <div class="mockup-kpi-num">4</div>
                                    <div class="mockup-kpi-label">Categories</div>
                                </div>
                            </div>
                            <div class="mockup-charts">
                                <div class="mockup-chart-card">
                                    <div class="mockup-chart-title">Asset Growth</div>
                                    <div class="mockup-bar-chart">
                                        <div class="mockup-bar" style="height:30%; animation-delay:0.1s;"></div>
                                        <div class="mockup-bar" style="height:45%; animation-delay:0.2s;"></div>
                                        <div class="mockup-bar" style="height:40%; animation-delay:0.3s;"></div>
                                        <div class="mockup-bar" style="height:60%; animation-delay:0.4s;"></div>
                                        <div class="mockup-bar" style="height:55%; animation-delay:0.5s;"></div>
                                        <div class="mockup-bar" style="height:75%; animation-delay:0.6s;"></div>
                                        <div class="mockup-bar" style="height:90%; animation-delay:0.7s; background:#0a58ca;"></div>
                                    </div>
                                </div>
                                <div class="mockup-chart-card" style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                    <div class="mockup-chart-title" style="text-align:center;">By Condition</div>
                                    <div class="mockup-donut"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <hr class="full-divider">

    <!-- FEATURES -->
    <section id="features">
        <div class="section">
            <div class="section-label"><i class="fas fa-bolt"></i> Features</div>
            <h2 class="section-title">Everything you need to<br>manage IT assets</h2>
            <p class="section-sub">Built for the IT department at PAMIN, the system covers the full asset lifecycle from registration to disposal.</p>

            <div class="features-grid">

                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-boxes"></i></div>
                    <div class="feature-title">Asset Registry</div>
                    <p class="feature-desc">Register and track desktops, laptops, printers, and networking devices with name, quantity, category, condition, and storage location.</p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="feature-title">Storage Location Grid</div>
                    <p class="feature-desc">Visual grid-based storage map organized by householders (H1, H2, H3) with row/column cells. Add or remove cells dynamically via AJAX.</p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="feature-title">Live Dashboard</div>
                    <p class="feature-desc">Real-time KPI cards and interactive Chart.js charts asset growth over time, condition breakdown, and category distribution filterable by 7d, 30d, 90d, or All.</p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-history"></i></div>
                    <div class="feature-title">Audit Trail</div>
                    <p class="feature-desc">Every asset change is logged. View the full history of who created, updated, or deleted an asset and when directly from the assets table.</p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-filter"></i></div>
                    <div class="feature-title">Smart Filtering</div>
                    <p class="feature-desc">Livewire-powered real-time search and multi-filter across asset name, category, condition, and location, no page reloads required.</p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="feature-title">Role-Based Access</div>
                    <p class="feature-desc">Three distinct roles Admin, IT Staff, and Management, each with defined permissions to ensure data integrity and access control.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- MODULES -->
    <section class="modules-section">
        <div class="modules-inner">
            <div class="section-label"><i class="fas fa-cubes"></i> System Modules</div>
            <h2 class="section-title">Six integrated modules</h2>
            <p class="section-sub" style="color:#94a3b8;">Each module is independently manageable and tightly integrated through Laravel's Eloquent relationships.</p>

            <div class="modules-grid">
                <div class="module-item reveal">
                    <div class="module-num">01</div>
                    <div>
                        <div class="module-title">Dashboard</div>
                        <div class="module-desc">KPI overview with Chart.js line, bar, and doughnut charts. AJAX-driven time filters update all charts dynamically.</div>
                    </div>
                </div>
                <div class="module-item reveal">
                    <div class="module-num">02</div>
                    <div>
                        <div class="module-title">Assets</div>
                        <div class="module-desc">Full CRUD with Livewire real-time search, edit/delete modals, asset log history, and Select2 location picker.</div>
                    </div>
                </div>
                <div class="module-item reveal">
                    <div class="module-num">03</div>
                    <div>
                        <div class="module-title">Categories</div>
                        <div class="module-desc">Manage asset categories (e.g. Laptop, Printer, Network). Linked to assets via foreign key relationships.</div>
                    </div>
                </div>
                <div class="module-item reveal">
                    <div class="module-num">04</div>
                    <div>
                        <div class="module-title">Conditions</div>
                        <div class="module-desc">Define asset conditions such as New, Used, and Damaged. Used across all asset records and dashboard charts.</div>
                    </div>
                </div>
                <div class="module-item reveal">
                    <div class="module-num">05</div>
                    <div>
                        <div class="module-title">Storage Locations</div>
                        <div class="module-desc">Grid-based householder layout with tabs per warehouse. Add/remove columns and rows via AJAX without page reload.</div>
                    </div>
                </div>
                <div class="module-item reveal">
                    <div class="module-num">06</div>
                    <div>
                        <div class="module-title">Users</div>
                        <div class="module-desc">User management with Admin, IT Staff, and Management roles. Controls access to all system modules and actions.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ROLES -->
    <section>
        <div class="section">
            <div class="section-label"><i class="fas fa-users-cog"></i> Access Control</div>
            <h2 class="section-title">Role-based permissions</h2>
            <p class="section-sub">Access is strictly controlled by user role. Each level has a defined set of permissions tailored to their responsibilities.</p>

            <div class="roles-grid">

                <div class="role-card reveal">
                    <div class="role-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="role-name">Admin</div>
                    <ul class="role-perms">
                        <li><i class="fas fa-check"></i> Full system access</li>
                        <li><i class="fas fa-check"></i> Manage users & roles</li>
                        <li><i class="fas fa-check"></i> CRUD all assets</li>
                        <li><i class="fas fa-check"></i> Configure categories & conditions</li>
                        <li><i class="fas fa-check"></i> Manage storage locations</li>
                    </ul>
                </div>

                <div class="role-card highlight reveal">
                    <div class="role-icon"><i class="fas fa-laptop-code"></i></div>
                    <div class="role-name">IT Staff</div>
                    <ul class="role-perms">
                        <li><i class="fas fa-check"></i> View dashboard & reports</li>
                        <li><i class="fas fa-check"></i> Add & update assets</li>
                        <li><i class="fas fa-check"></i> View storage locations</li>
                        <li><i class="fas fa-check"></i> View asset history logs</li>
                        <li><i class="fas fa-check"></i> Filter & search assets</li>
                    </ul>
                </div>

                <div class="role-card reveal">
                    <div class="role-icon"><i class="fas fa-chart-bar"></i></div>
                    <div class="role-name">Management</div>
                    <ul class="role-perms">
                        <li><i class="fas fa-check"></i> View dashboard & KPIs</li>
                        <li><i class="fas fa-check"></i> Read-only asset access</li>
                        <li><i class="fas fa-check"></i> View condition reports</li>
                        <li><i class="fas fa-check"></i> View category breakdown</li>
                        <li><i class="fas fa-check"></i> Export-ready chart data</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- TECH STACK -->
    <section class="tech-section">
        <div class="tech-inner">
            <div class="tech-label">Built With</div>
            <div class="tech-pills">
                <span class="tech-pill"><i class="fab fa-laravel" style="color:#ef4444;"></i> Laravel 11</span>
                <span class="tech-pill"><i class="fas fa-bolt" style="color:#fb923c;"></i> Livewire</span>
                <span class="tech-pill"><i class="fab fa-php" style="color:#7c3aed;"></i> PHP 8</span>
                <span class="tech-pill"><i class="fas fa-database" style="color:#0891b2;"></i> MySQL</span>
                <span class="tech-pill"><i class="fas fa-chart-bar" style="color:#f59e0b;"></i> Chart.js</span>
                <span class="tech-pill"><i class="fab fa-bootstrap" style="color:#7c3aed;"></i> AdminLTE</span>
                <span class="tech-pill"><i class="fas fa-search" style="color:#059669;"></i> Select2</span>
                <span class="tech-pill"><i class="fas fa-bell" style="color:#f59e0b;"></i> SweetAlert2</span>
                <span class="tech-pill"><i class="fas fa-code-branch" style="color:#6b7280;"></i> MVC Pattern</span>
            </div>
        </div>
    </section>

    <!-- CTA -->
    @guest
    <div style="text-align:center; padding: 100px 2rem;">
        <div style="max-width:600px; margin:0 auto;">
            <div class="section-label" style="justify-content:center;"><i class="fas fa-sign-in-alt"></i> Get Started</div>
            <h2 class="cta-title" style="font-size:2.4rem;">Ready to manage<br>your IT assets?</h2>
            <p class="cta-sub" style="margin: 12px auto 36px;">
                Log in with your company credentials to access the full system. Contact your system administrator if you don't have an account.
            </p>
            <a href="{{ route('login') }}" class="btn btn-solid" style="font-size:1rem; padding:15px 38px;">
                <i class="fas fa-sign-in-alt"></i> Login to System
            </a>
        </div>
    </div>
    @endguest

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <img src="{{ asset('images/pamin-logo-no-bg.png') }}" alt="PAMIN">
                IT Inventory Management System
            </div>
            <div style="display:flex; align-items:center; gap:16px; font-size:0.8rem;">
                <span>© {{ date('Y') }} IT Department · PAMIN</span>
                <span>Devolped by Mohammed Gamil AL-Shujaa</span>
                <span class="version">v1.1.0</span>
            </div>
        </div>
    </footer>

    <script>
        // Nav shadow on scroll
        const nav = document.querySelector('nav');
        const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        // Reveal sections on scroll
        const reveals = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry, i) => {
                    if (entry.isIntersecting) {
                        entry.target.style.transitionDelay = (i % 3) * 0.07 + 's';
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            reveals.forEach(el => io.observe(el));
        } else {
            reveals.forEach(el => el.classList.add('is-visible'));
        }
    </script>

</body>
</html>