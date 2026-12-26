@extends('matka.layout')

@section('title', $forumTitle . ' — Golden Morning')
@section('meta_description', $forumTitle . ' — Daily free Matka guessing, strong OTC ank, jodi, and patti tips shared by experts and players.')
@section('meta_keywords', $forumTitle . ', Matka Guessing Forum, Satta King Guessing, Daily OTC Tips, Golden Morning Forum')
@section('canonical', url('/forum/' . $slug))

@section('content')
<div class="gm-container">
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
        @foreach($forums as $fSlug => $fName)
            <a href="{{ url('/forum/' . $fSlug) }}" class="{{ $fSlug === $slug ? 'btn-gold' : 'btn-outline-gold' }}"><i class="fa-solid fa-comments"></i> {{ $fName }}</a>
        @endforeach
    </div>

    <div class="gm-card">
        <div class="gm-section-header"><i class="fa-solid fa-comments"></i> {{ $forumTitle }}</div>
        <div class="gm-section-body">
            <!-- Search & Market Filter -->
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search guessing, jodi or title..."
                       style="flex:1;min-width:180px;padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                <select name="market_id" onchange="this.form.submit()" style="padding:8px 12px;background:#1a1a22;color:#fff;border:1px solid var(--border-gold);border-radius:8px;">
                    <option value="">All Markets</option>
                    @foreach($markets as $m)
                        <option value="{{ $m->id }}" @selected((int) $marketFilter === $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-gold">Filter</button>
                @if($q || $marketFilter)<a href="{{ url('/forum/' . $slug) }}" class="btn-outline-gold">Reset</a>@endif
            </form>

            @auth
            <form id="forumPostForm" method="POST" action="{{ url('/forum/' . $slug) }}" style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:14px;margin-bottom:18px;">
                @csrf
                <input type="hidden" name="parent_id" id="replyParentId" value="">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                    <h3 style="color:var(--gold-1);font-size:15px;"><i class="fa-solid fa-pen-to-square"></i> Post Your Guessing Game</h3>
                    <span id="quoteBanner" style="display:none;font-size:12px;background:rgba(212,175,55,0.16);color:var(--gold-1);padding:4px 10px;border-radius:999px;">
                        Replying to <strong id="quoteAuthor"></strong>
                        <button type="button" onclick="clearQuote()" style="background:none;border:none;color:#fca5a5;margin-left:6px;cursor:pointer;font-weight:800;">✕</button>
                    </span>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-bottom:10px;">
                    <select name="market_id" style="padding:8px;background:#101015;color:#fff;border:1px solid var(--border-gold);border-radius:6px;">
                        <option value="">Select Market</option>
                        @foreach($markets as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Title (optional)" style="padding:8px;background:#101015;color:#fff;border:1px solid var(--border-gold);border-radius:6px;">
                    <input type="text" name="open_ank" value="{{ old('open_ank') }}" placeholder="Open Ank (e.g. 2, 7)" style="padding:8px;background:#101015;color:#fff;border:1px solid var(--border-gold);border-radius:6px;">
                    <input type="text" name="jodi" value="{{ old('jodi') }}" placeholder="Jodi (e.g. 27, 72)" style="padding:8px;background:#101015;color:#fff;border:1px solid var(--border-gold);border-radius:6px;">
                    <input type="text" name="patti" value="{{ old('patti') }}" placeholder="Patti (e.g. 160, 258)" style="padding:8px;background:#101015;color:#fff;border:1px solid var(--border-gold);border-radius:6px;">
                </div>
                <textarea name="content" id="forumContentInput" rows="2" required minlength="4" placeholder="Write your guessing trick or message..." style="width:100%;padding:8px;background:#101015;color:#fff;border:1px solid var(--border-gold);border-radius:6px;margin-bottom:10px;">{{ old('content') }}</textarea>
                <button type="submit" class="btn-gold">Post Guessing <i class="fa-solid fa-paper-plane"></i></button>
            </form>
            @else
            <div style="background:#181820;border:1px solid var(--border-gold);border-radius:10px;padding:12px;margin-bottom:16px;text-align:center;">
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:8px;">गेसिंग पोस्ट करने के लिए लॉगिन या रजिस्टर करें:</p>
                <a href="{{ url('/showlogin') }}" class="btn-gold">Sign In</a>
                <a href="{{ url('/showregister') }}" class="btn-outline-gold">Sign Up</a>
            </div>
            @endauth

            <!-- Posts List -->
            @forelse($posts as $post)
            <div style="background:#16161d;border:1px solid rgba(212,175,55,0.28);border-radius:10px;padding:14px;margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;margin-bottom:8px;">
                    <div>
                        <strong style="color:var(--gold-1);"><i class="fa-solid fa-user"></i> {{ $post->user->username ?? $post->user->name ?? 'Guesser' }}</strong>
                        @if($post->market)
                            <span style="background:rgba(212,175,55,0.16);color:var(--gold-1);padding:2px 8px;border-radius:999px;font-size:11px;margin-left:6px;">{{ $post->market->name }}</span>
                        @endif
                        @if($post->is_pinned)
                            <span style="background:#dc2626;color:#fff;padding:2px 8px;border-radius:999px;font-size:11px;margin-left:4px;"><i class="fa-solid fa-thumbtack"></i> Pinned</span>
                        @endif
                    </div>
                    <span style="font-size:11px;color:var(--text-muted);">{{ $post->created_at->diffForHumans() }}</span>
                </div>

                @if($post->parent)
                <div style="background:#101016;border-left:3px solid var(--gold-2);padding:8px 10px;border-radius:6px;margin-bottom:8px;font-size:12px;color:var(--text-muted);">
                    <strong style="color:var(--gold-1);"><i class="fa-solid fa-quote-left"></i> {{ $post->parent->user->username ?? 'Guesser' }}:</strong>
                    {{ Str::limit($post->parent->content, 120) }}
                </div>
                @endif

                @if($post->title)
                    <div style="font-weight:700;margin-bottom:4px;">{{ $post->title }}</div>
                @endif
                <p style="font-size:13px;color:#e5e7eb;margin-bottom:8px;">{{ $post->content }}</p>
                <div style="display:flex;gap:12px;flex-wrap:wrap;font-size:12px;color:var(--gold-1);margin-bottom:10px;">
                    @if($post->open_ank)<span><strong>Ank:</strong> {{ $post->open_ank }}</span>@endif
                    @if($post->jodi)<span><strong>Jodi:</strong> {{ $post->jodi }}</span>@endif
                    @if($post->patti)<span><strong>Patti:</strong> {{ $post->patti }}</span>@endif
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                    <button type="button" class="btn-outline-gold" style="padding:4px 10px;font-size:12px;" onclick="likePost({{ $post->id }}, this)">
                        <i class="fa-regular fa-heart"></i> Favorite (<span class="like-count">{{ $post->likes_count }}</span>)
                    </button>
                    @auth
                    <button type="button" class="btn-outline-gold" style="padding:4px 10px;font-size:12px;" onclick="quotePost({{ $post->id }}, '{{ addslashes($post->user->username ?? $post->user->name ?? 'Guesser') }}')">
                        <i class="fa-solid fa-quote-left"></i> Quote
                    </button>
                    @if($post->user_id === auth()->id() || in_array(auth()->user()->role ?? 'user', ['admin', 'superadmin', 'moderator']))
                    <form method="POST" action="{{ url('/forum/post/' . $post->id) }}" onsubmit="return gmConfirmSubmit(this, 'Delete this guessing post?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-red" style="padding:4px 10px;font-size:12px;"><i class="fa-solid fa-trash"></i> Delete</button>
                    </form>
                    @endif
                    @endauth
                </div>
            </div>
            @empty
                <p style="text-align:center;color:var(--text-muted);padding:18px;">No guessing posts match your filter.</p>
            @endforelse

            <div style="margin-top:12px;">{{ $posts->links() }}</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function likePost(id, btn) {
        const res = await fetch(`{{ url('/forum/post') }}/${id}/like`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        if (data.ok) {
            btn.querySelector('.like-count').textContent = data.likes_count;
            gmToast('Added to Favorites!');
        }
    }

    function quotePost(id, author) {
        document.getElementById('replyParentId').value = id;
        document.getElementById('quoteAuthor').textContent = author;
        document.getElementById('quoteBanner').style.display = 'inline-block';
        document.getElementById('forumPostForm').scrollIntoView({ behavior: 'smooth' });
        document.getElementById('forumContentInput').focus();
    }

    function clearQuote() {
        document.getElementById('replyParentId').value = '';
        document.getElementById('quoteBanner').style.display = 'none';
    }
</script>
@endpush
