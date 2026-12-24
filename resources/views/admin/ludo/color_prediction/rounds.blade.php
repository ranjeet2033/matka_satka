@extends('layouts.admin')

@section('title', 'Color Prediction Rounds Archive — ' . config('ludo.brand_name', 'Fsaludoclub'))
@section('page_title', 'Color Prediction Rounds & Bet Ledger')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="admin-stat-card">
                <div class="admin-stat-title">Settled Rounds</div>
                <div class="admin-stat-val text-info">{{ number_format($stats['total_rounds']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="admin-stat-card">
                <div class="admin-stat-title">Total Bets Placed</div>
                <div class="admin-stat-val text-white">{{ number_format($stats['total_bets']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="admin-stat-card">
                <div class="admin-stat-title">Total Staked Volume</div>
                <div class="admin-stat-val text-warning">🪙 {{ number_format($stats['total_bet_volume']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="admin-stat-card">
                <div class="admin-stat-title">Total Payouts Paid</div>
                <div class="admin-stat-val text-success">🪙 {{ number_format($stats['total_payouts']) }}</div>
            </div>
        </div>
    </div>

    <div class="admin-card mb-4">
        <form action="{{ route('admin.ludo.color.rounds') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <select name="room" class="form-select form-select-sm bg-dark text-light border-secondary">
                    <option value="">All Rooms</option>
                    @foreach($rooms as $key => $meta)
                        <option value="{{ $key }}" {{ request('room') === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm bg-dark text-light border-secondary">
                    <option value="">All Statuses</option>
                    <option value="settled" {{ request('status') === 'settled' ? 'selected' : '' }}>Settled</option>
                    <option value="betting" {{ request('status') === 'betting' ? 'selected' : '' }}>Betting</option>
                    <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Locked</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control form-control-sm bg-dark text-light border-secondary" value="{{ request('search') }}" placeholder="Search Period Number...">
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-warning rounded-pill fw-bold flex-grow-1">Filter</button>
                <a href="{{ route('admin.ludo.color.rounds') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Reset</a>
            </div>
        </form>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Period #</th>
                        <th>Room</th>
                        <th>Status</th>
                        <th>Result</th>
                        <th>Source</th>
                        <th>Bets</th>
                        <th>Stake</th>
                        <th>Payout</th>
                        <th>Net Profit</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rounds as $round)
                        @php $net = $round->total_bet_amount - $round->total_payout_amount; @endphp
                        <tr>
                            <td class="font-monospace text-info small">{{ $round->period_number }}</td>
                            <td><span class="badge bg-dark border border-secondary">{{ strtoupper($round->room) }}</span></td>
                            <td>
                                <span class="badge {{ $round->status === 'settled' ? 'bg-success' : ($round->status === 'locked' ? 'bg-danger' : 'bg-primary') }} text-uppercase" style="font-size: 9.5px;">
                                    {{ $round->status }}
                                </span>
                            </td>
                            <td>
                                @if($round->result_number !== null)
                                    <span class="badge {{ str_contains((string)$round->result_color, 'green') ? 'bg-success' : 'bg-danger' }}">{{ $round->result_number }}</span>
                                    <span class="small text-secondary text-uppercase ms-1">{{ $round->result_size }}</span>
                                @else
                                    <span class="text-secondary small">Pending</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $round->result_source === 'admin_manual' ? 'bg-danger' : 'bg-dark border border-secondary' }}" style="font-size: 9.5px;">
                                    {{ strtoupper(str_replace('_', ' ', $round->result_source ?? 'auto')) }}
                                </span>
                            </td>
                            <td class="small">{{ $round->total_bets_count }}</td>
                            <td class="text-warning small fw-bold">🪙 {{ number_format($round->total_bet_amount) }}</td>
                            <td class="text-info small fw-bold">🪙 {{ number_format($round->total_payout_amount) }}</td>
                            <td class="small fw-bold {{ $net >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $net >= 0 ? '+' : '' }}🪙 {{ number_format($net) }}
                            </td>
                            <td>
                                <a href="{{ route('admin.ludo.color.roundShow', $round->id) }}" class="btn btn-sm btn-outline-info rounded-pill py-0 px-2" style="font-size: 10.5px;">
                                    Inspect &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-secondary py-4 small">No rounds found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rounds->hasPages())
            <div class="mt-3">{{ $rounds->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
