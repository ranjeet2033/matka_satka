@extends('matka.layout')

@section('title', 'Admin Login — Golden Morning Matka')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="gm-container" style="max-width:440px;padding-top:34px;">
    <div class="gm-card">
        <div class="gm-section-header">🛡️ Golden Morning Admin Login</div>
        <div class="gm-section-body" style="padding:20px 18px;">
            <form method="POST" action="{{ route('admin.login.post') }}" style="display:grid;gap:14px;">
                @csrf
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:5px;">Admin Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@goldenmorning.in"
                           style="width:100%;padding:11px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:5px;">Password</label>
                    <input type="password" name="password" required placeholder="Admin password"
                           style="width:100%;padding:11px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                </div>
                <button type="submit" class="btn-gold" style="width:100%;justify-content:center;padding:12px;font-size:15px;">
                    Enter Admin Panel →
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
