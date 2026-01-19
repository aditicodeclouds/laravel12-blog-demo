<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Comment added. Wait for the approval!');
    }

    public function update(Request $request, Comment $comment)
    {
        // Only owner can edit
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        // Approved comments cannot be edited
        // if ($comment->status === 'approved') {
        //     return back()->with('error', 'Approved comments cannot be edited.');
        // }

        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment->update([
            'comment' => $request->comment,
            'status' => 'pending', // re-approval required
        ]);

        return back()->with('success', 'Comment updated. Wait for the approval!');
    }

}
