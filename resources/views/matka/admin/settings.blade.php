@extends('matka.admin.layout')

@section('title', 'Admin Settings & Password — Golden Morning')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">
    <!-- 1. Admin Profile & Password Change -->
    <div class="card">
        <div class="card-title"><span><i class="fa-solid fa-key"></i> Admin Profile &amp; Change Password</span></div>
        <form method="POST" action="{{ url('/admin/matka/settings/password') }}" style="display:grid;gap:10px;">
            @csrf
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Admin Name</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Admin Email (Read-only)</label>
                <input type="email" value="{{ $admin->email }}" disabled style="width:100%;opacity:0.7;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Current Password</label>
                <input type="password" name="current_password" required placeholder="Enter current password" style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">New Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Min 6 characters" style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Confirm New Password</label>
                <input type="password" name="password_confirmation" required minlength="6" placeholder="Repeat new password" style="width:100%;">
            </div>
            <button type="submit" class="btn" style="justify-content:center;padding:10px;">
                <i class="fa-solid fa-shield-halved"></i> Update Admin Password
            </button>
        </form>
    </div>

    <!-- 2. Payment & UPI Settings -->
    <div class="card">
        <div class="card-title"><span><i class="fa-solid fa-indian-rupee-sign"></i> Payment &amp; UPI Settings</span></div>
        <form method="POST" action="{{ url('/admin/matka/payment-settings') }}" style="display:grid;gap:10px;">
            @csrf
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Merchant UPI ID</label>
                <input type="text" name="upi_id" value="{{ $paymentSettings['upi_id'] }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Merchant Name</label>
                <input type="text" name="upi_name" value="{{ $paymentSettings['upi_name'] }}" required style="width:100%;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                <div>
                    <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Min Deposit (₹)</label>
                    <input type="number" name="upi_min_deposit" value="{{ $paymentSettings['upi_min_deposit'] }}" required style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Max Deposit (₹)</label>
                    <input type="number" name="upi_max_deposit" value="{{ $paymentSettings['upi_max_deposit'] }}" required style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Min Withdraw (₹)</label>
                    <input type="number" name="min_withdrawal_amount" value="{{ $paymentSettings['min_withdrawal_amount'] }}" required style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Max Withdraw (₹)</label>
                    <input type="number" name="max_withdrawal_amount" value="{{ $paymentSettings['max_withdrawal_amount'] }}" required style="width:100%;">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#f8d866;margin-bottom:4px;">New Signup Welcome Bonus (₹) — set 0 to disable</label>
                <input type="number" name="welcome_bonus_points" min="0" max="100000" value="{{ $paymentSettings['welcome_bonus_points'] ?? 100 }}" required style="width:100%;">
            </div>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#86efac;">
                <input type="checkbox" name="upi_deposits_enabled" value="1" @checked($paymentSettings['upi_deposits_enabled'])> Enable UPI Deposits
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#f8d866;">
                <input type="checkbox" name="betting_time_lock" value="1" @checked($paymentSettings['betting_time_lock'] ?? false)> Enforce Market Open/Close Betting Time Lock
            </label>
            <button type="submit" class="btn" style="justify-content:center;padding:10px;">Save Payment Settings</button>
        </form>
    </div>
</div>

<!-- 3. Site Branding, Logo & Social Media -->
<div class="card">
    <div class="card-title"><span><i class="fa-solid fa-sliders"></i> Site Branding, Logo &amp; Social Media</span></div>
    <form method="POST" action="{{ url('/admin/matka/tips/site-settings') }}" enctype="multipart/form-data" style="display:grid;gap:10px;">
        @csrf
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;">
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Site Name</label>
                <input type="text" name="site_name" value="{{ $siteCfg['site_name'] ?? 'GOLDEN MORNING' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Hero Left Word</label>
                <input type="text" name="hero_word_left" value="{{ $siteCfg['hero_word_left'] ?? 'GOLDEN' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Hero Right Word</label>
                <input type="text" name="hero_word_right" value="{{ $siteCfg['hero_word_right'] ?? 'MORNING' }}" required style="width:100%;">
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            @if(!empty($siteCfg['logo_url']))
                <img src="{{ asset($siteCfg['logo_url']) }}" alt="Site Logo" style="width:52px;height:52px;object-fit:cover;border-radius:10px;border:1px solid var(--gold-2);">
            @endif
            <div style="flex:1;">
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Upload Brand Logo (PNG/JPG/WEBP/SVG)</label>
                <input type="file" name="logo" accept="image/*" style="width:100%;">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px;">
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">WhatsApp URL</label>
                <input type="url" name="whatsapp_url" value="{{ $siteCfg['whatsapp_url'] ?? 'https://wa.me/919999999999' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Telegram URL</label>
                <input type="url" name="telegram_url" value="{{ $siteCfg['telegram_url'] ?? 'https://t.me/goldenmorningmatka' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Instagram URL</label>
                <input type="url" name="instagram_url" value="{{ $siteCfg['instagram_url'] ?? '' }}" placeholder="https://instagram.com/..." style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">YouTube URL</label>
                <input type="url" name="youtube_url" value="{{ $siteCfg['youtube_url'] ?? '' }}" placeholder="https://youtube.com/..." style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Facebook URL</label>
                <input type="url" name="facebook_url" value="{{ $siteCfg['facebook_url'] ?? '' }}" placeholder="https://facebook.com/..." style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Support Email</label>
                <input type="email" name="support_email" value="{{ $siteCfg['support_email'] ?? 'support@goldenmorning.in' }}" required style="width:100%;">
            </div>
        </div>

        <div>
            <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Notice Board Text</label>
            <input type="text" name="notice_text" value="{{ $siteCfg['notice_text'] ?? '' }}" required style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Footer Disclaimer Text</label>
            <input type="text" name="footer_text" value="{{ $siteCfg['footer_text'] ?? '' }}" style="width:100%;">
        </div>

        <button type="submit" class="btn" style="justify-content:center;padding:11px;">Save Branding &amp; Social Media Settings</button>
    </form>
