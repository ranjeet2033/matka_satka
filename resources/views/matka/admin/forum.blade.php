@extends('matka.admin.layout')

@section('title', 'Forum Moderation — Golden Morning Admin')

@section('content')
<div class="card" style="overflow-x:auto;">
    <div class="card-title"><span>💬 Guessing Forum Moderation</span></div>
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
                    <form method="POST" action="{{ url('/admin/matka/forum/' . $post->id) }}" onsubmit="return confirm('Delete post?')">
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
@endsection
