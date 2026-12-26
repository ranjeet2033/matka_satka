@extends('matka.layout')

@section('title', 'My Profile — Golden Morning Matka')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="gm-container">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;">
        <div class="gm-card">
            <div class="gm-section-header">👤 Account Profile</div>
            <div class="gm-section-body">
                <form method="POST" action="{{ route('ludo.profile.update') }}" style="display:grid;gap:10px;">
                    @csrf
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Full Name</label>
                        <input type="text" name="name" value="{{ $user->name }}" required style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Username</label>
                        <input type="text" value="{{ $user->username }}" disabled style="width:100%;padding:10px;background:#16161d;color:#888;border:1px solid rgba(255,255,255,0.1);border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Phone</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <button type="submit" class="btn-gold" style="justify-content:center;padding:10px;">Save Profile →</button>
                </form>
            </div>
        </div>

        <div class="gm-card">
            <div class="gm-section-header">🔒 Change Password</div>
            <div class="gm-section-body">
                <form method="POST" action="{{ route('ludo.profile.password') }}" style="display:grid;gap:10px;">
                    @csrf
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Current Password</label>
                        <input type="password" name="current_password" required style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">New Password</label>
                        <input type="password" name="password" required style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Confirm New Password</label>
                        <input type="password" name="password_confirmation" required style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <button type="submit" class="btn-outline-gold" style="justify-content:center;padding:10px;">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
