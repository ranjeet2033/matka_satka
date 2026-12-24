@extends('matka.layout')

@section('title', 'GOLDEN MORNING — Live Matka Results, Jodi & Panel Charts')

@push('styles')
<style>
    /* Hero Banner matching goldenresult.in */
    .gm-hero {
        background: radial-gradient(circle at center, rgba(212, 175, 55, 0.16) 0%, rgba(10, 10, 14, 0.96) 72%);
        border-bottom: 1px solid var(--border-gold);
        padding: 24px 16px 20px;
        text-align: center;
    }
    .gm-hero-crest {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .gm-hero-word {
        font-family: 'Cinzel', serif;
        font-size: clamp(1.7rem, 4.5vw, 2.8rem);
        font-weight: 800;
        letter-spacing: 0.12em;
        background: linear-gradient(180deg, #fff6c2 0%, #d4af37 55%, #8f6b14 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 2px 18px rgba(212, 175, 55, 0.25);
    }
    .gm-emblem {
        width: 88px;
        height: 88px;
        border-radius: 16px;
        border: 2px solid var(--gold-2);
        background: linear-gradient(145deg, #1a1508, #0b0b0e);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 26px rgba(212, 175, 55, 0.28);
    }
    .gm-trust-strip {
        display: inline-flex;
        gap: 16px;
        padding: 6px 18px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(212, 175, 55, 0.28);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
    }

    /* Install App Card */
    .gm-install-box {
        max-width: 640px;
        margin: 18px auto 0;
        background: #0d0d11;
        border: 1px solid var(--border-gold);
        border-radius: 14px;
        padding: 18px 16px;
    }
    .gm-install-pill {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: linear-gradient(90deg, #f8d866, #d4af37);
        color: #111;
        padding: 8px 10px 8px 18px;
        border-radius: 999px;
        font-weight: 800;
        font-size: 14px;
        margin: 12px auto;
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.35);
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

    /* Market Grid */
    .market-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 12px;
    }
    .market-card {
        background: #16161d;
        border: 1px solid rgba(212, 175, 55, 0.32);
        border-radius: 10px;
        padding: 14px 12px;
        text-align: center;
        transition: border-color 0.15s ease;
    }
    .market-card.highlighted {
        background: linear-gradient(180deg, rgba(212, 175, 55, 0.16), #16161d);
        border: 1.5px solid var(--gold-1);
    }
    .market-name {
        font-family: 'Cinzel', serif;
        font-weight: 800;
        font-size: 1rem;
        color: var(--gold-1);
        margin-bottom: 4px;
    }
    .market-result {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #ffffff;
        margin: 6px 0;
    }
    .market-time {
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }
    .market-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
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
</style>
@endpush

@section('content')

<!-- 1. Golden Morning Hero Banner (matching screenshot) -->
<section class="gm-hero">
    <div class="gm-hero-crest">
        <span class="gm-hero-word">GOLDEN</span>
        <div class="gm-emblem">
            <span style="font-size:24px;">🏺</span>
            <span class="font-display" style="font-size:10px;font-weight:800;color:var(--gold-1);line-height:1.15;">GOLDEN<br>MORNING</span>
        </div>
        <span class="gm-hero-word">MORNING</span>
    </div>

    <div class="gm-trust-strip">
        <span>⚡ FAST</span>
        <span style="color:var(--gold-2);">|</span>
        <span>🛡️ FAIR</span>
        <span style="color:var(--gold-2);">|</span>
        <span>✅ TRUSTED</span>
    </div>

    <!-- Install App Box -->
    <div class="gm-install-box">
        <div style="font-weight:700;color:var(--gold-1);font-size:15px;">
            🟢 Golden Morning App
        </div>
        <p style="font-size:12px;color:var(--text-muted);margin-top:4px;" data-en="1-Tap Install on Phone Home Screen • Instant Fast Results" data-hi="फोन होम स्क्रीन पर 1-टैप में ऐप इनस्टॉल करें • तुरंत फास्ट रिजल्ट्स">
            फोन होम स्क्रीन पर 1-टैप में ऐप इनस्टॉल करें • तुरंत फास्ट रिजल्ट्स
        </p>
        <div class="gm-install-pill">
            <span>📱 Add to Home Screen</span>
            <button type="button" class="btn-red" onclick="alert('Browser menu (⋮) से Add to Home Screen पर क्लिक करें!')">यहाँ दबाएं →</button>
        </div>
        <div style="font-size:11px;color:var(--text-muted);">
            ⚡ सुपरफास्ट रिजल्ट &nbsp;•&nbsp; 🔒 100% सेफ &nbsp;•&nbsp; 🆓 लाइफटाइम फ्री
        </div>
    </div>

    <!-- VIP Zone CTA -->
    <div style="margin-top:18px;">
        <a href="{{ url('/membership') }}" class="btn-gold" style="padding:11px 28px;font-size:15px;border-radius:10px;">
            💎 VIP ZONE &nbsp;<span style="font-weight:500;font-size:13px;" data-en="Daily Ank & Info →" data-hi="रोज़ के अंक और जानकारी →">रोज़ के अंक और जानकारी →</span>
        </a>
    </div>
</section>

<!-- Latest Golden Result Updates Bar -->
<div class="gm-updates-bar">
    <span style="opacity:0;">spacer</span>
    <span data-en="Latest Golden Morning Result Updates" data-hi="गोल्डन मॉर्निंग लाइव रिजल्ट अपडेट्स">Latest Golden Morning Result Updates</span>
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

    <!-- 3. Live Updates Ticker -->
    @if($liveMarket)
    <div class="live-banner">
        <div style="font-size:12px;font-weight:700;color:#fca5a5;margin-bottom:4px;">
            <span class="live-dot"></span> सबसे तेज़ सबसे पहले !! LIVE UPDATE
        </div>
        <div id="liveMarketTitle" class="font-display" style="font-size:1.35rem;font-weight:800;color:var(--gold-1);">
            {{ $liveMarket->name }} LIVE
        </div>
        <div id="liveMarketValue" style="font-size:2rem;font-weight:800;letter-spacing:0.1em;color:#fff;margin:4px 0;">
            @if($liveMarket->category === 'delhi')
                {{ $liveMarket->current_jodi ?? '--' }}
            @else
                {{ $liveMarket->current_open_patti ?? '***' }} - {{ $liveMarket->current_jodi ?? '**' }} - {{ $liveMarket->current_close_patti ?? '***' }}
            @endif
        </div>
        <div style="font-size:12px;color:var(--text-muted);">
            Fastest Matka result updates automatically — <button type="button" onclick="refreshLiveResults(this)" style="background:none;border:none;color:var(--gold-1);cursor:pointer;font-weight:700;">Refresh Now</button>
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
                    <li>• <strong>Trial Plan:</strong> ₹500 (1 Game)</li>
                    <li>• <strong>Daily Plan:</strong> ₹2,500 (1 Day)</li>
                    <li>• <strong>Weekly Plan:</strong> ₹5,500 (7 Days)</li>
                    <li>• <strong>Monthly Plan:</strong> ₹11,500 (30 Days)</li>
                </ul>
                <a href="{{ url('/membership') }}" class="btn-gold" style="margin-top:8px;">Join VIP Zone →</a>
            </div>
            <div style="background:#181820;padding:12px;border-radius:10px;border:1px solid rgba(212,175,55,0.25);">
                <div style="font-weight:800;color:var(--gold-1);margin-bottom:6px;">📢 Business &amp; Free Channels</div>
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:10px;">
                    अपनी साइट या मार्केट का रिज़ल्ट पब्लिश करवाने के लिए एडमिन से संपर्क करें।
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
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button type="button" class="btn-gold" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('all', this)">All</button>
                    <button type="button" class="btn-outline-gold" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('highlighted', this)">★ Top</button>
                    <button type="button" class="btn-outline-gold" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('Daily', this)">Daily</button>
                    <button type="button" class="btn-outline-gold" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('Mon-Sat', this)">Mon-Sat</button>
                    <button type="button" class="btn-outline-gold" style="padding:6px 12px;font-size:12px;" onclick="setMarketFilter('Mon-Fri', this)">Mon-Fri</button>
                </div>
            </div>
            <div class="market-grid" id="mumbaiMarketGrid">
                @foreach($mumbaiMarkets as $market)
                <div class="market-card {{ $market->is_highlighted ? 'highlighted' : '' }}"
                     data-name="{{ strtolower($market->name) }}"
                     data-schedule="{{ $market->schedule }}"
                     data-highlighted="{{ $market->is_highlighted ? '1' : '0' }}">
                    <div class="market-name">{{ $market->name }}</div>
                    <div class="market-result" id="market-val-{{ $market->id }}">
                        {{ $market->formattedOpenPatti() }} - {{ $market->current_jodi ?? '**' }} - {{ $market->formattedClosePatti() }}
                    </div>
                    <div class="market-time">
                        🕒 {{ $market->open_time }} - {{ $market->close_time }}
                        &nbsp; <span class="schedule-badge">{{ $market->schedule }}</span>
                    </div>
                    <div class="market-actions">
                        <a href="{{ url('/play?market=' . $market->slug) }}" class="btn-outline-gold" style="padding:4px 10px;font-size:12px;">▶ Play</a>
                        <a href="{{ $market->chartUrl() }}" class="btn-gold" style="padding:4px 10px;font-size:12px;">📊 Chart</a>
                    </div>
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
                    <div class="market-name">{{ $dm->name }}</div>
                    <div class="market-result" id="market-val-{{ $dm->id }}">
                        { {{ $dm->prev_jodi ?? '--' }} } &nbsp; [ <span style="color:var(--gold-1);">{{ $dm->current_jodi ?? '--' }}</span> ]
                    </div>
                    <div class="market-time">
                        🕒 Result Time: {{ $dm->open_time }} &nbsp; <span class="schedule-badge">{{ $dm->schedule }}</span>
                    </div>
                    <div class="market-actions">
                        <a href="{{ url('/play?market=' . $dm->slug) }}" class="btn-outline-gold" style="padding:4px 10px;font-size:12px;">▶ Play</a>
                        <a href="{{ $dm->chartUrl() }}" class="btn-gold" style="padding:4px 10px;font-size:12px;">📊 Satta Chart</a>
                    </div>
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
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <span class="market-name">{{ $sm->name }}</span>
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

    <!-- 15. FAQ Accordion -->
    <div class="gm-card">
        <div class="gm-section-header" data-en="Golden Morning Matka — FAQ" data-hi="गोल्डन मॉर्निंग मटका — सवाल-जवाब">
            Golden Morning Matka — FAQ
        </div>
        <div class="gm-section-body">
            @php
                $faqs = [
                    ['Golden Morning Matka पर लाइव रिज़ल्ट कैसे देखें?', 'होमपेज पर ऊपर Live Updates बैनर और नीचे Mumbai/Delhi मार्केट कार्ड्स अपने आप अपडेट होते रहते हैं। आप दाईं तरफ के REFRESH बटन से भी तुरंत अपडेट कर सकते हैं।'],
                    ['Jodi और Panel Chart कहाँ मिलेगा?', 'हर मार्केट कार्ड पर "Chart" बटन दिया गया है। उस पर क्लिक करके आप उस मार्केट का पूरा Mon–Sat Panel और Jodi चार्ट देख सकते हैं।'],
                    ['Open Patti से Open Ank कैसे निकलता है?', '3-डिजिट पन्ना के तीनों अंकों को जोड़ने पर जो इकाई अंक (Last Digit) आता है, वही Open Ank होता है। जैसे 160 = 1+6+0 = 7।'],
                    ['क्या मैं Guessing Forum में अपनी गेम पोस्ट कर सकता हूँ?', 'हाँ! Sign Up या Sign In करके आप Guessing Forum में किसी भी मार्केट के लिए अपना Open, Jodi और Patti पोस्ट कर सकते हैं।'],
                ];
            @endphp
            @foreach($faqs as $faq)
            <div class="faq-item">
                <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                    <span>{{ $faq[0] }}</span><span>+</span>
                </button>
                <div class="faq-a">{{ $faq[1] }}</div>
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
        filterMarkets();
    }
    function filterMarkets() {
        const q = (document.getElementById('marketSearchInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('#mumbaiMarketGrid .market-card').forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const sched = card.getAttribute('data-schedule') || '';
            const isHl = card.getAttribute('data-highlighted') === '1';

            const matchesSearch = !q || name.includes(q);
            const matchesFilter =
                currentMarketFilter === 'all' ||
                (currentMarketFilter === 'highlighted' && isHl) ||
                sched === currentMarketFilter;

            card.style.display = (matchesSearch && matchesFilter) ? '' : 'none';
        });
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

    // Auto-poll live results every 15 seconds
    setInterval(() => refreshLiveResults(null), 15000);
</script>
@endpush
