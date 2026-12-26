@extends('matka.layout')

@section('title', 'Sign Up — Golden Morning Matka')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="gm-container" style="max-width:480px;padding-top:24px;">
    <div class="gm-card">
        <div class="gm-section-header">👑 Create Golden Morning Account</div>
        <div class="gm-section-body" style="padding:20px 18px;">
            <form method="POST" action="{{ url('/register') }}" style="display:grid;gap:12px;">
                @csrf
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:4px;">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Enter your name"
                           style="width:100%;padding:10px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:4px;">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required placeholder="Choose a unique username"
                           style="width:100%;padding:10px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:4px;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                           style="width:100%;padding:10px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:4px;">Phone Number (Optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="10-digit mobile number"
                           style="width:100%;padding:10px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:4px;">Password</label>
                        <input type="password" name="password" required placeholder="Min 6 chars"
                               style="width:100%;padding:10px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:var(--gold-1);margin-bottom:4px;">Confirm</label>
                        <input type="password" name="password_confirmation" required placeholder="Repeat password"
                               style="width:100%;padding:10px 12px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                </div>
                <button type="submit" class="btn-gold" style="width:100%;justify-content:center;padding:12px;font-size:15px;margin-top:4px;">
                    Register &amp; Play →
                </button>
            </form>

            <div style="margin-top:14px;text-align:center;font-size:13px;color:var(--text-muted);border-top:1px solid rgba(255,255,255,0.08);padding-top:12px;">
                Already registered? <a href="{{ url('/showlogin') }}" style="font-weight:700;">Sign In →</a>
            </div>
        </div>
    </div>
</div>
@endsection
