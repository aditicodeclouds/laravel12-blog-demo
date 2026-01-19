<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;

class CommentController extends Controller
{
    public function reject(Comment $comment)
    {
        $comment->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Comment rejected successfully.');
    }

    public function approve(Comment $comment)
    {
        $comment->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'Comment approved successfully.');
    }
}
