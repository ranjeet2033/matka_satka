@extends('layouts.admin')

@section('title', 'Round #' . $round->period_number . ' Audit — ' . config('ludo.brand_name', 'Fsaludoclub'))
@section('page_title', 'Round Audit: #' . $round->period_number)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.ludo.color.rounds') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            &larr; Back to Rounds Archive
        </a>
    </div>

    <div class="admin-card mb-4">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="text-secondary small">Room &amp; Period</div>
                <div class="text-info fw-bold font-monospace">{{ strtoupper($round->room) }} • {{ $round->period_number }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-secondary small">Winning Result</div>
                <div class="fw-bold text-white">
                    @if($round->result_number !== null)
                        #{{ $round->result_number }} ({{ strtoupper(str_replace('_', ' + ', $round->result_color)) }} • {{ strtoupper($round->result_size) }})
                    @else
                        Not Settled Yet
                    @endif
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-secondary small">Result Source</div>
                <div class="text-warning fw-bold text-uppercase">
                    {{ str_replace('_', ' ', $round->result_source ?? 'pending') }}
                    @if($round->setByAdmin)
                        ({{ $round->setByAdmin->name }})
                    @endif
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-secondary small">Total Stake / Payout</div>
                <div class="fw-bold">
                    <span class="text-warning">🪙 {{ number_format($round->total_bet_amount) }}</span> /
                    <span class="text-success">🪙 {{ number_format($round->total_payout_amount) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h6 class="text-white fw-bold mb-0">Bets Placed in Round #{{ $round->period_number }}</h6>
        </div>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Bet UID</th>
                        <th>Player</th>
                        <th>Selection</th>
                        <th>Gross Bet</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th>Payout</th>
                        <th>Placed At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bets as $bet)
                        <tr>
                            <td class="font-monospace text-info small">{{ $bet->bet_uid }}</td>
                            <td class="small">
                                <a href="{{ route('admin.ludo.users.show', $bet->user_id) }}" class="text-white fw-bold text-decoration-none">
                                    {{ $bet->user?->name ?? 'User #' . $bet->user_id }}
                                </a>
                            </td>
                            <td><span class="badge bg-dark border border-info text-info text-uppercase">{{ $bet->bet_type }}: {{ $bet->bet_value }}</span></td>
                            <td class="text-warning small fw-bold">🪙 {{ number_format($bet->amount) }}</td>
                            <td class="text-secondary small">🪙 {{ number_format($bet->fee_amount) }}</td>
                            <td>
                                <span class="badge {{ $bet->status === 'won' ? 'bg-success' : ($bet->status === 'lost' ? 'bg-danger' : 'bg-warning text-dark') }} text-uppercase" style="font-size: 9.5px;">
                                    {{ $bet->status }}
                                </span>
                            </td>
                            <td class="text-success small fw-bold">🪙 {{ number_format($bet->payout_amount) }}</td>
                            <td class="text-secondary small">{{ $bet->created_at?->format('d M Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-4 small">No bets placed in this round.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bets->hasPages())
            <div class="mt-3">{{ $bets->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
