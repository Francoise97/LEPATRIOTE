<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\JobOffer;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'articles' => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'drafts' => Article::where('status', 'draft')->count(),
            'categories' => Category::count(),
            'views' => (int) Article::sum('views_count'),
            'pending_comments' => Comment::where('status', 'pending')->count(),
            'pending_offers' => JobOffer::where('status', 'pending')->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentArticles = Article::with('category')
            ->latest()
            ->take(6)
            ->get();

        $topArticles = Article::where('status', 'published')
            ->orderByDesc('views_count')
            ->take(5)
            ->get(['id', 'title', 'views_count']);

        $activities = \App\Models\ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentArticles', 'topArticles', 'activities'));
    }

    public function help()
    {
        return view('admin.help');
    }
}
