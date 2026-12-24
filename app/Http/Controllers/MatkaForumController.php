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
        $q = trim((string) $request->query('q', ''));
        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();

        $postsQuery = MatkaForumPost::with(['user', 'market', 'parent.user'])
            ->where('forum_slug', $slug)
            ->where('is_approved', true)
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at');

        if ($marketFilter) {
            $postsQuery->where('market_id', (int) $marketFilter);
        }
        if ($q !== '') {
            $postsQuery->where(function ($sub) use ($q) {
                $sub->where('content', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('jodi', 'like', "%{$q}%");
            });
        }

        $posts = $postsQuery->paginate(20)->withQueryString();
        $forumTitle = self::FORUMS[$slug];
        $forums = self::FORUMS;

        return view('matka.forum', compact('slug', 'forumTitle', 'forums', 'markets', 'posts', 'marketFilter', 'q'));
    }

    public function store(Request $request, string $slug)
    {
        if ((auth()->user()->status ?? 'active') !== 'active') {
            return back()->with('error', 'Your account has been deactivated by Admin.');
        }
        if (!array_key_exists($slug, self::FORUMS)) {
            abort(404);
        }

        $data = $request->validate([
            'market_id' => 'nullable|exists:matka_markets,id',
            'parent_id' => 'nullable|exists:matka_forum_posts,id',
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
            'parent_id' => $data['parent_id'] ?? null,
            'title' => $data['title'] ?? null,
            'open_ank' => $data['open_ank'] ?? null,
            'jodi' => $data['jodi'] ?? null,
            'patti' => $data['patti'] ?? null,
            'content' => $data['content'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'आपकी गेसिंग पोस्ट सफलतापूर्वक पब्लिश हो गई है! (Guessing post published!)');
    }

    public function destroy(int $id)
    {
        $post = MatkaForumPost::findOrFail($id);
        $isAdmin = in_array(auth()->user()->role ?? 'user', ['admin', 'superadmin', 'moderator'], true);
        if ($post->user_id !== auth()->id() && !$isAdmin) {
            abort(403);
        }
        $post->delete();
        return back()->with('success', 'Guessing post deleted.');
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
