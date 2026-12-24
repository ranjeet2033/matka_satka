@extends('matka.admin.layout')

@section('title', 'Withdrawals — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title"><span>🏦 User Withdrawal Requests</span></div>
    <table>
        <thead>
            <tr><th>Date</th><th>User</th><th>Amount</th><th>Method / Details</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($withdrawals as $w)
            <tr>
                <td>{{ $w->created_at?->format('d-m-Y H:i') }}</td>
                <td>{{ $w->user->username ?? $w->user->name ?? 'User' }}</td>
                <td style="color:#f8d866;font-weight:800;">₹{{ number_format((float) $w->amount, 0) }}</td>
                <td style="font-size:12px;">{{ strtoupper($w->payout_method ?? 'UPI') }}: {{ $w->upi_id ?? $w->bank_account_number ?? '-' }}</td>
                <td><span class="badge {{ $w->status === 'approved' ? 'badge-green' : ($w->status === 'rejected' ? 'badge-red' : 'badge-gold') }}">{{ strtoupper($w->status) }}</span></td>
                <td>
                    @if($w->status === 'pending')
                    <div style="display:flex;gap:6px;">
                        <form method="POST" action="{{ url('/admin/matka/withdrawals/' . $w->id . '/approve') }}">
                            @csrf <button type="submit" class="btn-green">Approve</button>
                        </form>
                        <form method="POST" action="{{ url('/admin/matka/withdrawals/' . $w->id . '/reject') }}">
                            @csrf <button type="submit" class="btn-red">Reject &amp; Refund</button>
                        </form>
                    </div>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#888;">No withdrawal requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $withdrawals->links() }}</div>
</div>
@endsection
