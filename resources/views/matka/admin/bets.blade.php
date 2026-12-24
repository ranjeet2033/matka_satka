@extends('matka.admin.layout')

@section('title', 'Matka Bets — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>🎲 All Matka Bets</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="User or digit...">
            <select name="market_id" onchange="this.form.submit()">
                <option value="">All Markets</option>
                @foreach($markets as $m)
                    <option value="{{ $m->id }}" @selected((int) $marketId === $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="won" @selected($status === 'won')>Won</option>
                <option value="lost" @selected($status === 'lost')>Lost</option>
                <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
            </select>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
            <button type="submit" class="btn">Filter</button>
            @if($q || $marketId || $status || $date)<a href="{{ url('/admin/matka/bets') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>
    <table>
        <thead>
            <tr><th>Date</th><th>User</th><th>Market</th><th>Game</th><th>Digit</th><th>Amount</th><th>Status</th><th>Win</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($bets as $b)
            <tr>
                <td>{{ $b->bet_date?->format('d-m-Y') }}</td>
                <td>{{ $b->user->username ?? $b->user->name ?? 'User' }}</td>
                <td>{{ $b->market->name ?? '-' }}</td>
                <td>{{ $b->game_type }} ({{ $b->session }})</td>
                <td style="color:#f8d866;font-weight:700;">{{ $b->digit }}</td>
                <td>₹{{ number_format((float) $b->amount, 0) }}</td>
                <td><span class="badge {{ $b->status === 'won' ? 'badge-green' : ($b->status === 'lost' || $b->status === 'cancelled' ? 'badge-red' : 'badge-gold') }}">{{ strtoupper($b->status) }}</span></td>
                <td style="color:#86efac;">₹{{ number_format((float) $b->win_amount, 0) }}</td>
                <td>
                    @if($b->status === 'pending')
                    <div style="display:flex;gap:5px;flex-wrap:wrap;">
                        <form method="POST" action="{{ url('/admin/matka/bets/' . $b->id . '/settle') }}" onsubmit="return admConfirmSubmit(this, 'Mark bet as WON and credit ₹{{ $b->potential_win }}?')">
                            @csrf <input type="hidden" name="outcome" value="won">
                            <button type="submit" class="btn-green" style="padding:4px 8px;font-size:11px;">Won</button>
                        </form>
                        <form method="POST" action="{{ url('/admin/matka/bets/' . $b->id . '/settle') }}" onsubmit="return admConfirmSubmit(this, 'Mark bet as LOST?')">
                            @csrf <input type="hidden" name="outcome" value="lost">
                            <button type="submit" class="btn-outline" style="padding:4px 8px;font-size:11px;">Lost</button>
                        </form>
                        <form method="POST" action="{{ url('/admin/matka/bets/' . $b->id . '/cancel') }}" onsubmit="return admConfirmSubmit(this, 'Cancel bet and refund ₹{{ $b->amount }} to user wallet?')">
                            @csrf
                            <button type="submit" class="btn-red" style="padding:4px 8px;font-size:11px;">Refund</button>
                        </form>
                    </div>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;color:#888;">No bets found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $bets->links() }}</div>
</div>
@endsection
