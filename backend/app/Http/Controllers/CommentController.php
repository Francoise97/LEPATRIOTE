<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use App\Support\ModerationNotifier;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_email' => 'required|email|max:255',
            'content' => 'required|string|min:10',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'content' => $validated['content'],
            'status' => 'pending',
        ]);

        ModerationNotifier::alert('comment', $validated['author_name'].' sur « '.$article->title.' »', $validated['content']);

        return redirect()->back()->with('success', 'Votre commentaire a été soumis et sera modéré.');
    }
}
