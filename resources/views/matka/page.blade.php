@extends('matka.layout')

@section('title', $pageData['title'] . ' — Golden Morning')

@section('content')
<div class="gm-container">
    <div class="gm-card">
        <div class="gm-section-header">{{ $pageData['title'] }}</div>
        <div class="gm-section-body">
            <p style="color:var(--gold-1);font-weight:700;margin-bottom:12px;">{{ $pageData['subtitle'] }}</p>

            @if(in_array($slug, ['membership', 'vip-membership'], true))
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px;margin-bottom:18px;">
                @foreach([['Trial Plan', '₹500', '1 Game Leak Tip'], ['Daily Plan', '₹2,500', 'All Markets (1 Day)'], ['Weekly Plan', '₹5,500', 'Early Tips (7 Days)'], ['Monthly Plan', '₹11,500', 'Full VIP Access (30 Days)']] as $plan)
                <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;text-align:center;">
                    <div style="font-weight:800;color:var(--gold-1);font-size:16px;">{{ $plan[0] }}</div>
                    <div style="font-size:24px;font-weight:800;margin:8px 0;">{{ $plan[1] }}</div>
                    <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">{{ $plan[2] }}</div>
                    <a href="https://t.me/goldenmorningmatka" target="_blank" class="btn-gold">Join VIP →</a>
                </div>
                @endforeach
            </div>
            @else
            <p style="color:var(--text-muted);font-size:14px;line-height:1.8;margin-bottom:16px;">
                Golden Morning Matka brings together fastest live market updates, historical Jodi and Panel charts, daily guessing forums, and real-time analytics in one place.
            </p>
            @endif

            <h3 style="color:var(--gold-1);font-size:15px;margin-bottom:8px;">Active Markets</h3>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                @foreach($markets as $m)
                    <a href="{{ $m->chartUrl() }}" class="btn-outline-gold" style="font-size:12px;">{{ $m->name }} Chart</a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
