@extends('matka.admin.layout')

@section('title', 'UPI Deposits & Payment Settings — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>💳 User UPI Deposits</span>
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <a href="{{ url('/admin/matka/settings') }}" class="btn-outline"><i class="fa-solid fa-gear"></i> UPI Settings</a>
        </div>
    </div>
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
        <input type="text" name="q" value="{{ $q }}" placeholder="UTR or username...">
        <select name="status" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="pending" @selected($status === 'pending')>Pending</option>
            <option value="approved" @selected($status === 'approved')>Approved</option>
            <option value="rejected" @selected($status === 'rejected')>Rejected</option>
        </select>
        <button type="submit" class="btn">Filter</button>
        @if($q || $status)<a href="{{ url('/admin/matka/deposits') }}" class="btn-outline">Reset</a>@endif
    </form>
    <table>
        <thead>
            <tr><th>Date</th><th>User</th><th>Amount</th><th>UTR</th><th>Receipt</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($deposits as $d)
            <tr>
                <td>{{ $d->created_at?->format('d-m-Y H:i') }}</td>
                <td>{{ $d->user->username ?? $d->user->name ?? 'User' }}</td>
                <td style="color:#f8d866;font-weight:800;">₹{{ number_format((float) $d->amount, 0) }}</td>
                <td>{{ $d->utr_number ?? '-' }}</td>
                <td>
                    @if($d->screenshot_path)
                        @php
                            $depFile = basename($d->screenshot_path);
                            $depUrl = file_exists(public_path('uploads/deposits/' . $depFile))
                                ? url('uploads/deposits/' . $depFile)
                                : url('storage/' . ltrim($d->screenshot_path, '/'));
                        @endphp
                        <button type="button" class="btn-outline" style="padding:3px 8px;font-size:11px;" onclick="openReceiptModal('{{ $depUrl }}', '{{ $d->utr_number }}', '{{ $d->amount }}')">View</button>
                    @else
                        -
                    @endif
                </td>
                <td><span class="badge {{ $d->status === 'approved' ? 'badge-green' : ($d->status === 'rejected' ? 'badge-red' : 'badge-gold') }}">{{ strtoupper($d->status) }}</span></td>
                <td>
                    @if($d->status === 'pending')
                    <div style="display:flex;gap:6px;">
                        <form method="POST" action="{{ url('/admin/matka/deposits/' . $d->id . '/approve') }}">
                            @csrf <button type="submit" class="btn-green">Approve</button>
                        </form>
                        <form method="POST" action="{{ url('/admin/matka/deposits/' . $d->id . '/reject') }}" onsubmit="return admConfirmSubmit(this, 'Reject this ₹{{ $d->amount }} deposit request?')">
                            @csrf <button type="submit" class="btn-red">Reject</button>
                        </form>
                    </div>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#888;">No deposit requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $deposits->links() }}</div>
</div>

<!-- Receipt Preview Modal -->
<div id="receiptModal" class="adm-modal-backdrop" onclick="if(event.target===this) closeReceiptModal()">
    <div class="adm-modal-box" style="text-align:center;">
        <div class="card-title">
            <span>🧾 Payment Receipt</span>
            <button type="button" onclick="closeReceiptModal()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <div id="receiptMeta" style="font-size:13px;color:var(--gold-1);margin-bottom:10px;font-weight:700;"></div>
        <img id="receiptImg" src="" alt="Payment Screenshot" style="max-width:100%;max-height:60vh;border-radius:8px;border:1px solid var(--border-gold);">
    </div>
</div>
<script>
    function openReceiptModal(src, utr, amt) {
        document.getElementById('receiptImg').src = src;
        document.getElementById('receiptMeta').textContent = `Amount: ₹${amt} | UTR: ${utr}`;
        document.getElementById('receiptModal').classList.add('open');
    }
    function closeReceiptModal() {
        document.getElementById('receiptModal').classList.remove('open');
    }
</script>
@endsection
