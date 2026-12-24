<?php

namespace App\Http\Controllers;

use App\Models\MatkaForumPost;
use App\Models\MatkaMarket;
use Illuminate\Http\Request;

class MatkaForumController extends Controller
{
    private const FORUMS = [
        'satta-matka-guessing-forum' => 'Satta Matka Guessing Forum',
        'satta-king-guessing-forum' => 'Satta King Guessing Forum',
        'experts-guessing-forum' => 'Experts Guessing Forum',
    ];

    public function index(Request $request, string $slug = 'satta-matka-guessing-forum')
    {
        if (!array_key_exists($slug, self::FORUMS)) {
            abort(404);
        }

        $marketFilter = $request->query('market_id');
        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();

        $postsQuery = MatkaForumPost::with(['user', 'market'])
            ->where('forum_slug', $slug)
            ->where('is_approved', true)
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at');

        if ($marketFilter) {
            $postsQuery->where('market_id', (int) $marketFilter);
        }

        $posts = $postsQuery->paginate(20)->withQueryString();
        $forumTitle = self::FORUMS[$slug];
        $forums = self::FORUMS;

        return view('matka.forum', compact('slug', 'forumTitle', 'forums', 'markets', 'posts', 'marketFilter'));
    }

    public function store(Request $request, string $slug)
    {
        if (!array_key_exists($slug, self::FORUMS)) {
            abort(404);
        }

        $data = $request->validate([
            'market_id' => 'nullable|exists:matka_markets,id',
            'title' => 'nullable|string|max:140',
            'open_ank' => 'nullable|string|max:20',
            'jodi' => 'nullable|string|max:40',
            'patti' => 'nullable|string|max:60',
            'content' => 'required|string|min:4|max:1000',
        ]);

        MatkaForumPost::create([
            'user_id' => auth()->id(),
            'forum_slug' => $slug,
            'market_id' => $data['market_id'] ?? null,
            'title' => $data['title'] ?? null,
            'open_ank' => $data['open_ank'] ?? null,
            'jodi' => $data['jodi'] ?? null,
            'patti' => $data['patti'] ?? null,
            'content' => $data['content'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'आपकी गेसिंग पोस्ट सफलतापूर्वक पब्लिश हो गई है! (Guessing post published!)');
    }

    public function like(int $id)
    {
        $post = MatkaForumPost::findOrFail($id);
        $post->increment('likes_count');

        return response()->json([
            'ok' => true,
            'likes_count' => $post->likes_count,
        ]);
    }
}
