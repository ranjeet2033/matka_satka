@extends('matka.layout')

@section('title', $market->name . ' Matka Chart, Jodi & Panel Record — Golden Morning')
@section('meta_description', $market->name . ' complete Matka chart, weekly Jodi & Panel record, favorite/overdue numbers, and live result timing (' . $market->open_time . ' - ' . $market->close_time . ').')
@section('meta_keywords', $market->name . ', ' . $market->name . ' chart, ' . $market->name . ' jodi chart, ' . $market->name . ' panel chart, Satta Matka')
@section('canonical', $market->chartUrl())

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $market->name . ' Chart', 'item' => $market->chartUrl()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@push('styles')
<style>
    .chart-tabs { display:flex; gap:8px; justify-content:center; flex-wrap:wrap; margin-bottom:14px; }
    .chart-tab {
        padding: 8px 18px; border-radius: 8px; border: 1px solid var(--border-gold);
        background: #16161d; color: var(--gold-1); font-weight: 700; cursor: pointer;
    }
    .chart-tab.active { background: linear-gradient(135deg, #f8d866, #d4af37); color: #111; }
    .panel-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .panel-table th, .panel-table td {
        border: 1px solid rgba(212, 175, 55, 0.25); padding: 6px 4px; text-align: center;
    }
    .panel-table th { background: rgba(212, 175, 55, 0.18); color: var(--gold-1); }
    .panel-cell { display: flex; align-items: center; justify-content: center; gap: 6px; }
    .patti-col { font-size: 10px; color: var(--text-muted); line-height: 1.1; }
    .jodi-col { font-size: 15px; font-weight: 800; color: #fff; }
    .jodi-red { color: #ef4444; }
    #chartTableWrap { -webkit-overflow-scrolling: touch; }
    @media (max-width: 640px) {
        .chart-tab { padding: 6px 12px; font-size: 12px; }
        .panel-table { font-size: 11px; }
        .panel-table th, .panel-table td { padding: 4px 2px; }
        .jodi-col { font-size: 13px; }
        .patti-col { font-size: 9px; }
    }
</style>
@endpush

@section('content')
<div class="gm-container">
    <div class="gm-card">
        <div class="gm-section-header">
            📊 {{ $market->name }} {{ $market->category === 'delhi' ? 'SATTA' : 'MATKA' }} CHART
        </div>
        <div class="gm-section-body">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <a href="{{ url('/') }}" class="btn-outline-gold">← Back to Home</a>
                <button type="button" class="btn-gold" onclick="document.getElementById('chartBottom').scrollIntoView({behavior:'smooth'})">Go to Bottom ↓</button>
            </div>

            <div class="chart-tabs">
                <button type="button" class="chart-tab active" onclick="switchChartMode('panel', this)">Panel Chart</button>
                <button type="button" class="chart-tab" onclick="switchChartMode('jodi', this)">Jodi Chart</button>
                <button type="button" class="chart-tab" onclick="switchChartMode('guess', this)">Guess Stats</button>
            </div>

            <div id="chartTableWrap" style="overflow-x:auto;">
                @php
                    $dayCols = $market->category === 'delhi'
                        ? [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun']
                        : [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat'];
                @endphp
                <table class="panel-table" id="mainChartTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            @foreach($dayCols as $dayName)
                                <th>{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($weeks as $week)
                        <tr>
                            <td style="font-size:11px;color:var(--gold-1);white-space:nowrap;">{{ $week['range'] }}</td>
                            @foreach($dayCols as $dayIdx => $dayName)
                                @php $r = $week['days'][$dayIdx] ?? null; @endphp
                                <td>
                                    @if($r)
                                        <div class="panel-cell">
                                            @if($market->category !== 'delhi')
                                                <div class="patti-col patti-only">
                                                    @foreach(str_split($r->open_patti ?? '***') as $d)<div>{{ $d }}</div>@endforeach
                                                </div>
                                            @endif
                                            <div class="jodi-col {{ ($r->jodi && $r->jodi[0] === ($r->jodi[1] ?? '')) ? 'jodi-red' : '' }}">
                                                {{ $r->jodi ?? '**' }}
                                            </div>
                                            @if($market->category !== 'delhi')
                                                <div class="patti-col patti-only">
                                                    @foreach(str_split($r->close_patti ?? '***') as $d)<div>{{ $d }}</div>@endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color:#555;">**</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div id="guessStatsWrap" style="display:none;margin-top:14px;">
                <h3 style="color:var(--gold-1);margin-bottom:8px;">Top Favorite Jodis</h3>
                <div style="margin-bottom:14px;">
                    @foreach($stats['fav_jodis'] as $fj)
                        <span style="display:inline-block;background:#1a1a22;border:1px solid var(--border-gold);padding:5px 10px;border-radius:8px;margin:3px;">
                            <strong>{{ $fj['value'] }}</strong> ({{ $fj['count'] }}x)
                        </span>
                    @endforeach
                </div>
                <h3 style="color:#fca5a5;margin-bottom:8px;">Band (Overdue) Jodis</h3>
                <div>
                    @foreach($stats['band_jodis'] as $bj)
                        <span style="display:inline-block;background:#1a1a22;border:1px solid rgba(239,68,68,0.4);padding:5px 10px;border-radius:8px;margin:3px;">
                            <strong>{{ $bj['value'] }}</strong> ({{ $bj['days'] }}d)
                        </span>
                    @endforeach
                </div>
            </div>

            <div id="chartBottom" style="margin-top:16px;text-align:center;">
                <button type="button" class="btn-outline-gold" onclick="window.scrollTo({top:0,behavior:'smooth'})">Back to Top ↑</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchChartMode(mode, btn) {
        document.querySelectorAll('.chart-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const tableWrap = document.getElementById('chartTableWrap');
        const guessWrap = document.getElementById('guessStatsWrap');
        const pattis = document.querySelectorAll('.patti-only');

        if (mode === 'guess') {
            tableWrap.style.display = 'none';
            guessWrap.style.display = 'block';
        } else {
            tableWrap.style.display = 'block';
            guessWrap.style.display = 'none';
            pattis.forEach(el => {
                el.style.display = (mode === 'jodi') ? 'none' : 'block';
            });
        }
    }
</script>
@endpush
