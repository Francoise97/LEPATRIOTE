<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', '7days');
        $startDate = match($period) {
            '7days' => now()->subDays(7),
            '30days' => now()->subDays(30),
            '90days' => now()->subDays(90),
            'year' => now()->subYear(),
            default => now()->subDays(7),
        };

        $totalArticles = Article::count();
        $publishedArticles = Article::where('status', 'published')->count();
        $scheduledArticles = Article::where('status', 'scheduled')->count();
        $draftArticles = Article::where('status', 'draft')->count();

        $totalViews = Article::sum('views_count');
        $periodViews = Article::where('published_at', '>=', $startDate)->sum('views_count');

        $totalComments = Comment::where('status', 'approved')->count();
        $periodComments = Comment::where('status', 'approved')
            ->where('created_at', '>=', $startDate)
            ->count();

        $totalSubscribers = Newsletter::where('status', 'active')->count();
        $periodSubscribers = Newsletter::where('status', 'active')
            ->where('subscribed_at', '>=', $startDate)
            ->count();

        $topArticles = Article::where('status', 'published')
            ->orderByDesc('views_count')
            ->take(10)
            ->get(['id', 'title', 'slug', 'views_count', 'published_at']);

        $topCategories = Category::withCount(['articles' => function ($query) {
            $query->where('status', 'published');
        }])
            ->orderByDesc('articles_count')
            ->take(5)
            ->get();

        $recentActivity = Article::with(['author', 'category'])
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        return view('admin.stats.index', compact(
            'period',
            'startDate',
            'totalArticles',
            'publishedArticles',
            'scheduledArticles',
            'draftArticles',
            'totalViews',
            'periodViews',
            'totalComments',
            'periodComments',
            'totalSubscribers',
            'periodSubscribers',
            'topArticles',
            'topCategories',
            'recentActivity',
        ));
    }
}
