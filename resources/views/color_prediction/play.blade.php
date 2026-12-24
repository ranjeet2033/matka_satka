@extends('layouts.player')

@section('title', config('ludo.brand_name', 'Fsaludoclub') . ' — WinGo Color Prediction')

@push('styles')
<style>
    .wingo-wallet-strip {
        background: linear-gradient(135deg, #10214a 0%, #09132a 100%);
        border: 1.5px solid rgba(255, 215, 0, 0.35);
        border-radius: 14px;
        padding: 12px 14px;
        margin-bottom: 12px;
    }
    .wingo-room-tabs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        margin-bottom: 12px;
        background: #091228;
        padding: 5px;
        border-radius: 14px;
        border: 1px solid rgba(56, 189, 248, 0.2);
    }
    .wingo-room-tab {
        text-align: center;
        text-decoration: none;
        padding: 8px 4px;
        border-radius: 10px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .wingo-room-tab.active {
        background: linear-gradient(135deg, #ef4444, #f97316);
        color: #fff;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
    }
    .wingo-period-card {
        background: linear-gradient(135deg, #b91c1c 0%, #dc2626 48%, #991b1b 100%);
        border-radius: 16px;
        padding: 14px;
        margin-bottom: 12px;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(185, 28, 28, 0.35);
    }
    .wingo-timer-boxes {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .wingo-digit {
        background: #0f172a;
        color: #ffd700;
        font-weight: 800;
        font-size: 18px;
        width: 26px;
        height: 34px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.12);
    }
    .wingo-colon {
        font-weight: 900;
        font-size: 18px;
        color: #fff;
    }
    .wingo-board {
        background: #0b1633;
        border: 1.5px solid rgba(56, 189, 248, 0.25);
        border-radius: 16px;
        padding: 14px;
        margin-bottom: 14px;
        position: relative;
    }
    .wingo-lock-overlay {
        position: absolute;
        inset: 0;
        background: rgba(5, 8, 17, 0.82);
        backdrop-filter: blur(3px);
        border-radius: 16px;
        z-index: 10;
        display: none;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }
    .wingo-lock-overlay.show {
        display: flex;
    }
    .wingo-lock-count {
        font-size: 56px;
        font-weight: 900;
        color: #ffd700;
        line-height: 1;
        text-shadow: 0 0 24px rgba(255, 215, 0, 0.55);
    }
    .wingo-color-btns {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }
    .wingo-color-btn {
        border: none;
        padding: 11px 6px;
        border-radius: 10px 4px 10px 4px;
        font-weight: 700;
        font-size: 13.5px;
        color: #fff;
        cursor: pointer;
        transition: transform 0.14s ease, filter 0.14s ease;
    }
    .wingo-color-btn:active { transform: scale(0.96); }
    .btn-wg-green { background: linear-gradient(135deg, #22c55e, #15803d); box-shadow: 0 4px 12px rgba(34, 197, 94, 0.35); }
    .btn-wg-violet { background: linear-gradient(135deg, #a855f7, #7e22ce); box-shadow: 0 4px 12px rgba(168, 85, 247, 0.35); }
    .btn-wg-red { background: linear-gradient(135deg, #ef4444, #b91c1c); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35); }

    .wingo-numbers-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        background: rgba(5, 11, 26, 0.75);
        padding: 12px 10px;
        border-radius: 14px;
        margin-bottom: 14px;
        border: 1px solid rgba(255,255,255,0.06);
    }
    .wingo-num-ball {
        width: 48px;
        height: 48px;
        margin: 0 auto;
        border-radius: 50%;
        border: 2.5px solid rgba(255,255,255,0.28);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 900;
        color: #fff;
        cursor: pointer;
        position: relative;
        box-shadow: inset 0 -4px 8px rgba(0,0,0,0.35), 0 4px 10px rgba(0,0,0,0.45);
        transition: transform 0.15s ease;
    }
    .wingo-num-ball:hover { transform: translateY(-2px); }
    .wingo-num-ball:active { transform: scale(0.93); }
    .ball-green { background: radial-gradient(circle at 30% 30%, #4ade80, #16a34a 70%, #14532d); }
    .ball-red { background: radial-gradient(circle at 30% 30%, #f87171, #dc2626 70%, #7f1d1d); }
    .ball-red_violet { background: linear-gradient(135deg, #ef4444 48%, #9333ea 52%); }
    .ball-green_violet { background: linear-gradient(135deg, #22c55e 48%, #9333ea 52%); }

    .wingo-size-row {
        display: grid;
        grid-template-columns: 0.9fr 1fr 1fr;
        gap: 8px;
    }
    .wingo-random-btn {
        border: 1.5px solid #f59e0b;
        background: rgba(245, 158, 11, 0.12);
        color: #fbbf24;
        border-radius: 10px;
        font-weight: 700;
        font-size: 12px;
        padding: 10px 6px;
        cursor: pointer;
    }
    .wingo-size-btn {
        border: none;
        border-radius: 10px;
        font-weight: 800;
        font-size: 14px;
        color: #fff;
        padding: 10px 6px;
        cursor: pointer;
    }
    .btn-wg-big { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .btn-wg-small { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }

    .wingo-subtabs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        margin-bottom: 10px;
    }
    .wingo-subtab-btn {
        border: 1px solid rgba(56, 189, 248, 0.25);
        background: #0b1633;
        color: #94a3b8;
        border-radius: 10px;
        padding: 8px 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .wingo-subtab-btn.active {
        background: linear-gradient(135deg, #00d2ff, #0284c7);
        color: #040817;
        font-weight: 700;
        border-color: transparent;
    }

    .wg-dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        display: inline-block;
    }
    .wg-dot-green { background: #22c55e; }
    .wg-dot-red { background: #ef4444; }
    .wg-dot-violet { background: #a855f7; }

    .wg-history-ball {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: #fff;
    }

    /* Bet Modal Sheet */
    .wingo-bet-modal .modal-content {
        background: #0b142c;
        border: 1.5px solid rgba(56, 189, 248, 0.35);
        border-radius: 18px;
        overflow: hidden;
        color: #fff;
    }
    .wingo-chip-btn {
        background: #132247;
        color: #e2e8f0;
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .wingo-chip-btn.active {
        background: #ffd700;
        color: #040817;
        border-color: #ffd700;
    }
</style>
@endpush

@section('content')
    <x-ludo.announcement>
        {!! $announcement !!}
    </x-ludo.announcement>

    {{-- Wallet Balance Strip --}}
    <div class="wingo-wallet-strip d-flex align-items-center justify-content-between gap-2">
        <div>
            <div class="text-secondary" style="font-size: 11px;">Available Wallet Balance</div>
            <div class="d-flex align-items-center gap-2">
                <span class="fs-5 fw-bold text-warning">🪙 <span id="wgWalletBalance">{{ number_format($coins) }}</span></span>
                <button type="button" class="btn btn-sm btn-outline-info rounded-circle p-0" id="wgRefreshStateBtn" style="width: 24px; height: 24px;" title="Sync State">
                    <i class="fa-solid fa-rotate" style="font-size: 11px;"></i>
                </button>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/wallet') }}" class="btn btn-sm btn-success fw-bold rounded-pill px-3" style="font-size: 11.5px;">
                <i class="fa-solid fa-plus me-1"></i> Deposit
            </a>
            <a href="{{ url('/history?tab=game') }}" class="btn btn-sm btn-outline-warning fw-bold rounded-pill px-2" style="font-size: 11.5px;">
                History
            </a>
        </div>
    </div>

    {{-- Room Switcher Tabs --}}
    <div class="wingo-room-tabs">
        @foreach($rooms as $key => $meta)
            <a href="{{ route('color.play', ['room' => $key]) }}" class="wingo-room-tab {{ $room === $key ? 'active' : '' }}">
                <i class="fa-regular fa-clock d-block mb-1" style="font-size: 13px;"></i>
                {{ $meta['short'] }}
            </a>
        @endforeach
    </div>

    {{-- Period & Countdown Card --}}
    <div class="wingo-period-card">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-dark bg-opacity-50 border border-light border-opacity-25" style="font-size: 10px;">
                        {{ $rooms[$room]['label'] }}
                    </span>
                    <a href="{{ route('ludo.rules') }}" class="text-white text-opacity-75 text-decoration-none" style="font-size: 10.5px;">
                        <i class="fa-regular fa-circle-question me-1"></i>How to play
                    </a>
                </div>
                <div class="small text-white text-opacity-75" style="font-size: 11px;">Period Number</div>
                <div class="fw-bold font-monospace" id="wgPeriodNumber" style="font-size: 15px;">
                    {{ $initialState['round']['period_number'] }}
                </div>
            </div>

            <div class="text-end">
                <div class="small text-white text-opacity-75 mb-1" style="font-size: 11px;">Time Remaining</div>
                <div class="wingo-timer-boxes justify-content-end" id="wgTimerDigits">
                    <span class="wingo-digit" id="wgMinT">0</span>
                    <span class="wingo-digit" id="wgMinU">0</span>
                    <span class="wingo-colon">:</span>
                    <span class="wingo-digit" id="wgSecT">0</span>
                    <span class="wingo-digit" id="wgSecU">0</span>
                </div>
            </div>
        </div>

        {{-- Last 5 Balls Preview --}}
        <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-white border-opacity-25">
            <span class="small text-white text-opacity-75" style="font-size: 10.5px;">Recent Results:</span>
            <div class="d-flex gap-1" id="wgTopRecentBalls"></div>
        </div>
    </div>

    {{-- Main Betting Board --}}
    <div class="wingo-board">
        {{-- Lock Countdown Overlay (Last 5 seconds) --}}
        <div class="wingo-lock-overlay" id="wgLockOverlay">
            <div class="wingo-lock-count" id="wgLockBigCount">5</div>
            <div class="text-warning fw-bold small mt-2 text-uppercase" style="letter-spacing: 1px;">Betting Locked • Drawing Result</div>
        </div>

        {{-- 1. Color Buttons --}}
        <div class="wingo-color-btns">
            <button type="button" class="wingo-color-btn btn-wg-green js-open-bet" data-type="color" data-value="green" data-label="Green (2x)">
                Green <span class="d-block fw-normal" style="font-size: 10px; opacity: 0.9;">2x / 1.5x</span>
            </button>
            <button type="button" class="wingo-color-btn btn-wg-violet js-open-bet" data-type="color" data-value="violet" data-label="Violet (4.5x)">
                Violet <span class="d-block fw-normal" style="font-size: 10px; opacity: 0.9;">4.5x</span>
            </button>
            <button type="button" class="wingo-color-btn btn-wg-red js-open-bet" data-type="color" data-value="red" data-label="Red (2x)">
                Red <span class="d-block fw-normal" style="font-size: 10px; opacity: 0.9;">2x / 1.5x</span>
            </button>
        </div>

        {{-- 2. Number Balls 0-9 --}}
        <div class="wingo-numbers-grid">
            @for($n = 0; $n <= 9; $n++)
                @php
                    $ballClass = match($n) {
                        0 => 'ball-red_violet',
                        5 => 'ball-green_violet',
                        1, 3, 7, 9 => 'ball-green',
                        default => 'ball-red',
                    };
                @endphp
                <div class="text-center">
                    <button type="button" class="wingo-num-ball {{ $ballClass }} js-open-bet" data-type="number" data-value="{{ $n }}" data-label="Number {{ $n }} (9x)">
                        {{ $n }}
                    </button>
                    <span class="text-secondary" style="font-size: 9.5px;">9x</span>
                </div>
            @endfor
        </div>

        {{-- 3. Random + Big / Small --}}
        <div class="wingo-size-row">
            <button type="button" class="wingo-random-btn" id="wgRandomBtn">
                <i class="fa-solid fa-shuffle me-1"></i> Random
            </button>
            <button type="button" class="wingo-size-btn btn-wg-big js-open-bet" data-type="size" data-value="big" data-label="Big (5-9 • 2x)">
                Big <span class="fw-normal" style="font-size: 11px;">(2x)</span>
            </button>
            <button type="button" class="wingo-size-btn btn-wg-small js-open-bet" data-type="size" data-value="small" data-label="Small (0-4 • 2x)">
                Small <span class="fw-normal" style="font-size: 11px;">(2x)</span>
            </button>
        </div>

        {{-- Active Round Bets Strip --}}
        <div id="wgActiveRoundBetsBox" class="mt-3 pt-2 border-top border-secondary border-opacity-25 d-none">
            <div class="text-info fw-bold mb-1" style="font-size: 11px;">
                <i class="fa-solid fa-ticket me-1"></i> Your Active Bets This Round:
            </div>
            <div class="d-flex flex-wrap gap-1" id="wgActiveRoundBetsList"></div>
        </div>
    </div>

    {{-- Bottom Sub-Tabs: Game History / Chart / My History --}}
    <div class="wingo-subtabs">
        <button type="button" class="wingo-subtab-btn active js-wg-tab" data-target="wgTabHistory">Game History</button>
        <button type="button" class="wingo-subtab-btn js-wg-tab" data-target="wgTabChart">Chart &amp; Trends</button>
        <button type="button" class="wingo-subtab-btn js-wg-tab" data-target="wgTabMyBets">My History</button>
    </div>

    {{-- TAB 1: Game History --}}
    <div id="wgTabHistory" class="wg-tab-panel">
        <div class="table-responsive rounded-3 border border-secondary border-opacity-25" style="background: #0b1633;">
            <table class="table table-dark table-sm mb-0 text-center align-middle" style="font-size: 12px;">
                <thead>
                    <tr class="text-secondary" style="font-size: 11px;">
                        <th>Period</th>
                        <th>Number</th>
                        <th>Big / Small</th>
                        <th>Color</th>
                    </tr>
                </thead>
                <tbody id="wgHistoryBody">
                    <tr><td colspan="4" class="text-secondary py-3">Loading round history...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- TAB 2: Chart & Trends --}}
    <div id="wgTabChart" class="wg-tab-panel d-none">
        <div class="p-3 rounded-3 border border-secondary border-opacity-25" style="background: #0b1633;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-white small">Last 20 Rounds Statistics</span>
                <span class="badge bg-info bg-opacity-25 text-info" id="wgTrendSampleBadge">0 Rounds</span>
            </div>
            <div class="row g-2 text-center mb-3" style="font-size: 11px;">
                <div class="col-4"><div class="p-2 rounded bg-dark border border-success border-opacity-25"><div class="text-success fw-bold fs-6" id="wgTrendGreen">0</div>Green</div></div>
                <div class="col-4"><div class="p-2 rounded bg-dark border border-danger border-opacity-25"><div class="text-danger fw-bold fs-6" id="wgTrendRed">0</div>Red</div></div>
                <div class="col-4"><div class="p-2 rounded bg-dark border border-info border-opacity-25"><div style="color:#c084fc;" class="fw-bold fs-6" id="wgTrendViolet">0</div>Violet</div></div>
            </div>
            <div class="row g-2 text-center mb-3" style="font-size: 11px;">
                <div class="col-6"><div class="p-2 rounded bg-dark"><strong class="text-warning fs-6" id="wgTrendBig">0</strong> Big (5-9)</div></div>
                <div class="col-6"><div class="p-2 rounded bg-dark"><strong class="text-primary fs-6" id="wgTrendSmall">0</strong> Small (0-4)</div></div>
            </div>
            <div class="text-secondary small mb-2" style="font-size: 11px;">Number Hit Counts (0–9):</div>
            <div class="d-grid gap-1" style="grid-template-columns: repeat(5, 1fr);" id="wgTrendFreqGrid"></div>
        </div>
    </div>

    {{-- TAB 3: My Bets History --}}
    <div id="wgTabMyBets" class="wg-tab-panel d-none">
        @guest
            <div class="p-4 text-center rounded-3 border border-secondary border-opacity-25" style="background: #0b1633;">
                <p class="text-secondary small mb-2">Log in to track your bets and instant payouts.</p>
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold">Log In</a>
            </div>
        @else
            <div id="wgMyBetsContainer" class="d-flex flex-column gap-2"></div>
        @endguest
    </div>

    {{-- Interactive Bet Placement Modal --}}
    <div class="modal fade wingo-bet-modal" id="wgBetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 py-3" id="wgBetModalHeader" style="background: linear-gradient(135deg, #22c55e, #15803d);">
                    <div>
                        <div class="small text-white text-opacity-75" style="font-size: 11px;">{{ $rooms[$room]['label'] }}</div>
                        <h6 class="modal-title fw-bold text-white mb-0" id="wgBetModalTitle">Select Green</h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-3">
                    @guest
                        <div class="text-center py-2">
                            <p class="text-secondary small mb-3">Please log in to your account to place bets and win coins.</p>
                            <a href="{{ route('login') }}" class="btn btn-warning w-100 rounded-pill fw-bold">Log In to Play</a>
                        </div>
                    @else
                        <div class="mb-2">
                            <div class="text-secondary small mb-1" style="font-size: 11px;">Base Balance</div>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach([10, 50, 100, 500, 1000] as $chip)
                                    <button type="button" class="wingo-chip-btn js-chip-amt {{ $chip === 10 ? 'active' : '' }}" data-amt="{{ $chip }}">{{ $chip }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="text-secondary small mb-1" style="font-size: 11px;">Quantity</div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary px-2" id="wgQtyMinus">-</button>
                                <input type="number" id="wgQtyInput" class="form-control form-control-sm bg-dark text-white text-center border-secondary fw-bold" value="1" min="1" max="500">
                                <button type="button" class="btn btn-sm btn-outline-secondary px-2" id="wgQtyPlus">+</button>
                            </div>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach([1, 5, 10, 20, 50] as $mult)
                                    <button type="button" class="wingo-chip-btn js-chip-qty {{ $mult === 1 ? 'active' : '' }}" data-qty="{{ $mult }}">x{{ $mult }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="p-2 rounded-3 mt-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); font-size: 12px;">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-secondary">Total Bet Amount:</span>
                                <span class="fw-bold text-warning">🪙 <span id="wgSummaryTotal">10</span></span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-secondary">Platform Fee ({{ $feePercent }}%):</span>
                                <span class="text-light">🪙 <span id="wgSummaryFee">0</span></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Est. Win Payout:</span>
                                <span class="fw-bold text-success">🪙 <span id="wgSummaryPayout">20</span></span>
                            </div>
                        </div>

                        <div id="wgBetFeedback" class="alert py-2 px-2 small mt-2 mb-0 d-none"></div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="btn btn-outline-secondary w-50 rounded-pill btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-warning w-50 rounded-pill btn-sm fw-bold" id="wgSubmitBetBtn">
                                Place Bet
                            </button>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    {{-- Win / Loss Settlement Result Popup --}}
    <div class="modal fade" id="wgResultPopupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center border-0" style="background: linear-gradient(160deg, #10214a, #070d1f); border: 1.5px solid #ffd700 !important; border-radius: 18px;">
                <div class="modal-body p-4 text-white">
                    <div id="wgPopupBadge" class="badge bg-success px-3 py-1 mb-2">CONGRATULATIONS</div>
                    <h4 class="fw-bold mb-1" id="wgPopupHeading">You Won!</h4>
                    <div class="small text-secondary mb-3" id="wgPopupPeriod">Period #...</div>
                    <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                        <span class="wingo-num-ball" id="wgPopupBall" style="width:42px; height:42px; font-size:18px; cursor:default;">5</span>
                        <span class="badge bg-dark border border-secondary text-uppercase" id="wgPopupSize">BIG</span>
                    </div>
                    <div class="fs-4 fw-bold mb-3" id="wgPopupAmount">+🪙 0</div>
                    <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold w-100" data-bs-dismiss="modal">Continue Playing</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const room = @json($room);
    const feePercent = @json($feePercent);
    const stateUrl = @json(route('color.state'));
    const betUrl = @json(route('color.bet'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let state = @json($initialState);
    let lastSettledId = state.latest_settled_id || null;
    let secondsRemaining = parseInt(state.round.seconds_remaining || 0, 10);
    let lockSeconds = parseInt(state.round.lock_seconds || 5, 10);
    let syncing = false;

    let selectedType = 'color';
    let selectedValue = 'green';
    let baseChip = 10;
    let qty = 1;

    const betModalEl = document.getElementById('wgBetModal');
    const betModal = betModalEl ? new bootstrap.Modal(betModalEl) : null;
    const popupModalEl = document.getElementById('wgResultPopupModal');
    const popupModal = popupModalEl ? new bootstrap.Modal(popupModalEl) : null;

    function renderTimer() {
        const sec = Math.max(0, secondsRemaining);
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        const mStr = String(m).padStart(2, '0');
        const sStr = String(s).padStart(2, '0');

        document.getElementById('wgMinT').textContent = mStr[0];
        document.getElementById('wgMinU').textContent = mStr[1];
        document.getElementById('wgSecT').textContent = sStr[0];
        document.getElementById('wgSecU').textContent = sStr[1];

        const locked = sec <= lockSeconds;
        const overlay = document.getElementById('wgLockOverlay');
        if (locked) {
            overlay.classList.add('show');
            document.getElementById('wgLockBigCount').textContent = sec;
        } else {
            overlay.classList.remove('show');
        }
    }

    function colorDotsHtml(color) {
        if (color === 'green_violet') return '<span class="wg-dot wg-dot-green me-1"></span><span class="wg-dot wg-dot-violet"></span>';
        if (color === 'red_violet') return '<span class="wg-dot wg-dot-red me-1"></span><span class="wg-dot wg-dot-violet"></span>';
        if (color === 'green') return '<span class="wg-dot wg-dot-green"></span>';
        return '<span class="wg-dot wg-dot-red"></span>';
    }

    function renderState(data) {
        state = data;
        secondsRemaining = parseInt(data.round.seconds_remaining || 0, 10);
        lockSeconds = parseInt(data.round.lock_seconds || 5, 10);

        document.getElementById('wgPeriodNumber').textContent = data.round.period_number;
        document.getElementById('wgWalletBalance').textContent = Number(data.balance || 0).toLocaleString();

        // Update header coin counters if present
        document.querySelectorAll('.js-header-coins, .user-coins-display').forEach(el => {
            el.textContent = Number(data.balance || 0).toLocaleString();
        });

        // Top recent 5 balls
        const topBalls = document.getElementById('wgTopRecentBalls');
        topBalls.innerHTML = (data.recent_rounds || []).slice(0, 6).map(r =>
            `<span class="wg-history-ball ball-${r.result_color}">${r.result_number}</span>`
        ).join('');

        // Active round bets
        const activeBox = document.getElementById('wgActiveRoundBetsBox');
        const activeList = document.getElementById('wgActiveRoundBetsList');
        if (data.active_round_bets && data.active_round_bets.length > 0) {
            activeBox.classList.remove('d-none');
            activeList.innerHTML = data.active_round_bets.map(b =>
                `<span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-50">${b.bet_value.toUpperCase()} • 🪙${b.amount}</span>`
            ).join('');
        } else {
            activeBox.classList.add('d-none');
            activeList.innerHTML = '';
        }

        // Game history table
        const historyBody = document.getElementById('wgHistoryBody');
        if (!data.recent_rounds || data.recent_rounds.length === 0) {
            historyBody.innerHTML = '<tr><td colspan="4" class="text-secondary py-3">No settled rounds yet. First round settling soon!</td></tr>';
        } else {
            historyBody.innerHTML = data.recent_rounds.map(r => `
                <tr>
                    <td class="font-monospace text-info">${r.period_number}</td>
                    <td><span class="wg-history-ball ball-${r.result_color}">${r.result_number}</span></td>
                    <td class="text-uppercase fw-bold ${r.result_size === 'big' ? 'text-warning' : 'text-primary'}">${r.result_size}</td>
                    <td>${colorDotsHtml(r.result_color)}</td>
                </tr>
            `).join('');
        }

        // Trends tab
        if (data.trends) {
            document.getElementById('wgTrendSampleBadge').textContent = `${data.trends.sample_size} Rounds`;
            document.getElementById('wgTrendGreen').textContent = data.trends.green;
            document.getElementById('wgTrendRed').textContent = data.trends.red;
            document.getElementById('wgTrendViolet').textContent = data.trends.violet;
            document.getElementById('wgTrendBig').textContent = data.trends.big;
            document.getElementById('wgTrendSmall').textContent = data.trends.small;

            const freqGrid = document.getElementById('wgTrendFreqGrid');
            freqGrid.innerHTML = (data.trends.frequencies || []).map((count, idx) =>
                `<div class="p-1 rounded bg-dark text-center border border-secondary border-opacity-25">
                    <div class="fw-bold text-white" style="font-size:12px;">#${idx}</div>
                    <div class="text-info" style="font-size:10px;">${count}x</div>
                </div>`
            ).join('');
        }

        // My bets tab
        const myBetsEl = document.getElementById('wgMyBetsContainer');
        if (myBetsEl) {
            if (!data.my_bets || data.my_bets.length === 0) {
                myBetsEl.innerHTML = '<div class="p-4 text-center text-secondary small rounded-3 border border-secondary border-opacity-25" style="background:#0b1633;">No bets placed in this room yet.</div>';
            } else {
                myBetsEl.innerHTML = data.my_bets.map(b => {
                    const badge = b.status === 'won'
                        ? '<span class="badge bg-success">WON</span>'
                        : (b.status === 'lost' ? '<span class="badge bg-danger">LOST</span>' : '<span class="badge bg-warning text-dark">PENDING</span>');
                    const payoutText = b.status === 'won'
                        ? `<span class="text-success fw-bold">+🪙 ${Number(b.payout_amount).toLocaleString()}</span>`
                        : (b.status === 'lost' ? `<span class="text-danger">-🪙 ${Number(b.amount).toLocaleString()}</span>` : '<span class="text-warning">Waiting...</span>');
                    return `
                        <div class="p-2 px-3 rounded-3 border border-secondary border-opacity-25 d-flex justify-content-between align-items-center" style="background:#0b1633; font-size:12px;">
                            <div>
                                <div class="font-monospace text-info" style="font-size:11px;">${b.period_number} ${badge}</div>
                                <div class="text-white fw-bold mt-1">Bet: ${b.bet_value.toUpperCase()} <span class="text-secondary fw-normal">(🪙 ${Number(b.amount).toLocaleString()})</span></div>
                                <div class="text-secondary" style="font-size:10px;">${b.created_at || ''} ${b.result_number !== null ? '• Result: #' + b.result_number : ''}</div>
                            </div>
                            <div class="text-end">${payoutText}</div>
                        </div>
                    `;
                }).join('');
            }
        }

        // Settlement popup notification
        if (data.settled_popup && popupModal) {
            const p = data.settled_popup;
            const won = p.outcome === 'won';
            document.getElementById('wgPopupBadge').className = 'badge px-3 py-1 mb-2 ' + (won ? 'bg-success' : 'bg-danger');
            document.getElementById('wgPopupBadge').textContent = won ? 'CONGRATULATIONS' : 'BETTER LUCK NEXT TIME';
            document.getElementById('wgPopupHeading').textContent = won ? 'You Won!' : 'Round Settled';
            document.getElementById('wgPopupPeriod').textContent = `Period #${p.period_number}`;
            const ballEl = document.getElementById('wgPopupBall');
            ballEl.className = `wingo-num-ball ball-${p.result_color}`;
            ballEl.textContent = p.result_number;
            document.getElementById('wgPopupSize').textContent = p.result_size;
            const amtEl = document.getElementById('wgPopupAmount');
            amtEl.className = 'fs-4 fw-bold mb-3 ' + (won ? 'text-success' : 'text-danger');
            amtEl.textContent = won ? `+🪙 ${Number(p.total_payout).toLocaleString()}` : `-🪙 ${Number(p.total_stake).toLocaleString()}`;
            popupModal.show();
        }

        if (data.latest_settled_id) {
            lastSettledId = data.latest_settled_id;
        }

        renderTimer();
    }

    async function syncState() {
        if (syncing) return;
        syncing = true;
        try {
            const url = new URL(stateUrl, window.location.origin);
            url.searchParams.set('room', room);
            if (lastSettledId) url.searchParams.set('last_settled_id', lastSettledId);
            const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                renderState(data);
            }
        } catch (e) {
            // Silent retry on next tick
        } finally {
            syncing = false;
        }
    }

    function updateBetSummary() {
        const totalEl = document.getElementById('wgSummaryTotal');
        if (!totalEl) return;

        const total = Math.max(1, baseChip * qty);
        const fee = Math.floor(total * (feePercent / 100));
        const eff = Math.max(1, total - fee);
        let mult = 2.0;
        if (selectedType === 'number') mult = 9.0;
        else if (selectedType === 'color' && selectedValue === 'violet') mult = 4.5;

        document.getElementById('wgSummaryTotal').textContent = total.toLocaleString();
        document.getElementById('wgSummaryFee').textContent = fee.toLocaleString();
        document.getElementById('wgSummaryPayout').textContent = Math.round(eff * mult).toLocaleString();
    }

    function openBetDialog(type, value, label) {
        if (secondsRemaining <= lockSeconds) return;
        selectedType = type;
        selectedValue = value;

        const header = document.getElementById('wgBetModalHeader');
        let bg = 'linear-gradient(135deg, #22c55e, #15803d)';
        if (value === 'red') bg = 'linear-gradient(135deg, #ef4444, #b91c1c)';
        else if (value === 'violet') bg = 'linear-gradient(135deg, #a855f7, #7e22ce)';
        else if (value === 'big') bg = 'linear-gradient(135deg, #f59e0b, #d97706)';
        else if (value === 'small') bg = 'linear-gradient(135deg, #3b82f6, #1d4ed8)';
        else if (type === 'number') bg = 'linear-gradient(135deg, #0284c7, #1e3a8a)';

        header.style.background = bg;
        document.getElementById('wgBetModalTitle').textContent = label;
        const fb = document.getElementById('wgBetFeedback');
        if (fb) fb.classList.add('d-none');

        updateBetSummary();
        if (betModal) betModal.show();
    }

    document.querySelectorAll('.js-open-bet').forEach(btn => {
        btn.addEventListener('click', function () {
            openBetDialog(this.dataset.type, this.dataset.value, this.dataset.label);
        });
    });

    document.getElementById('wgRandomBtn')?.addEventListener('click', function () {
        const n = Math.floor(Math.random() * 10);
        openBetDialog('number', String(n), `Random Number ${n} (9x)`);
    });

    document.querySelectorAll('.js-chip-amt').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.js-chip-amt').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            baseChip = parseInt(this.dataset.amt, 10);
            updateBetSummary();
        });
    });

    document.querySelectorAll('.js-chip-qty').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.js-chip-qty').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            qty = parseInt(this.dataset.qty, 10);
            const qInput = document.getElementById('wgQtyInput');
            if (qInput) qInput.value = qty;
            updateBetSummary();
        });
    });

    document.getElementById('wgQtyMinus')?.addEventListener('click', function () {
        qty = Math.max(1, qty - 1);
        document.getElementById('wgQtyInput').value = qty;
        updateBetSummary();
    });

    document.getElementById('wgQtyPlus')?.addEventListener('click', function () {
        qty = Math.min(500, qty + 1);
        document.getElementById('wgQtyInput').value = qty;
        updateBetSummary();
    });

    document.getElementById('wgQtyInput')?.addEventListener('input', function () {
        qty = Math.max(1, Math.min(500, parseInt(this.value || '1', 10)));
        updateBetSummary();
    });

    document.getElementById('wgSubmitBetBtn')?.addEventListener('click', async function () {
        const btn = this;
        const fb = document.getElementById('wgBetFeedback');
        const amount = baseChip * qty;

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Placing...';
        fb.classList.add('d-none');

        try {
            const res = await fetch(betUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    room: room,
                    bet_type: selectedType,
                    bet_value: selectedValue,
                    amount: amount
                })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                fb.className = 'alert alert-success py-2 px-2 small mt-2 mb-0';
                fb.textContent = data.message;
                fb.classList.remove('d-none');
                await syncState();
                setTimeout(() => betModal?.hide(), 700);
            } else {
                fb.className = 'alert alert-danger py-2 px-2 small mt-2 mb-0';
                fb.textContent = data.message || 'Unable to place bet.';
                fb.classList.remove('d-none');
            }
        } catch (err) {
            fb.className = 'alert alert-danger py-2 px-2 small mt-2 mb-0';
            fb.textContent = 'Network error. Please try again.';
            fb.classList.remove('d-none');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Place Bet';
        }
    });

    document.querySelectorAll('.js-wg-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.js-wg-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            document.querySelectorAll('.wg-tab-panel').forEach(p => p.classList.add('d-none'));
            document.getElementById(this.dataset.target).classList.remove('d-none');
        });
    });

    document.getElementById('wgRefreshStateBtn')?.addEventListener('click', syncState);

    renderState(state);

    setInterval(function () {
        if (secondsRemaining > 0) {
            secondsRemaining--;
            renderTimer();
            if (secondsRemaining === 0) {
                setTimeout(syncState, 600);
            }
        } else {
            syncState();
        }
    }, 1000);

    setInterval(syncState, 3000);
})();
</script>
@endpush
