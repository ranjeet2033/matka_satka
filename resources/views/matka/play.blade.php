@extends('matka.layout')

@section('title', 'Play Matka Online — Golden Morning')
@section('meta_description', 'Play Matka Online: Single Ank, Jodi, Single Patti, Double Patti, Triple Patti, Half Sangam & Full Sangam across Golden Morning, Kalyan, Main Bazar & Delhi markets.')
@section('canonical', url('/play'))

@push('styles')
<style>
    .game-type-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
    .gt-btn {
        background: #1a1a22; color: var(--text-muted); border: 1px solid rgba(212,175,55,0.28);
        padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;
    }
    .gt-btn.active {
        background: linear-gradient(135deg, #f8d866, #c99a24); color: #111; border-color: #f8d866;
    }
    .digit-grid {
        display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 12px;
    }
    .digit-chip {
        background: #181822; border: 1px solid rgba(212,175,55,0.35); color: #fff;
        padding: 10px 4px; border-radius: 8px; font-weight: 800; font-size: 15px; cursor: pointer;
        text-align: center; transition: all 0.12s ease;
    }
    .digit-chip:hover, .digit-chip.selected {
        background: linear-gradient(135deg, #f8d866, #d4af37); color: #111; transform: translateY(-1px);
    }
    .stake-chips { display: flex; flex-wrap: wrap; gap: 6px; margin: 8px 0 12px; }
    .stake-chip {
        background: #1f1f2a; border: 1px solid rgba(212,175,55,0.3); color: var(--gold-1);
        padding: 5px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; cursor: pointer;
    }
    .stake-chip:hover { background: var(--gold-2); color: #111; }
    .slip-item {
        display: flex; justify-content: space-between; align-items: center; gap: 8px;
        background: #181822; border: 1px solid rgba(212,175,55,0.25); padding: 8px 10px;
        border-radius: 8px; margin-bottom: 6px; font-size: 12.5px;
    }
    @media (max-width: 640px) {
        .gt-btn { padding: 6px 9px; font-size: 11px; flex: 1 1 auto; text-align: center; }
        .digit-grid { gap: 6px; }
        .digit-chip { padding: 9px 2px; font-size: 14px; }
        #selectedMarketResult { font-size: 1rem !important; }
        .play-top-grid, .play-input-grid { grid-template-columns: 1fr !important; }
    }
</style>
@endpush

@section('content')
<div class="gm-container">

    <!-- Market Live Header -->
    <div class="gm-card">
        <div class="gm-section-body" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div>
                <div style="font-size:12px;color:var(--text-muted);">Selected Market</div>
                <div id="selectedMarketTitle" class="font-display" style="font-size:1.25rem;font-weight:800;color:var(--gold-1);">
                    {{ $selectedMarket->name ?? 'GOLDEN MORNING' }}
                </div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:11px;color:var(--text-muted);">Current Result</div>
                <div id="selectedMarketResult" style="font-size:1.2rem;font-weight:800;color:#fff;">
                    @if($selectedMarket)
                        {{ $selectedMarket->category === 'delhi' ? ($selectedMarket->current_jodi ?? '--') : ($selectedMarket->formattedOpenPatti() . ' - ' . ($selectedMarket->current_jodi ?? '**') . ' - ' . $selectedMarket->formattedClosePatti()) }}
                    @endif
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text-muted);">Wallet Balance</div>
                <div id="playWalletBalance" style="font-size:1.2rem;font-weight:800;color:#86efac;">
                    @auth ₹{{ number_format((float) auth()->user()->coins, 0) }} @else Guest @endauth
                </div>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">

        <!-- Interactive Play Builder -->
        <div class="gm-card">
            <div class="gm-section-header">🎮 Interactive Matka Play</div>
            <div class="gm-section-body">
                @auth
                <div class="play-top-grid" style="display:grid;grid-template-columns:2fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Market</label>
                        <select id="marketSelect" onchange="onMarketChange()" style="width:100%;padding:9px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                            @foreach($markets as $m)
                                <option value="{{ $m->id }}"
                                    data-name="{{ $m->name }}"
                                    data-result="{{ $m->category === 'delhi' ? ($m->current_jodi ?? '--') : ($m->formattedOpenPatti() . ' - ' . ($m->current_jodi ?? '**') . ' - ' . $m->formattedClosePatti()) }}"
                                    @selected($selectedMarket && $selectedMarket->id === $m->id)>
                                    {{ $m->name }} ({{ $m->open_time }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Session</label>
                        <select id="sessionSelect" style="width:100%;padding:9px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                            <option value="open">Open</option>
                            <option value="close">Close</option>
                            <option value="jodi">Jodi</option>
                            <option value="sangam">Sangam</option>
                        </select>
                    </div>
                </div>

                <!-- Game Type Tabs -->
                <div class="game-type-tabs">
                    <button type="button" class="gt-btn active" onclick="selectGameType('single_ank', this)">Single Ank (9.5x)</button>
                    <button type="button" class="gt-btn" onclick="selectGameType('jodi', this)">Jodi (95x)</button>
                    <button type="button" class="gt-btn" onclick="selectGameType('single_patti', this)">Single Patti (140x)</button>
                    <button type="button" class="gt-btn" onclick="selectGameType('double_patti', this)">Double Patti (280x)</button>
                    <button type="button" class="gt-btn" onclick="selectGameType('triple_patti', this)">Triple Patti (700x)</button>
                    <button type="button" class="gt-btn" onclick="selectGameType('half_sangam', this)">Half Sangam (1000x)</button>
                    <button type="button" class="gt-btn" onclick="selectGameType('full_sangam', this)">Full Sangam (10000x)</button>
                </div>

                <!-- Quick Number Picker -->
                <div id="quickPickerWrap"></div>

                <!-- Manual Digit & Stake -->
                <div class="play-input-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:8px;">
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Selected Number</label>
                        <input type="text" id="digitInput" placeholder="e.g. 5" style="width:100%;padding:10px;background:#101016;color:#fff;border:1px solid var(--border-gold);border-radius:8px;font-weight:800;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Points (₹)</label>
                        <input type="number" id="amountInput" value="100" min="10" max="50000" oninput="updatePayoutPreview()" style="width:100%;padding:10px;background:#101016;color:#fff;border:1px solid var(--border-gold);border-radius:8px;font-weight:800;">
                    </div>
                </div>

                <div class="stake-chips">
                    @foreach([10, 50, 100, 500, 1000, 5000] as $amt)
                        <button type="button" class="stake-chip" onclick="setStake({{ $amt }})">₹{{ $amt }}</button>
                    @endforeach
                </div>

                <div style="background:#181820;padding:10px;border-radius:8px;margin-bottom:12px;font-size:13px;display:flex;justify-content:space-between;">
                    <span>Potential Win:</span>
                    <strong id="payoutPreview" style="color:var(--gold-1);">₹950</strong>
                </div>

                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn-outline-gold" style="flex:1;justify-content:center;padding:11px;" onclick="addToSlip()">
                        + Add to Bet Slip
                    </button>
                    <button type="button" class="btn-gold" style="flex:1;justify-content:center;padding:11px;" onclick="placeSingleNow()">
                        Place Bet Now →
                    </button>
                </div>
                @else
                <div style="text-align:center;padding:24px 12px;">
                    <p style="color:var(--text-muted);margin-bottom:14px;">खेलने के लिए कृपया अपने अकाउंट में लॉगिन करें।</p>
                    <a href="{{ url('/showlogin') }}" class="btn-gold">Sign In to Play</a>
                    <a href="{{ url('/showregister') }}" class="btn-outline-gold">Register</a>
                </div>
                @endauth
            </div>
        </div>

        <!-- Multi-Bid Bet Slip & Rate Chart -->
        <div style="display:flex;flex-direction:column;gap:16px;">
            @auth
            <div class="gm-card" style="margin-bottom:0;">
                <div class="gm-section-header">🧾 Bet Slip (<span id="slipCount">0</span>)</div>
                <div class="gm-section-body">
                    <div id="betSlipList" style="max-height:240px;overflow-y:auto;margin-bottom:10px;">
                        <p style="font-size:12px;color:var(--text-muted);text-align:center;">Click "+ Add to Bet Slip" to queue multiple numbers.</p>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.08);">
                        <span>Total Stake: <strong id="slipTotalStake" style="color:#fff;">₹0</strong></span>
                        <span>Max Win: <strong id="slipTotalWin" style="color:var(--gold-1);">₹0</strong></span>
                    </div>
                    <button type="button" id="submitSlipBtn" class="btn-gold" style="width:100%;justify-content:center;padding:11px;" onclick="submitSlip()">
                        Submit All Bets →
                    </button>
                </div>
            </div>
            @endauth

            <div class="gm-card" style="margin-bottom:0;">
                <div class="gm-section-header">📜 Matka Payout Rates</div>
                <div class="gm-section-body">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        @foreach($payouts as $type => $mult)
                        <tr>
                            <td style="padding:6px;border-bottom:1px solid rgba(255,255,255,0.08);text-transform:capitalize;">{{ str_replace('_', ' ', $type) }}</td>
                            <td style="padding:6px;border-bottom:1px solid rgba(255,255,255,0.08);text-align:right;color:var(--gold-1);font-weight:700;">10 ka {{ $mult * 10 }} ({{ $mult }}x)</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>

    @auth
    <div class="gm-card" style="margin-top:16px;">
        <div class="gm-section-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <span>🕒 My Recent Matka Bets</span>
            <select id="myBetFilter" onchange="filterMyBets()" style="padding:4px 10px;background:#111;color:#f8d866;border:1px solid rgba(255,255,255,0.2);border-radius:6px;font-size:12px;">
                <option value="all">All Status</option>
                <option value="PENDING">Pending</option>
                <option value="WON">Won</option>
                <option value="LOST">Lost</option>
                <option value="CANCELLED">Cancelled</option>
            </select>
        </div>
        <div class="gm-section-body" style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;" id="myBetsTable">
                <thead>
                    <tr style="color:var(--gold-1);border-bottom:1px solid var(--border-gold);">
                        <th style="padding:8px;text-align:left;">Market</th>
                        <th style="padding:8px;">Type</th>
                        <th style="padding:8px;">Digit</th>
                        <th style="padding:8px;">Amount</th>
                        <th style="padding:8px;">Status</th>
                        <th style="padding:8px;">Win</th>
                        <th style="padding:8px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myBets as $bet)
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;">
                        <td style="padding:8px;text-align:left;">{{ $bet->market->name ?? '-' }}</td>
                        <td style="padding:8px;">{{ strtoupper(str_replace('_', ' ', $bet->game_type)) }} ({{ $bet->session }})</td>
                        <td style="padding:8px;font-weight:800;color:var(--gold-1);">{{ $bet->digit }}</td>
                        <td style="padding:8px;">₹{{ number_format((float) $bet->amount, 0) }}</td>
                        <td style="padding:8px;">{{ strtoupper($bet->status) }}</td>
                        <td style="padding:8px;color:#86efac;">₹{{ number_format((float) $bet->win_amount, 0) }}</td>
                        <td style="padding:8px;">
                            @if($bet->status === 'pending')
                            <form method="POST" action="{{ url('/play/bet/' . $bet->id . '/cancel') }}" onsubmit="return gmConfirmSubmit(this, 'Cancel this bet and refund ₹{{ $bet->amount }} to your wallet?')">
                                @csrf
                                <button type="submit" class="btn-red" style="padding:4px 10px;font-size:11px;">Cancel</button>
                            </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="padding:14px;text-align:center;color:var(--text-muted);">No bets placed yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endauth
</div>
@endsection

@push('scripts')
<script>
    const payouts = @json($payouts);
    let currentGameType = 'single_ank';
    let betSlip = [];

    const popularSinglePattis = ['120','134','145','158','160','179','236','248','250','269','347','358','457','567','678'];
    const popularDoublePattis = ['118','122','224','244','335','388','446','556','668','778','880','110','220','330','440'];
    const triplePattis = ['000','111','222','333','444','555','666','777','888','999'];

    function onMarketChange() {
        const sel = document.getElementById('marketSelect');
        const opt = sel.options[sel.selectedIndex];
        document.getElementById('selectedMarketTitle').textContent = opt.getAttribute('data-name');
        document.getElementById('selectedMarketResult').textContent = opt.getAttribute('data-result');
    }

    function selectGameType(type, btn) {
        currentGameType = type;
        document.querySelectorAll('.gt-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const sess = document.getElementById('sessionSelect');
        if (type === 'jodi') sess.value = 'jodi';
        else if (type.includes('sangam')) sess.value = 'sangam';
        else if (sess.value === 'jodi' || sess.value === 'sangam') sess.value = 'open';

        document.getElementById('digitInput').value = '';
        renderQuickPicker();
        updatePayoutPreview();
    }

    function renderQuickPicker() {
        const wrap = document.getElementById('quickPickerWrap');
        const input = document.getElementById('digitInput');
        if (currentGameType === 'single_ank') {
            input.placeholder = '0 - 9';
            wrap.innerHTML = `<div class="digit-grid">${[0,1,2,3,4,5,6,7,8,9].map(d => `<button type="button" class="digit-chip" onclick="pickDigit('${d}')">${d}</button>`).join('')}</div>`;
        } else if (currentGameType === 'jodi') {
            input.placeholder = '00 - 99 (e.g. 57)';
            const allJodis = Array.from({length: 100}, (_, i) => String(i).padStart(2, '0'));
            wrap.innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:12px;color:var(--text-muted);">Tap any Jodi (00 - 99):</span>
                    <button type="button" class="btn-outline-gold" style="padding:3px 8px;font-size:11px;" onclick="document.getElementById('fullJodiGrid').style.maxHeight = document.getElementById('fullJodiGrid').style.maxHeight === 'none' ? '145px' : 'none'">Expand All 00-99 ▾</button>
                </div>
                <div id="fullJodiGrid" class="digit-grid" style="max-height:145px;overflow-y:auto;">${allJodis.map(d => `<button type="button" class="digit-chip" onclick="pickDigit('${d}')">${d}</button>`).join('')}</div>`;
        } else if (currentGameType === 'single_patti') {
            input.placeholder = '3-digit Single Patti (e.g. 160)';
            wrap.innerHTML = `<div class="digit-grid">${popularSinglePattis.map(d => `<button type="button" class="digit-chip" onclick="pickDigit('${d}')">${d}</button>`).join('')}</div>`;
        } else if (currentGameType === 'double_patti') {
            input.placeholder = '3-digit Double Patti (e.g. 224)';
            wrap.innerHTML = `<div class="digit-grid">${popularDoublePattis.map(d => `<button type="button" class="digit-chip" onclick="pickDigit('${d}')">${d}</button>`).join('')}</div>`;
        } else if (currentGameType === 'triple_patti') {
            input.placeholder = '3-digit Triple Patti (e.g. 777)';
            wrap.innerHTML = `<div class="digit-grid">${triplePattis.map(d => `<button type="button" class="digit-chip" onclick="pickDigit('${d}')">${d}</button>`).join('')}</div>`;
        } else if (currentGameType === 'half_sangam') {
            input.placeholder = 'OpenPatti-CloseAnk (e.g. 160-3)';
            wrap.innerHTML = `<p style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">Format: <strong>Open Patti - Close Ank</strong> (e.g. <code>160-3</code>)</p>`;
        } else {
            input.placeholder = 'OpenPatti-ClosePatti (e.g. 160-689)';
            wrap.innerHTML = `<p style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">Format: <strong>Open Patti - Close Patti</strong> (e.g. <code>160-689</code>)</p>`;
        }
    }

    function pickDigit(val) {
        document.getElementById('digitInput').value = val;
    }

    function setStake(amt) {
        document.getElementById('amountInput').value = amt;
        updatePayoutPreview();
    }

    function updatePayoutPreview() {
        const amt = parseFloat(document.getElementById('amountInput').value || 0);
        const mult = payouts[currentGameType] || 9.5;
        document.getElementById('payoutPreview').textContent = '₹' + Math.round(amt * mult).toLocaleString();
    }

    function addToSlip() {
        const marketSel = document.getElementById('marketSelect');
        const digit = document.getElementById('digitInput').value.trim();
        const amount = parseFloat(document.getElementById('amountInput').value || 0);
        const session = document.getElementById('sessionSelect').value;

        if (!digit) return gmToast('Please select or enter a number.', true);
        if (amount < 10) return gmToast('Minimum bet amount is ₹10.', true);

        const mult = payouts[currentGameType] || 9.5;
        betSlip.push({
            market_id: parseInt(marketSel.value),
            market_name: marketSel.options[marketSel.selectedIndex].getAttribute('data-name'),
            session,
            game_type: currentGameType,
            digit,
            amount,
            potential_win: Math.round(amount * mult)
        });
        renderSlip();
    }

    function removeFromSlip(idx) {
        betSlip.splice(idx, 1);
        renderSlip();
    }

    function renderSlip() {
        const list = document.getElementById('betSlipList');
        document.getElementById('slipCount').textContent = betSlip.length;
        if (betSlip.length === 0) {
            list.innerHTML = `<p style="font-size:12px;color:var(--text-muted);text-align:center;">Click "+ Add to Bet Slip" to queue multiple numbers.</p>`;
            document.getElementById('slipTotalStake').textContent = '₹0';
            document.getElementById('slipTotalWin').textContent = '₹0';
            return;
        }
        let totalStake = 0, totalWin = 0;
        list.innerHTML = betSlip.map((item, i) => {
            totalStake += item.amount;
            totalWin += item.potential_win;
            return `<div class="slip-item">
                <div>
                    <strong style="color:var(--gold-1);">${item.digit}</strong>
                    <span style="color:var(--text-muted);">(${item.market_name} • ${item.game_type.replace('_', ' ')})</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <strong>₹${item.amount}</strong>
                    <button type="button" onclick="removeFromSlip(${i})" style="background:none;border:none;color:#ef4444;cursor:pointer;font-weight:800;">✕</button>
                </div>
            </div>`;
        }).join('');
        document.getElementById('slipTotalStake').textContent = '₹' + totalStake.toLocaleString();
        document.getElementById('slipTotalWin').textContent = '₹' + totalWin.toLocaleString();
    }

    async function placeSingleNow() {
        addToSlip();
        if (betSlip.length > 0) await submitSlip();
    }

    async function submitSlip() {
        if (betSlip.length === 0) return gmToast('Your bet slip is empty.', true);
        const btn = document.getElementById('submitSlipBtn');
        btn.disabled = true;
        btn.textContent = 'Placing Bets...';
        try {
            const res = await fetch('{{ url('/play/bet-batch') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ items: betSlip })
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                gmToast(data.message || 'Failed to place bet.', true);
                return;
            }
            gmToast(data.message);
            if (typeof data.balance !== 'undefined') {
                const balEl = document.getElementById('playWalletBalance');
                if (balEl) balEl.textContent = '₹' + Math.round(Number(data.balance)).toLocaleString();
            }
            betSlip = [];
            renderSlip();
            setTimeout(() => window.location.reload(), 650);
        } catch (e) {
            gmToast('Network error placing bets.', true);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Submit All Bets →';
        }
    }

    function filterMyBets() {
        const status = document.getElementById('myBetFilter').value;
        document.querySelectorAll('#myBetsTable tbody tr').forEach(row => {
            if (row.cells.length < 5) return;
            const rowStatus = (row.cells[4].textContent || '').trim();
            row.style.display = (status === 'all' || rowStatus === status) ? '' : 'none';
        });
    }

    @auth
    renderQuickPicker();
    updatePayoutPreview();
    @endauth
</script>
@endpush
