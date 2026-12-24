@extends('matka.admin.layout')

@section('title', 'Admin Dashboard — Golden Morning')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:18px;">
    <div class="card" style="margin-bottom:0;"><div style="font-size:12px;color:#aaa;">Active Markets</div><div style="font-size:22px;font-weight:800;color:#f8d866;">{{ $stats['active_markets'] }} / {{ $stats['total_markets'] }}</div></div>
    <div class="card" style="margin-bottom:0;"><div style="font-size:12px;color:#aaa;">Today Results</div><div style="font-size:22px;font-weight:800;color:#86efac;">{{ $stats['today_results'] }}</div></div>
    <div class="card" style="margin-bottom:0;"><div style="font-size:12px;color:#aaa;">Pending Bets</div><div style="font-size:22px;font-weight:800;color:#f8d866;">{{ $stats['pending_bets'] }}</div></div>
    <div class="card" style="margin-bottom:0;"><div style="font-size:12px;color:#aaa;">Bet Volume</div><div style="font-size:22px;font-weight:800;color:#fff;">₹{{ number_format((float) $stats['total_bet_volume'], 0) }}</div></div>
    <div class="card" style="margin-bottom:0;"><div style="font-size:12px;color:#aaa;">Pending Deposits</div><div style="font-size:22px;font-weight:800;color:#86efac;">{{ $stats['pending_deposits'] }}</div></div>
    <div class="card" style="margin-bottom:0;"><div style="font-size:12px;color:#aaa;">Pending Withdrawals</div><div style="font-size:22px;font-weight:800;color:#fca5a5;">{{ $stats['pending_withdrawals'] }}</div></div>
</div>

<!-- Declare / Update Live Result Form -->
<div class="card">
    <div class="card-title">
        <span>⚡ Declare / Update Live Market Result</span>
        <span class="badge badge-gold">Auto-updates Charts &amp; Settles Bets</span>
    </div>
    <form method="POST" action="{{ url('/admin/matka/declare-result') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;align-items:end;">
        @csrf
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Market</label>
            <select name="market_id" required style="width:100%;">
                @foreach($markets as $m)
                    <option value="{{ $m->id }}">{{ $m->name }} ({{ strtoupper($m->category) }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Date</label>
            <input type="date" name="result_date" value="{{ date('Y-m-d') }}" required style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Open Patti (3-digit)</label>
            <input type="text" name="open_patti" id="adm_open_patti" oninput="autoCalcJodi()" placeholder="e.g. 160" style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Jodi (auto: <span id="adm_ank_preview" style="color:#f8d866;">--</span>)</label>
            <input type="text" name="jodi" id="adm_jodi" placeholder="auto or e.g. 73" style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Close Patti (3-digit)</label>
            <input type="text" name="close_patti" id="adm_close_patti" oninput="autoCalcJodi()" placeholder="e.g. 689" style="width:100%;">
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Starline Slot (opt.)</label>
            <input type="text" name="slot_label" placeholder="e.g. 09:30 AM" style="width:100%;">
        </div>
        <div>
            <label style="display:flex;align-items:center;gap:6px;font-size:12px;margin-bottom:6px;color:#f8d866;">
                <input type="checkbox" name="is_live" value="1" checked> Set Live Ticker
            </label>
            <button type="submit" class="btn" style="width:100%;justify-content:center;">Declare &amp; Settle</button>
        </div>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:16px;">
    <div class="card" style="overflow-x:auto;">
        <div class="card-title">
            <span>📅 Today's Declared Results</span>
            <a href="{{ url('/admin/matka/results') }}" class="btn-outline">All History →</a>
        </div>
        <table>
            <thead>
                <tr><th>Market</th><th>Open</th><th>Jodi</th><th>Close</th><th>Slot</th></tr>
            </thead>
            <tbody>
                @forelse($todayResults as $tr)
                <tr>
                    <td><strong>{{ $tr->market->name ?? '-' }}</strong></td>
                    <td>{{ $tr->open_patti ?? '-' }}</td>
                    <td style="color:#f8d866;font-weight:800;">{{ $tr->jodi ?? $tr->open_ank ?? '-' }}</td>
                    <td>{{ $tr->close_patti ?? '-' }}</td>
                    <td>{{ $tr->slot_label ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#888;">No results declared today yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="overflow-x:auto;">
        <div class="card-title">
            <span>🧾 Recent Matka Bets</span>
            <a href="{{ url('/admin/matka/bets') }}" class="btn-outline">All Bets →</a>
        </div>
        <table>
            <thead>
                <tr><th>User</th><th>Market</th><th>Type</th><th>Digit</th><th>Amount</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($recentBets as $b)
                <tr>
                    <td>{{ $b->user->username ?? $b->user->name ?? 'User' }}</td>
                    <td>{{ $b->market->name ?? '-' }}</td>
                    <td>{{ $b->game_type }} ({{ $b->session }})</td>
                    <td><strong style="color:#f8d866;">{{ $b->digit }}</strong></td>
                    <td>₹{{ number_format((float) $b->amount, 0) }}</td>
                    <td><span class="badge {{ $b->status === 'won' ? 'badge-green' : ($b->status === 'lost' ? 'badge-red' : 'badge-gold') }}">{{ strtoupper($b->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#888;">No bets yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
    function calcAnk(patti) {
        const d = (patti || '').replace(/\D/g, '');
        if (d.length !== 3) return '';
        return String((parseInt(d[0]) + parseInt(d[1]) + parseInt(d[2])) % 10);
    }
    function autoCalcJodi() {
        const oa = calcAnk(document.getElementById('adm_open_patti').value);
        const ca = calcAnk(document.getElementById('adm_close_patti').value);
        const preview = (oa || '*') + (ca || '*');
        document.getElementById('adm_ank_preview').textContent = preview;
        if (oa && ca) {
            document.getElementById('adm_jodi').value = oa + ca;
        }
    }
</script>
@endsection
