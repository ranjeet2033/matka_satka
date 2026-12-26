@extends('matka.layout')

@section('title', $market->name . ' PANEL CHART RECORD — Golden Morning')
@section('meta_description', $market->name . ' Panel Chart (Patti Chart) with complete 1-year open patti, jodi, and close patti historical records and live updates.')
@section('meta_keywords', $market->name . ' panel chart, ' . $market->name . ' patti chart, satta matka panel record, golden morning panel')
@section('canonical', $market->panelChartUrl())

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $market->name . ' Panel Chart', 'item' => $market->panelChartUrl()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@push('styles')
<style>
    .dp-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .dp-panel-table { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 720px; }
    .dp-panel-table th, .dp-panel-table td {
        border: 1px solid rgba(212, 175, 55, 0.25);
        padding: 4px 3px;
        text-align: center;
    }
    .dp-panel-table th {
        background: linear-gradient(180deg, #e5be46, #b88b1e);
        color: #111;
        font-weight: 800;
        padding: 7px 4px;
    }
    .dp-date-col { font-size: 10.5px; color: var(--gold-1); white-space: nowrap; padding: 4px 6px !important; font-weight: 700; }
    .dp-open, .dp-close { font-size: 10px; line-height: 1.15; color: #9ca3af; width: 16px; }
    .dp-jodi { font-size: 14px; font-weight: 800; color: #fff; padding: 2px 4px !important; }
    .dp-open.red, .dp-jodi.red, .dp-close.red { color: #ef4444 !important; }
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
</style>
@endpush

@section('content')
<div class="gm-container" id="top">
    <div class="gm-card">
        <div class="gm-section-header">
            <i class="fa-solid fa-table-columns"></i> {{ $market->name }} PANEL CHART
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
                    <a href="{{ url('/panel-chart-record/' . $market->slug) }}" class="btn-outline-gold" style="font-size:12px;"><i class="fa-solid fa-rotate"></i> Refresh Result</a>
                    <a href="{{ $market->jodiChartUrl() }}" class="btn-gold" style="font-size:12px;"><i class="fa-solid fa-table-cells"></i> View Jodi Chart</a>
                    <a href="{{ url('/play?market=' . $market->slug) }}" class="btn-outline-gold" style="font-size:12px;"><i class="fa-solid fa-play"></i> Play</a>
                </div>
            </div>

            <!-- Year & Month Archive Filter Bar -->
            <form method="GET" action="{{ url('/panel-chart-record/' . $market->slug) }}" class="dp-filter-bar">
                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                    <a href="{{ url('/panel-chart-record/' . $market->slug) }}" class="dp-year-pill {{ !$selectedYear ? 'active' : '' }}">All Years</a>
                    @foreach($allYears as $yr)
                        <a href="{{ url('/panel-chart-record/' . $market->slug . '?year=' . $yr . ($selectedMonth ? '&month=' . $selectedMonth : '')) }}"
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
                    <a href="{{ url('/panel-chart-record/' . $market->slug) }}" class="btn-outline-gold" style="padding:6px 10px;font-size:12px;">Reset</a>
                @endif
            </form>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:8px;flex-wrap:wrap;">
                <a href="{{ url('/') }}" class="btn-outline-gold" style="font-size:12px;">← Back to Home</a>
                <button type="button" class="btn-gold" style="font-size:12px;" onclick="document.getElementById('bottom').scrollIntoView({behavior:'smooth'})">Go to Bottom ↓</button>
            </div>

            <!-- 8-Column Panel Table (Date | Mon - Sun) -->
            <div class="dp-table-wrap">
                <table class="dp-panel-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th colspan="3">Mon</th>
                            <th colspan="3">Tue</th>
                            <th colspan="3">Wed</th>
                            <th colspan="3">Thu</th>
                            <th colspan="3">Fri</th>
                            <th colspan="3">Sat</th>
                            <th colspan="3">Sun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($weeks as $week)
                        <tr>
                            <td class="dp-date-col">{{ $week['range'] }}</td>
                            @for($d = 1; $d <= 7; $d++)
                                @php
                                    $r = $week['days'][$d] ?? null;
                                    $op = $r?->open_patti ?: '***';
                                    $jodi = $r?->jodi ?: ($r?->open_ank !== null ? ($r->open_ank . '*') : '**');
                                    $cp = $r?->close_patti ?: '***';
                                    $isRed = !$r || !$r->jodi || $matkaService->isSpecialRedJodi($r->jodi);
                                    $tip = $r && $r->result_date ? ($r->result_date->format('d M Y') . " — {$op}-{$jodi}-{$cp}") : 'Holiday / Pending';
                                @endphp
                                <td class="dp-open {{ $isRed ? 'red' : '' }}" title="{{ $tip }}">
                                    @foreach(str_split($op) as $ch)<div>{{ $ch }}</div>@endforeach
                                </td>
                                <td class="dp-jodi {{ $isRed ? 'red' : '' }}" title="{{ $tip }}">{{ $jodi }}</td>
                                <td class="dp-close {{ $isRed ? 'red' : '' }}" title="{{ $tip }}">
                                    @foreach(str_split($cp) as $ch)<div>{{ $ch }}</div>@endforeach
                                </td>
                            @endfor
                        </tr>
                        @empty
                        <tr><td colspan="22" style="padding:18px;color:var(--text-muted);">No records found for this filter.</td></tr>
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
