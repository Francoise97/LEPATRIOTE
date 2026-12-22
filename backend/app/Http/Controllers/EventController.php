<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::active()->upcoming();

        // Filtrer par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filtrer par mois
        if ($request->filled('month')) {
            $query->whereMonth('start_date', $request->month);
        }

        // Événements en vedette en premier
        $events = $query->orderBy('is_featured', 'desc')
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        $categories = Event::active()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('public.events', compact('events', 'categories'));
    }

    public function show(string $slug): View
    {
        $event = Event::where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Événements similaires (même catégorie)
        $relatedEvents = Event::active()
            ->where('category', $event->category)
            ->where('id', '!=', $event->id)
            ->upcoming()
            ->take(3)
            ->get();

        return view('public.event-detail', compact('event', 'relatedEvents'));
    }
}
