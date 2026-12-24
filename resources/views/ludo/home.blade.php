@extends('layouts.player')

@section('title', config('ludo.brand_name', 'Fsaludoclub') . ' — Color Prediction Lobby')

@push('styles')
<style>
    .cp-lobby-hero {
        background: linear-gradient(135deg, #0f1f47 0%, #1d1145 55%, #09132b 100%);
        border: 1.5px solid rgba(0, 210, 255, 0.35);
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
    }
    .cp-lobby-hero::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        background: radial-gradient(circle, rgba(255, 215, 0, 0.18), transparent 70%);
        pointer-events: none;
    }
    .cp-color-pills {
        display: flex;
        gap: 6px;
        margin-top: 8px;
    }
    .cp-color-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 8px rgba(255,255,255,0.25);
    }
    .cp-room-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 14px;
    }
    .cp-room-card {
        display: block;
        text-decoration: none;
        background: linear-gradient(160deg, #10214a 0%, #09132a 100%);
        border: 1.5px solid rgba(56, 189, 248, 0.3);
        border-radius: 14px;
        padding: 12px;
        color: #fff;
        transition: transform 0.18s ease, border-color 0.18s ease;
        position: relative;
    }
    .cp-room-card:hover {
        transform: translateY(-2px);
        border-color: #ffd700;
        color: #fff;
    }
    .cp-room-timer {
        font-family: 'Poppins', monospace;
        font-weight: 800;
        font-size: 18px;
        color: #ffd700;
        letter-spacing: 0.5px;
    }
    .cp-mini-ball {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
        color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }
    .cp-ball-green { background: linear-gradient(135deg, #22c55e, #15803d); }
    .cp-ball-red { background: linear-gradient(135deg, #ef4444, #b91c1c); }
    .cp-ball-green_violet { background: linear-gradient(135deg, #22c55e 50%, #9333ea 50%); }
    .cp-ball-red_violet { background: linear-gradient(135deg, #ef4444 50%, #9333ea 50%); }
</style>
@endpush

@section('content')
    {{-- Announcement Notice Banner (Synchronized with Admin CMS) --}}
    <x-ludo.announcement>
        {!! $announcement ?? '<span class="fw-bold">⭐ 🎉 📢 Fsaludoclub Color Prediction में आप सभी प्लेयरों का स्वागत है!</span> 30s, 1Min, 3Min और 5Min राउंड खेलें और तुरंत जीतें!' !!}
    </x-ludo.announcement>

    {{-- Color Prediction Hero Banner --}}
    <div class="cp-lobby-hero">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
                <span class="badge bg-warning text-dark fw-bold mb-1" style="font-size: 10px;">
                    <i class="fa-solid fa-bolt me-1"></i> LIVE WINGO ARENA
                </span>
                <h4 class="fw-bold text-white mb-1" style="font-size: 18px;">Color Prediction Game</h4>
                <p class="text-secondary small mb-2" style="font-size: 11.5px;">
                    Predict <strong class="text-success">Green</strong>, <strong class="text-danger">Red</strong>, <strong style="color:#c084fc;">Violet</strong>, Numbers <strong class="text-info">0–9</strong> or <strong class="text-warning">Big / Small</strong> & win up to <strong>9x</strong>!
                </p>
                <div class="cp-color-pills align-items-center">
                    <span class="cp-color-dot" style="background:#22c55e;"></span>
                    <span class="cp-color-dot" style="background:#a855f7;"></span>
                    <span class="cp-color-dot" style="background:#ef4444;"></span>
                    <span class="text-info small fw-semibold ms-1" style="font-size: 11px;">4 Live Rooms • Instant Payouts</span>
                </div>
            </div>
            <a href="{{ route('color.play', ['room' => '1m']) }}" class="btn btn-warning btn-sm fw-bold rounded-pill px-3 py-2 flex-shrink-0 shadow">
                <i class="fa-solid fa-play me-1"></i> Play Now
            </a>
        </div>
    </div>

    {{-- 4 Live WinGo Rooms Grid --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold text-white mb-0" style="font-size: 13.5px;">
            <i class="fa-solid fa-stopwatch text-info me-1"></i> Live WinGo Timers
        </h6>
        <a href="{{ route('ludo.rules') }}" class="text-info small text-decoration-none" style="font-size: 11px;">
            Game Rules <i class="fa-solid fa-chevron-right ms-1"></i>
        </a>
    </div>

    <div class="cp-room-grid">
        @foreach(($roomSummaries ?? []) as $roomKey => $rm)
            <a href="{{ route('color.play', ['room' => $roomKey]) }}" class="cp-room-card">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-50" style="font-size: 10px;">
                        {{ $rm['label'] }}
                    </span>
                    @if($rm['last_number'] !== null)
                        <span class="cp-mini-ball cp-ball-{{ $rm['last_color'] ?? 'green' }}" title="Last Result">
                            {{ $rm['last_number'] }}
                        </span>
                    @else
                        <span class="badge bg-secondary bg-opacity-50" style="font-size: 9px;">NEW</span>
                    @endif
                </div>
                <div class="cp-room-timer js-lobby-timer" data-seconds="{{ $rm['seconds_remaining'] }}" data-duration="{{ $rm['duration'] }}">
                    {{ sprintf('%02d:%02d', intdiv($rm['seconds_remaining'], 60), $rm['seconds_remaining'] % 60) }}
                </div>
                <div class="text-secondary font-monospace mt-1" style="font-size: 10px;">
                    #{{ $rm['period_number'] }}
                </div>
                <div class="mt-2 d-flex justify-content-between align-items-center">
                    <span class="text-warning fw-semibold" style="font-size: 11px;">Join Round &rarr;</span>
                    <span class="text-success" style="font-size: 10px;"><i class="fa-solid fa-circle fa-beat-fade me-1"></i>LIVE</span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- 2-Column Quick Access Cards: Play & 24x7 Support --}}
    <div class="ludo-game-grid">
        <a href="{{ route('color.play', ['room' => '30s']) }}" class="ludo-game-card ludo-card-ludo" aria-label="Play WinGo 30s Fast Mode">
            <div class="ludo-border-beam-glow"></div>
            <div class="ludo-border-beam"></div>
            <div class="ludo-card-body d-flex flex-column align-items-center justify-content-center p-3 text-center" style="background: linear-gradient(155deg, #0b2b22, #0c1733); min-height: 120px;">
                <div class="mb-2 d-flex gap-2">
                    <span class="cp-mini-ball cp-ball-green">3</span>
                    <span class="cp-mini-ball cp-ball-green_violet">5</span>
                    <span class="cp-mini-ball cp-ball-red">8</span>
                </div>
                <div class="fw-bold text-white" style="font-size: 14px;">WinGo Fast 30s</div>
                <div class="text-info small" style="font-size: 11px;">Tap to Predict &amp; Win 9x</div>
            </div>
        </a>

        <a href="{{ url('/support') }}" class="ludo-game-card ludo-card-support" aria-label="24x7 Support">
            <div class="ludo-border-beam-glow"></div>
            <div class="ludo-border-beam"></div>
            <div class="ludo-card-body">
                <img src="{{ versioned_asset('assets/ludo/card-support.jpg') }}" alt="Support 24x7">
            </div>
        </a>
    </div>

    {{-- Feature Banner: Fastest Withdrawal & 24*7 Support --}}
    <div class="ludo-feature-banner">
        <a href="{{ url('/wallet') }}">
            <img src="{{ asset('assets/ludo/withdrawal-banner.svg') }}" alt="Fastest Withdrawal and Support Service 24*7">
        </a>
    </div>

    {{-- Quick Action Cards: Install App & Dark Mode --}}
    <div class="ludo-quick-actions">
        <div class="ludo-quick-card js-install-app">
            <div class="ludo-quick-icon">
                <i class="fa-solid fa-mobile-screen-button"></i>
            </div>
            <div>
                <div class="ludo-quick-title">Install App</div>
                <div class="ludo-quick-sub">Fast access</div>
            </div>
        </div>

        <div class="ludo-quick-card js-ludo-theme-toggle">
            <div class="ludo-quick-icon">
                <i class="fa-solid fa-moon text-warning"></i>
            </div>
            <div>
                <div class="ludo-quick-title">Dark Mode</div>
                <div class="ludo-quick-sub">Change Theme</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const timers = document.querySelectorAll('.js-lobby-timer');
    setInterval(function () {
        timers.forEach(function (el) {
            let sec = parseInt(el.dataset.seconds || '0', 10);
            const dur = parseInt(el.dataset.duration || '60', 10);
            sec = sec <= 1 ? dur : sec - 1;
            el.dataset.seconds = String(sec);
            const m = String(Math.floor(sec / 60)).padStart(2, '0');
            const s = String(sec % 60).padStart(2, '0');
            el.textContent = m + ':' + s;
        });
    }, 1000);
});
</script>
@endpush
