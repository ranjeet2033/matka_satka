@extends('matka.layout')

@section('title', $market->name . ' JODI CHART RECORD — Golden Morning')
@section('meta_description', $market->name . ' Jodi Chart Record with complete yearly and monthly Matka Jodi history, red special jodis, and live result updates.')
@section('meta_keywords', $market->name . ' jodi chart, ' . $market->name . ' jodi record, satta matka jodi chart, golden morning jodi')
@section('canonical', $market->jodiChartUrl())

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $market->name . ' Jodi Chart', 'item' => $market->jodiChartUrl()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@push('styles')
<style>
    .dp-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .dp-chart-table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 520px; }
    .dp-chart-table th, .dp-chart-table td {
        border: 1px solid rgba(212, 175, 55, 0.28);
        padding: 8px 5px;
        text-align: center;
    }
    .dp-chart-table th {
        background: linear-gradient(180deg, #e5be46, #b88b1e);
        color: #111;
        font-weight: 800;
        font-size: 12.5px;
    }
    .dp-jodi-val { font-size: 16px; font-weight: 800; color: #fff; letter-spacing: 0.04em; }
    .dp-jodi-val.red { color: #ef4444; }
    .dp-filter-bar {
        display: flex; gap: 8px; flex-wrap: wrap; align-items: center; justify-content: center;
        background: #181822; border: 1px solid var(--border-gold); border-radius: 10px;
        padding: 10px 12px; margin-bottom: 14px;
    }
    .dp-year-pill {
        padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;
        border: 1px solid var(--border-gold); color: var(--gold-1); background: #101016;
        text-decoration: none !important;
    }
    .dp-year-pill.active { background: linear-gradient(135deg, #f8d866, #c99a24); color: #111; }
    @media (max-width: 640px) {
        .dp-chart-table { font-size: 11.5px; min-width: 440px; }
        .dp-jodi-val { font-size: 14px; }
    }
</style>
@endpush

@section('content')
<div class="gm-container" id="top">
    <div class="gm-card">
        <div class="gm-section-header">
            <i class="fa-solid fa-table-cells"></i> {{ $market->name }} JODI CHART
        </div>
        <div class="gm-section-body">
            <!-- Current Market Result Banner -->
            <div style="background:#181822;border:1px solid var(--border-gold);border-radius:10px;padding:12px;text-align:center;margin-bottom:14px;">
                <div class="font-display" style="color:var(--gold-1);font-weight:800;font-size:1.1rem;">{{ $market->name }}</div>
                <div style="font-size:1.45rem;font-weight:800;color:#fff;margin:4px 0;">
                    @if($market->category === 'delhi')
                        {{ $market->current_jodi ?? '--' }}
                    @else
                        {{ $market->formattedOpenPatti() }} - {{ $market->current_jodi ?? '**' }} - {{ $market->formattedClosePatti() }}
                    @endif
                </div>
                <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:8px;">
                    <a href="{{ url('/jodi-chart-record/' . $market->slug) }}" class="btn-outline-gold" style="font-size:12px;"><i class="fa-solid fa-rotate"></i> Refresh Result</a>
                    <a href="{{ $market->panelChartUrl() }}" class="btn-gold" style="font-size:12px;"><i class="fa-solid fa-table-columns"></i> View Panel Chart</a>
                    <a href="{{ url('/play?market=' . $market->slug) }}" class="btn-outline-gold" style="font-size:12px;"><i class="fa-solid fa-play"></i> Play</a>
                </div>
            </div>

            <!-- Year & Month Archive Filter Bar -->
            <form method="GET" action="{{ url('/jodi-chart-record/' . $market->slug) }}" class="dp-filter-bar">
                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                    <a href="{{ url('/jodi-chart-record/' . $market->slug) }}" class="dp-year-pill {{ !$selectedYear ? 'active' : '' }}">All Years</a>
                    @foreach($allYears as $yr)
                        <a href="{{ url('/jodi-chart-record/' . $market->slug . '?year=' . $yr . ($selectedMonth ? '&month=' . $selectedMonth : '')) }}"
                           class="dp-year-pill {{ $selectedYear === (int) $yr ? 'active' : '' }}">{{ $yr }}</a>
                    @endforeach
                </div>
                @if($selectedYear)
                    <input type="hidden" name="year" value="{{ $selectedYear }}">
                @endif
                <select name="month" style="padding:6px 10px;background:#101016;color:#fff;border:1px solid var(--border-gold);border-radius:6px;font-size:12px;">
                    <option value="">All Months</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($selectedMonth === $m)>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn-gold" style="padding:6px 12px;font-size:12px;">Apply Filter</button>
                @if($selectedYear || $selectedMonth)
                    <a href="{{ url('/jodi-chart-record/' . $market->slug) }}" class="btn-outline-gold" style="padding:6px 10px;font-size:12px;">Reset</a>
                @endif
            </form>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:8px;flex-wrap:wrap;">
                <a href="{{ url('/') }}" class="btn-outline-gold" style="font-size:12px;">← Back to Home</a>
                <button type="button" class="btn-gold" style="font-size:12px;" onclick="document.getElementById('bottom').scrollIntoView({behavior:'smooth'})">Go to Bottom ↓</button>
            </div>

            <!-- 7-Column Jodi Table (Mon - Sun) -->
            <div class="dp-table-wrap">
                <table class="dp-chart-table">
                    <thead>
                        <tr>
                            <th>Mon</th>
                            <th>Tue</th>
                            <th>Wed</th>
                            <th>Thu</th>
                            <th>Fri</th>
                            <th>Sat</th>
                            <th>Sun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($weeks as $week)
                        <tr>
                            @for($d = 1; $d <= 7; $d++)
                                @php
                                    $r = $week['days'][$d] ?? null;
                                    $jodi = $r?->jodi;
                                    $isRed = !$r || !$jodi || $matkaService->isSpecialRedJodi($jodi);
                                    $tip = $r && $r->result_date ? ($r->result_date->format('d M Y') . ' — ' . ($jodi ?? '**')) : 'Holiday / Pending';
                                @endphp
                                <td title="{{ $tip }}">
                                    <span class="dp-jodi-val {{ $isRed ? 'red' : '' }}">{{ $jodi ?? '**' }}</span>
                                </td>
                            @endfor
                        </tr>
                        @empty
                        <tr><td colspan="7" style="padding:18px;color:var(--text-muted);">No records found for this filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="bottom" style="margin-top:16px;text-align:center;">
                <button type="button" class="btn-outline-gold" onclick="document.getElementById('top').scrollIntoView({behavior:'smooth'})">Go to Top ↑</button>
            </div>
        </div>
    </div>
</div>
@endsection
