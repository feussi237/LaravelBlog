<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('is_published', true)
            ->with('user', 'likes', 'comments')
            ->latest()
            ->paginate(10);
        
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'Content' => 'required|string|min:10',
            'is_published' => 'required|boolean',
        ]);

        $validated['user_id'] = Auth::id();

        Post::create($validated);

        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    public function show(Post $post)
    {
        $post->load('user', 'likes', 'comments.user');
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        abort_unless(Auth::id() === $post->user_id, 403);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        abort_unless(Auth::id() === $post->user_id, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'Content' => 'required|string|min:10',
            'is_published' => 'required|boolean',
        ]);

        $post->update($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        abort_unless(Auth::id() === $post->user_id, 403);

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }

    public function userPosts()
    {
        $posts = Auth::user()->posts()
            ->with('likes', 'comments')
            ->latest()
            ->paginate(10);

        return view('posts.user-posts', compact('posts'));
    }

    public function share(Post $post)
    {
        $shareUrl = route('posts.show', $post);
        $shareText = urlencode($post->title);
        
        return response()->json([
            'url' => $shareUrl,
            'title' => $post->title,
            'twitter_url' => "https://twitter.com/intent/tweet?url={$shareUrl}&text={$shareText}",
            'facebook_url' => "https://www.facebook.com/sharer/sharer.php?u={$shareUrl}",
        ]);
    }
}
