@extends('matka.admin.layout')

@section('title', 'Users & Wallet — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>👥 Users &amp; Wallet Management</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search name, username, email...">
            <select name="role" onchange="this.form.submit()">
                <option value="">All Roles</option>
                <option value="user" @selected($role === 'user')>User</option>
                <option value="moderator" @selected($role === 'moderator')>Moderator</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="superadmin" @selected($role === 'superadmin')>Super Admin</option>
            </select>
            <select name="status" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="suspended" @selected($status === 'suspended')>Suspended</option>
            </select>
            <button type="submit" class="btn">Search</button>
            @if($q || $role || $status)<a href="{{ url('/admin/matka/users') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>User</th><th>Email / Phone</th><th>Role</th><th>Wallet Balance</th><th>Adjust Balance</th></tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>#{{ $u->id }}</td>
                <td><strong>{{ $u->name }}</strong><br><small style="color:#aaa;">{{ $u->username ?? '-' }}</small></td>
                <td>{{ $u->email }}<br><small style="color:#aaa;">{{ $u->phone ?? '-' }}</small></td>
                <td>
                    <form method="POST" action="{{ url('/admin/matka/users/' . $u->id . '/role-status') }}" style="display:flex;gap:4px;align-items:center;flex-wrap:wrap;">
                        @csrf
                        <select name="role" style="padding:4px 6px;font-size:11.5px;">
                            @foreach(['user', 'moderator', 'admin', 'superadmin'] as $r)
                                <option value="{{ $r }}" @selected(($u->role ?? 'user') === $r)>{{ strtoupper($r) }}</option>
                            @endforeach
                        </select>
                        <select name="status" style="padding:4px 6px;font-size:11.5px;">
                            <option value="active" @selected(($u->status ?? 'active') === 'active')>Active</option>
                            <option value="suspended" @selected(($u->status ?? 'active') === 'suspended')>Suspended</option>
                        </select>
                        <button type="submit" class="btn-outline" style="padding:4px 8px;font-size:11px;">Save</button>
                    </form>
                    <div style="display:flex;gap:5px;margin-top:5px;flex-wrap:wrap;">
                        <button type="button" class="btn-outline" style="padding:3px 8px;font-size:11px;" onclick="openUserActivity({{ $u->id }})"><i class="fa-solid fa-chart-line"></i> Activity</button>
                        @if(auth()->id() !== $u->id)
                        <form method="POST" action="{{ url('/admin/matka/users/' . $u->id . '/toggle-status') }}" onsubmit="return admConfirmSubmit(this, '{{ ($u->status ?? 'active') === 'active' ? 'Deactivate' : 'Activate' }} user {{ $u->name }}?')">
                            @csrf
                            <button type="submit" class="{{ ($u->status ?? 'active') === 'active' ? 'btn-red' : 'btn-green' }}" style="padding:3px 8px;font-size:11px;">
                                {{ ($u->status ?? 'active') === 'active' ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
                <td style="color:#86efac;font-weight:800;">₹{{ number_format((float) $u->coins, 0) }}</td>
                <td>
                    <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                        <form method="POST" action="{{ url('/admin/matka/users/' . $u->id . '/coins') }}" style="display:flex;gap:6px;align-items:center;">
                            @csrf
                            <select name="action">
                                <option value="add">+ Add</option>
                                <option value="deduct">- Deduct</option>
                            </select>
                            <input type="number" name="amount" min="1" placeholder="Amount" required style="width:90px;">
                            <button type="submit" class="btn" style="padding:6px 10px;">Apply</button>
                        </form>
                        @if(auth()->id() !== $u->id)
                        <form method="POST" action="{{ url('/admin/matka/users/' . $u->id) }}" onsubmit="return admConfirmSubmit(this, 'Delete user {{ $u->name }} permanently?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-red">Delete</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $users->links() }}</div>
</div>

<!-- User Activity Modal -->
<div id="userActivityModal" class="adm-modal-backdrop" onclick="if(event.target===this) closeUserActivity()">
    <div class="adm-modal-box" style="max-width:680px;">
        <div class="card-title">
            <span><i class="fa-solid fa-chart-line"></i> User Activity &amp; History</span>
            <button type="button" onclick="closeUserActivity()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <div id="userActivityBody" style="font-size:13px;color:#e5e7eb;">Loading...</div>
    </div>
</div>
<script>
    async function openUserActivity(id) {
        const modal = document.getElementById('userActivityModal');
        const body = document.getElementById('userActivityBody');
        body.innerHTML = '<div style="text-align:center;padding:20px;color:#aaa;">Loading activity...</div>';
        modal.classList.add('open');

        try {
            const res = await fetch(`{{ url('/admin/matka/users') }}/${id}/activity`);
            const data = await res.json();
            if (!data.ok) {
                body.innerHTML = '<div style="color:#fca5a5;">Failed to load activity.</div>';
                return;
            }
            const s = data.summary;
            const betRows = (data.bets || []).map(b => `
                <tr><td>${b.date || '-'}</td><td>${b.market}</td><td>${b.game}</td><td style="color:#f8d866;font-weight:700;">${b.digit}</td><td>₹${b.amount}</td><td>${b.status}</td></tr>
            `).join('') || '<tr><td colspan="6" style="text-align:center;color:#888;">No bets yet.</td></tr>';

            const txRows = (data.ledger || []).map(tx => `
                <tr><td>${tx.date || '-'}</td><td>${tx.description}</td><td style="color:${tx.delta >= 0 ? '#86efac' : '#fca5a5'};font-weight:700;">${tx.delta >= 0 ? '+' : ''}₹${tx.delta}</td><td>₹${tx.balance_after}</td></tr>
            `).join('') || '<tr><td colspan="4" style="text-align:center;color:#888;">No transactions yet.</td></tr>';

            body.innerHTML = `
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:8px;margin-bottom:14px;">
                    <div style="background:#0a0a0e;padding:8px;border-radius:8px;border:1px solid var(--border-gold);"><small style="color:#aaa;">User</small><div style="font-weight:700;color:#f8d866;">${s.name}</div></div>
                    <div style="background:#0a0a0e;padding:8px;border-radius:8px;border:1px solid var(--border-gold);"><small style="color:#aaa;">Status</small><div style="font-weight:700;">${s.status}</div></div>
                    <div style="background:#0a0a0e;padding:8px;border-radius:8px;border:1px solid var(--border-gold);"><small style="color:#aaa;">Balance</small><div style="font-weight:700;color:#86efac;">₹${s.coins}</div></div>
                    <div style="background:#0a0a0e;padding:8px;border-radius:8px;border:1px solid var(--border-gold);"><small style="color:#aaa;">Bets / Won</small><div style="font-weight:700;">${s.total_bets} / ₹${s.total_won}</div></div>
                    <div style="background:#0a0a0e;padding:8px;border-radius:8px;border:1px solid var(--border-gold);"><small style="color:#aaa;">Dep / Wd</small><div style="font-weight:700;">₹${s.total_deposited} / ₹${s.total_withdrawn}</div></div>
                </div>
                <h4 style="color:#f8d866;margin:10px 0 6px;">Recent Matka Bets</h4>
                <div style="overflow-x:auto;margin-bottom:12px;"><table><thead><tr><th>Date</th><th>Market</th><th>Game</th><th>Digit</th><th>Amt</th><th>Status</th></tr></thead><tbody>${betRows}</tbody></table></div>
                <h4 style="color:#f8d866;margin:10px 0 6px;">Recent Points Ledger</h4>
                <div style="overflow-x:auto;"><table><thead><tr><th>Date</th><th>Description</th><th>Delta</th><th>Balance</th></tr></thead><tbody>${txRows}</tbody></table></div>
            `;
        } catch (e) {
            body.innerHTML = '<div style="color:#fca5a5;">Error loading user activity.</div>';
        }
    }
    function closeUserActivity() {
        document.getElementById('userActivityModal').classList.remove('open');
    }
</script>
@endsection
