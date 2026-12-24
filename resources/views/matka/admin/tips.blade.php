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

@php
    $siteCfg = $tips->where('tip_type', 'site_settings')->first()?->payload ?? [];
    $weeklyCfg = $tips->where('tip_type', 'weekly_chart')->first()?->payload ?? [];
    $vipPlansCfg = $tips->where('tip_type', 'vip_plans')->first()?->payload['plans'] ?? [];
    $monthlyCfg = $tips->where('tip_type', 'monthly_chart')->first()?->payload['specials'] ?? [];
@endphp

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">
    <div class="card">
        <div class="card-title"><span>💎 VIP Membership Plans</span></div>
        <form method="POST" action="{{ url('/admin/matka/tips/vip-plans') }}" style="display:grid;gap:8px;">
            @csrf
            @foreach($vipPlansCfg as $vp)
            <div style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,80px) minmax(0,1fr);gap:6px;">
                <input type="text" name="name[]" value="{{ $vp['name'] ?? '' }}" placeholder="Plan Name" style="min-width:0;width:100%;">
                <input type="text" name="price[]" value="{{ $vp['price'] ?? '' }}" placeholder="₹500" style="min-width:0;width:100%;">
                <input type="text" name="desc[]" value="{{ $vp['desc'] ?? '' }}" placeholder="Description" style="min-width:0;width:100%;">
            </div>
            @endforeach
            <button type="submit" class="btn" style="justify-content:center;">Update VIP Plans</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title"><span>🗓️ Monthly Special Report</span></div>
        <form method="POST" action="{{ url('/admin/matka/tips/monthly') }}" style="display:grid;gap:8px;">
            @csrf
            @foreach($monthlyCfg as $mc)
            <div style="display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,65px) minmax(0,1fr) minmax(0,1fr);gap:6px;">
                <input type="text" name="label[]" value="{{ $mc['label'] ?? '' }}" placeholder="Day Label" style="min-width:0;width:100%;">
                <input type="text" name="ank[]" value="{{ $mc['ank'] ?? '' }}" placeholder="Ank" style="min-width:0;width:100%;">
                <input type="text" name="jodi[]" value="{{ $mc['jodi'] ?? '' }}" placeholder="Jodi" style="min-width:0;width:100%;">
                <input type="text" name="patti[]" value="{{ $mc['patti'] ?? '' }}" placeholder="Patti" style="min-width:0;width:100%;">
            </div>
            @endforeach
            <button type="submit" class="btn" style="justify-content:center;">Update Monthly Report</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-title"><span>📆 Weekly Chart Open/Close/Motor</span></div>
    <form method="POST" action="{{ url('/admin/matka/tips/weekly') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;align-items:end;">
        @csrf
        <input type="text" name="weekly_open" value="{{ $weeklyCfg['weekly_open'] ?? '2 - 5 - 7 - 9' }}" placeholder="Weekly Open" required>
        <input type="text" name="weekly_close" value="{{ $weeklyCfg['weekly_close'] ?? '1 - 3 - 6 - 8' }}" placeholder="Weekly Close" required>
        <input type="text" name="weekly_motor" value="{{ $weeklyCfg['weekly_motor'] ?? '1234678' }}" placeholder="Weekly Motor" required>
        <button type="submit" class="btn" style="justify-content:center;">Update Weekly Chart</button>
    </form>
</div>

<div class="card">
    <div class="card-title"><span>❓ Add FAQ Item</span></div>
    <form method="POST" action="{{ url('/admin/matka/tips/faq') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;align-items:center;">
        @csrf
        <input type="text" name="question" placeholder="Question" required>
        <input type="text" name="answer" placeholder="Answer" required>
        <button type="submit" class="btn">Add FAQ</button>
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
                    <form method="POST" action="{{ url('/admin/matka/tips/' . $t->id) }}" onsubmit="return admConfirmSubmit(this, 'Delete this tip permanently?')">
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
