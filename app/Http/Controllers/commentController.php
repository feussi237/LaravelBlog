<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class commentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'comment' => 'required|string|min:1|max:500',
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        $comment->load('user');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Comment added successfully',
                'comment' => $comment,
                'comments_count' => $post->getCommentsCount(),
            ]);
        }

        return redirect()->route('posts.show', $post)->with('success', 'Comment added successfully!');
    }

    public function update(Request $request, Comment $comment)
    {
        abort_unless(Auth::id() === $comment->user_id, 403);

        $validated = $request->validate([
            'comment' => 'required|string|min:1|max:500',
        ]);

        $comment->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Comment updated successfully']);
        }

        return redirect()->route('posts.show', $comment->post)->with('success', 'Comment updated successfully!');
    }

    public function destroy(Request $request, Comment $comment)
    {
        abort_unless(Auth::id() === $comment->user_id, 403);

        $postId = $comment->post_id;
        $post = Post::find($postId);

        $comment->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Comment deleted successfully',
                'comments_count' => $post->getCommentsCount(),
            ]);
        }

        return redirect()->route('posts.show', $post)->with('success', 'Comment deleted successfully!');
    }
}
