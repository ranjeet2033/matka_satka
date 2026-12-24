@extends('matka.admin.layout')

@section('title', 'UPI Deposits — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title"><span>💳 User UPI Deposits</span></div>
    <table>
        <thead>
            <tr><th>Date</th><th>User</th><th>Amount</th><th>UTR</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($deposits as $d)
            <tr>
                <td>{{ $d->created_at?->format('d-m-Y H:i') }}</td>
                <td>{{ $d->user->username ?? $d->user->name ?? 'User' }}</td>
                <td style="color:#f8d866;font-weight:800;">₹{{ number_format((float) $d->amount, 0) }}</td>
                <td>{{ $d->utr_number ?? '-' }}</td>
                <td><span class="badge {{ $d->status === 'approved' ? 'badge-green' : ($d->status === 'rejected' ? 'badge-red' : 'badge-gold') }}">{{ strtoupper($d->status) }}</span></td>
                <td>
                    @if($d->status === 'pending')
                    <div style="display:flex;gap:6px;">
                        <form method="POST" action="{{ url('/admin/matka/deposits/' . $d->id . '/approve') }}">
                            @csrf <button type="submit" class="btn-green">Approve</button>
                        </form>
                        <form method="POST" action="{{ url('/admin/matka/deposits/' . $d->id . '/reject') }}">
                            @csrf <button type="submit" class="btn-red">Reject</button>
                        </form>
                    </div>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#888;">No deposit requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $deposits->links() }}</div>
</div>
@endsection
