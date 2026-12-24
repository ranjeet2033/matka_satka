@extends('matka.layout')

@section('title', $pageData['title'] . ' — ' . ($siteSettings['site_name'] ?? 'Golden Morning'))

@section('content')
<div class="gm-container">
    <div class="gm-card">
        <div class="gm-section-header">{{ $pageData['title'] }}</div>
        <div class="gm-section-body">
            <p style="color:var(--gold-1);font-weight:700;margin-bottom:14px;">{{ $pageData['subtitle'] }}</p>

            @if(in_array($slug, ['membership', 'vip-membership'], true))
                @if($activeVip)
                <div style="background:linear-gradient(135deg,rgba(212,175,55,0.22),#16161d);border:1.5px solid var(--gold-1);border-radius:12px;padding:14px;margin-bottom:16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                        <span style="font-weight:800;color:var(--gold-1);font-size:15px;"><i class="fa-solid fa-crown"></i> Active VIP: {{ $activeVip['plan_name'] }}</span>
                        <span style="font-size:12px;color:#86efac;">Valid until {{ \Carbon\Carbon::parse($activeVip['expires_at'])->format('d M Y, h:i A') }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;">
                        @foreach($vipLeakTips as $vt)
                        <div style="background:#101016;border:1px solid var(--border-gold);border-radius:8px;padding:10px;text-align:center;">
                            <div style="font-weight:800;color:var(--gold-1);font-size:13px;">{{ $vt->title }}</div>
                            <div style="font-size:12px;margin-top:4px;">Open: <strong>{{ $vt->payload['open_ank'] ?? '-' }}</strong> ({{ $vt->payload['open_patti'] ?? '***' }})</div>
                            <div style="font-size:12px;">Close: <strong>{{ $vt->payload['close_ank'] ?? '-' }}</strong> ({{ $vt->payload['close_patti'] ?? '***' }})</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px;margin-bottom:18px;">
                    @foreach($vipPlans as $idx => $plan)
                    <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;text-align:center;display:flex;flex-direction:column;justify-content:space-between;">
                        <div>
                            <div style="font-weight:800;color:var(--gold-1);font-size:16px;">{{ $plan['name'] }}</div>
                            <div style="font-size:24px;font-weight:800;margin:8px 0;">{{ $plan['price'] }}</div>
                            <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">{{ $plan['desc'] }}</div>
                        </div>
                        <div style="display:grid;gap:6px;">
                            @auth
                            <form method="POST" action="{{ url('/membership/subscribe') }}" onsubmit="return gmConfirmSubmit(this, 'Activate {{ $plan['name'] }} ({{ $plan['price'] }}) from your Wallet?')">
                                @csrf
                                <input type="hidden" name="plan_index" value="{{ $idx }}">
                                <button type="submit" class="btn-gold" style="width:100%;justify-content:center;"><i class="fa-solid fa-wallet"></i> Activate Now</button>
                            </form>
                            @else
                            <a href="{{ url('/showlogin') }}" class="btn-gold" style="justify-content:center;">Sign In to Activate</a>
                            @endauth
                            <a href="{{ $siteSettings['telegram_url'] ?? 'https://t.me/goldenmorningmatka' }}" target="_blank" class="btn-outline-gold" style="justify-content:center;font-size:12px;"><i class="fa-brands fa-telegram"></i> Telegram VIP</a>
                        </div>
                    </div>
                    @endforeach
                </div>

            @elseif(in_array($slug, ['play-online-game', 'playing-information'], true))
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-bottom:18px;">
                    <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;">
                        <h3 style="color:var(--gold-1);font-size:15px;margin-bottom:8px;"><i class="fa-solid fa-calculator"></i> Matka Result Formula</h3>
                        <p style="font-size:13px;color:var(--text-muted);line-height:1.7;">
                            • <strong>Open Patti:</strong> 3 digits sorted in ascending order (e.g. <code>160</code>).<br>
                            • <strong>Open Ank:</strong> Sum of 3 digits' last digit (<code>1+6+0 = 7</code>).<br>
                            • <strong>Close Patti &amp; Ank:</strong> Same rule (<code>689 → 6+8+9 = 23 → 3</code>).<br>
                            • <strong>Jodi:</strong> Open Ank + Close Ank (<code>73</code>).
                        </p>
                        <a href="{{ url('/play') }}" class="btn-gold" style="margin-top:10px;"><i class="fa-solid fa-gamepad"></i> Play Matka Now →</a>
                    </div>
                    <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;">
                        <h3 style="color:var(--gold-1);font-size:15px;margin-bottom:8px;"><i class="fa-solid fa-trophy"></i> Official Payout Rates</h3>
                        <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                            @foreach($payouts as $type => $mult)
                            <tr>
                                <td style="padding:5px;border-bottom:1px solid rgba(255,255,255,0.08);text-transform:capitalize;">{{ str_replace('_', ' ', $type) }}</td>
                                <td style="padding:5px;border-bottom:1px solid rgba(255,255,255,0.08);text-align:right;color:var(--gold-1);font-weight:700;">{{ $mult }}x (10 ka {{ $mult * 10 }})</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>

            @elseif(in_array($slug, ['contact', 'advertisement'], true))
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:18px;">
                    <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;text-align:center;">
                        <i class="fa-brands fa-whatsapp" style="font-size:28px;color:#25D366;margin-bottom:8px;"></i>
                        <div style="font-weight:800;margin-bottom:6px;">WhatsApp Support</div>
                        <a href="{{ $siteSettings['whatsapp_url'] ?? 'https://wa.me/919999999999' }}" target="_blank" class="btn-gold">Chat on WhatsApp</a>
                    </div>
                    <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;text-align:center;">
                        <i class="fa-brands fa-telegram" style="font-size:28px;color:#38bdf8;margin-bottom:8px;"></i>
                        <div style="font-weight:800;margin-bottom:6px;">Telegram Channel</div>
                        <a href="{{ $siteSettings['telegram_url'] ?? 'https://t.me/goldenmorningmatka' }}" target="_blank" class="btn-outline-gold">Join Telegram</a>
                    </div>
                    <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;text-align:center;">
                        <i class="fa-solid fa-envelope" style="font-size:28px;color:var(--gold-1);margin-bottom:8px;"></i>
                        <div style="font-weight:800;margin-bottom:6px;">Official Email</div>
                        <a href="mailto:{{ $siteSettings['support_email'] ?? 'support@goldenmorning.in' }}" class="btn-outline-gold">{{ $siteSettings['support_email'] ?? 'support@goldenmorning.in' }}</a>
                    </div>
                </div>

            @elseif(in_array($slug, ['tos', 'privacy', 'about'], true))
                <div style="background:#181820;border:1px solid rgba(212,175,55,0.25);border-radius:10px;padding:14px;margin-bottom:16px;font-size:13.5px;color:#d1d5db;line-height:1.8;">
                    @if($slug === 'tos')
                        <p>• Users must be 18+ years old to access Matka results, charts, and guessing forums.</p>
                        <p>• All bets placed on Golden Morning are final once the market result is declared. Pending bets can be cancelled before result declaration.</p>
                        <p>• Admin decisions on disputed UTR deposits and withdrawals are final based on bank/UPI verification.</p>
                    @elseif($slug === 'privacy')
                        <p>• We store only essential account details (Name, Username, Email, Phone) and encrypted passwords.</p>
                        <p>• UPI IDs and bank details submitted for withdrawals are used solely for payout settlement and are never shared with third parties.</p>
                    @else
                        <p>{{ $siteSettings['site_name'] ?? 'Golden Morning' }} is a complete Matka platform featuring fastest live updates, historical Panel &amp; Jodi charts, community guessing forums, and real-time play with instant result settlement.</p>
                    @endif
                </div>
            @endif

            <!-- Live Market Cards for this Page -->
            <h3 style="color:var(--gold-1);font-size:15px;margin-bottom:10px;"><i class="fa-solid fa-chart-column"></i> Live Markets &amp; Charts</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px;">
                @foreach($pageMarkets as $m)
                <div style="background:#16161d;border:1px solid rgba(212,175,55,0.28);border-radius:10px;padding:12px;text-align:center;">
                    <div style="font-weight:800;color:var(--gold-1);font-size:14px;">{{ $m->name }}</div>
                    <div style="font-size:1.15rem;font-weight:800;margin:6px 0;color:#fff;">
                        {{ $m->category === 'delhi' ? ($m->current_jodi ?? '--') : ($m->formattedOpenPatti() . ' - ' . ($m->current_jodi ?? '**') . ' - ' . $m->formattedClosePatti()) }}
                    </div>
                    <div style="font-size:11.5px;color:var(--text-muted);margin-bottom:8px;">
                        <i class="fa-regular fa-clock"></i> {{ $m->open_time }} - {{ $m->close_time }} ({{ $m->schedule }})
                    </div>
                    <div style="display:flex;justify-content:center;gap:8px;">
                        <a href="{{ url('/play?market=' . $m->slug) }}" class="btn-outline-gold" style="padding:4px 10px;font-size:11.5px;"><i class="fa-solid fa-play"></i> Play</a>
                        <a href="{{ $m->chartUrl() }}" class="btn-gold" style="padding:4px 10px;font-size:11.5px;"><i class="fa-solid fa-chart-column"></i> Chart</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
