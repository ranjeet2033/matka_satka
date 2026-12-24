@extends('matka.admin.layout')

@section('title', 'Forum Moderation — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title">
        <span>💬 Guessing Forum Moderation</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search post...">
            <select name="forum_slug" onchange="this.form.submit()">
                <option value="">All Forums</option>
                <option value="satta-matka-guessing-forum" @selected($forumSlug === 'satta-matka-guessing-forum')>Satta Matka Forum</option>
                <option value="satta-king-guessing-forum" @selected($forumSlug === 'satta-king-guessing-forum')>Satta King Forum</option>
                <option value="experts-guessing-forum" @selected($forumSlug === 'experts-guessing-forum')>Experts Forum</option>
            </select>
            <select name="market_id" onchange="this.form.submit()">
                <option value="">All Markets</option>
                @foreach($markets as $m)
                    <option value="{{ $m->id }}" @selected((int) $marketId === $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            @if($q || $forumSlug || $marketId)<a href="{{ url('/admin/matka/forum') }}" class="btn-outline">Reset</a>@endif
        </form>
    </div>
    <table>
        <thead>
            <tr><th>User</th><th>Forum</th><th>Market</th><th>Guessing</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->user->username ?? $post->user->name ?? 'User' }}</td>
                <td>{{ $post->forum_slug }}</td>
                <td>{{ $post->market->name ?? 'All' }}</td>
                <td>
                    <div style="font-size:12px;">{{ Str::limit($post->content, 75) }}</div>
                    @if($post->jodi)<small style="color:#f8d866;">Jodi: {{ $post->jodi }}</small>@endif
                    <button type="button" class="btn-outline" style="padding:2px 6px;font-size:10.5px;margin-left:4px;" onclick='openPostModal(@json($post))'>View</button>
                </td>
                <td>
                    <span class="badge {{ $post->is_approved ? 'badge-green' : 'badge-red' }}">{{ $post->is_approved ? 'Visible' : 'Hidden' }}</span>
                    @if($post->is_pinned)<span class="badge badge-gold">Pinned</span>@endif
                </td>
                <td style="display:flex;gap:6px;flex-wrap:wrap;">
                    <form method="POST" action="{{ url('/admin/matka/forum/' . $post->id . '/pin') }}">
                        @csrf
                        <button type="submit" class="btn" style="padding:4px 8px;font-size:11px;">{{ $post->is_pinned ? 'Unpin' : 'Pin' }}</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/matka/forum/' . $post->id . '/approve') }}">
                        @csrf
                        <button type="submit" class="btn-outline" style="padding:4px 8px;font-size:11px;">{{ $post->is_approved ? 'Hide' : 'Show' }}</button>
                    </form>
                    <form method="POST" action="{{ url('/admin/matka/forum/' . $post->id) }}" onsubmit="return admConfirmSubmit(this, 'Delete this forum post permanently?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-red">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $posts->links() }}</div>
</div>

<!-- View Forum Post Modal -->
<div id="forumPostModal" class="adm-modal-backdrop" onclick="if(event.target===this) closePostModal()">
    <div class="adm-modal-box">
        <div class="card-title">
            <span>💬 Forum Post Details</span>
            <button type="button" onclick="closePostModal()" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;">✕</button>
        </div>
        <div id="fpContent" style="font-size:13.5px;color:#e5e7eb;line-height:1.6;margin-bottom:10px;"></div>
        <div id="fpMeta" style="font-size:12.5px;color:var(--gold-1);font-weight:700;"></div>
    </div>
</div>
<script>
    function openPostModal(p) {
        document.getElementById('fpContent').textContent = p.content || '';
        document.getElementById('fpMeta').textContent = `Ank: ${p.open_ank || '-'} | Jodi: ${p.jodi || '-'} | Patti: ${p.patti || '-'}`;
        document.getElementById('forumPostModal').classList.add('open');
    }
    function closePostModal() {
        document.getElementById('forumPostModal').classList.remove('open');
    }
</script>
@endsection