</div>

<!-- 4. External Free Matka & Satta King API (api.matkasoftware.com) -->
<div class="card">
    <div class="card-title">
        <span>🌐 External Markets API (MatkaSoftware.com — 170+ Matka &amp; 100+ Satta King)</span>
        <a href="https://api.matkasoftware.com/register" target="_blank" rel="noopener" class="btn-outline" style="font-size:11.5px;">Get Free API Key ↗</a>
    </div>
    <p style="font-size:12.5px;color:#bbb;margin-bottom:10px;">
        Paste your free <code>X-API-Key</code> from <strong>api.matkasoftware.com</strong> to display all 170+ Matka &amp; 100+ Satta King live results on your homepage (cached 45 mins to stay within the 50 req/day free tier).
    </p>
    <form method="POST" action="{{ url('/admin/matka/settings/external-api') }}" style="display:grid;gap:10px;">
        @csrf
        <div>
            <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">MatkaSoftware API Key (<code>X-API-Key</code>)</label>
            <input type="text" name="matka_api_key" value="{{ $externalApi['api_key'] ?? '' }}" placeholder="mk_live_..." style="width:100%;">
        </div>
        <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#86efac;">
            <input type="checkbox" name="matka_api_enabled" value="1" @checked($externalApi['enabled'] ?? true)> Show External Markets Board on Homepage
        </label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <button type="submit" class="btn">Save API Key</button>
            <button type="submit" formaction="{{ url('/admin/matka/settings/external-api/sync') }}" class="btn-green">Sync / Test API Now</button>
        </div>
    </form>
</div>

<!-- 5. SattaAPI.com Live Auto-Result Sync (1-Minute Cron) -->
<div class="card">
    <div class="card-title">
        <span>⚡ SattaAPI.com Live Result Sync (1-Min Auto Sync)</span>
        <span class="badge badge-green">Active Subscription</span>
    </div>
    <p style="font-size:12.5px;color:#bbb;margin-bottom:10px;">
        Automatically syncs matching markets into <code>matka_markets</code>, updates Jodi/Panel charts without duplicates, and settles bets.
        1-Min Cron URL: <code>{{ url('/api/matka/satta-api-cron') }}</code>
    </p>
    <form method="POST" action="{{ url('/admin/matka/settings/satta-api') }}" style="display:grid;gap:10px;">
        @csrf
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px;">
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Registered Domain (Exact)</label>
                <input type="text" name="satta_api_domain" value="{{ $sattaApiCfg['domain'] ?? 'goldenmorningresult.in' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">API Endpoint URL</label>
                <input type="url" name="satta_api_url" value="{{ $sattaApiCfg['url'] ?? 'https://sattaapi.com/wp-json/satta/v1/results' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">API Key</label>
                <input type="text" name="satta_api_key" value="{{ $sattaApiCfg['api_key'] ?? '' }}" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:#ccc;margin-bottom:4px;">Domain Key</label>
                <input type="text" name="satta_api_domain_key" value="{{ $sattaApiCfg['domain_key'] ?? '' }}" required style="width:100%;">
            </div>
        </div>
        <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#86efac;">
            <input type="checkbox" name="satta_api_enabled" value="1" @checked($sattaApiCfg['enabled'] ?? true)> Enable SattaAPI.com 1-Min Auto Sync &amp; Homepage Live Board
        </label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <button type="submit" class="btn">Save &amp; Sync SattaAPI</button>
            <button type="submit" formaction="{{ url('/admin/matka/settings/satta-api/sync') }}" class="btn-green">Sync SattaAPI Now</button>
        </div>
    </form>
</div>
@endsection
