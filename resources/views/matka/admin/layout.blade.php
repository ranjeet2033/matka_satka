<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Golden Morning Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #070709; color: #f5f2e8; font-family: 'Inter', system-ui, sans-serif; }
        .admin-nav {
            position: sticky; top: 0; z-index: 500;
            background: rgba(12, 12, 16, 0.96); backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.4);
            padding: 12px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
        }
        .brand {
            font-family: 'Cinzel', serif; font-weight: 800; font-size: 1.05rem;
            background: linear-gradient(135deg, #fff3b0, #d4af37);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .admin-links { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .admin-links a {
            color: #f8d866; text-decoration: none; font-size: 12.5px; font-weight: 700;
            padding: 6px 11px; border-radius: 7px; border: 1px solid rgba(212, 175, 55, 0.3);
            background: #14141b; transition: all 0.15s ease;
        }
        .admin-links a.active, .admin-links a:hover {
            background: linear-gradient(135deg, #f8d866, #c99a24); color: #111; border-color: #f8d866;
        }
        .wrap { max-width: 1240px; margin: 0 auto; padding: 18px 14px 42px; }
        .card {
            background: #121218; border: 1px solid rgba(212, 175, 55, 0.32);
            border-radius: 12px; padding: 16px; margin-bottom: 16px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.5);
        }
        .card-title {
            font-family: 'Cinzel', serif; color: #f8d866; font-size: 16px; font-weight: 800;
            margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px;
        }
        .btn {
            background: linear-gradient(135deg, #f8d866, #c99a24); color: #111; border: none;
            padding: 8px 14px; border-radius: 7px; font-weight: 700; cursor: pointer; font-size: 13px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
        }
        .btn-outline {
            background: transparent; color: #f8d866; border: 1px solid rgba(212, 175, 55, 0.4);
            padding: 6px 11px; border-radius: 7px; font-weight: 600; cursor: pointer; font-size: 12px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
        }
        .btn-green { background: #16a34a; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 12px; }
        .btn-red { background: #dc2626; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 12px; }
        input, select {
            padding: 8px 10px; background: #0a0a0e; color: #fff;
            border: 1px solid rgba(212, 175, 55, 0.35); border-radius: 7px; font-size: 13px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 9px 8px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); text-align: left; }
        th { color: #f8d866; font-weight: 700; background: rgba(212, 175, 55, 0.08); }
        .badge { padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
        .badge-gold { background: rgba(212, 175, 55, 0.2); color: #f8d866; border: 1px solid rgba(212, 175, 55, 0.4); }
        .badge-green { background: rgba(22, 163, 74, 0.2); color: #86efac; }
        .badge-red { background: rgba(220, 38, 38, 0.2); color: #fca5a5; }
        .alert { background: rgba(22, 163, 74, 0.2); border: 1px solid #22c55e; color: #bbf7d0; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .alert-err { background: rgba(220, 38, 38, 0.2); border: 1px solid #ef4444; color: #fecaca; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
    </style>
</head>
<body>
<header class="admin-nav">
    <a href="{{ url('/admin/matka/dashboard') }}" class="brand">👑 GOLDEN MORNING ADMIN</a>
    <nav class="admin-links">
        <a href="{{ url('/admin/matka/dashboard') }}" class="{{ request()->is('admin/matka/dashboard') ? 'active' : '' }}">Live Result</a>
        <a href="{{ url('/admin/matka/markets') }}" class="{{ request()->is('admin/matka/markets*') ? 'active' : '' }}">Markets</a>
        <a href="{{ url('/admin/matka/results') }}" class="{{ request()->is('admin/matka/results*') ? 'active' : '' }}">Chart History</a>
        <a href="{{ url('/admin/matka/tips') }}" class="{{ request()->is('admin/matka/tips*') ? 'active' : '' }}">Tips &amp; Ank</a>
        <a href="{{ url('/admin/matka/forum') }}" class="{{ request()->is('admin/matka/forum*') ? 'active' : '' }}">Forum</a>
        <a href="{{ url('/admin/matka/bets') }}" class="{{ request()->is('admin/matka/bets*') ? 'active' : '' }}">Bets</a>
        <a href="{{ url('/admin/matka/users') }}" class="{{ request()->is('admin/matka/users*') ? 'active' : '' }}">Users</a>
        <a href="{{ url('/admin/matka/deposits') }}" class="{{ request()->is('admin/matka/deposits*') ? 'active' : '' }}">Deposits</a>
        <a href="{{ url('/admin/matka/withdrawals') }}" class="{{ request()->is('admin/matka/withdrawals*') ? 'active' : '' }}">Withdrawals</a>
        <a href="{{ url('/') }}">Site ↗</a>
    </nav>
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
</body>
</html>
