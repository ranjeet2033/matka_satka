@extends('matka.layout')

@section('title', 'My History — Golden Morning Matka')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="gm-container">
    <!-- My Matka Bets History -->
    <div class="gm-card">
        <div class="gm-section-header"><i class="fa-solid fa-clock-rotate-left"></i> My Matka Bet History</div>
        <div class="gm-section-body">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
                <select name="market_id" onchange="this.form.submit()" style="padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    <option value="">All Markets</option>
                    @foreach($markets as $m)
                        <option value="{{ $m->id }}" @selected((int) $marketId === $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()" style="padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    <option value="">All Status</option>
                    <option value="pending" @selected($status === 'pending')>Pending</option>
                    <option value="won" @selected($status === 'won')>Won</option>
                    <option value="lost" @selected($status === 'lost')>Lost</option>
                    <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
                </select>
                @if($status || $marketId)<a href="{{ url('/history') }}" class="btn-outline-gold">Reset</a>@endif
            </form>

            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                    <thead>
                        <tr style="color:var(--gold-1);border-bottom:1px solid var(--border-gold);">
                            <th style="padding:8px;text-align:left;">Date</th>
                            <th style="padding:8px;text-align:left;">Market</th>
                            <th style="padding:8px;">Type</th>
                            <th style="padding:8px;">Digit</th>
                            <th style="padding:8px;">Amount</th>
                            <th style="padding:8px;">Status</th>
                            <th style="padding:8px;">Win</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bets as $b)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;">
                            <td style="padding:8px;text-align:left;color:var(--text-muted);white-space:nowrap;">{{ $b->bet_date?->format('d-m-Y') }}</td>
                            <td style="padding:8px;text-align:left;">{{ $b->market->name ?? '-' }}</td>
                            <td style="padding:8px;">{{ strtoupper(str_replace('_', ' ', $b->game_type)) }} ({{ $b->session }})</td>
                            <td style="padding:8px;font-weight:800;color:var(--gold-1);">{{ $b->digit }}</td>
                            <td style="padding:8px;">₹{{ number_format((float) $b->amount, 0) }}</td>
                            <td style="padding:8px;font-weight:700;color:{{ $b->status === 'won' ? '#86efac' : ($b->status === 'lost' ? '#fca5a5' : '#f8d866') }};">{{ strtoupper($b->status) }}</td>
                            <td style="padding:8px;color:#86efac;font-weight:700;">₹{{ number_format((float) $b->win_amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" style="padding:14px;text-align:center;color:var(--text-muted);">No bets found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $bets->links() }}
        </div>
    </div>

    <!-- My Points & Wallet Ledger -->
    <div class="gm-card">
        <div class="gm-section-header"><i class="fa-solid fa-wallet"></i> My Points Ledger History</div>
        <div class="gm-section-body" style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                <thead>
                    <tr style="color:var(--gold-1);border-bottom:1px solid var(--border-gold);">
                        <th style="padding:8px;text-align:left;">Date</th>
                        <th style="padding:8px;text-align:left;">Description</th>
                        <th style="padding:8px;">Points</th>
                        <th style="padding:8px;">Balance After</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ledger as $tx)
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;">
                        <td style="padding:8px;text-align:left;color:var(--text-muted);white-space:nowrap;">{{ $tx->created_at?->format('d-m-Y H:i') }}</td>
                        <td style="padding:8px;text-align:left;">{{ $tx->description }}</td>
                        <td style="padding:8px;font-weight:800;color:{{ $tx->points_delta >= 0 ? '#86efac' : '#fca5a5' }};">{{ $tx->points_delta >= 0 ? '+' : '' }}₹{{ number_format((float) $tx->points_delta, 0) }}</td>
                        <td style="padding:8px;font-weight:700;color:var(--gold-1);">₹{{ number_format((float) $tx->balance_after, 0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="padding:14px;text-align:center;color:var(--text-muted);">No ledger transactions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
