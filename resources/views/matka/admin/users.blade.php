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
@endsection
