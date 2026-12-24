@extends('matka.admin.layout')

@section('title', 'Users & Wallet — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>👥 Users &amp; Wallet Management</span>
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search name, username, email...">
            <button type="submit" class="btn">Search</button>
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
                <td><span class="badge badge-gold">{{ strtoupper($u->role ?? 'user') }}</span></td>
                <td style="color:#86efac;font-weight:800;">₹{{ number_format((float) $u->coins, 0) }}</td>
                <td>
                    <form method="POST" action="{{ url('/admin/matka/users/' . $u->id . '/coins') }}" style="display:flex;gap:6px;align-items:center;">
                        @csrf
                        <select name="action">
                            <option value="add">+ Add</option>
                            <option value="deduct">- Deduct</option>
                        </select>
                        <input type="number" name="amount" min="1" placeholder="Amount" required style="width:95px;">
                        <button type="submit" class="btn" style="padding:6px 10px;">Apply</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $users->links() }}</div>
</div>
@endsection
