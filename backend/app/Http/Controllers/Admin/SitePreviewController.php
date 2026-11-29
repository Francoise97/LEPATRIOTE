<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;

class SitePreviewController extends Controller
{
    public function __invoke()
    {
        $latestArticle = Article::where('status', 'published')->latest('published_at')->first();
        $firstCategory = Category::active()->orderBy('order')->first();

        return view('admin.preview', [
            'previewUrl' => route('home'),
            'pages' => array_filter([
                'Accueil' => route('home'),
                'Emplois & stages' => route('jobs.index'),
                'Contact' => route('contact'),
                $firstCategory ? $firstCategory->name : null => $firstCategory ? route('category.show', $firstCategory->slug) : null,
                $latestArticle ? 'Dernier article' : null => $latestArticle ? route('article.show', $latestArticle->slug) : null,
            ]),
        ]);
    }
}
