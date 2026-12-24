@extends('layouts.admin')

@section('title', 'Color Prediction Live Control — ' . config('ludo.brand_name', 'Fsaludoclub'))
@section('page_title', 'Color Prediction Live Control & Override Desk')

@section('content')
    {{-- Room Tabs + Global Auto Mode Selector --}}
    <div class="admin-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap gap-2" id="adminCpRoomTabs">
                @foreach($rooms as $key => $meta)
                    @php $r = $allRounds[$key]; @endphp
                    <a href="{{ route('admin.ludo.color.control', ['room' => $key]) }}"
                       class="btn btn-sm {{ $selectedRoom === $key ? 'btn-warning text-dark fw-bold' : 'btn-outline-info' }} rounded-pill px-3 d-flex align-items-center gap-2"
                       data-room-tab="{{ $key }}">
                        <span>{{ $meta['label'] }}</span>
                        <span class="badge bg-dark text-warning font-monospace js-tab-timer-{{ $key }}">--:--</span>
                        @if($r->admin_preset_number !== null)
                            <span class="badge bg-danger js-tab-preset-{{ $key }}">Set #{{ $r->admin_preset_number }}</span>
                        @else
                            <span class="badge bg-danger d-none js-tab-preset-{{ $key }}"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small">Auto Mode:</span>
                <form action="{{ route('admin.ludo.color.autoMode') }}" method="POST" class="d-flex gap-1" id="adminCpAutoModeForm">
                    @csrf
                    <button type="submit" name="auto_mode" value="random"
                        class="btn btn-sm {{ $autoMode === 'random' ? 'btn-success fw-bold' : 'btn-outline-secondary' }} rounded-pill px-3">
                        <i class="fa-solid fa-dice me-1"></i> Fair Random
                    </button>
                    <button type="submit" name="auto_mode" value="lowest_payout"
                        class="btn btn-sm {{ $autoMode === 'lowest_payout' ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary' }} rounded-pill px-3">
                        <i class="fa-solid fa-shield-halved me-1"></i> Lowest Payout
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Live Active Round Header & KPIs --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4 col-xl-3">
            <div class="admin-stat-card h-100">
                <div class="admin-stat-title">Active Period ({{ $rooms[$selectedRoom]['label'] }})</div>
                <div class="fw-bold font-monospace text-info fs-5" id="cpLivePeriod">{{ $activeRound->period_number }}</div>
                <div class="small text-secondary mt-1">
                    Countdown: <span class="text-warning fw-bold font-monospace fs-6" id="cpLiveCountdown">--:--</span>
                    <span class="badge ms-1 {{ $activeRound->status === 'locked' ? 'bg-danger' : 'bg-success' }}" id="cpLiveStatus">{{ strtoupper($activeRound->status) }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="admin-stat-card h-100">
                <div class="admin-stat-title">Current Round Stake</div>
                <div class="admin-stat-val text-warning" id="cpLiveStake">🪙 {{ number_format($exposure['total_stake']) }}</div>
                <div class="small text-secondary mt-1"><span id="cpLiveBetCount">{{ $exposure['total_bets'] }}</span> bets placed</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="admin-stat-card h-100">
                <div class="admin-stat-title">Color &amp; Size Pool</div>
                <div class="small text-light">
                    <span class="text-success fw-bold">Green: 🪙<span id="cpColorGreen">{{ number_format($exposure['colors']['green']) }}</span></span> &bull;
                    <span style="color:#c084fc;" class="fw-bold">Violet: 🪙<span id="cpColorViolet">{{ number_format($exposure['colors']['violet']) }}</span></span> &bull;
                    <span class="text-danger fw-bold">Red: 🪙<span id="cpColorRed">{{ number_format($exposure['colors']['red']) }}</span></span>
                </div>
                <div class="small text-secondary mt-1">
                    Big: <strong class="text-warning">🪙<span id="cpSizeBig">{{ number_format($exposure['sizes']['big']) }}</span></strong> &bull;
                    Small: <strong class="text-info">🪙<span id="cpSizeSmall">{{ number_format($exposure['sizes']['small']) }}</span></strong>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-3">
            <div class="admin-stat-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="admin-stat-title">Active Result Control</div>
                    <div class="fw-bold fs-5" id="cpPresetDisplay">
                        @if($activeRound->admin_preset_number !== null)
                            <span class="text-danger">MANUAL PRESET: #{{ $activeRound->admin_preset_number }}</span>
                        @else
                            <span class="text-success">AUTO ({{ $autoMode === 'lowest_payout' ? 'LOWEST PAYOUT' : 'RANDOM' }})</span>
                        @endif
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill mt-2 js-set-preset-btn" data-number="">
                    <i class="fa-solid fa-rotate-left me-1"></i> Clear Manual Preset (Use Auto)
                </button>
            </div>
        </div>
    </div>

    {{-- 0-9 Outcome Exposure & 1-Click Override Matrix --}}
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <div>
                <h6 class="text-white fw-bold mb-0">
                    <i class="fa-solid fa-sliders text-warning me-2"></i> Outcome Simulator &amp; 1-Click Result Override (0–9)
                </h6>
                <span class="text-secondary small" style="font-size: 11px;">
                    Preview exact payout &amp; house profit for each number before timer ends, and click any number to lock it as this round's result.
                </span>
            </div>
            <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-50">
                Auto-syncs every 2s
            </span>
        </div>

        <div class="row g-2" id="cpExposureMatrix">
            @foreach($exposure['numbers'] as $n => $row)
                @php
                    $isPreset = $activeRound->admin_preset_number === $n;
                    $badgeBg = match($row['color']) {
                        'green' => 'bg-success',
                        'red' => 'bg-danger',
                        'green_violet' => 'bg-success border border-2 border-info',
                        default => 'bg-danger border border-2 border-info',
                    };
                @endphp
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="p-2 rounded-3 h-100 d-flex flex-column justify-content-between js-matrix-card-{{ $n }}"
                         style="background: {{ $isPreset ? 'rgba(239,68,68,0.18)' : 'rgba(15,23,42,0.85)' }}; border: 1.5px solid {{ $isPreset ? '#ef4444' : 'rgba(255,255,255,0.1)' }};">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge rounded-circle {{ $badgeBg }} fs-6" style="width:32px; height:32px; display:inline-flex; align-items:center; justify-content:center;">{{ $n }}</span>
                                <span class="badge bg-dark text-uppercase" style="font-size: 9.5px;">{{ $row['size'] }}</span>
                            </div>
                            <div class="small text-secondary" style="font-size: 11px;">
                                Direct Bet: <strong class="text-white js-num-direct-{{ $n }}">🪙{{ number_format($row['direct_bet_amount']) }}</strong>
                            </div>
                            <div class="small text-secondary" style="font-size: 11px;">
                                Payout: <strong class="text-warning js-num-payout-{{ $n }}">🪙{{ number_format($row['projected_payout']) }}</strong>
                            </div>
                            <div class="small" style="font-size: 11px;">
                                Profit:
                                <strong class="{{ $row['net_house_profit'] >= 0 ? 'text-success' : 'text-danger' }} js-num-profit-{{ $n }}">
                                    {{ $row['net_house_profit'] >= 0 ? '+' : '' }}🪙{{ number_format($row['net_house_profit']) }}
                                </strong>
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-sm mt-2 w-100 rounded-pill fw-bold js-set-preset-btn js-num-btn-{{ $n }} {{ $isPreset ? 'btn-danger' : 'btn-outline-warning' }}"
                                data-number="{{ $n }}">
                            {{ $isPreset ? 'PRESET ACTIVE' : 'Set #' . $n }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Live Bets Feed & Recent Settled Rounds --}}
    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h6 class="text-white fw-bold mb-0"><i class="fa-solid fa-bolt text-warning me-2"></i> Live Bets in Current Round</h6>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Player</th>
                                <th>Selection</th>
                                <th>Amount</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody id="cpLiveBetsBody">
                            @forelse($liveBets as $b)
                                <tr>
                                    <td class="small text-white fw-semibold">{{ $b->user?->name ?? 'Player #' . $b->user_id }}</td>
                                    <td><span class="badge bg-info bg-opacity-25 text-info text-uppercase">{{ $b->bet_type }}: {{ $b->bet_value }}</span></td>
                                    <td class="text-warning fw-bold small">🪙 {{ number_format($b->amount) }}</td>
                                    <td class="text-secondary small">{{ $b->created_at?->format('H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-3 small">No bets placed in this round yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h6 class="text-white fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left text-info me-2"></i> Recent Settled Rounds</h6>
                    <a href="{{ route('admin.ludo.color.rounds', ['room' => $selectedRoom]) }}" class="btn btn-sm btn-outline-info rounded-pill py-0 px-2" style="font-size: 11px;">All Rounds &rarr;</a>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Result</th>
                                <th>Source</th>
                                <th>Stake / Payout</th>
                            </tr>
                        </thead>
                        <tbody id="cpRecentSettledBody">
                            @forelse($recentSettled as $sr)
                                <tr>
                                    <td class="font-monospace text-info small">{{ $sr->period_number }}</td>
                                    <td>
                                        <span class="badge {{ str_contains($sr->result_color, 'green') ? 'bg-success' : 'bg-danger' }}">{{ $sr->result_number }}</span>
                                        <span class="small text-secondary text-uppercase ms-1">{{ $sr->result_size }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $sr->result_source === 'admin_manual' ? 'bg-danger' : 'bg-dark border border-secondary' }}" style="font-size: 9.5px;">
                                            {{ strtoupper(str_replace('_', ' ', $sr->result_source ?? 'auto')) }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <span class="text-warning">🪙{{ number_format($sr->total_bet_amount) }}</span> /
                                        <span class="text-success">🪙{{ number_format($sr->total_payout_amount) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-3 small">No settled rounds yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const selectedRoom = @json($selectedRoom);
    const liveUrl = @json(route('admin.ludo.color.live'));
    const presetUrlTemplate = @json(route('admin.ludo.color.preset', ['roundId' => '__ID__']));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let currentRoundId = {{ $activeRound->id }};
    let roomTimers = {};
    @foreach($allRounds as $k => $r)
        roomTimers[@json($k)] = {{ max(0, \Carbon\Carbon::now()->diffInSeconds($r->ends_at, false)) }};
    @endforeach

    function fmtTime(sec) {
        sec = Math.max(0, parseInt(sec || 0, 10));
        return String(Math.floor(sec / 60)).padStart(2, '0') + ':' + String(sec % 60).padStart(2, '0');
    }

    function updateTimersDisplay() {
        Object.keys(roomTimers).forEach(k => {
            const el = document.querySelector('.js-tab-timer-' + k);
            if (el) el.textContent = fmtTime(roomTimers[k]);
        });
        document.getElementById('cpLiveCountdown').textContent = fmtTime(roomTimers[selectedRoom] || 0);
    }

    async function refreshLive() {
        try {
            const url = new URL(liveUrl, window.location.origin);
            url.searchParams.set('room', selectedRoom);
            const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            Object.values(data.room_tabs || {}).forEach(rt => {
                roomTimers[rt.room] = rt.seconds_remaining;
                const pBadge = document.querySelector('.js-tab-preset-' + rt.room);
                if (pBadge) {
                    if (rt.admin_preset_number !== null) {
                        pBadge.textContent = 'Set #' + rt.admin_preset_number;
                        pBadge.classList.remove('d-none');
                    } else {
                        pBadge.classList.add('d-none');
                    }
                }
            });

            const ar = data.active_round;
            currentRoundId = ar.round_id;
            document.getElementById('cpLivePeriod').textContent = ar.period_number;
            const statusEl = document.getElementById('cpLiveStatus');
            statusEl.textContent = ar.status.toUpperCase();
            statusEl.className = 'badge ms-1 ' + (ar.status === 'locked' ? 'bg-danger' : 'bg-success');

            const presetEl = document.getElementById('cpPresetDisplay');
            if (ar.admin_preset_number !== null) {
                presetEl.innerHTML = `<span class="text-danger">MANUAL PRESET: #${ar.admin_preset_number}</span>`;
            } else {
                const modeLabel = data.auto_mode === 'lowest_payout' ? 'LOWEST PAYOUT' : 'RANDOM';
                presetEl.innerHTML = `<span class="text-success">AUTO (${modeLabel})</span>`;
            }

            const exp = data.exposure;
            document.getElementById('cpLiveStake').textContent = '🪙 ' + Number(exp.total_stake).toLocaleString();
            document.getElementById('cpLiveBetCount').textContent = exp.total_bets;
            document.getElementById('cpColorGreen').textContent = Number(exp.colors.green).toLocaleString();
            document.getElementById('cpColorViolet').textContent = Number(exp.colors.violet).toLocaleString();
            document.getElementById('cpColorRed').textContent = Number(exp.colors.red).toLocaleString();
            document.getElementById('cpSizeBig').textContent = Number(exp.sizes.big).toLocaleString();
            document.getElementById('cpSizeSmall').textContent = Number(exp.sizes.small).toLocaleString();

            for (let n = 0; n <= 9; n++) {
                const row = exp.numbers[n];
                document.querySelector('.js-num-direct-' + n).textContent = '🪙' + Number(row.direct_bet_amount).toLocaleString();
                document.querySelector('.js-num-payout-' + n).textContent = '🪙' + Number(row.projected_payout).toLocaleString();
                const profitEl = document.querySelector('.js-num-profit-' + n);
                profitEl.textContent = (row.net_house_profit >= 0 ? '+' : '') + '🪙' + Number(row.net_house_profit).toLocaleString();
                profitEl.className = (row.net_house_profit >= 0 ? 'text-success' : 'text-danger') + ' js-num-profit-' + n;

                const isPreset = ar.admin_preset_number === n;
                const card = document.querySelector('.js-matrix-card-' + n);
                const btn = document.querySelector('.js-num-btn-' + n);
                card.style.background = isPreset ? 'rgba(239,68,68,0.18)' : 'rgba(15,23,42,0.85)';
                card.style.borderColor = isPreset ? '#ef4444' : 'rgba(255,255,255,0.1)';
                btn.className = 'btn btn-sm mt-2 w-100 rounded-pill fw-bold js-set-preset-btn js-num-btn-' + n + (isPreset ? ' btn-danger' : ' btn-outline-warning');
                btn.textContent = isPreset ? 'PRESET ACTIVE' : 'Set #' + n;
            }

            const betsBody = document.getElementById('cpLiveBetsBody');
            if (!data.live_bets || data.live_bets.length === 0) {
                betsBody.innerHTML = '<tr><td colspan="4" class="text-center text-secondary py-3 small">No bets placed in this round yet.</td></tr>';
            } else {
                betsBody.innerHTML = data.live_bets.map(b => `
                    <tr>
                        <td class="small text-white fw-semibold">${b.player}</td>
                        <td><span class="badge bg-info bg-opacity-25 text-info text-uppercase">${b.bet_type}: ${b.bet_value}</span></td>
                        <td class="text-warning fw-bold small">🪙 ${Number(b.amount).toLocaleString()}</td>
                        <td class="text-secondary small">${b.created_at || ''}</td>
                    </tr>
                `).join('');
            }

            const settledBody = document.getElementById('cpRecentSettledBody');
            if (data.recent_settled && data.recent_settled.length > 0) {
                settledBody.innerHTML = data.recent_settled.map(sr => `
                    <tr>
                        <td class="font-monospace text-info small">${sr.period_number}</td>
                        <td>
                            <span class="badge ${String(sr.result_color).includes('green') ? 'bg-success' : 'bg-danger'}">${sr.result_number}</span>
                            <span class="small text-secondary text-uppercase ms-1">${sr.result_size}</span>
                        </td>
                        <td><span class="badge ${sr.result_source === 'admin_manual' ? 'bg-danger' : 'bg-dark border border-secondary'}" style="font-size: 9.5px;">${String(sr.result_source || 'auto').replace(/_/g, ' ').toUpperCase()}</span></td>
                        <td class="small"><span class="text-warning">🪙${Number(sr.total_bet_amount).toLocaleString()}</span> / <span class="text-success">🪙${Number(sr.total_payout_amount).toLocaleString()}</span></td>
                    </tr>
                `).join('');
            }

            updateTimersDisplay();
        } catch (e) {}
    }

    document.querySelectorAll('.js-set-preset-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const num = this.dataset.number;
            const url = presetUrlTemplate.replace('__ID__', currentRoundId);
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ preset_number: num === '' ? null : parseInt(num, 10) })
            });
            if (res.ok) {
                await refreshLive();
            } else {
                const err = await res.json();
                alert(err.message || 'Unable to set preset.');
            }
        });
    });

    updateTimersDisplay();
    setInterval(function () {
        Object.keys(roomTimers).forEach(k => {
            if (roomTimers[k] > 0) roomTimers[k]--;
        });
        updateTimersDisplay();
        if ((roomTimers[selectedRoom] || 0) === 0) {
            setTimeout(refreshLive, 600);
        }
    }, 1000);

    setInterval(refreshLive, 2000);
})();
</script>
@endpush
