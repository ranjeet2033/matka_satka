@extends('matka.admin.layout')

@section('title', 'Withdrawals — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>🏦 User Withdrawal Requests</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="UPI, A/c or username...">
            <select name="status" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="approved" @selected($status === 'approved')>Approved</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="btn">Filter</button>
            @if($q || $status)<a href="{{ url('/admin/matka/withdrawals') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>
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
                <td style="font-size:12px;">
                    {{ strtoupper($w->payout_method ?? 'UPI') }}: {{ $w->upi_id ?? $w->bank_account_number ?? '-' }}
                    <button type="button" class="btn-outline" style="padding:2px 6px;font-size:10.5px;margin-left:4px;" onclick='openPayoutModal(@json($w))'>Details</button>
                </td>
                <td><span class="badge {{ $w->status === 'approved' ? 'badge-green' : ($w->status === 'rejected' ? 'badge-red' : 'badge-gold') }}">{{ strtoupper($w->status) }}</span></td>
                <td>
                    @if($w->status === 'pending')
                    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                        <form method="POST" action="{{ url('/admin/matka/withdrawals/' . $w->id . '/approve') }}" style="display:flex;gap:4px;align-items:center;">
                            @csrf
                            <input type="text" name="admin_utr_reference" placeholder="UTR (opt.)" style="width:95px;padding:4px 6px;font-size:11px;">
                            <button type="submit" class="btn-green">Approve</button>
                        </form>
                        <form method="POST" action="{{ url('/admin/matka/withdrawals/' . $w->id . '/reject') }}" onsubmit="return admConfirmSubmit(this, 'Reject withdrawal and refund ₹{{ $w->amount }} to user wallet?')">
                            @csrf <button type="submit" class="btn-red">Reject &amp; Refund</button>
                        </form>
                    </div>
                    @else
                        <small style="color:#aaa;">{{ $w->admin_utr_reference ?? '-' }}</small>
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

<!-- Payout Details Modal -->
<div id="payoutModal" class="adm-modal-backdrop" onclick="if(event.target===this) closePayoutModal()">
    <div class="adm-modal-box">
        <div class="card-title">
            <span>🏦 Payout Details</span>
            <button type="button" onclick="closePayoutModal()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <div id="payoutBody" style="font-size:13.5px;color:#e5e7eb;line-height:1.8;"></div>
    </div>
</div>
<script>
    function openPayoutModal(w) {
        document.getElementById('payoutBody').innerHTML = `
            <div><strong>UID:</strong> ${w.withdrawal_uid || '-'}</div>
            <div><strong>Amount:</strong> <span style="color:#f8d866;">₹${w.amount}</span></div>
            <div><strong>Method:</strong> ${(w.payout_method || 'upi').toUpperCase()}</div>
            <div><strong>UPI ID:</strong> ${w.upi_id || '-'}</div>
            <div><strong>Account Holder:</strong> ${w.account_holder_name || '-'}</div>
            <div><strong>Account No:</strong> ${w.bank_account_number || '-'}</div>
            <div><strong>IFSC:</strong> ${w.bank_ifsc || '-'}</div>
            <div><strong>Bank Name:</strong> ${w.bank_name || '-'}</div>
        `;
        document.getElementById('payoutModal').classList.add('open');
    }
    function closePayoutModal() {
        document.getElementById('payoutModal').classList.remove('open');
    }
</script>
@endsection
