<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $admLogo = \App\Models\MatkaTip::where('tip_type', 'site_settings')->first()?->payload['logo_url'] ?? null;
        $admFavicon = $admLogo ? asset($admLogo) : url('favicon.svg');
    @endphp
    <link rel="icon" type="{{ $admLogo ? 'image/png' : 'image/svg+xml' }}" href="{{ $admFavicon }}">
    <title>@yield('title', 'Golden Morning Admin Panel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-main: #070709;
            --bg-sidebar: #0d0d12;
            --bg-card: #121218;
            --gold-1: #f8d866;
            --gold-2: #d4af37;
            --border-gold: rgba(212, 175, 55, 0.32);
            --text-main: #f5f2e8;
            --text-muted: #9ca3af;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg-main);
            color: var(--text-main);
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
        }

        /* Left Sidebar */
        .adm-sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-gold);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 900;
            transition: transform 0.25s ease;
        }
        .adm-brand {
            padding: 18px 16px;
            border-bottom: 1px solid var(--border-gold);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .adm-brand-text {
            font-family: 'Cinzel', serif;
            font-weight: 800;
            font-size: 1rem;
            background: linear-gradient(135deg, #fff3b0, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .adm-menu {
            flex: 1;
            overflow-y: auto;
            padding: 12px 10px 24px;
        }
        .adm-group-label {
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            padding: 10px 10px 6px;
            text-transform: uppercase;
        }
        .adm-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 9px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 4px;
            transition: all 0.15s ease;
        }
        .adm-nav-item:hover {
            background: rgba(212, 175, 55, 0.12);
            color: var(--gold-1);
        }
        .adm-nav-item.active {
            background: linear-gradient(135deg, #f8d866, #c99a24);
            color: #111;
            font-weight: 800;
            box-shadow: 0 4px 14px rgba(212, 175, 55, 0.28);
        }
        .adm-nav-left { display: flex; align-items: center; gap: 10px; }
        .adm-pill {
            font-size: 11px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            background: #dc2626;
            color: #fff;
        }
        .adm-nav-item.active .adm-pill {
            background: #111;
            color: var(--gold-1);
        }

        /* Main Area */
        .adm-main {
            flex: 1;
            margin-left: 260px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .adm-topbar {
            position: sticky;
            top: 0;
            z-index: 800;
            background: rgba(12, 12, 16, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-gold);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .adm-hamburger {
            display: none;
            background: #1a1a22;
            border: 1px solid var(--border-gold);
            color: var(--gold-1);
            width: 36px;
            height: 36px;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
        }
        .adm-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 890;
        }
        .adm-backdrop.open { display: block; }

        .wrap { max-width: 1260px; width: 100%; margin: 0 auto; padding: 20px 18px 48px; }
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-gold);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 18px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.45);
        }
        .card-title {
            font-family: 'Cinzel', serif;
            color: var(--gold-1);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            background: linear-gradient(135deg, #f8d866, #c99a24);
            color: #111;
            border: none;
            padding: 8px 14px;
            border-radius: 7px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-outline {
            background: transparent;
            color: var(--gold-1);
            border: 1px solid var(--border-gold);
            padding: 6px 12px;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
            font-size: 12.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-green { background: #16a34a; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 12px; }
        .btn-red { background: #dc2626; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 12px; }
        input, select, textarea {
            padding: 8px 10px;
            background: #0a0a0e;
            color: #fff;
            border: 1px solid var(--border-gold);
            border-radius: 7px;
            font-size: 13px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 9px 8px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); text-align: left; }
        th { color: var(--gold-1); font-weight: 700; background: rgba(212, 175, 55, 0.08); }
        .badge { padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
        .badge-gold { background: rgba(212, 175, 55, 0.2); color: var(--gold-1); border: 1px solid rgba(212, 175, 55, 0.4); }
        .badge-green { background: rgba(22, 163, 74, 0.2); color: #86efac; }
        .badge-red { background: rgba(220, 38, 38, 0.2); color: #fca5a5; }
        .alert { background: rgba(22, 163, 74, 0.2); border: 1px solid #22c55e; color: #bbf7d0; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .alert-err { background: rgba(220, 38, 38, 0.2); border: 1px solid #ef4444; color: #fecaca; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }

        /* Reusable Admin Modal */
        .adm-modal-backdrop {
            display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.78);
            backdrop-filter: blur(4px); z-index: 2000; align-items: center; justify-content: center; padding: 16px;
        }
        .adm-modal-backdrop.open { display: flex; }
        .adm-modal-box {
            background: #121218; border: 1px solid var(--gold-2); border-radius: 14px;
            max-width: 500px; width: 100%; max-height: 90vh; overflow-y: auto;
            padding: 18px; box-shadow: 0 12px 40px rgba(0, 0, 0, 0.78);
        }

        @media (max-width: 960px) {
            .adm-sidebar { transform: translateX(-100%); }
            .adm-sidebar.open { transform: translateX(0); }
            .adm-main { margin-left: 0; }
            .adm-hamburger { display: inline-flex; align-items: center; justify-content: center; }
            .wrap { padding: 14px 10px 36px; }
            .card { padding: 12px 10px; }
            th, td { padding: 7px 6px; font-size: 12px; white-space: nowrap; }
        }
    </style>
</head>
<body>
@php
    $pendingBetsCount = \App\Models\MatkaBet::where('status', 'pending')->count();
    $pendingDepositsCount = \App\Models\LudoUpiDeposit::where('status', 'pending')->count();
    $pendingWithdrawalsCount = \App\Models\LudoWithdrawalRequest::where('status', 'pending')->count();
@endphp

<div class="adm-backdrop" id="admBackdrop" onclick="toggleAdminSidebar(false)"></div>

<!-- Sidebar -->
<aside class="adm-sidebar" id="admSidebar">
    <div class="adm-brand">
        <a href="{{ url('/admin/matka/dashboard') }}" class="adm-brand-text"><i class="fa-solid fa-crown"></i> GOLDEN MUMBAI MORNING</a>
        <button type="button" onclick="toggleAdminSidebar(false)" class="adm-hamburger" style="width:30px;height:30px;font-size:15px;"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <nav class="adm-menu">
        <div class="adm-group-label">Matka Operations</div>
        <a href="{{ url('/admin/matka/dashboard') }}" class="adm-nav-item {{ request()->is('admin/matka/dashboard') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-bolt"></i><span>Dashboard &amp; Result</span></span>
        </a>
        <a href="{{ url('/admin/matka/markets') }}" class="adm-nav-item {{ request()->is('admin/matka/markets*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-store"></i><span>Markets</span></span>
        </a>
        <a href="{{ url('/admin/matka/results') }}" class="adm-nav-item {{ request()->is('admin/matka/results*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-chart-column"></i><span>Chart History</span></span>
        </a>

        <div class="adm-group-label">Content &amp; Guessing</div>
        <a href="{{ url('/admin/matka/tips') }}" class="adm-nav-item {{ request()->is('admin/matka/tips*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-wand-magic-sparkles"></i><span>Tips, Ank &amp; Settings</span></span>
        </a>
        <a href="{{ url('/admin/matka/forum') }}" class="adm-nav-item {{ request()->is('admin/matka/forum*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-comments"></i><span>Guessing Forum</span></span>
        </a>

        <div class="adm-group-label">Bets, Users &amp; Finance</div>
        <a href="{{ url('/admin/matka/bets') }}" class="adm-nav-item {{ request()->is('admin/matka/bets*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-dice"></i><span>Matka Bets</span></span>
            @if($pendingBetsCount > 0)<span class="adm-pill">{{ $pendingBetsCount }}</span>@endif
        </a>
        <a href="{{ url('/admin/matka/users') }}" class="adm-nav-item {{ request()->is('admin/matka/users*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-users"></i><span>Users &amp; Wallets</span></span>
        </a>
        <a href="{{ url('/admin/matka/deposits') }}" class="adm-nav-item {{ request()->is('admin/matka/deposits*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-indian-rupee-sign"></i><span>UPI Deposits</span></span>
            @if($pendingDepositsCount > 0)<span class="adm-pill">{{ $pendingDepositsCount }}</span>@endif
        </a>
        <a href="{{ url('/admin/matka/withdrawals') }}" class="adm-nav-item {{ request()->is('admin/matka/withdrawals*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-building-columns"></i><span>Withdrawals</span></span>
            @if($pendingWithdrawalsCount > 0)<span class="adm-pill">{{ $pendingWithdrawalsCount }}</span>@endif
        </a>
        <a href="{{ url('/admin/matka/history') }}" class="adm-nav-item {{ request()->is('admin/matka/history*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-clock-rotate-left"></i><span>Ledger History</span></span>
        </a>

        <div class="adm-group-label">System</div>
        <a href="{{ url('/admin/matka/settings') }}" class="adm-nav-item {{ request()->is('admin/matka/settings*') ? 'active' : '' }}">
            <span class="adm-nav-left"><i class="fa-solid fa-gear"></i><span>Settings &amp; Password</span></span>
        </a>
        <a href="{{ url('/') }}" class="adm-nav-item" target="_blank">
            <span class="adm-nav-left"><i class="fa-solid fa-globe"></i><span>View Live Site</span></span>
        </a>
        <a href="{{ url('/logout') }}" class="adm-nav-item" style="color:#fca5a5;">
            <span class="adm-nav-left"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></span>
        </a>
    </nav>
</aside>

<!-- Main Content -->
<div class="adm-main">
    <header class="adm-topbar">
        <div style="display:flex;align-items:center;gap:10px;">
            <button type="button" class="adm-hamburger" onclick="toggleAdminSidebar(true)" aria-label="Open Menu">☰</button>
            <span class="font-display" style="color:var(--gold-1);font-weight:800;font-size:15px;">@yield('title', 'Admin Panel')</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;font-size:12.5px;">
            <span style="color:var(--text-muted);">👤 {{ auth()->user()->name ?? 'Admin' }}</span>
            <a href="{{ url('/') }}" class="btn-outline">Live Site ↗</a>
        </div>
    </header>

    <div class="wrap">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-err">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </div>
</div>

<!-- Global Admin Confirm Modal -->
<div id="admConfirmModal" class="adm-modal-backdrop" onclick="if(event.target===this) closeAdmConfirm()">
    <div class="adm-modal-box" style="max-width:400px;">
        <div class="card-title" style="margin-bottom:8px;">
            <span>⚠️ Confirm Action</span>
            <button type="button" onclick="closeAdmConfirm()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <p id="admConfirmMsg" style="font-size:13.5px;color:#e5e7eb;margin-bottom:16px;"></p>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
            <button type="button" class="btn-outline" onclick="closeAdmConfirm()">Cancel</button>
            <button type="button" class="btn-red" id="admConfirmOkBtn" style="padding:8px 14px;font-size:13px;">Confirm</button>
        </div>
    </div>
</div>

<script>
    let _admPendingForm = null;
    function admConfirmSubmit(form, msg) {
        _admPendingForm = form;
        document.getElementById('admConfirmMsg').textContent = msg;
        document.getElementById('admConfirmModal').classList.add('open');
        return false;
    }
    function closeAdmConfirm() {
        document.getElementById('admConfirmModal').classList.remove('open');
        _admPendingForm = null;
    }
    document.getElementById('admConfirmOkBtn').addEventListener('click', () => {
        if (_admPendingForm) _admPendingForm.submit();
        closeAdmConfirm();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeAdmConfirm();
            document.querySelectorAll('.adm-modal-backdrop.open').forEach(m => m.classList.remove('open'));
        }
    });

    function toggleAdminSidebar(open) {
        const sb = document.getElementById('admSidebar');
        const bd = document.getElementById('admBackdrop');
        if (open) {
            sb.classList.add('open');
            bd.classList.add('open');
        } else {
            sb.classList.remove('open');
            bd.classList.remove('open');
        }
    }
</script>
</body>
</html>
