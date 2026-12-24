@extends('layouts.player')

@section('title', config('ludo.brand_name', 'Fsaludoclub') . ' — ' . ($lang === 'hi' ? 'कलर प्रेडिक्शन नियम एवं पेआउट नीति' : 'Color Prediction Rules & Payout Policy'))

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-secondary border-opacity-25">
        <div>
            <h4 class="fw-bold text-white mb-0" style="font-size: 19px; letter-spacing: -0.3px;">
                <i class="fa-solid fa-scale-balanced text-warning me-2"></i>
                {{ $lang === 'hi' ? 'कलर प्रेडिक्शन नियम' : 'WinGo Rules & Payouts' }}
            </h4>
            <div class="text-secondary small mt-1" style="font-size: 11.5px;">
                {{ $lang === 'hi' ? 'खेलने से पहले सभी नियम और पेआउट गुणक ध्यान से पढ़ें।' : 'Read all game rules and payout multipliers before playing.' }}
            </div>
        </div>
        <div class="btn-group btn-group-sm shadow-sm" style="border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 20px; overflow: hidden;">
            <a href="{{ route('ludo.rules', ['lang' => 'hi']) }}" class="btn {{ $lang === 'hi' ? 'btn-info text-dark fw-bold' : 'btn-dark text-light' }}" style="font-size: 11.5px; padding: 4px 12px;">
                🇮🇳 हिंदी
            </a>
            <a href="{{ route('ludo.rules', ['lang' => 'en']) }}" class="btn {{ $lang === 'en' ? 'btn-info text-dark fw-bold' : 'btn-dark text-light' }}" style="font-size: 11.5px; padding: 4px 12px;">
                🌐 English
            </a>
        </div>
    </div>

    @if(!empty($customRules))
        <div class="p-3 rounded-3 mb-3" style="background: linear-gradient(165deg, #132247, #0a1733); border: 1.5px solid #38bdf8;">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-bullhorn text-warning"></i>
                <h5 class="fw-bold text-white mb-0" style="font-size: 14.5px;">{{ $lang === 'hi' ? 'आधिकारिक प्रशासन दिशानिर्देश' : 'Official Administration Policy' }}</h5>
            </div>
            <div class="text-light small" style="white-space: pre-line; line-height: 1.6;">
                {{ $customRules }}
            </div>
        </div>
    @endif

    {{-- Timers & Lock Window --}}
    <div class="p-3 rounded-3 mb-3" style="background: linear-gradient(165deg, #0d1b3e, #070f24); border: 1.5px solid #38bdf8;">
        <h6 class="fw-bold text-warning mb-2">
            <i class="fa-solid fa-stopwatch me-1"></i>
            {{ $lang === 'hi' ? '1. लाइव टाइमर रूम और लॉक समय' : '1. Live Timer Rooms & Betting Lock' }}
        </h6>
        <p class="text-light small mb-0" style="font-size: 12px; line-height: 1.6;">
            {{ $lang === 'hi'
                ? 'प्लेटफ़ॉर्म पर 4 लाइव WinGo रूम उपलब्ध हैं: 30 सेकंड, 1 मिनट, 3 मिनट और 5 मिनट। प्रत्येक राउंड समाप्त होने के अंतिम 5 सेकंड में बेटिंग लॉक हो जाती है ताकि परिणाम निष्पक्ष रूप से घोषित किया जा सके।'
                : 'Four live WinGo rooms are available: 30 Seconds, 1 Minute, 3 Minutes, and 5 Minutes. Betting locks during the final 5 seconds of each round before the winning result is revealed and payouts are credited automatically.' }}
        </p>
    </div>

    {{-- Payout Multipliers --}}
    <div class="p-3 rounded-3 mb-3" style="background: linear-gradient(165deg, #0d1b3e, #070f24); border: 1.5px solid #22c55e;">
        <h6 class="fw-bold text-success mb-2">
            <i class="fa-solid fa-coins me-1"></i>
            {{ $lang === 'hi' ? '2. जीतने के नियम और पेआउट मल्टीप्लायर' : '2. Winning Rules & Payout Multipliers' }}
        </h6>
        <ul class="text-light small mb-0 ps-3 d-flex flex-column gap-2" style="font-size: 12px;">
            <li>
                <strong class="text-success">Green (1, 3, 7, 9):</strong>
                {{ $lang === 'hi' ? 'नंबर 1, 3, 7 या 9 आने पर 2x पेआउट। यदि नंबर 5 (Green + Violet) आता है तो 1.5x पेआउट।' : '2x payout if result is 1, 3, 7, or 9. If result is 5 (Green + Violet), payout is 1.5x.' }}
            </li>
            <li>
                <strong class="text-danger">Red (2, 4, 6, 8):</strong>
                {{ $lang === 'hi' ? 'नंबर 2, 4, 6 या 8 आने पर 2x पेआउट। यदि नंबर 0 (Red + Violet) आता है तो 1.5x पेआउट।' : '2x payout if result is 2, 4, 6, or 8. If result is 0 (Red + Violet), payout is 1.5x.' }}
            </li>
            <li>
                <strong style="color:#c084fc;">Violet (0, 5):</strong>
                {{ $lang === 'hi' ? 'नंबर 0 या 5 आने पर 4.5x पेआउट।' : '4.5x payout if result is 0 or 5.' }}
            </li>
            <li>
                <strong class="text-info">Numbers (0 – 9):</strong>
                {{ $lang === 'hi' ? 'सटीक नंबर चुनने पर सीधा 9x पेआउट!' : 'Exact number match pays 9x!' }}
            </li>
            <li>
                <strong class="text-warning">Big (5–9) / Small (0–4):</strong>
                {{ $lang === 'hi' ? 'Big (5,6,7,8,9) या Small (0,1,2,3,4) सही होने पर 2x पेआउट।' : 'Big (5–9) or Small (0–4) pays 2x when matched.' }}
            </li>
        </ul>
    </div>

    {{-- Platform Fee & Wallet Policy --}}
    <div class="p-3 rounded-3 mb-3" style="background: linear-gradient(165deg, #0d1b3e, #070f24); border: 1.5px solid #f59e0b;">
        <h6 class="fw-bold text-warning mb-2">
            <i class="fa-solid fa-shield-halved me-1"></i>
            {{ $lang === 'hi' ? '3. सेवा शुल्क, वॉलेट और विथड्रॉल नीति' : '3. Service Fee, Wallet & Withdrawal Policy' }}
        </h6>
        <p class="text-light small mb-2" style="font-size: 12px; line-height: 1.6;">
            {{ $lang === 'hi'
                ? 'प्रत्येक बेट पर मानक सेवा शुल्क (डिफ़ॉल्ट 2%) लागू होता है और शेष राशि पर मल्टीप्लायर से जीत की गणना होती है। सभी जीत तुरंत आपके वॉलेट में जुड़ जाती हैं।'
                : 'A standard platform fee (default 2%) applies per bet, and winning multipliers apply to the net stake. All winnings are credited instantly to your wallet upon round settlement.' }}
        </p>
        <div class="d-flex gap-2 mt-2">
            <a href="{{ route('color.play') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">
                <i class="fa-solid fa-play me-1"></i> {{ $lang === 'hi' ? 'अभी खेलें' : 'Play Now' }}
            </a>
            <a href="{{ url('/wallet') }}" class="btn btn-outline-info btn-sm rounded-pill px-3">
                <i class="fa-solid fa-wallet me-1"></i> {{ $lang === 'hi' ? 'वॉलेट खोलें' : 'Open Wallet' }}
            </a>
        </div>
    </div>
@endsection
