@extends('matka.layout')

@section('title', 'Sign In — Golden Morning Matka')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="gm-container" style="max-width:460px;padding-top:28px;">
    <div class="gm-card">
        <div class="gm-section-header">🔐 Sign In to Golden Morning</div>
        <div class="gm-section-body" style="padding:20px 18px;">
            <form method="POST" action="{{ route('login.post') }}" style="display:grid;gap:14px;">
                @csrf
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:5px;">Email, Phone or Username</label>
                    <input type="text" name="email" value="{{ old('email') }}" required autofocus placeholder="Enter email, phone or username"
                           style="width:100%;padding:11px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;font-size:14px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:5px;">Password</label>
                    <input type="password" name="password" required placeholder="Enter your password"
                           style="width:100%;padding:11px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;font-size:14px;">
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-muted);">
                    <input type="checkbox" name="remember_me" value="1"> Remember me
                </label>
                <button type="submit" class="btn-gold" style="width:100%;justify-content:center;padding:12px;font-size:15px;">
                    Sign In →
                </button>
            </form>

            <div style="margin-top:16px;text-align:center;font-size:13px;color:var(--text-muted);border-top:1px solid rgba(255,255,255,0.08);padding-top:14px;">
                Don't have an account? <a href="{{ url('/showregister') }}" style="font-weight:700;">Create Free Account →</a>
            </div>
        </div>
    </div>
</div>
@endsection
