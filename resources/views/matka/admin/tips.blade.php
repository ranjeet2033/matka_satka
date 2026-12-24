@extends('matka.admin.layout')

@section('title', 'Tips & Golden Ank — Golden Morning Admin')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">
    <div class="card">
        <div class="card-title"><span>✨ Today Golden Ank (4 Digits)</span></div>
        <form method="POST" action="{{ url('/admin/matka/tips/golden-ank') }}" style="display:flex;gap:10px;flex-wrap:wrap;">
            @csrf
            <input type="text" name="digits" value="{{ implode(',', $tips->where('tip_type', 'golden_ank')->first()?->payload['digits'] ?? ['2','3','6','1']) }}" placeholder="2,3,6,1" required style="flex:1;">
            <button type="submit" class="btn">Update Ank</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title"><span>👑 Week Ka Raja / Rajkumar</span></div>
        <form method="POST" action="{{ url('/admin/matka/tips/week-royal') }}" style="display:grid;gap:8px;">
            @csrf
            <select name="tip_type">
                <option value="week_raja">Week Ka Raja</option>
                <option value="week_rajkumar">Week Ka Rajkumar</option>
            </select>
            <div style="display:grid;grid-template-columns:1fr 80px;gap:8px;">
                <input type="text" name="jodis" placeholder="Jodis (e.g. 42,47)" required>
                <input type="text" name="ank" placeholder="Ank (4)" required>
            </div>
            <input type="text" name="pattis" placeholder="Pattis (e.g. 338,699)" required>
            <button type="submit" class="btn" style="justify-content:center;">Save Weekly Royal</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-title"><span>🎯 Add / Update Leak Prediction</span></div>
    <form method="POST" action="{{ url('/admin/matka/tips/leak') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:10px;">
        @csrf
        <select name="market_id" required>
            @foreach($markets as $m)
                <option value="{{ $m->id }}">{{ $m->name }}</option>
            @endforeach
        </select>
        <input type="text" name="open_ank" placeholder="Open Ank (5)" required>
        <input type="text" name="open_patti" placeholder="Open Patti (258)" required>
        <input type="text" name="close_ank" placeholder="Close Ank (7)" required>
        <input type="text" name="close_patti" placeholder="Close Patti (160)" required>
        <button type="submit" class="btn">Save Leak</button>
    </form>
</div>

<div class="card">
    <div class="card-title"><span>📅 Add / Update Daily Chart Tip</span></div>
    <form method="POST" action="{{ url('/admin/matka/tips/daily') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;">
        @csrf
        <select name="market_id" required>
            @foreach($markets as $m)
                <option value="{{ $m->id }}">{{ $m->name }}</option>
            @endforeach
        </select>
        <input type="text" name="otc" placeholder="OTC (e.g. 2,5,8)" required>
        <input type="text" name="pattis" placeholder="Pattis (129,230,348)" required>
        <input type="text" name="jodis" placeholder="Jodis (25,52,28,82)" required>
        <input type="text" name="pass_badge" placeholder="Badge (Single Open 2 Pass)">
        <button type="submit" class="btn">Save Daily Tip</button>
    </form>
</div>

<div class="card" style="overflow-x:auto;">
    <div class="card-title"><span>📋 Active Tips ({{ $tips->count() }})</span></div>
    <table>
        <thead>
            <tr><th>Type</th><th>Title / Market</th><th>Details</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($tips as $t)
            <tr>
                <td><span class="badge badge-gold">{{ strtoupper($t->tip_type) }}</span></td>
                <td><strong>{{ $t->title }}</strong></td>
                <td style="font-size:12px;color:#ccc;">{{ json_encode($t->payload) }}</td>
                <td>
                    <form method="POST" action="{{ url('/admin/matka/tips/' . $t->id) }}" onsubmit="return confirm('Delete this tip?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-red">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
