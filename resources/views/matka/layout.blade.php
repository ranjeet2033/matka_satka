<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $gmSiteSettings = \App\Models\MatkaTip::where('tip_type', 'site_settings')->first()?->payload ?? [];
        $gmSiteName = $gmSiteSettings['site_name'] ?? 'GOLDEN MUMBAI MORNING';
        $gmLogoUrl = !empty($gmSiteSettings['logo_url']) ? asset($gmSiteSettings['logo_url']) : null;
        $gmFavicon = $gmLogoUrl ?: url('favicon.svg');
        $gmOgImage = $gmLogoUrl ?: url('favicon.svg');
        $gmDefaultDesc = 'Fastest Live Matka Results, Golden Morning, Golden Night, Kalyan Matka, Main Bazar, Milan Day/Night Jodi & Panel Charts, Satta King & Daily Guessing Forum.';
        $gmDefaultKeywords = 'Golden Morning Matka, Golden Night Matka, Satta Matka, Kalyan Matka, Main Bazar, Jodi Chart, Panel Chart, Live Matka Result, Satta King, DPBoss';
    @endphp
    <link rel="icon" type="{{ $gmLogoUrl ? 'image/png' : 'image/svg+xml' }}" href="{{ $gmFavicon }}">
    <link rel="apple-touch-icon" href="{{ $gmFavicon }}">
    <title>@yield('title', $gmSiteName . ' — Live Matka Results, Charts & Guessing')</title>
    <meta name="description" content="@yield('meta_description', $gmDefaultDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $gmDefaultKeywords)">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="theme-color" content="#070709">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="{{ $gmSiteName }}">
    <meta property="og:title" content="@yield('title', $gmSiteName . ' — Live Matka Results, Charts & Guessing')">
    <meta property="og:description" content="@yield('meta_description', $gmDefaultDesc)">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', $gmOgImage)">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $gmSiteName . ' — Live Matka Results, Charts & Guessing')">
    <meta name="twitter:description" content="@yield('meta_description', $gmDefaultDesc)">
    <meta name="twitter:image" content="@yield('og_image', $gmOgImage)">

    <!-- Structured Data (Organization & WebSite) -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                'name' => $gmSiteName,
                'url' => url('/'),
                'logo' => $gmOgImage,
            ],
            [
                '@type' => 'WebSite',
                'name' => $gmSiteName,
                'url' => url('/'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => url('/?q={search_term_string}'),
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('schema')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-main: #070709;
            --bg-card: #121216;
            --bg-card-alt: #18181f;
            --gold-1: #f8d866;
            --gold-2: #d4af37;
            --gold-3: #9e7b1b;
            --border-gold: rgba(212, 175, 55, 0.38);
            --text-main: #f5f2e8;
            --text-muted: #b0a894;
            --accent-red: #dc2626;
            --accent-green: #16a34a;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg-main);
            color: var(--text-main);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            line-height: 1.5;
            overflow-x: hidden;
        }
        a { color: var(--gold-1); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .font-display { font-family: 'Cinzel', Georgia, serif; }

        /* Sticky Top Navbar */
        .gm-navbar {
            position: sticky;
            top: 0;
            z-index: 900;
            background: rgba(10, 10, 14, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-gold);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .gm-nav-left { display: flex; align-items: center; gap: 12px; }
        .gm-hamburger {
            background: #1a1a22;
            border: 1px solid var(--border-gold);
            color: var(--gold-1);
            width: 38px;
            height: 38px;
            border-radius: 8px;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .gm-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            background: linear-gradient(135deg, #fff3b0, #d4af37, #f8d866);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none !important;
        }
        .gm-nav-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .lang-toggle {
            display: inline-flex;
            border: 1px solid var(--border-gold);
            border-radius: 999px;
            overflow: hidden;
            background: #14141a;
        }
        .lang-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .lang-btn.active {
            background: linear-gradient(135deg, var(--gold-1), var(--gold-2));
            color: #111;
        }
        .btn-gold {
            background: linear-gradient(135deg, #f8d866, #c99a24);
            color: #111 !important;
            border: none;
            padding: 7px 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-gold:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(212, 175, 55, 0.35); }
        .btn-outline-gold {
            background: transparent;
            color: var(--gold-1) !important;
            border: 1px solid var(--border-gold);
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
        }
        .btn-red {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            color: #fff !important;
            border: none;
            padding: 7px 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
        }

        /* Container & Gold Section Cards */
        .gm-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 14px 12px 48px;
        }
        .gm-card {
            background: var(--bg-card);
            border: 1px solid var(--border-gold);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 18px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.55);
        }
        .gm-section-header {
            background: linear-gradient(90deg, #9e7b1b, #e5be46, #9e7b1b);
            color: #0b0b0d;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 1.05rem;
            text-align: center;
            padding: 10px 16px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .gm-section-body { padding: 14px; }

        /* Drawer */
        .gm-drawer-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.72);
            z-index: 998;
        }
        .gm-drawer-backdrop.open { display: block; }
        .gm-drawer {
            position: fixed;
            top: 0;
            left: -300px;
            width: 285px;
            height: 100vh;
            background: #0e0e12;
            border-right: 1px solid var(--border-gold);
            z-index: 999;
            transition: left 0.25s ease;
            overflow-y: auto;
            padding: 16px;
        }
        .gm-drawer.open { left: 0; }
        .drawer-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            color: var(--text-main);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none !important;
        }
        .drawer-link:hover { background: rgba(212, 175, 55, 0.12); color: var(--gold-1); }
        .drawer-sub { padding-left: 14px; display: none; background: #14141a; }
        .drawer-sub.open { display: block; }
        .drawer-sub a {
            display: block;
            padding: 8px 12px;
            font-size: 13px;
            color: var(--text-muted);
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        /* Floating Controls */
        .fab-left {
            position: fixed;
            left: 12px;
            bottom: 18px;
            z-index: 850;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .fab-right {
            position: fixed;
            right: 12px;
            bottom: 18px;
            z-index: 850;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-end;
        }
        .fab-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff !important;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.25);
            cursor: pointer;
            text-decoration: none !important;
        }
        .fab-refresh {
            background: linear-gradient(135deg, #f8d866, #d4af37);
            color: #111 !important;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            border: 1px solid #fff3b0;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
        }

        /* Footer */
        .gm-footer {
            background: #050507;
            border-top: 1px solid var(--border-gold);
            padding: 30px 16px 76px;
            color: var(--text-muted);
            font-size: 13px;
        }
        .gm-footer-grid {
            max-width: 1120px;
            margin: 0 auto 18px;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 20px;
            text-align: left;
        }
        .gm-footer-col h4 {
            color: var(--gold-1);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .gm-footer-col a {
            display: block;
            color: var(--text-muted);
            font-size: 12.5px;
            padding: 3px 0;
        }
        .gm-footer-col a:hover { color: var(--gold-1); }

        .alert-success {
            background: rgba(22, 163, 74, 0.16);
            border: 1px solid #22c55e;
            color: #bbf7d0;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .alert-error {
            background: rgba(220, 38, 38, 0.16);
            border: 1px solid #ef4444;
            color: #fecaca;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        /* Mobile Bottom Nav */
        .gm-mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 950;
            background: rgba(10, 10, 14, 0.98);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--border-gold);
            padding: 6px 4px;
            justify-content: space-around;
            align-items: center;
        }
        .gm-mbn-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            color: var(--text-muted) !important;
            font-size: 10.5px;
            font-weight: 700;
            text-decoration: none !important;
            padding: 4px 8px;
            border-radius: 8px;
        }
        .gm-mbn-item.active { color: var(--gold-1) !important; background: rgba(212, 175, 55, 0.12); }
        .gm-mbn-item span:first-child { font-size: 16px; }

        @media (max-width: 768px) {
            .gm-navbar { padding: 8px 10px; flex-wrap: nowrap; gap: 6px; }
            .gm-brand { font-size: 0.84rem; letter-spacing: 0.02em; white-space: nowrap; }
            .gm-nav-left { gap: 7px; min-width: 0; }
            .gm-hamburger { width: 32px; height: 32px; font-size: 16px; flex-shrink: 0; }
            .gm-nav-right { gap: 6px; flex-wrap: nowrap; flex-shrink: 0; }
            .gm-nav-right .hide-xs { display: none !important; }
            .lang-btn { padding: 4px 7px; font-size: 11px; }
            .btn-gold, .btn-outline-gold { padding: 6px 9px; font-size: 11.5px; white-space: nowrap; }
            .gm-container { padding: 10px 8px 84px; }
            .gm-section-header { font-size: 0.92rem; padding: 9px 10px; }
            .gm-section-body { padding: 10px; }
            .gm-mobile-bottom-nav { display: flex; }
            .fab-left, .fab-right { bottom: 68px; }
            .fab-circle { width: 38px; height: 38px; font-size: 15px; }
            .fab-refresh { padding: 6px 10px; font-size: 11px; }
            .gm-footer { padding: 24px 12px 92px; }
            .gm-footer-grid { grid-template-columns: 1fr; text-align: center; gap: 16px; }
        }
        @media (max-width: 400px) {
            .gm-brand { font-size: 0.75rem; }
            .lang-btn { padding: 3px 6px; font-size: 10.5px; }
        }

        /* Reusable Modal & Toast */
        .gm-modal-backdrop {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.78);
            backdrop-filter: blur(4px); z-index: 2000; align-items: center; justify-content: center; padding: 16px;
        }
        .gm-modal-backdrop.open { display: flex; }
        .gm-modal-box {
            background: #121218; border: 1px solid var(--gold-2); border-radius: 14px;
            max-width: 420px; width: 100%; padding: 18px; box-shadow: 0 12px 40px rgba(0,0,0,0.75);
        }
        .gm-toast {
            position: fixed; top: 72px; left: 50%; transform: translateX(-50%); z-index: 2500;
            background: #16161f; border: 1px solid var(--gold-1); color: #fff; padding: 10px 18px;
            border-radius: 999px; font-size: 13px; font-weight: 700; box-shadow: 0 8px 24px rgba(0,0,0,0.65);
            display: none; max-width: 92vw; text-align: center;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sticky Top Navbar -->
<header class="gm-navbar">
    <div class="gm-nav-left">
        <button class="gm-hamburger" id="openDrawerBtn" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
        <a href="{{ url('/') }}" class="gm-brand">
            @if($gmLogoUrl)
                <img src="{{ $gmLogoUrl }}" alt="{{ $gmSiteName }}" style="width:28px;height:28px;border-radius:6px;object-fit:cover;border:1px solid var(--gold-2);">
            @else
                <i class="fa-solid fa-crown"></i>
            @endif
            <span>{{ $gmSiteName }}</span>
        </a>
    </div>
    <div class="gm-nav-right">
        <div class="lang-toggle">
            <button type="button" class="lang-btn active" onclick="setLang('en', this)">English</button>
            <button type="button" class="lang-btn" onclick="setLang('hi', this)">हिंदी</button>
        </div>
        @auth
            <a href="{{ url('/wallet') }}" class="btn-outline-gold"><i class="fa-solid fa-wallet"></i> ₹{{ number_format((float) auth()->user()->coins, 0) }}</a>
            <a href="{{ url('/play') }}" class="btn-gold hide-xs"><i class="fa-solid fa-gamepad"></i> Play Matka</a>
            @if(in_array(auth()->user()->role, ['admin', 'superadmin', 'moderator', 'support_staff']))
                <a href="{{ url('/admin/matka/dashboard') }}" class="btn-outline-gold hide-xs"><i class="fa-solid fa-shield-halved"></i> Admin</a>
            @endif
        @else
            <a href="{{ url('/showlogin') }}" class="btn-outline-gold" data-en="Sign In" data-hi="लॉगिन">Sign In</a>
            <a href="{{ url('/showregister') }}" class="btn-gold hide-xs" data-en="Sign Up" data-hi="रजिस्टर">Sign Up</a>
        @endauth
    </div>
</header>

<!-- Off-canvas Drawer -->
<div class="gm-drawer-backdrop" id="drawerBackdrop"></div>
<aside class="gm-drawer" id="gmDrawer">
    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;border-bottom:1px solid var(--border-gold);margin-bottom:8px;">
        <span class="font-display" style="color:var(--gold-1);font-weight:800;">👑 GOLDEN MORNING</span>
        <button id="closeDrawerBtn" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;">✕</button>
    </div>

    <div style="display:flex;gap:8px;margin-bottom:12px;">
        @auth
            <a href="{{ url('/profile') }}" class="btn-outline-gold" style="flex:1;justify-content:center;">Profile</a>
            <a href="{{ url('/logout') }}" class="btn-red" style="flex:1;justify-content:center;">Logout</a>
        @else
            <a href="{{ url('/showlogin') }}" class="btn-outline-gold" style="flex:1;justify-content:center;">Sign In</a>
            <a href="{{ url('/showregister') }}" class="btn-gold" style="flex:1;justify-content:center;">Sign Up</a>
        @endauth
    </div>

    <a href="{{ url('/') }}" class="drawer-link"><span><i class="fa-solid fa-house"></i> &nbsp;Home</span></a>
    <a href="{{ url('/play') }}" class="drawer-link"><span><i class="fa-solid fa-gamepad"></i> &nbsp;Play Online Matka</span></a>
    <a href="{{ url('/wallet') }}" class="drawer-link"><span><i class="fa-solid fa-wallet"></i> &nbsp;Wallet &amp; Points</span></a>
    <a href="{{ url('/history') }}" class="drawer-link"><span><i class="fa-solid fa-clock-rotate-left"></i> &nbsp;My Bet History</span></a>

    <button type="button" class="drawer-link" style="width:100%;background:none;border:none;cursor:pointer;" onclick="toggleSub('pagesSub')">
        <span><i class="fa-solid fa-file-lines"></i> &nbsp;Matka Pages</span><i class="fa-solid fa-chevron-down"></i>
    </button>
    <div class="drawer-sub" id="pagesSub">
        <a href="{{ url('/page/kalyan-matka') }}">Kalyan Matka</a>
        <a href="{{ url('/page/satta-king') }}">Satta King</a>
        <a href="{{ url('/page/milan-matka') }}">Milan Matka</a>
        <a href="{{ url('/page/madhur-matka') }}">Madhur Matka</a>
        <a href="{{ url('/page/bhootnath-matka') }}">Bhootnath Matka</a>
        <a href="{{ url('/page/vip-membership') }}">VIP Membership</a>
        <a href="{{ url('/page/play-online-game') }}">Play Online Game</a>
        <a href="{{ url('/page/playing-information') }}">Playing Information</a>
    </div>

    <button type="button" class="drawer-link" style="width:100%;background:none;border:none;cursor:pointer;" onclick="toggleSub('forumSub')">
        <span><i class="fa-solid fa-comments"></i> &nbsp;Guessing Forum</span><i class="fa-solid fa-chevron-down"></i>
    </button>
    <div class="drawer-sub" id="forumSub">
        <a href="{{ url('/forum/satta-matka-guessing-forum') }}">Satta Matka Guessing Forum</a>
        <a href="{{ url('/forum/satta-king-guessing-forum') }}">Satta King Guessing Forum</a>
        <a href="{{ url('/forum/experts-guessing-forum') }}">Experts Guessing Forum</a>
    </div>

    <a href="{{ url('/membership') }}" class="drawer-link"><span><i class="fa-solid fa-gem"></i> &nbsp;VIP Membership</span></a>
    <a href="{{ url('/advertisement') }}" class="drawer-link"><span><i class="fa-solid fa-bullhorn"></i> &nbsp;Advertisement</span></a>
    <a href="{{ url('/contact') }}" class="drawer-link"><span><i class="fa-solid fa-phone"></i> &nbsp;Contact</span></a>
    <a href="{{ url('/about') }}" class="drawer-link"><span><i class="fa-solid fa-circle-info"></i> &nbsp;About</span></a>
</aside>

<!-- Main Content -->
<main>
    @if(session('success'))
        <div class="gm-container" style="padding-bottom:0;">
            <div class="alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="gm-container" style="padding-bottom:0;">
            <div class="alert-error">{{ session('error') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="gm-container" style="padding-bottom:0;">
            <div class="alert-error">{{ $errors->first() }}</div>
        </div>
    @endif

    @yield('content')
</main>

<!-- Floating Controls -->
<div class="fab-left">
    <a href="{{ $gmSiteSettings['whatsapp_url'] ?? 'https://wa.me/919999999999' }}" target="_blank" class="fab-circle" style="background:#25D366;" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
    <a href="{{ $gmSiteSettings['telegram_url'] ?? 'https://t.me/goldenmorningmatka' }}" target="_blank" class="fab-circle" style="background:#0088cc;" title="Telegram"><i class="fa-brands fa-telegram"></i></a>
</div>

<div class="fab-right">
    <button type="button" class="fab-refresh" onclick="refreshLiveResults(this)">REFRESH <i class="fa-solid fa-rotate"></i></button>
    <button type="button" class="fab-circle" style="background:#d4af37;color:#111 !important;" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to Top"><i class="fa-solid fa-arrow-up"></i></button>
</div>

<!-- Mobile Sticky Bottom Navigation -->
<nav class="gm-mobile-bottom-nav" aria-label="Mobile Navigation">
    <a href="{{ url('/') }}" class="gm-mbn-item {{ request()->is('/') ? 'active' : '' }}"><i class="fa-solid fa-house"></i><span>Home</span></a>
    <a href="{{ url('/play') }}" class="gm-mbn-item {{ request()->is('play*') ? 'active' : '' }}"><i class="fa-solid fa-gamepad"></i><span>Play</span></a>
    <a href="{{ url('/forum/satta-matka-guessing-forum') }}" class="gm-mbn-item {{ request()->is('forum*') ? 'active' : '' }}"><i class="fa-solid fa-comments"></i><span>Forum</span></a>
    <a href="{{ url('/wallet') }}" class="gm-mbn-item {{ request()->is('wallet*') ? 'active' : '' }}"><i class="fa-solid fa-wallet"></i><span>Wallet</span></a>
    <a href="{{ url('/membership') }}" class="gm-mbn-item {{ request()->is('membership*') ? 'active' : '' }}"><i class="fa-solid fa-gem"></i><span>VIP</span></a>
</nav>

<!-- Footer -->
<footer class="gm-footer">
    <div class="gm-footer-grid">
        <div class="gm-footer-col">
            <div class="font-display" style="color:var(--gold-1);font-size:1.1rem;font-weight:800;margin-bottom:8px;">
                @if($gmLogoUrl)
                    <img src="{{ $gmLogoUrl }}" alt="{{ $gmSiteName }}" style="width:24px;height:24px;border-radius:5px;vertical-align:middle;margin-right:6px;">
                @else
                    <i class="fa-solid fa-crown"></i>
                @endif
                {{ $gmSiteName }}
            </div>
            <p style="font-size:12px;line-height:1.6;margin-bottom:10px;">
                {{ $gmSiteSettings['footer_text'] ?? 'Disclaimer: Golden Morning provides live Matka results, historical Jodi/Panel charts, and mathematical guessing archives for informational & entertainment purposes.' }}
            </p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:17px;justify-content:inherit;">
                @if(!empty($gmSiteSettings['whatsapp_url']))<a href="{{ $gmSiteSettings['whatsapp_url'] }}" target="_blank" title="WhatsApp" style="color:#25D366;display:inline;"><i class="fa-brands fa-whatsapp"></i></a>@endif
                @if(!empty($gmSiteSettings['telegram_url']))<a href="{{ $gmSiteSettings['telegram_url'] }}" target="_blank" title="Telegram" style="color:#38bdf8;display:inline;"><i class="fa-brands fa-telegram"></i></a>@endif
                @if(!empty($gmSiteSettings['instagram_url']))<a href="{{ $gmSiteSettings['instagram_url'] }}" target="_blank" title="Instagram" style="color:#f472b6;display:inline;"><i class="fa-brands fa-instagram"></i></a>@endif
                @if(!empty($gmSiteSettings['youtube_url']))<a href="{{ $gmSiteSettings['youtube_url'] }}" target="_blank" title="YouTube" style="color:#ef4444;display:inline;"><i class="fa-brands fa-youtube"></i></a>@endif
                @if(!empty($gmSiteSettings['facebook_url']))<a href="{{ $gmSiteSettings['facebook_url'] }}" target="_blank" title="Facebook" style="color:#60a5fa;display:inline;"><i class="fa-brands fa-facebook"></i></a>@endif
            </div>
        </div>
        <div class="gm-footer-col">
            <h4>Quick Links</h4>
            <a href="{{ url('/') }}">Home &amp; Live Results</a>
            <a href="{{ url('/play') }}">Play Online Matka</a>
            <a href="{{ url('/forum/satta-matka-guessing-forum') }}">Guessing Forum</a>
            <a href="{{ url('/membership') }}">VIP Membership</a>
            <a href="{{ url('/wallet') }}">Wallet &amp; Points</a>
        </div>
        <div class="gm-footer-col">
            <h4>Support &amp; Info</h4>
            <a href="{{ url('/contact') }}">Contact Support</a>
            <a href="{{ url('/advertisement') }}">Advertisement</a>
            <a href="{{ url('/about') }}">About Us</a>
            <a href="{{ url('/tos') }}">Terms &amp; Conditions</a>
            <a href="{{ url('/privacy') }}">Privacy Policy</a>
        </div>
    </div>
    <div style="text-align:center;border-top:1px solid rgba(255,255,255,0.08);padding-top:14px;font-size:12px;">
        © 2011 - {{ date('Y') }} {{ $gmSiteName }}. All Rights Reserved.
    </div>
</footer>

<!-- Global Confirm Modal & Toast -->
<div id="gmToast" class="gm-toast"></div>
<div id="gmConfirmModal" class="gm-modal-backdrop" onclick="if(event.target===this) closeGmConfirm()">
    <div class="gm-modal-box">
        <div class="font-display" style="color:var(--gold-1);font-weight:800;font-size:15px;margin-bottom:8px;">👑 Confirm Action</div>
        <p id="gmConfirmMsg" style="font-size:13.5px;color:#e5e7eb;margin-bottom:16px;"></p>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
            <button type="button" class="btn-outline-gold" onclick="closeGmConfirm()">Cancel</button>
            <button type="button" class="btn-gold" id="gmConfirmOkBtn">Confirm</button>
        </div>
    </div>
</div>

<script>
    function gmToast(msg, isError = false) {
        const el = document.getElementById('gmToast');
        el.textContent = msg;
        el.style.borderColor = isError ? '#ef4444' : '#f8d866';
        el.style.color = isError ? '#fecaca' : '#f8d866';
        el.style.display = 'block';
        clearTimeout(window._gmToastTimer);
        window._gmToastTimer = setTimeout(() => { el.style.display = 'none'; }, 3200);
    }

    let _gmPendingForm = null;
    function gmConfirmSubmit(form, msg) {
        _gmPendingForm = form;
        document.getElementById('gmConfirmMsg').textContent = msg;
        document.getElementById('gmConfirmModal').classList.add('open');
        return false;
    }
    function closeGmConfirm() {
        document.getElementById('gmConfirmModal').classList.remove('open');
        _gmPendingForm = null;
    }
    document.getElementById('gmConfirmOkBtn').addEventListener('click', () => {
        if (_gmPendingForm) _gmPendingForm.submit();
        closeGmConfirm();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeGmConfirm(); });

    const drawer = document.getElementById('gmDrawer');
    const backdrop = document.getElementById('drawerBackdrop');
    document.getElementById('openDrawerBtn').addEventListener('click', () => {
        drawer.classList.add('open');
        backdrop.classList.add('open');
    });
    const closeDrawer = () => {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
    };
    document.getElementById('closeDrawerBtn').addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);

    function toggleSub(id) {
        document.getElementById(id).classList.toggle('open');
    }

    function setLang(lang, btn) {
        document.querySelectorAll('.lang-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('[data-en][data-hi]').forEach(el => {
            el.textContent = lang === 'hi' ? el.getAttribute('data-hi') : el.getAttribute('data-en');
        });
    }

    async function refreshLiveResults(btn) {
        if (btn) btn.textContent = 'UPDATING...';
        try {
            const res = await fetch('{{ url('/api/matka/live') }}');
            const data = await res.json();
            if (data.ok) {
                const fmtPatti = (p) => (p && p.length === 3 && !p.includes(' ')) ? p.split('').join(' ') : (p || '***');
                if (window._syncSeconds !== undefined) window._syncSeconds = 0;
                const syncEl = document.getElementById('liveSyncAge');
                if (syncEl) syncEl.textContent = '0s';

                const formatMarketText = (m) => {
                    if (m.is_loading) return 'Loading...';
                    if (m.category === 'delhi') return m.current_jodi || '--';
                    const op = m.current_open_patti;
                    const jodi = m.current_jodi;
                    const cp = m.current_close_patti;
                    if (op && !cp && (!jodi || String(jodi).length < 2)) {
                        const ank = jodi || String(String(op).replace(/\D/g, '').split('').reduce((a, b) => a + Number(b), 0) % 10);
                        return `${op}-${ank}`;
                    }
                    return `${op || '***'}-${jodi || '**'}-${cp || '***'}`;
                };

                const liveList = document.getElementById('liveMarketsList');
                if (liveList && Array.isArray(data.live_markets)) {
                    liveList.innerHTML = data.live_markets.map(lm => `
                        <div style="background:linear-gradient(135deg,#1b1107,#261808);border:1.5px solid var(--gold-1);border-radius:10px;padding:12px;text-align:center;">
                            <div class="font-display" style="font-size:0.98rem;font-weight:800;color:var(--gold-1);">${lm.name}</div>
                            <div class="market-result ${lm.is_loading ? 'is-loading' : ''}" style="font-size:1.5rem;margin:4px 0;">
                                ${formatMarketText(lm)}
                            </div>
                            <div style="font-size:11.5px;color:var(--text-muted);">
                                <i class="fa-regular fa-clock"></i> ${lm.open_time || ''} - ${lm.close_time || ''}
                            </div>
                        </div>
                    `).join('');
                }

                if (Array.isArray(data.markets)) {
                    data.markets.forEach(m => {
                        const cardVal = document.getElementById('market-val-' + m.id);
                        if (cardVal) {
                            cardVal.classList.toggle('is-loading', !!m.is_loading);
                            if (m.is_loading) {
                                cardVal.textContent = 'Loading...';
                            } else if (m.category === 'delhi') {
                                cardVal.innerHTML = `{ ${m.prev_jodi || '--'} } &nbsp; [ <span style="color:var(--gold-1);">${m.current_jodi || '--'}</span> ]`;
                            } else {
                                cardVal.textContent = formatMarketText(m);
                            }
                        }
                        const slLoad = document.getElementById('starline-loading-' + m.id);
                        if (slLoad) {
                            slLoad.style.display = m.is_loading ? 'inline-block' : 'none';
                        }
                    });
                }
            }
        } catch (e) {
            console.error(e);
        } finally {
            if (btn) setTimeout(() => { btn.textContent = 'REFRESH ⟳'; }, 500);
        }
    }
</script>
@stack('scripts')
</body>
</html>
