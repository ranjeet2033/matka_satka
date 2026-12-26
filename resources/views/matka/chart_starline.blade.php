@extends('matka.layout')

@section('title', $market->name . ' Star Line Chart — Golden Morning')
@section('meta_description', $market->name . ' hourly Star Line Matka result chart with all daily time-slot patti and single ank records.')
@section('meta_keywords', $market->name . ', Starline Matka Chart, Hourly Matka Result, Patti Chart')
@section('canonical', $market->chartUrl())

@section('content')
<div class="gm-container">
    <div class="gm-card">
        <div class="gm-section-header">🌟 {{ $market->name }} CHART</div>
        <div class="gm-section-body" style="overflow-x:auto;">
            <div style="margin-bottom:12px;">
                <a href="{{ url('/') }}" class="btn-outline-gold">← Back to Home</a>
            </div>
            <table style="width:100%;border-collapse:collapse;font-size:12px;">
                <thead>
                    <tr>
                        <th style="border:1px solid var(--border-gold);padding:8px;background:rgba(212,175,55,0.16);color:var(--gold-1);">Date</th>
                        @foreach($starlineData['slots'] as $slot)
                            <th style="border:1px solid var(--border-gold);padding:8px;background:rgba(212,175,55,0.16);color:var(--gold-1);">{{ $slot }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($starlineData['rows'] as $date => $slotMap)
                    <tr>
                        <td style="border:1px solid var(--border-gold);padding:6px;text-align:center;color:var(--gold-1);white-space:nowrap;">{{ $date }}</td>
                        @foreach($starlineData['slots'] as $slot)
                            @php $r = $slotMap[$slot] ?? null; @endphp
                            <td style="border:1px solid var(--border-gold);padding:6px;text-align:center;">
                                @if($r)
                                    <div style="font-size:10px;color:var(--text-muted);">{{ $r->open_patti }}</div>
                                    <div style="font-weight:800;color:#fff;">{{ $r->open_ank }}</div>
                                @else
                                    -
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
