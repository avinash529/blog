<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Post $post)
    {
        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment)
    {
        $user = auth()->user();

        abort_unless($user, 403);

        $isAdmin       = $user->isAdmin();
        $isPostAuthor  = $comment->post->user_id === $user->id;
        $isCommentOwner = $comment->user_id === $user->id;

        abort_unless($isAdmin || $isPostAuthor || $isCommentOwner, 403);

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
