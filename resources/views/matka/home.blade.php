@extends('matka.layout')

@section('title', 'GOLDEN MORNING — Live Matka Results, Jodi & Panel Charts')
@section('meta_description', 'Get fastest Live Matka Results for Golden Morning, Golden Night, Kalyan, Main Bazar, Milan Day/Night, Sridevi, Disawar, Gali & Starline with 1-Year Jodi and Panel Charts.')
@section('meta_keywords', 'Golden Morning, Golden Night, Satta Matka, Kalyan Matka, Main Bazar, Live Matka Result, Jodi Chart, Panel Chart, Satta King, Disawar, Gali, Guessing Forum')
@section('canonical', url('/'))

@push('schema')
@if(isset($faqs) && $faqs->isNotEmpty())
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq->title,
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $faq->payload['answer'] ?? '',
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif
@endpush

@push('styles')
<style>
    /* Hero Banner — Luxury Black & Gold Crest */
    .gm-hero {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 50% 24%, rgba(248, 216, 102, 0.22) 0%, rgba(12, 12, 16, 0.92) 56%, #060608 100%);
        border-bottom: 1.5px solid var(--gold-2);
        padding: 28px 16px 24px;
        text-align: center;
    }
    .gm-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(248, 216, 102, 0.14) 1px, transparent 1px);
        background-size: 18px 18px;
        mask-image: linear-gradient(to bottom, rgba(0,0,0,0.85), transparent 85%);
        pointer-events: none;
    }
    .gm-hero-ray-left, .gm-hero-ray-right {
        position: absolute;
        top: -40px;
        width: 220px;
        height: 260px;
        background: linear-gradient(135deg, rgba(248, 216, 102, 0.28), transparent 70%);
        filter: blur(8px);
        pointer-events: none;
    }
    .gm-hero-ray-left { left: -60px; transform: rotate(24deg); }
    .gm-hero-ray-right { right: -60px; transform: rotate(-24deg); background: linear-gradient(225deg, rgba(248, 216, 102, 0.28), transparent 70%); }

    .gm-hero-inner { position: relative; z-index: 2; max-width: 1120px; margin: 0 auto; }

    .gm-hero-crest {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        flex-wrap: nowrap;
        margin-bottom: 14px;
    }
    .gm-word-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        min-width: 0;
    }
    .gm-crown-mini { font-size: 15px; filter: drop-shadow(0 0 6px rgba(248,216,102,0.7)); }
    .gm-hero-word {
        font-family: 'Cinzel', serif;
        font-size: clamp(1.25rem, 2.7vw, 2.25rem);
        font-weight: 800;
        letter-spacing: 0.08em;
        white-space: nowrap;
        background: linear-gradient(180deg, #fff9d6 0%, #f8d866 42%, #c99a24 78%, #8f6b14 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 3px 14px rgba(212, 175, 55, 0.35));
    }
    .gm-emblem {
        width: 96px;
        height: 96px;
        border-radius: 20px;
        border: 2px solid var(--gold-1);
        background: radial-gradient(circle at 30% 25%, #2b210b, #09090c 80%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 32px rgba(212, 175, 55, 0.42), inset 0 0 14px rgba(248, 216, 102, 0.2);
    }
    .gm-trust-strip {
        display: inline-flex;
        gap: 16px;
        padding: 6px 20px;
        border-radius: 999px;
        background: rgba(16, 16, 22, 0.85);
        border: 1px solid rgba(212, 175, 55, 0.38);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.1em;
        box-shadow: 0 4px 16px rgba(0,0,0,0.5);
    }

    /* Install App Card */
    .gm-install-box {
        max-width: 640px;
        margin: 18px auto 0;
        background: linear-gradient(180deg, rgba(20, 20, 26, 0.96), rgba(11, 11, 15, 0.98));
        border: 1px solid var(--border-gold);
        border-radius: 16px;
        padding: 18px 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.55);
    }
    .gm-install-pill {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: linear-gradient(90deg, #fff1a8, #f8d866, #d4af37);
        color: #111;
        padding: 8px 10px 8px 18px;
        border-radius: 999px;
        font-weight: 800;
        font-size: 14px;
        margin: 12px auto;
        box-shadow: 0 6px 22px rgba(212, 175, 55, 0.42);
    }

    /* Gold Updates Bar */
    .gm-updates-bar {
        background: linear-gradient(90deg, #b88b1e, #f4cf58, #b88b1e);
        color: #111;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-family: 'Cinzel', serif;
        font-weight: 800;
        font-size: 1.05rem;
    }
    .delhi-jump-pill {
        background: #14361d;
        color: #86efac !important;
        border: 1px solid #22c55e;
        padding: 4px 12px;
        border-radius: 999px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
    }

    /* Live Ticker */
    .live-banner {
        background: linear-gradient(135deg, #1b1107, #2b1a07);
        border: 2px solid var(--gold-1);
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        margin-bottom: 18px;
    }
    .live-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        background: #ef4444;
        border-radius: 50%;
        margin-right: 6px;
        animation: pulse 1.2s infinite;
    }
    @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.25; } }

    /* Market Cards — dpb-online style (Jodi Left | Result Center | Panel Right) */
    .market-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 10px;
    }
    .market-card {
        background: #16161d;
        border: 1px solid rgba(212, 175, 55, 0.32);
        border-radius: 10px;
        padding: 12px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        transition: border-color 0.15s ease;
    }
    .market-card.highlighted {
        background: linear-gradient(180deg, rgba(212, 175, 55, 0.18), #16161d);
        border: 1.5px solid var(--gold-1);
    }
    .market-side-btn {
        background: linear-gradient(135deg, #f8d866, #c99a24);
        color: #111 !important;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(212, 175, 55, 0.25);
    }
    .market-center {
        flex: 1;
        min-width: 0;
        text-align: center;
    }
    .market-name {
        font-family: 'Cinzel', serif;
        font-weight: 800;
        font-size: 0.96rem;
        color: var(--gold-1);
        margin-bottom: 2px;
    }
    .market-result {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: #ffffff;
        margin: 4px 0;
    }
    .market-result.is-loading {
        color: #f8d866;
        animation: pulse 1.1s infinite;
    }
    .market-time {
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 5px;
    }
    .market-play-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 700;
        color: #86efac !important;
        border: 1px solid rgba(34, 197, 94, 0.4);
        padding: 2px 9px;
        border-radius: 999px;
        text-decoration: none !important;
    }
    .schedule-badge {
        font-size: 11px;
        background: rgba(212, 175, 55, 0.14);
        color: var(--gold-1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 600;
    }

    /* Lucky Numbers & Marquee */
    .golden-ank-row {
        display: flex;
        justify-content: center;
        gap: 14px;
        margin-top: 8px;
    }
    .ank-ball {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: linear-gradient(145deg, #f8d866, #b88b1e);
        color: #111;
        font-weight: 800;
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.35);
    }
    .final-ank-marquee {
        display: flex;
        gap: 18px;
        overflow-x: auto;
        padding: 10px 4px;
        white-space: nowrap;
        scrollbar-width: thin;
    }
    .final-ank-pill {
        background: #1a1a22;
        border: 1px solid var(--border-gold);
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    /* Load Bars */
    .load-bar-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }
    .load-bar-track {
        flex: 1;
        height: 16px;
        background: #1f1f28;
        border-radius: 999px;
        overflow: hidden;
    }
    .load-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #b88b1e, #f8d866);
        border-radius: 999px;
        transition: width 0.35s ease;
    }

    /* Tables & Pills */
    .gm-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .gm-table th, .gm-table td {
        border: 1px solid rgba(212, 175, 55, 0.24);
        padding: 8px 10px;
        text-align: center;
    }
    .gm-table th { background: rgba(212, 175, 55, 0.16); color: var(--gold-1); font-weight: 700; }
    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #1a1a22;
        border: 1px solid rgba(212, 175, 55, 0.28);
        padding: 4px 10px;
        border-radius: 8px;
        margin: 3px;
        font-size: 13px;
        font-weight: 700;
    }
    .stat-badge {
        background: #dc2626;
        color: #fff;
        font-size: 11px;
        padding: 1px 6px;
        border-radius: 999px;
    }
    .faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 10px 0;
    }
    .faq-q {
        width: 100%;
        background: none;
        border: none;
        color: var(--gold-1);
        font-weight: 700;
        font-size: 14px;
        text-align: left;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .faq-a { display: none; padding-top: 8px; color: var(--text-muted); font-size: 13px; }
    .faq-item.open .faq-a { display: block; }

    @media (max-width: 768px) {
        .gm-hero { padding: 16px 10px 16px; }
        .gm-hero-crest { flex-direction: column; gap: 8px; }
        .gm-hero-word { font-size: 1.35rem; letter-spacing: 0.08em; }
        .gm-emblem { width: 72px; height: 72px; border-radius: 14px; }
        .gm-emblem span:first-child { font-size: 18px !important; }
        .gm-trust-strip { gap: 10px; padding: 5px 12px; font-size: 11px; }
        .gm-install-box { padding: 14px 10px; }
        .gm-install-pill {
            display: flex; width: 100%; padding: 6px 8px 6px 14px; font-size: 12.5px; gap: 8px;
        }
        .gm-updates-bar {
            flex-direction: column; gap: 6px; padding: 8px 10px; font-size: 0.9rem; text-align: center;
        }
        .gm-updates-bar > span:first-child { display: none; }
        .market-grid { grid-template-columns: 1fr; gap: 10px; }
        .market-result { font-size: 1.2rem; }
        .ank-ball { width: 40px; height: 40px; font-size: 1.1rem; }
        .live-banner { padding: 12px 10px; }
        #liveMarketValue { font-size: 1.5rem !important; }
    }
</style>
@endpush

@section('content')

<!-- 1. Golden Morning Hero Banner -->
<section class="gm-hero">
    <div class="gm-hero-ray-left"></div>
    <div class="gm-hero-ray-right"></div>
    <div class="gm-hero-inner">
        <div class="gm-hero-crest">
            <div class="gm-word-wrap">
                <span class="gm-crown-mini"><i class="fa-solid fa-crown" style="color:#f8d866;"></i></span>
                <span class="gm-hero-word">{{ $siteSettings['hero_word_left'] ?? 'GOLDEN MUMBAI' }}</span>
            </div>
            <div class="gm-emblem">
                @if(!empty($siteSettings['logo_url']))
                    <img src="{{ asset($siteSettings['logo_url']) }}" alt="{{ $siteSettings['site_name'] ?? 'Golden Mumbai Morning' }}" style="width:78px;height:78px;border-radius:14px;object-fit:cover;">
                @else
                    <i class="fa-solid fa-trophy" style="font-size:28px;color:#f8d866;margin-bottom:4px;filter:drop-shadow(0 0 8px rgba(248,216,102,0.65));"></i>
                    <span class="font-display" style="font-size:10.5px;font-weight:800;color:var(--gold-1);line-height:1.15;letter-spacing:0.06em;">{{ $siteSettings['hero_word_left'] ?? 'GOLDEN MUMBAI' }}<br>{{ $siteSettings['hero_word_right'] ?? 'MORNING' }}</span>
                @endif
            </div>
            <div class="gm-word-wrap">
                <span class="gm-crown-mini"><i class="fa-solid fa-crown" style="color:#f8d866;"></i></span>
                <span class="gm-hero-word">{{ $siteSettings['hero_word_right'] ?? 'MORNING' }}</span>
            </div>
        </div>

        <div class="gm-trust-strip">
            <span><i class="fa-solid fa-bolt" style="color:#f8d866;"></i> FAST</span>
            <span style="color:var(--gold-2);">|</span>
            <span><i class="fa-solid fa-shield-halved" style="color:#60a5fa;"></i> FAIR</span>
            <span style="color:var(--gold-2);">|</span>
            <span><i class="fa-solid fa-circle-check" style="color:#4ade80;"></i> TRUSTED</span>
        </div>
    </div>
</section>

<!-- Latest Golden Result Updates Bar -->
<div class="gm-updates-bar">
    <span style="opacity:0;">spacer</span>
    <span data-en="Latest {{ ucwords(strtolower($siteSettings['site_name'] ?? 'Golden Mumbai Morning')) }} Result Updates" data-hi="{{ ucwords(strtolower($siteSettings['site_name'] ?? 'गोल्डन मुंबई मॉर्निंग')) }} लाइव रिजल्ट अपडेट्स">Latest {{ ucwords(strtolower($siteSettings['site_name'] ?? 'Golden Mumbai Morning')) }} Result Updates</span>
    <a href="#delhi-market" class="delhi-jump-pill">● DELHI MARKET ↗</a>
</div>

<div class="gm-container">

    <!-- 2. Today Lucky Number (Golden Ank + Final Ank) -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Today Lucky Number ({{ date('d/m/y D') }})" data-hi="आज का लकी नंबर ({{ date('d/m/y D') }})">
            Today Lucky Number ({{ date('d/m/y D') }})
        </div>
        <div class="gm-section-body" style="text-align:center;">
            <div style="font-size:13px;font-weight:700;color:var(--gold-1);">✨ GOLDEN ANK</div>
            <div class="golden-ank-row">
                @foreach($goldenAnk as $digit)
                    <div class="ank-ball">{{ $digit }}</div>
                @endforeach
            </div>

            <div style="font-size:13px;font-weight:700;color:var(--gold-1);margin-top:16px;">🎯 FINAL ANK</div>
            <div class="final-ank-marquee">
                @foreach($mumbaiMarkets as $mm)
                    @if($mm->final_ank !== null)
                        <div class="final-ank-pill">
                            {{ $mm->name }} - <span style="color:var(--gold-1);">{{ $mm->final_ank }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- 3. Live Matka Results (2-3 Active Markets like dpb-online.com) -->
    @if($liveMarkets->isNotEmpty())
    <div class="gm-card">
        <div class="gm-section-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <span><span class="live-dot"></span> Live Matka Results ({{ $liveMarkets->count() }} Active)</span>
            <span style="font-family:'Inter',sans-serif;font-size:11.5px;background:#111;color:#86efac;padding:3px 10px;border-radius:999px;">
                ● Last Sync: <span id="liveSyncAge">0s</span>
            </span>
        </div>
        <div class="gm-section-body">
            <div id="liveMarketsList" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:10px;margin-bottom:12px;">
                @foreach($liveMarkets as $lm)
                <div style="background:linear-gradient(135deg,#1b1107,#261808);border:1.5px solid var(--gold-1);border-radius:10px;padding:12px;text-align:center;">
                    <div class="font-display" style="font-size:0.98rem;font-weight:800;color:var(--gold-1);">{{ $lm->name }}</div>
                    <div class="market-result {{ $lm->is_loading ? 'is-loading' : '' }}" style="font-size:1.5rem;margin:4px 0;">
                        {{ $lm->formattedDisplayResult() }}
                    </div>
                    <div style="font-size:11.5px;color:var(--text-muted);">
                        <i class="fa-regular fa-clock"></i> {{ $lm->open_time }} - {{ $lm->close_time }}
                    </div>
                </div>
                @endforeach
            </div>
            <div style="text-align:center;">
                <button type="button" class="btn-gold" onclick="refreshLiveResults(this)" style="padding:7px 20px;font-size:13px;">
                    <i class="fa-solid fa-rotate"></i> Refresh Live Results
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- 4. Notice Board & VIP Membership -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Golden Morning Notice Board & VIP Zone" data-hi="गोल्डन मॉर्निंग नोटिस बोर्ड और VIP ज़ोन">
            Golden Morning Notice Board &amp; VIP Zone
        </div>
        <div class="gm-section-body" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;">
            <div style="background:#181820;padding:12px;border-radius:10px;border:1px solid rgba(212,175,55,0.25);">
                <div style="font-weight:800;color:var(--gold-1);margin-bottom:6px;">💎 Telegram VIP Plans</div>
                <ul style="list-style:none;font-size:13px;color:var(--text-muted);line-height:1.8;">
                    @foreach($vipPlans as $plan)
                        <li>• <strong>{{ $plan['name'] }}:</strong> {{ $plan['price'] }} ({{ $plan['desc'] }})</li>
                    @endforeach
                </ul>
                <a href="{{ url('/membership') }}" class="btn-gold" style="margin-top:8px;">Join VIP Zone →</a>
            </div>
            <div style="background:#181820;padding:12px;border-radius:10px;border:1px solid rgba(212,175,55,0.25);">
                <div style="font-weight:800;color:var(--gold-1);margin-bottom:6px;">📢 Business &amp; Free Channels</div>
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:10px;">
                    {{ $siteSettings['notice_text'] ?? 'अपनी साइट या मार्केट का रिज़ल्ट पब्लिश करवाने के लिए एडमिन से संपर्क करें।' }}
                </p>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="{{ url('/contact') }}" class="btn-outline-gold">📞 Contact Admin</a>
                    <a href="{{ url('/forum/satta-matka-guessing-forum') }}" class="btn-gold">💬 Guessing Forum</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Week Ka Raja & Week Ka Rajkumar -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-bottom:18px;">
        @if($weekRaja)
        <div class="gm-card" style="margin-bottom:0;">
            <div class="gm-section-header">👑 {{ $weekRaja->title }}</div>
            <div class="gm-section-body" style="text-align:center;">
                <div style="font-size:1.3rem;font-weight:800;color:var(--gold-1);">
                    {{ implode(' • ', $weekRaja->payload['jodis'] ?? []) }}
                </div>
                <div style="font-size:14px;margin-top:6px;">
                    Single Ank: <strong style="color:#fff;">{{ $weekRaja->payload['ank'] ?? '-' }}</strong>
                    &nbsp;|&nbsp;
                    Patti: <strong style="color:var(--gold-1);">{{ implode(' / ', $weekRaja->payload['pattis'] ?? []) }}</strong>
                </div>
            </div>
        </div>
        @endif

        @if($weekRajkumar)
        <div class="gm-card" style="margin-bottom:0;">
            <div class="gm-section-header">🌟 {{ $weekRajkumar->title }}</div>
            <div class="gm-section-body" style="text-align:center;">
                <div style="font-size:1.3rem;font-weight:800;color:var(--gold-1);">
                    {{ implode(' • ', $weekRajkumar->payload['jodis'] ?? []) }}
                </div>
                <div style="font-size:14px;margin-top:6px;">
                    Single Ank: <strong style="color:#fff;">{{ $weekRajkumar->payload['ank'] ?? '-' }}</strong>
                    &nbsp;|&nbsp;
                    Patti: <strong style="color:var(--gold-1);">{{ implode(' / ', $weekRajkumar->payload['pattis'] ?? []) }}</strong>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- 6. Interactive Live Number Load -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Live Number Load (0 - 9)" data-hi="लाइव नंबर लोड (0 - 9)">
            Live Number Load (0 - 9)
        </div>
        <div class="gm-section-body">
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px;">
                <select id="loadMarketSelect" onchange="fetchNumberLoad()" style="flex:1;min-width:180px;padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    @foreach($mumbaiMarkets as $mm)
                        <option value="{{ $mm->id }}" @selected($defaultLoadMarket && $defaultLoadMarket->id === $mm->id)>{{ $mm->name }}</option>
                    @endforeach
                </select>
                <select id="loadSessionSelect" onchange="fetchNumberLoad()" style="padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    <option value="open">Open</option>
                    <option value="close">Close</option>
                </select>
            </div>
            <div id="numberLoadContainer">
                @foreach($initialLoad as $item)
                <div class="load-bar-row">
                    <span style="width:26px;font-weight:800;color:var(--gold-1);">{{ $item['digit'] }}</span>
                    <div class="load-bar-track">
                        <div class="load-bar-fill" style="width:{{ min(100, $item['percent'] * 3) }}%;"></div>
                    </div>
                    <span style="width:52px;text-align:right;font-size:12px;font-weight:700;">{{ $item['percent'] }}%</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 7. Mumbai Side Matka Results -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Mumbai Side Live Matka Results" data-hi="मुंबई साइड लाइव मटका रिज़ल्ट">
            Mumbai Side Live Matka Results
        </div>
        <div class="gm-section-body">
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;align-items:center;">
                <input type="text" id="marketSearchInput" oninput="filterMarkets()" placeholder="🔍 Search market (e.g. Kalyan, Golden, Milan)..." style="flex:1;min-width:200px;padding:9px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                <div id="marketFilterBtns" style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button type="button" class="btn-gold m-filter-btn" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('all', this)">All</button>
                    <button type="button" class="btn-outline-gold m-filter-btn" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('highlighted', this)"><i class="fa-solid fa-star"></i> Top</button>
                    <button type="button" class="btn-outline-gold m-filter-btn" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('Daily', this)">Daily</button>
                    <button type="button" class="btn-outline-gold m-filter-btn" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('Mon-Sat', this)">Mon-Sat</button>
                    <button type="button" class="btn-outline-gold m-filter-btn" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('Mon-Fri', this)">Mon-Fri</button>
                </div>
            </div>
            <div id="noMarketsMsg" style="display:none;text-align:center;padding:18px;color:var(--text-muted);font-size:13px;">
                No Mumbai markets match your search or filter.
            </div>
            <div class="market-grid" id="mumbaiMarketGrid">
                @foreach($mumbaiMarkets as $market)
                <div class="market-card {{ $market->is_highlighted ? 'highlighted' : '' }}"
                     data-name="{{ strtolower($market->name) }}"
                     data-schedule="{{ $market->schedule }}"
                     data-highlighted="{{ $market->is_highlighted ? '1' : '0' }}">
                    <a href="{{ $market->jodiChartUrl() }}" class="market-side-btn">Jodi</a>
                    <div class="market-center">
                        <div class="market-name">{{ $market->name }}</div>
                        <div class="market-result {{ $market->is_loading ? 'is-loading' : '' }}" id="market-val-{{ $market->id }}">
                            {{ $market->formattedDisplayResult() }}
                        </div>
                        <div class="market-time">
                            <i class="fa-regular fa-clock"></i> {{ $market->open_time }} - {{ $market->close_time }}
                            &nbsp;<span class="schedule-badge">{{ $market->schedule }}</span>
                            @php $mStatus = $market->bettingStatus(); @endphp
                            &nbsp;<span class="schedule-badge" style="border-color:{{ $mStatus['label'] === 'OPEN' ? '#22c55e' : ($mStatus['label'] === 'CLOSE ONLY' ? '#f59e0b' : '#ef4444') }};color:{{ $mStatus['label'] === 'OPEN' ? '#86efac' : ($mStatus['label'] === 'CLOSE ONLY' ? '#fde68a' : '#fca5a5') }};">{{ $mStatus['label'] }}</span>
                        </div>
                        <a href="{{ url('/play?market=' . $market->slug) }}" class="market-play-link"><i class="fa-solid fa-play"></i> Play</a>
                    </div>
                    <a href="{{ $market->panelChartUrl() }}" class="market-side-btn">Panel</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 8. Delhi Side Results -->
    <div class="gm-card" id="delhi-market">
        <div class="gm-section-header" data-en="Delhi Side Satta Results" data-hi="दिल्ली साइड सट्टा रिज़ल्ट">
            Delhi Side Satta Results
        </div>
        <div class="gm-section-body">
            <div class="market-grid">
                @foreach($delhiMarkets as $dm)
                <div class="market-card {{ $dm->is_highlighted ? 'highlighted' : '' }}">
                    <a href="{{ $dm->jodiChartUrl() }}" class="market-side-btn">Jodi</a>
                    <div class="market-center">
                        <div class="market-name">{{ $dm->name }}</div>
                        <div class="market-result {{ $dm->is_loading ? 'is-loading' : '' }}" id="market-val-{{ $dm->id }}">
                            @if($dm->is_loading)
                                Loading...
                            @else
                                { {{ $dm->prev_jodi ?? '--' }} } &nbsp; [ <span style="color:var(--gold-1);">{{ $dm->current_jodi ?? '--' }}</span> ]
                            @endif
                        </div>
                        <div class="market-time">
                            <i class="fa-regular fa-clock"></i> {{ $dm->open_time }} &nbsp; <span class="schedule-badge">{{ $dm->schedule }}</span>
                        </div>
                        <a href="{{ url('/play?market=' . $dm->slug) }}" class="market-play-link"><i class="fa-solid fa-play"></i> Play</a>
                    </div>
                    <a href="{{ $dm->panelChartUrl() }}" class="market-side-btn">Panel</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 9. Star Line Results -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Star Line Hourly Results" data-hi="स्टार लाइन हर घंटे के रिज़ल्ट">
            Star Line Hourly Results
        </div>
        <div class="gm-section-body" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:14px;">
            @foreach($starlineMarkets as $sm)
            <div style="background:#16161d;border:1px solid var(--border-gold);border-radius:10px;padding:12px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:8px;">
                    <div>
                        <span class="market-name">{{ $sm->name }}</span>
                        <span id="starline-loading-{{ $sm->id }}" class="market-result is-loading" style="font-size:11px;margin-left:6px;display:{{ $sm->is_loading ? 'inline-block' : 'none' }};">Loading...</span>
                    </div>
                    <a href="{{ $sm->chartUrl() }}" class="btn-gold" style="padding:4px 10px;font-size:12px;">📊 Chart</a>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;">
                    @foreach(($starlineSlots[$sm->id] ?? collect()) as $slot)
                    <div style="background:#1e1e28;padding:6px;border-radius:6px;text-align:center;font-size:12px;">
                        <div style="color:var(--text-muted);font-size:10px;">{{ $slot->slot_label }}</div>
                        <div style="font-weight:800;color:var(--gold-1);">{{ $slot->open_patti }}-{{ $slot->open_ank }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 9b. External Live Markets (SattaAPI.com + MatkaSoftware API) -->
    @php
        $hasSattaApi = !empty($sattaApiBoard['ok']) && !empty($sattaApiBoard['data']);
        $boardMatkaRows = $hasSattaApi ? $sattaApiBoard['data'] : ($extMatka['data'] ?? []);
        $boardUpdated = $hasSattaApi ? ($sattaApiBoard['fetched_at'] ?? 'Live') : ($extMatka['fetched_at'] ?? ($extSattaKing['fetched_at'] ?? 'Live'));
    @endphp
    @if(!empty($boardMatkaRows) || !empty($extSattaKing['ok']))
    <div class="gm-card" id="external-markets-board">
        <div class="gm-section-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <span>🌐 All Markets Live Board (Matka &amp; Satta King)</span>
            <span style="font-size:11px;font-weight:600;background:#111;color:#86efac;padding:3px 10px;border-radius:999px;">
                Updated: {{ $boardUpdated }}
            </span>
        </div>
        <div class="gm-section-body">
            <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <div style="display:flex;gap:6px;">
                    <button type="button" class="btn-gold ext-tab-btn" onclick="switchExtTab('matka', this)" style="padding:6px 14px;font-size:12px;">
                        Matka Markets ({{ count($boardMatkaRows) }})
                    </button>
                    @if(!empty($extSattaKing['data']))
                    <button type="button" class="btn-outline-gold ext-tab-btn" onclick="switchExtTab('sattaking', this)" style="padding:6px 14px;font-size:12px;">
                        Satta King ({{ count($extSattaKing['data'] ?? []) }})
                    </button>
                    @endif
                </div>
                <input type="text" id="extSearchInput" oninput="filterExtMarkets()" placeholder="🔍 Search any external market..." style="flex:1;min-width:200px;max-width:320px;padding:7px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;font-size:12.5px;">
            </div>

            <div id="extTabMatka" class="market-grid" style="max-height:460px;overflow-y:auto;padding-right:4px;">
                @foreach($boardMatkaRows as $em)
                @php
                    $mName = $em['name'] ?? $em['market'] ?? '';
                    $mResult = $em['result'] ?? '';
                    if ($mResult === '' && (!empty($em['open']) || !empty($em['jodi']) || !empty($em['close']))) {
                        $mResult = ($em['open'] ?: '***') . '-' . ($em['jodi'] ?: '**') . '-' . ($em['close'] ?: '***');
                    }
                @endphp
                <div class="market-card ext-market-item" data-ext-name="{{ strtolower($mName) }}">
                    <div class="market-center" style="width:100%;">
                        <div class="market-name">{{ strtoupper($mName) }}</div>
                        <div class="market-result" style="font-size:1.15rem;">
                            @if(!empty($mResult))
                                {{ $mResult }}
                            @elseif(($em['status'] ?? '') === 'holiday')
                                HOLIDAY
                            @elseif(!empty($em['waiting_for']))
                                Loading ({{ strtoupper($em['waiting_for']) }})...
                            @else
                                ***-**-***
                            @endif
                        </div>
                        <div class="market-time">
                            <i class="fa-regular fa-clock"></i> {{ $em['open_time'] ?? '-' }} - {{ $em['close_time'] ?? '-' }}
                            @if(!empty($em['status']))
                                &nbsp;<span class="schedule-badge">{{ strtoupper($em['status']) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div id="extTabSattaKing" class="market-grid" style="display:none;max-height:460px;overflow-y:auto;padding-right:4px;">
                @foreach(($extSattaKing['data'] ?? []) as $sk)
                <div class="market-card ext-market-item" data-ext-name="{{ strtolower($sk['game'] ?? '') }}">
                    <div class="market-center" style="width:100%;">
                        <div class="market-name">{{ strtoupper($sk['game'] ?? '') }}</div>
                        <div class="market-result" style="font-size:1.15rem;">
                            { {{ $sk['yesterday'] ?? '--' }} } &nbsp; [ <span style="color:var(--gold-1);">{{ $sk['result'] ?? (($sk['status'] ?? '') === 'waiting' ? 'Loading...' : '--') }}</span> ]
                        </div>
                        <div class="market-time">
                            <i class="fa-regular fa-clock"></i> {{ $sk['time'] ?? '-' }}
                            @if(!empty($sk['status']))
                                &nbsp;<span class="schedule-badge">{{ strtoupper($sk['status']) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Install App Box & Action CTAs (After Results) -->
    <div style="text-align:center;margin:18px 0;">
        <div class="gm-install-box" style="margin-top:0;">
            <div style="font-weight:800;color:var(--gold-1);font-size:15.5px;letter-spacing:0.03em;">
                <i class="fa-solid fa-circle" style="color:#22c55e;font-size:10px;vertical-align:middle;"></i> {{ ucwords(strtolower($siteSettings['site_name'] ?? 'Golden Mumbai Morning')) }} App
            </div>
            <p style="font-size:12px;color:var(--text-muted);margin-top:4px;" data-en="1-Tap Install on Phone Home Screen • Instant Fast Results" data-hi="फोन होम स्क्रीन पर 1-टैप में ऐप इनस्टॉल करें • तुरंत फास्ट रिजल्ट्स">
                फोन होम स्क्रीन पर 1-टैप में ऐप इनस्टॉल करें • तुरंत फास्ट रिजल्ट्स
            </p>
            <div class="gm-install-pill">
                <span><i class="fa-solid fa-mobile-screen-button"></i> Add to Home Screen</span>
                <button type="button" class="btn-red" onclick="gmToast('Browser menu (⋮) से Add to Home Screen पर क्लिक करें!')">यहाँ दबाएं <i class="fa-solid fa-arrow-right"></i></button>
            </div>
            <div style="font-size:11.5px;color:var(--text-muted);">
                <i class="fa-solid fa-bolt" style="color:#f8d866;"></i> सुपरफास्ट रिजल्ट &nbsp;•&nbsp; <i class="fa-solid fa-lock" style="color:#4ade80;"></i> 100% सेफ &nbsp;•&nbsp; <i class="fa-solid fa-star" style="color:#60a5fa;"></i> लाइफटाइम फ्री
            </div>
        </div>

        <div style="margin-top:16px;display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
            <a href="{{ url('/play') }}" class="btn-gold" style="padding:11px 24px;font-size:14.5px;border-radius:10px;">
                <i class="fa-solid fa-gamepad"></i> PLAY MATKA NOW <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="{{ url('/membership') }}" class="btn-outline-gold" style="padding:11px 22px;font-size:14px;border-radius:10px;background:rgba(16,16,22,0.85);">
                <i class="fa-solid fa-gem" style="color:#38bdf8;"></i> VIP ZONE &nbsp;<span style="font-weight:500;font-size:12.5px;" data-en="Daily Ank →" data-hi="रोज़ के अंक →">रोज़ के अंक →</span>
            </a>
        </div>
    </div>

    <!-- 10. Leak Prediction -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Today Leak Prediction" data-hi="आज की लीक भविष्यवाणी">
            Today Leak Prediction
        </div>
        <div class="gm-section-body" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
            @foreach($leakPredictions as $lp)
            <div style="background:#16161d;border:1px solid var(--border-gold);border-radius:10px;padding:12px;text-align:center;">
                <div class="market-name">{{ $lp->title }}</div>
                <div style="font-size:13px;margin-top:6px;">
                    Open: <strong style="color:#fff;">{{ $lp->payload['open_ank'] ?? '-' }}</strong> ({{ $lp->payload['open_patti'] ?? '***' }})
                </div>
                <div style="font-size:13px;margin-top:4px;">
                    Close: <strong style="color:#fff;">{{ $lp->payload['close_ank'] ?? '-' }}</strong> ({{ $lp->payload['close_patti'] ?? '***' }})
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 11. Guessing Forum Banners -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Guessing Forums" data-hi="गेसिंग फोरम">
            Guessing Forums
        </div>
        <div class="gm-section-body" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;">
            <a href="{{ url('/forum/satta-matka-guessing-forum') }}" class="btn-gold" style="justify-content:center;padding:14px;">💬 Satta Matka Guessing Forum →</a>
            <a href="{{ url('/forum/satta-king-guessing-forum') }}" class="btn-outline-gold" style="justify-content:center;padding:14px;">👑 Satta King Guessing Forum →</a>
            <a href="{{ url('/forum/experts-guessing-forum') }}" class="btn-gold" style="justify-content:center;padding:14px;">🧠 Experts Guessing Forum →</a>
        </div>
    </div>

    <!-- 12. Daily Chart -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Daily Matka Tips Chart ({{ date('d-m-Y l') }})" data-hi="डेली मटका टिप्स चार्ट ({{ date('d-m-Y l') }})">
            Daily Matka Tips Chart ({{ date('d-m-Y l') }})
        </div>
        <div class="gm-section-body" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:12px;">
            @foreach($dailyCharts as $dc)
            <div style="background:#16161d;border:1px solid rgba(212,175,55,0.28);border-radius:10px;padding:12px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-weight:800;color:var(--gold-1);">{{ $dc->title }}</span>
                    @if(!empty($dc->payload['pass_badge']))
                        <span class="stat-badge">🔴 {{ $dc->payload['pass_badge'] }}</span>
                    @endif
                </div>
                <div style="font-size:13px;margin-bottom:4px;"><strong>OTC:</strong> {{ implode(' - ', $dc->payload['otc'] ?? []) }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;"><strong>Patti:</strong> {{ implode(', ', $dc->payload['pattis'] ?? []) }}</div>
                <div style="font-size:12px;color:#fff;"><strong>Jodi:</strong> {{ implode(', ', $dc->payload['jodis'] ?? []) }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 13. Weekly & Monthly Charts -->
    @if($weeklyChart)
    <div class="gm-card">
        <div class="gm-section-header">{{ $weeklyChart->title }}</div>
        <div class="gm-section-body" style="overflow-x:auto;">
            <div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center;margin-bottom:12px;font-size:13px;">
                <span><strong>Weekly Open:</strong> {{ $weeklyChart->payload['weekly_open'] ?? '' }}</span>
                <span><strong>Weekly Close:</strong> {{ $weeklyChart->payload['weekly_close'] ?? '' }}</span>
                <span><strong>Motor:</strong> {{ $weeklyChart->payload['weekly_motor'] ?? '' }}</span>
            </div>
            <table class="gm-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Kalyan</th>
                        <th>Main Bazar / Night</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(($weeklyChart->payload['days'] ?? []) as $row)
                    <tr>
                        <td style="font-weight:700;color:var(--gold-1);">{{ $row['day'] }}</td>
                        <td>{{ $row['kalyan'] }}</td>
                        <td>{{ $row['main'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($monthlyChart)
    <div class="gm-card">
        <div class="gm-section-header">{{ $monthlyChart->title }}</div>
        <div class="gm-section-body" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;">
            @foreach(($monthlyChart->payload['specials'] ?? []) as $sp)
            <div style="background:#16161d;border:1px solid var(--border-gold);border-radius:10px;padding:12px;">
                <div style="font-weight:800;color:var(--gold-1);margin-bottom:6px;">{{ $sp['label'] }}</div>
                <div style="font-size:13px;">Ank: <strong>{{ $sp['ank'] }}</strong></div>
                <div style="font-size:12px;color:var(--text-muted);">Jodi: {{ $sp['jodi'] }}</div>
                <div style="font-size:12px;color:var(--text-muted);">Patti: {{ $sp['patti'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- 14. Favorite & Band Jodi/Pana (Dynamic Switcher) -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Favorite & Band Jodi / Panel" data-hi="फेवरेट और बंद जोड़ी / पैनल">
            Favorite &amp; Band Jodi / Panel
        </div>
        <div class="gm-section-body">
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px;">
                <label style="font-size:13px;font-weight:700;color:var(--gold-1);">Select Market Stats:</label>
                <select id="statsMarketSelect" onchange="fetchMarketStats()" style="flex:1;min-width:200px;padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    @foreach($mumbaiMarkets as $mm)
                        <option value="{{ $mm->id }}" @selected($mm->slug === 'golden-morning')>{{ $mm->name }}</option>
                    @endforeach
                </select>
            </div>
            <div id="dynamicStatsBox">
            @foreach($marketStats as $ms)
            <div style="margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid rgba(255,255,255,0.08);">
                <h3 style="color:var(--gold-1);font-size:15px;margin-bottom:8px;">📊 {{ $ms['market']->name }}</h3>
                <div style="font-size:12px;font-weight:700;color:#86efac;margin-bottom:4px;">Favorite Jodis (Most Frequent):</div>
                <div>
                    @foreach($ms['stats']['fav_jodis'] as $fj)
                        <span class="stat-pill">{{ $fj['value'] }} <span class="stat-badge">{{ $fj['count'] }}</span></span>
                    @endforeach
                </div>
                <div style="font-size:12px;font-weight:700;color:#fca5a5;margin:10px 0 4px;">Band Jodis (Overdue Days):</div>
                <div>
                    @foreach($ms['stats']['band_jodis'] as $bj)
                        <span class="stat-pill">{{ $bj['value'] }} <span class="stat-badge">{{ $bj['days'] }}d</span></span>
                    @endforeach
                </div>
            </div>
            @endforeach
            </div>
        </div>
    </div>

    <!-- 14.5 Satta Matka Jodi Charts & Panel Charts (dpb-online style) -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;margin-bottom:18px;">
        <div class="gm-card" style="margin-bottom:0;">
            <div class="gm-section-header"><i class="fa-solid fa-table-cells"></i> Satta Matka Jodi Charts</div>
            <div class="gm-section-body" style="display:grid;gap:6px;">
                @foreach($mumbaiMarkets->take(12) as $jm)
                    <a href="{{ $jm->jodiChartUrl() }}" style="display:block;text-align:center;padding:7px 10px;background:#16161d;border:1px solid rgba(212,175,55,0.22);border-radius:7px;font-weight:700;font-size:13px;">
                        {{ $jm->name }} Jodi Chart
                    </a>
                @endforeach
            </div>
        </div>
        <div class="gm-card" style="margin-bottom:0;">
            <div class="gm-section-header"><i class="fa-solid fa-table-columns"></i> Satta Matka Panel Charts</div>
            <div class="gm-section-body" style="display:grid;gap:6px;">
                @foreach($mumbaiMarkets->take(12) as $pm)
                    <a href="{{ $pm->panelChartUrl() }}" style="display:block;text-align:center;padding:7px 10px;background:#16161d;border:1px solid rgba(212,175,55,0.22);border-radius:7px;font-weight:700;font-size:13px;">
                        {{ $pm->name }} Panel Chart
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 15. FAQ Accordion -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Golden Morning Matka — FAQ" data-hi="गोल्डन मॉर्निंग मटका — सवाल-जवाब">
            Golden Morning Matka — FAQ
        </div>
        <div class="gm-section-body">
            @foreach($faqs as $faq)
            <div class="faq-item">
                <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                    <span>{{ $faq->payload['question'] ?? $faq->title }}</span><span>+</span>
                </button>
                <div class="faq-a">{{ $faq->payload['answer'] ?? '' }}</div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    async function fetchNumberLoad() {
        const marketId = document.getElementById('loadMarketSelect').value;
        const session = document.getElementById('loadSessionSelect').value;
        const container = document.getElementById('numberLoadContainer');
        try {
            const res = await fetch(`{{ url('/api/matka/number-load') }}?market_id=${marketId}&session=${session}`);
            const data = await res.json();
            if (data.ok && Array.isArray(data.loads)) {
                container.innerHTML = data.loads.map(item => `
                    <div class="load-bar-row">
                        <span style="width:26px;font-weight:800;color:var(--gold-1);">${item.digit}</span>
                        <div class="load-bar-track">
                            <div class="load-bar-fill" style="width:${Math.min(100, item.percent * 3)}%;"></div>
                        </div>
                        <span style="width:52px;text-align:right;font-size:12px;font-weight:700;">${item.percent}%</span>
                    </div>
                `).join('');
            }
        } catch (e) {
            console.error(e);
        }
    }

    let currentMarketFilter = 'all';
    function setMarketFilter(filter, btn) {
        currentMarketFilter = filter;
        document.querySelectorAll('.m-filter-btn').forEach(b => {
            b.classList.remove('btn-gold');
            b.classList.add('btn-outline-gold');
        });
        if (btn) {
            btn.classList.remove('btn-outline-gold');
            btn.classList.add('btn-gold');
        }
        filterMarkets();
    }
    function filterMarkets() {
        const q = (document.getElementById('marketSearchInput')?.value || '').trim().toLowerCase();
        let visibleCount = 0;
        document.querySelectorAll('#mumbaiMarketGrid .market-card').forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const sched = card.getAttribute('data-schedule') || '';
            const isHl = card.getAttribute('data-highlighted') === '1';

            const matchesSearch = !q || name.includes(q);
            const matchesFilter =
                currentMarketFilter === 'all' ||
                (currentMarketFilter === 'highlighted' && isHl) ||
                sched === currentMarketFilter;

            const show = matchesSearch && matchesFilter;
            card.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        const emptyMsg = document.getElementById('noMarketsMsg');
        if (emptyMsg) emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    async function fetchMarketStats() {
        const marketId = document.getElementById('statsMarketSelect').value;
        const box = document.getElementById('dynamicStatsBox');
        try {
            const res = await fetch(`{{ url('/api/matka/market-stats') }}?market_id=${marketId}`);
            const data = await res.json();
            if (data.ok && data.stats) {
                const favJ = (data.stats.fav_jodis || []).map(x => `<span class="stat-pill">${x.value} <span class="stat-badge">${x.count}</span></span>`).join('');
                const bandJ = (data.stats.band_jodis || []).map(x => `<span class="stat-pill">${x.value} <span class="stat-badge">${x.days}d</span></span>`).join('');
                const favP = (data.stats.fav_panels || []).map(x => `<span class="stat-pill">${x.value} <span class="stat-badge">${x.count}</span></span>`).join('');
                const bandP = (data.stats.band_panels || []).map(x => `<span class="stat-pill">${x.value} <span class="stat-badge">${x.days}d</span></span>`).join('');
                box.innerHTML = `
                    <div style="margin-bottom:10px;">
                        <h3 style="color:var(--gold-1);font-size:15px;margin-bottom:8px;">📊 ${data.market}</h3>
                        <div style="font-size:12px;font-weight:700;color:#86efac;margin-bottom:4px;">Favorite Jodis:</div>
                        <div style="margin-bottom:10px;">${favJ}</div>
                        <div style="font-size:12px;font-weight:700;color:#fca5a5;margin-bottom:4px;">Band Jodis (Overdue Days):</div>
                        <div style="margin-bottom:10px;">${bandJ}</div>
                        <div style="font-size:12px;font-weight:700;color:#86efac;margin-bottom:4px;">Favorite Panels:</div>
                        <div style="margin-bottom:10px;">${favP}</div>
                        <div style="font-size:12px;font-weight:700;color:#fca5a5;margin-bottom:4px;">Band Panels (Overdue Days):</div>
                        <div>${bandP}</div>
                    </div>
                `;
            }
        } catch (e) {
            console.error(e);
        }
    }

    // Auto-poll live results every 15 seconds & track Last Sync age
    let _syncSeconds = 0;
    setInterval(() => {
        _syncSeconds++;
        const el = document.getElementById('liveSyncAge');
        if (el) el.textContent = _syncSeconds + 's';
    }, 1000);
    setInterval(() => refreshLiveResults(null), 15000);

    function switchExtTab(tab, btn) {
        const mBox = document.getElementById('extTabMatka');
        const sBox = document.getElementById('extTabSattaKing');
        if (mBox) mBox.style.display = tab === 'matka' ? '' : 'none';
        if (sBox) sBox.style.display = tab === 'sattaking' ? '' : 'none';
        document.querySelectorAll('.ext-tab-btn').forEach(b => {
            b.classList.remove('btn-gold');
            b.classList.add('btn-outline-gold');
        });
        if (btn) {
            btn.classList.remove('btn-outline-gold');
            btn.classList.add('btn-gold');
        }
        filterExtMarkets();
    }

    function filterExtMarkets() {
        const q = (document.getElementById('extSearchInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.ext-market-item').forEach(el => {
            const name = el.getAttribute('data-ext-name') || '';
            el.style.display = !q || name.includes(q) ? '' : 'none';
        });
    }
</script>
@endpush
