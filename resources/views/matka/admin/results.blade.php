@extends('matka.admin.layout')

@section('title', 'Chart History — Golden Morning Admin')

@section('content')
<div class="card">
    <div class="card-title">
        <span>📊 Chart Results History</span>
        <form method="GET" style="display:flex;gap:8px;">
            <select name="market_id" onchange="this.form.submit()">
                <option value="">All Markets</option>
                @foreach($markets as $m)
                    <option value="{{ $m->id }}" @selected((int) $marketId === $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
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
                    <td>
                        <form method="POST" action="{{ url('/admin/matka/results/' . $r->id) }}" onsubmit="return confirm('Delete this chart entry?')">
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
@endsection
