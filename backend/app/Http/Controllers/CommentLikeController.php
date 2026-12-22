<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CommentLikeController extends Controller
{
    public function toggle(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $sessionId = Session::getId();
        $likeKey = 'comment_like_'.$id.'_'.$sessionId;

        if (Session::has($likeKey)) {
            Session::forget($likeKey);
            $comment->decrement('likes_count');
            return response()->json(['liked' => false, 'count' => max(0, $comment->likes_count - 1)]);
        } else {
            Session::put($likeKey, true);
            $comment->increment('likes_count');
            return response()->json(['liked' => true, 'count' => $comment->likes_count + 1]);
        }
    }
}
