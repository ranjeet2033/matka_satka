@extends('matka.admin.layout')

@section('title', 'Manage Markets — Golden Morning Admin')

@section('content')
<div class="card">
    <div class="card-title"><span>➕ Add New Market</span></div>
    <form method="POST" action="{{ url('/admin/matka/markets') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;align-items:end;">
        @csrf
        <input type="text" name="name" placeholder="Market Name (e.g. GOLDEN DAY)" required>
        <select name="category">
            <option value="mumbai">Mumbai Side</option>
            <option value="delhi">Delhi Side</option>
            <option value="starline">Star Line</option>
        </select>
        <input type="text" name="open_time" placeholder="Open Time (e.g. 10:00 AM)">
        <input type="text" name="close_time" placeholder="Close Time (e.g. 11:00 AM)">
        <input type="text" name="schedule" value="Daily" placeholder="Schedule (Daily / Mon-Sat)">
        <input type="text" name="final_ank" placeholder="Final Ank (0-9)">
        <input type="number" name="sort_order" value="50" placeholder="Order">
        <label style="display:flex;align-items:center;gap:6px;font-size:12px;">
            <input type="checkbox" name="is_highlighted" value="1"> Highlighted
        </label>
        <button type="submit" class="btn">Add Market</button>
    </form>
</div>

<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>📋 All Markets ({{ $markets->total() }})</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search market...">
            <select name="category" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <option value="mumbai" @selected($category === 'mumbai')>Mumbai Side</option>
                <option value="delhi" @selected($category === 'delhi')>Delhi Side</option>
                <option value="starline" @selected($category === 'starline')>Star Line</option>
            </select>
            <button type="submit" class="btn">Filter</button>
            @if($q || $category)<a href="{{ url('/admin/matka/markets') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>
    <table>
        <thead>
            <tr><th>Order</th><th>Name</th><th>Category</th><th>Timing</th><th>Schedule</th><th>Ank</th><th>Result</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($markets as $m)
            <tr>
                <td>{{ $m->sort_order }}</td>
                <td>
                    <strong>{{ $m->name }}</strong>
                    @if($m->is_live)<span class="badge badge-red">LIVE</span>@endif
                    @if($m->is_loading)<span class="badge badge-gold">LOADING...</span>@endif
                    @if($m->is_highlighted)<span class="badge badge-gold">★</span>@endif
                </td>
                <td>{{ strtoupper($m->category) }}</td>
                <td>{{ $m->open_time }} - {{ $m->close_time }}</td>
                <td>{{ $m->schedule }}</td>
                <td>{{ $m->final_ank ?? '-' }}</td>
                <td style="color:#f8d866;font-weight:700;">
                    {{ $m->category === 'delhi' ? ($m->current_jodi ?? '--') : (($m->current_open_patti ?? '***') . '-' . ($m->current_jodi ?? '**') . '-' . ($m->current_close_patti ?? '***')) }}
                </td>
                <td><span class="badge {{ $m->is_active ? 'badge-green' : 'badge-red' }}">{{ $m->is_active ? 'Active' : 'Hidden' }}</span></td>
                <td style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button type="button" class="btn-outline" onclick='openEditModal(@json($m))'>Edit</button>
                    <form method="POST" action="{{ url('/admin/matka/markets/' . $m->id . '/toggle-loading') }}">
                        @csrf
                        <button type="submit" class="{{ $m->is_loading ? 'btn' : 'btn-outline' }}" style="padding:5px 9px;font-size:11.5px;">{{ $m->is_loading ? 'Stop Loading' : 'Loading...' }}</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/matka/markets/' . $m->id . '/toggle-live') }}">
                        @csrf
                        <button type="submit" class="{{ $m->is_live ? 'btn-red' : 'btn-outline' }}" style="padding:5px 9px;font-size:11.5px;">{{ $m->is_live ? 'Unlive' : 'Set Live' }}</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/matka/markets/' . $m->id . '/toggle') }}">
                        @csrf
                        <button type="submit" class="btn" style="padding:5px 10px;font-size:12px;">{{ $m->is_active ? 'Hide' : 'Show' }}</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/matka/markets/' . $m->id) }}" onsubmit="return admConfirmSubmit(this, 'Delete market {{ $m->name }} and its chart history?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-red">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $markets->links() }}
</div>

<!-- Edit Market Modal -->
<div id="editMarketModal" class="adm-modal-backdrop" onclick="if(event.target===this) closeEditModal()">
    <div class="adm-modal-box">
        <div class="card-title">
            <span>✏️ Edit Market</span>
            <button type="button" onclick="closeEditModal()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <form id="editMarketForm" method="POST" style="display:grid;gap:10px;">
            @csrf
            <div>
                <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Market Name</label>
                <input type="text" name="name" id="em_name" required style="width:100%;">
            </div>
            <div>
                <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Category</label>
                <select name="category" id="em_category" style="width:100%;">
                    <option value="mumbai">Mumbai Side</option>
                    <option value="delhi">Delhi Side</option>
                    <option value="starline">Star Line</option>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Open Time</label>
                    <input type="text" name="open_time" id="em_open" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Close Time</label>
                    <input type="text" name="close_time" id="em_close" style="width:100%;">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Schedule</label>
                    <input type="text" name="schedule" id="em_schedule" required style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Final Ank</label>
                    <input type="text" name="final_ank" id="em_ank" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;color:#ccc;margin-bottom:3px;">Sort Order</label>
                    <input type="number" name="sort_order" id="em_order" style="width:100%;">
                </div>
            </div>
            <div style="display:flex;gap:16px;font-size:13px;">
                <label><input type="checkbox" name="is_highlighted" id="em_highlight" value="1"> Highlighted</label>
                <label><input type="checkbox" name="is_live" id="em_live" value="1"> Live Ticker</label>
            </div>
            <button type="submit" class="btn" style="justify-content:center;">Save Changes</button>
        </form>
    </div>
</div>

<script>
    function openEditModal(m) {
        document.getElementById('editMarketForm').action = "{{ url('/admin/matka/markets') }}/" + m.id + "/update";
        document.getElementById('em_name').value = m.name || '';
        document.getElementById('em_category').value = m.category || 'mumbai';
        document.getElementById('em_open').value = m.open_time || '';
        document.getElementById('em_close').value = m.close_time || '';
        document.getElementById('em_schedule').value = m.schedule || 'Daily';
        document.getElementById('em_ank').value = m.final_ank || '';
        document.getElementById('em_order').value = m.sort_order || 0;
        document.getElementById('em_highlight').checked = !!m.is_highlighted;
        document.getElementById('em_live').checked = !!m.is_live;
        document.getElementById('editMarketModal').classList.add('open');
    }
    function closeEditModal() {
        document.getElementById('editMarketModal').classList.remove('open');
    }
</script>
@endsection
