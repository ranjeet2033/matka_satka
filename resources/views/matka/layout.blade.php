<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GOLDEN MORNING — Live Matka Results, Charts & Guessing')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            padding: 28px 16px 70px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }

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
    </style>
    @stack('styles')
</head>
<body>

<!-- Sticky Top Navbar -->
<header class="gm-navbar">
    <div class="gm-nav-left">
        <button class="gm-hamburger" id="openDrawerBtn" aria-label="Menu">☰</button>
        <a href="{{ url('/') }}" class="gm-brand">
            <span>👑</span>
            <span>GOLDEN MORNING</span>
        </a>
    </div>
    <div class="gm-nav-right">
        <div class="lang-toggle">
            <button type="button" class="lang-btn active" onclick="setLang('en', this)">English</button>
            <button type="button" class="lang-btn" onclick="setLang('hi', this)">हिंदी</button>
        </div>
        @auth
            <a href="{{ url('/wallet') }}" class="btn-outline-gold">💰 ₹{{ number_format((float) auth()->user()->coins, 0) }}</a>
            <a href="{{ url('/play') }}" class="btn-gold">Play Matka</a>
            @if(in_array(auth()->user()->role, ['admin', 'superadmin', 'moderator', 'support_staff']))
                <a href="{{ url('/admin/matka/dashboard') }}" class="btn-outline-gold">Admin</a>
            @endif
        @else
            <a href="{{ url('/showlogin') }}" class="btn-outline-gold" data-en="Sign In" data-hi="लॉगिन">Sign In</a>
            <a href="{{ url('/showregister') }}" class="btn-gold" data-en="Sign Up" data-hi="रजिस्टर">Sign Up</a>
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

    <a href="{{ url('/') }}" class="drawer-link">🏠 Home</a>
    <a href="{{ url('/play') }}" class="drawer-link">🎮 Play Online Matka</a>
    <a href="{{ url('/wallet') }}" class="drawer-link">💰 Wallet & Points</a>

    <button type="button" class="drawer-link" style="width:100%;background:none;border:none;cursor:pointer;" onclick="toggleSub('pagesSub')">
        <span>📄 Matka Pages</span><span>▾</span>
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
        <span>💬 Guessing Forum</span><span>▾</span>
    </button>
    <div class="drawer-sub" id="forumSub">
        <a href="{{ url('/forum/satta-matka-guessing-forum') }}">Satta Matka Guessing Forum</a>
        <a href="{{ url('/forum/satta-king-guessing-forum') }}">Satta King Guessing Forum</a>
        <a href="{{ url('/forum/experts-guessing-forum') }}">Experts Guessing Forum</a>
    </div>

    <a href="{{ url('/membership') }}" class="drawer-link">💎 VIP Membership</a>
    <a href="{{ url('/advertisement') }}" class="drawer-link">📢 Advertisement</a>
    <a href="{{ url('/contact') }}" class="drawer-link">📞 Contact</a>
    <a href="{{ url('/about') }}" class="drawer-link">ℹ️ About</a>
</aside>

<!-- Main Content -->
<main>
    @if(session('success'))
        <div class="gm-container" style="padding-bottom:0;">
            <div class="alert-success">{{ session('success') }}</div>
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
    <a href="https://wa.me/919999999999" target="_blank" class="fab-circle" style="background:#25D366;" title="WhatsApp">💬</a>
    <a href="https://t.me/goldenmorningmatka" target="_blank" class="fab-circle" style="background:#0088cc;" title="Telegram">✈️</a>
</div>

<div class="fab-right">
    <button type="button" class="fab-refresh" onclick="refreshLiveResults(this)">REFRESH ⟳</button>
    <button type="button" class="fab-circle" style="background:#d4af37;color:#111 !important;" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to Top">↑</button>
</div>

<!-- Footer -->
<footer class="gm-footer">
    <div class="font-display" style="color:var(--gold-1);font-size:1.1rem;font-weight:800;margin-bottom:10px;">
        👑 GOLDEN MORNING MATKA
    </div>
    <p style="max-width:680px;margin:0 auto 14px;font-size:12px;">
        Disclaimer: Golden Morning provides live Matka results, historical Jodi/Panel charts, and mathematical guessing archives for informational &amp; entertainment purposes.
    </p>
    <div style="display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin-bottom:12px;">
        <a href="{{ url('/tos') }}">Terms &amp; Conditions</a>
        <a href="{{ url('/privacy') }}">Privacy Policy</a>
        <a href="{{ url('/contact') }}">Support</a>
        <a href="{{ url('/membership') }}">VIP Zone</a>
    </div>
    <p style="font-size:12px;">© 2011 - {{ date('Y') }} Golden Morning Matka. All Rights Reserved.</p>
</footer>

<script>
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
            if (data.ok && data.live_market) {
                const liveTitle = document.getElementById('liveMarketTitle');
                const liveVal = document.getElementById('liveMarketValue');
                if (liveTitle) liveTitle.textContent = data.live_market.name + ' LIVE';
                if (liveVal) {
                    liveVal.textContent = data.live_market.category === 'delhi'
                        ? (data.live_market.current_jodi || '--')
                        : `${data.live_market.current_open_patti || '***'} - ${data.live_market.current_jodi || '**'} - ${data.live_market.current_close_patti || '***'}`;
                }
                if (Array.isArray(data.markets)) {
                    data.markets.forEach(m => {
                        const cardVal = document.getElementById('market-val-' + m.id);
                        if (cardVal) {
                            cardVal.textContent = m.category === 'delhi'
                                ? `{ ${m.prev_jodi || '--'} }  [ ${m.current_jodi || '--'} ]`
                                : `${m.current_open_patti || '***'} - ${m.current_jodi || '**'} - ${m.current_close_patti || '***'}`;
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
