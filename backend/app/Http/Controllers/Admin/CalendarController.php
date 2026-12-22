<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $year = $request->query('year', now()->year);
        $month = $request->query('month', now()->month);

        $firstDay = now()->setYear($year)->setMonth($month)->startOfMonth();
        $lastDay = $firstDay->copy()->endOfMonth();
        $startOfWeek = $firstDay->copy()->startOfWeek();
        $endOfWeek = $lastDay->copy()->endOfWeek();

        $articles = Article::query()
            ->with(['category', 'author'])
            ->whereBetween('published_at', [$startOfWeek, $endOfWeek])
            ->where(function ($query) {
                $query->where('status', 'published')
                    ->orWhere('status', 'scheduled');
            })
            ->orderBy('published_at')
            ->get();

        $calendar = [];
        $current = $startOfWeek->copy();

        while ($current <= $endOfWeek) {
            $dayArticles = $articles->filter(fn ($article) => $article->published_at->isSameDay($current));
            $calendar[] = [
                'date' => $current->copy(),
                'isCurrentMonth' => $current->month == $month,
                'articles' => $dayArticles,
            ];
            $current->addDay();
        }

        $previousMonth = $firstDay->copy()->subMonth();
        $nextMonth = $firstDay->copy()->addMonth();

        return view('admin.calendar.index', compact(
            'calendar',
            'year',
            'month',
            'firstDay',
            'previousMonth',
            'nextMonth',
        ));
    }
}
