@extends('matka.layout')

@section('title', 'My Wallet & Points — Golden Morning Matka')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="gm-container">
    <!-- Wallet Stats Summary -->
    <div class="gm-card">
        <div class="gm-section-header"><i class="fa-solid fa-wallet"></i> Golden Morning Wallet &amp; Points</div>
        <div class="gm-section-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-bottom:14px;">
                <div style="background:#181822;border:1px solid var(--gold-2);border-radius:10px;padding:12px;">
                    <div style="font-size:11.5px;color:var(--text-muted);">Available Points</div>
                    <div style="font-size:1.55rem;font-weight:800;color:var(--gold-1);">₹{{ number_format((float) $user->coins, 0) }}</div>
                </div>
                <div style="background:#181822;border:1px solid rgba(34,197,94,0.35);border-radius:10px;padding:12px;">
                    <div style="font-size:11.5px;color:var(--text-muted);">Total Deposited</div>
                    <div style="font-size:1.35rem;font-weight:800;color:#86efac;">₹{{ number_format((float) $walletStats['total_deposited'], 0) }}</div>
                </div>
                <div style="background:#181822;border:1px solid rgba(56,189,248,0.35);border-radius:10px;padding:12px;">
                    <div style="font-size:11.5px;color:var(--text-muted);">Total Matka Won</div>
                    <div style="font-size:1.35rem;font-weight:800;color:#38bdf8;">₹{{ number_format((float) $walletStats['total_won'], 0) }}</div>
                </div>
                <div style="background:#181822;border:1px solid rgba(248,113,113,0.35);border-radius:10px;padding:12px;">
                    <div style="font-size:11.5px;color:var(--text-muted);">Total Withdrawn</div>
                    <div style="font-size:1.35rem;font-weight:800;color:#fca5a5;">₹{{ number_format((float) $walletStats['total_withdrawn'], 0) }}</div>
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ url('/play') }}" class="btn-gold"><i class="fa-solid fa-gamepad"></i> Play Matka →</a>
                <a href="{{ url('/profile') }}" class="btn-outline-gold"><i class="fa-solid fa-user"></i> Profile</a>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;">
        <!-- Add Points / UPI Deposit -->
        <div class="gm-card">
            <div class="gm-section-header"><i class="fa-solid fa-qrcode"></i> Add Points (UPI QR / ID)</div>
            <div class="gm-section-body">
                @if($paymentSettings['upi_enabled'])
                <div style="background:#181822;border:1px solid var(--border-gold);border-radius:10px;padding:12px;text-align:center;margin-bottom:14px;">
                    <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">Scan QR or Pay on UPI ID:</div>
                    @php
                        $upiUri = 'upi://pay?pa=' . urlencode($paymentSettings['upi_id']) . '&pn=' . urlencode($paymentSettings['upi_name']) . '&cu=INR';
                    @endphp
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($upiUri) }}" alt="UPI QR Code"
                         style="width:150px;height:150px;border-radius:8px;border:2px solid var(--gold-1);background:#fff;padding:4px;margin-bottom:8px;">
                    <div style="display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;">
                        <code id="merchantUpiText" style="background:#0a0a0e;padding:5px 10px;border-radius:6px;color:var(--gold-1);font-weight:700;font-size:13px;">{{ $paymentSettings['upi_id'] }}</code>
                        <button type="button" class="btn-outline-gold" style="padding:4px 10px;font-size:11px;" onclick="copyUpi()"><i class="fa-regular fa-copy"></i> Copy UPI</button>
                    </div>
                </div>

                <form method="POST" action="{{ route('ludo.wallet.deposit.upi') }}" enctype="multipart/form-data" style="display:grid;gap:10px;">
                    @csrf
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">
                            Amount (₹{{ $paymentSettings['min_deposit'] }} - ₹{{ number_format($paymentSettings['max_deposit']) }})
                        </label>
                        <input type="number" id="depAmount" name="amount" min="{{ $paymentSettings['min_deposit'] }}" max="{{ $paymentSettings['max_deposit'] }}" value="500" required
                               style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;">
                            @foreach([100, 500, 1000, 5000, 10000] as $chip)
                                <button type="button" class="btn-outline-gold" style="padding:3px 9px;font-size:11px;" onclick="document.getElementById('depAmount').value={{ $chip }}">₹{{ number_format($chip) }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">12-Digit UTR / Reference Number</label>
                        <input type="text" name="utr_number" minlength="8" maxlength="64" required placeholder="Enter UPI UTR number"
                               style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Payment Screenshot (Optional)</label>
                        <input type="file" name="screenshot" accept="image/*"
                               style="width:100%;padding:8px;background:#0a0a0e;color:#ccc;border:1px solid var(--border-gold);border-radius:8px;font-size:12px;">
                    </div>
                    <button type="submit" class="btn-gold" style="justify-content:center;padding:11px;">Submit Deposit Request →</button>
                </form>
                @else
                <p style="text-align:center;color:var(--text-muted);padding:16px;">UPI deposits are currently paused by Admin.</p>
                @endif
            </div>
        </div>

        <!-- Withdraw Points -->
        <div class="gm-card">
            <div class="gm-section-header"><i class="fa-solid fa-building-columns"></i> Withdraw Points</div>
            <div class="gm-section-body">
                <form method="POST" action="{{ route('ludo.wallet.withdraw') }}" style="display:grid;gap:10px;">
                    @csrf
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">
                            Withdraw Amount (₹{{ $paymentSettings['min_withdrawal'] }} - ₹{{ number_format($paymentSettings['max_withdrawal']) }})
                        </label>
                        <input type="number" id="wdAmount" name="amount" min="{{ $paymentSettings['min_withdrawal'] }}" max="{{ $paymentSettings['max_withdrawal'] }}" value="500" required
                               style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;">
                            @foreach([100, 500, 1000, 5000, 10000] as $chip)
                                <button type="button" class="btn-outline-gold" style="padding:3px 9px;font-size:11px;" onclick="document.getElementById('wdAmount').value={{ $chip }}">₹{{ number_format($chip) }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Payout Method</label>
                        <select name="payout_method" id="payoutMethodSelect" onchange="togglePayoutFields()"
                                style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                            <option value="upi">UPI (GPay / PhonePe / Paytm)</option>
                            <option value="bank_transfer">Bank Transfer (IMPS / NEFT)</option>
                        </select>
                    </div>
                    <div id="upiFields">
                        <label style="display:block;font-size:12px;color:var(--gold-1);margin-bottom:4px;">Your UPI ID</label>
                        <input type="text" name="upi_id" value="{{ old('upi_id', $user->upi_id ?? '') }}" placeholder="yourname@upi"
                               style="width:100%;padding:10px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <div id="bankFields" style="display:none;gap:8px;">
                        <input type="text" name="account_holder_name" placeholder="Account Holder Name" style="width:100%;padding:9px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                        <input type="text" name="bank_account_number" placeholder="Bank Account Number" style="width:100%;padding:9px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                        <input type="text" name="bank_ifsc" placeholder="IFSC Code (e.g. SBIN0001234)" style="width:100%;padding:9px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                        <input type="text" name="bank_name" placeholder="Bank Name (Optional)" style="width:100%;padding:9px;background:#0a0a0e;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    </div>
                    <button type="submit" class="btn-outline-gold" style="justify-content:center;padding:11px;">Request Withdrawal →</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Recent Deposits & Withdrawals -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;">
        <div class="gm-card">
            <div class="gm-section-header"><i class="fa-solid fa-arrow-down"></i> Recent Deposits</div>
            <div class="gm-section-body" style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                    <thead><tr style="color:var(--gold-1);border-bottom:1px solid var(--border-gold);"><th style="padding:6px;text-align:left;">Amount</th><th style="padding:6px;">UTR</th><th style="padding:6px;">Status</th></tr></thead>
                    <tbody>
                        @forelse($deposits as $d)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;">
                            <td style="padding:6px;text-align:left;font-weight:700;">₹{{ number_format((float) $d->amount, 0) }}</td>
                            <td style="padding:6px;">{{ $d->utr_number ?? '-' }}</td>
                            <td style="padding:6px;">{{ strtoupper($d->status) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" style="padding:12px;text-align:center;color:var(--text-muted);">No deposits yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="gm-card">
            <div class="gm-section-header"><i class="fa-solid fa-arrow-up"></i> Recent Withdrawals</div>
            <div class="gm-section-body" style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                    <thead><tr style="color:var(--gold-1);border-bottom:1px solid var(--border-gold);"><th style="padding:6px;text-align:left;">Amount</th><th style="padding:6px;">Details</th><th style="padding:6px;">Status</th></tr></thead>
                    <tbody>
                        @forelse($withdrawals as $w)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;">
                            <td style="padding:6px;text-align:left;font-weight:700;">₹{{ number_format((float) $w->amount, 0) }}</td>
                            <td style="padding:6px;">{{ $w->upi_id ?? $w->bank_account_number ?? '-' }}</td>
                            <td style="padding:6px;">{{ strtoupper($w->status) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" style="padding:12px;text-align:center;color:var(--text-muted);">No withdrawals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Points Ledger History -->
    <div class="gm-card">
        <div class="gm-section-header"><i class="fa-solid fa-clock-rotate-left"></i> Points Ledger &amp; Transaction History</div>
        <div class="gm-section-body" style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                <thead>
                    <tr style="color:var(--gold-1);border-bottom:1px solid var(--border-gold);">
                        <th style="padding:7px;text-align:left;">Date</th>
                        <th style="padding:7px;text-align:left;">Description</th>
                        <th style="padding:7px;">Points</th>
                        <th style="padding:7px;">Balance After</th>
                        <th style="padding:7px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ledger as $tx)
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.06);text-align:center;">
                        <td style="padding:7px;text-align:left;color:var(--text-muted);white-space:nowrap;">{{ $tx->created_at?->format('d-m-Y H:i') }}</td>
                        <td style="padding:7px;text-align:left;">{{ $tx->description }}</td>
                        <td style="padding:7px;font-weight:800;color:{{ $tx->points_delta >= 0 ? '#86efac' : '#fca5a5' }};">
                            {{ $tx->points_delta >= 0 ? '+' : '' }}₹{{ number_format((float) $tx->points_delta, 0) }}
                        </td>
                        <td style="padding:7px;font-weight:700;color:var(--gold-1);">₹{{ number_format((float) $tx->balance_after, 0) }}</td>
                        <td style="padding:7px;">{{ strtoupper($tx->status) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="padding:14px;text-align:center;color:var(--text-muted);">No ledger transactions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyUpi() {
        const txt = document.getElementById('merchantUpiText').textContent;
        navigator.clipboard.writeText(txt).then(() => gmToast('UPI ID copied: ' + txt));
    }
    function togglePayoutFields() {
        const method = document.getElementById('payoutMethodSelect').value;
        document.getElementById('upiFields').style.display = method === 'upi' ? 'block' : 'none';
        document.getElementById('bankFields').style.display = method === 'bank_transfer' ? 'grid' : 'none';
    }
</script>
@endpush
