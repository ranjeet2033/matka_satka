@extends('matka.admin.layout')

@section('title', 'Chart History — Golden Morning Admin')

@section('content')
<div class="card">
    <div class="card-title">
        <span>🎲 1-Year Random Jodi &amp; Panel Chart Updater</span>
        <span class="badge badge-gold">365 Days Historical Generator</span>
    </div>
    <form method="POST" action="{{ url('/admin/matka/results/yearly-chart') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;">
        @csrf
        <div style="flex:1;min-width:220px;">
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Target Market(s)</label>
            <select name="target" style="width:100%;">
                <option value="golden">Golden Morning &amp; Golden Night (Both)</option>
                @foreach($markets->where('category', '!=', 'starline') as $m)
                    <option value="{{ $m->id }}">{{ $m->name }} ({{ strtoupper($m->category) }})</option>
                @endforeach
            </select>
        </div>
        <div style="width:130px;">
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#ccc;">Days</label>
            <input type="number" name="days" value="365" min="1" max="730" style="width:100%;">
        </div>
        <button type="submit" class="btn-green" onclick="return admConfirmSubmit(this, 'Generate 1-year random Jodi & Panel chart for the selected market(s)?')">Update 1-Year Chart</button>
    </form>
</div>

<div class="card">
    <div class="card-title">
        <span>📊 Chart Results History</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <select name="market_id" onchange="this.form.submit()">
                <option value="">All Markets</option>
                @foreach($markets as $m)
                    <option value="{{ $m->id }}" @selected((int) $marketId === $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
            @if($marketId || $date)<a href="{{ url('/admin/matka/results') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr><th>Date</th><th>Market</th><th>Slot</th><th>Open Patti</th><th>Jodi</th><th>Close Patti</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($results as $r)
                <tr>
                    <td>{{ $r->result_date?->format('d-m-Y') }}</td>
                    <td><strong>{{ $r->market->name ?? '-' }}</strong></td>
                    <td>{{ $r->slot_label ?? '-' }}</td>
                    <td>{{ $r->open_patti ?? '-' }} ({{ $r->open_ank ?? '-' }})</td>
                    <td style="color:#f8d866;font-weight:800;">{{ $r->jodi ?? '-' }}</td>
                    <td>{{ $r->close_patti ?? '-' }} ({{ $r->close_ank ?? '-' }})</td>
                    <td style="display:flex;gap:6px;">
                        <button type="button" class="btn-outline" onclick='openResultEdit(@json($r))'>Edit</button>
                        <form method="POST" action="{{ url('/admin/matka/results/' . $r->id) }}" onsubmit="return admConfirmSubmit(this, 'Delete this chart result entry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-red">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#888;">No chart results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px;">{{ $results->links() }}</div>
</div>

<!-- Edit Result Modal -->
<div id="editResultModal" class="adm-modal-backdrop" onclick="if(event.target===this) closeResultEdit()">
    <div class="adm-modal-box">
        <div class="card-title">
            <span>✏️ Edit Chart Result</span>
            <button type="button" onclick="closeResultEdit()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <form id="editResultForm" method="POST" style="display:grid;gap:10px;">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Open Patti</label>
                    <input type="text" name="open_patti" id="er_open" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Jodi</label>
                    <input type="text" name="jodi" id="er_jodi" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Close Patti</label>
                    <input type="text" name="close_patti" id="er_close" style="width:100%;">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Slot Label (Starline)</label>
                <input type="text" name="slot_label" id="er_slot" style="width:100%;">
            </div>
            <button type="submit" class="btn" style="justify-content:center;">Save Result</button>
        </form>
    </div>
</div>
<script>
    function openResultEdit(r) {
        document.getElementById('editResultForm').action = "{{ url('/admin/matka/results') }}/" + r.id + "/update";
        document.getElementById('er_open').value = r.open_patti || '';
        document.getElementById('er_jodi').value = r.jodi || '';
        document.getElementById('er_close').value = r.close_patti || '';
        document.getElementById('er_slot').value = r.slot_label || '';
        document.getElementById('editResultModal').classList.add('open');
    }
    function closeResultEdit() {
        document.getElementById('editResultModal').classList.remove('open');
    }
</script>
@endsection
