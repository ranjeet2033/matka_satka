@extends('matka.admin.layout')

@section('title', 'Platform Ledger History — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span><i class="fa-solid fa-clock-rotate-left"></i> All Points &amp; Ledger History</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search user, TX ID, description...">
            <select name="type" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="deposit" @selected($type === 'deposit')>Deposit / Bonus</option>
                <option value="admin_adjustment" @selected($type === 'admin_adjustment')>Admin / Wallet Adjustment</option>
                <option value="referral_bonus" @selected($type === 'referral_bonus')>Referral Bonus</option>
            </select>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
            <button type="submit" class="btn">Filter</button>
            @if($q || $type || $date)<a href="{{ url('/admin/matka/history') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>

    <table>
        <thead>
            <tr><th>Date</th><th>TX ID</th><th>User</th><th>Description</th><th>Delta</th><th>Before</th><th>After</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($transactions as $tx)
            <tr>
                <td>{{ $tx->created_at?->format('d-m-Y H:i') }}</td>
                <td style="font-size:11.5px;color:#aaa;">{{ $tx->tx_uid }}</td>
                <td><strong>{{ $tx->user->username ?? $tx->user->name ?? 'User' }}</strong></td>
                <td>{{ $tx->description }}</td>
                <td style="font-weight:800;color:{{ $tx->points_delta >= 0 ? '#86efac' : '#fca5a5' }};">
                    {{ $tx->points_delta >= 0 ? '+' : '' }}₹{{ number_format((float) $tx->points_delta, 0) }}
                </td>
                <td>₹{{ number_format((float) $tx->balance_before, 0) }}</td>
                <td style="color:#f8d866;font-weight:700;">₹{{ number_format((float) $tx->balance_after, 0) }}</td>
                <td><span class="badge badge-green">{{ strtoupper($tx->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#888;">No ledger history found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $transactions->links() }}</div>
</div>
@endsection
