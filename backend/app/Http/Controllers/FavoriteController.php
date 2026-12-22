<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FavoriteController extends Controller
{
    public function toggle(Request $request, $id)
    {
        $article = Article::published()->findOrFail($id);
        $sessionId = Session::getId();

        $favorite = Favorite::where('article_id', $article->id)
            ->where('session_id', $sessionId)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['favorited' => false]);
        } else {
            Favorite::create([
                'article_id' => $article->id,
                'session_id' => $sessionId,
            ]);
            return response()->json(['favorited' => true]);
        }
    }

    public function check(Request $request, $id)
    {
        $sessionId = Session::getId();
        $isFavorited = Favorite::where('article_id', $id)
            ->where('session_id', $sessionId)
            ->exists();

        return response()->json(['favorited' => $isFavorited]);
    }
}
