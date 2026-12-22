<?php

namespace App\Http\Controllers;

use App\Models\ClassifiedAd;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClassifiedAdController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassifiedAd::active();

        // Filtrer par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filtrer par location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $ads = $query->orderBy('created_at', 'desc')->paginate(20);

        $categories = ['Immobilier', 'Auto', 'Emploi', 'Services', 'Ventes'];

        return Inertia::render('ClassifiedAds', [
            'ads' => $ads,
            'categories' => $categories,
            'filters' => $request->only(['category', 'location']),
        ]);
    }

    public function show(string $slug)
    {
        $ad = ClassifiedAd::where('slug', $slug)
            ->active()
            ->firstOrFail();

        return Inertia::render('ClassifiedAdDetail', [
            'ad' => $ad,
        ]);
    }

    public function create()
    {
        $categories = ['Immobilier', 'Auto', 'Emploi', 'Services', 'Ventes'];
        return Inertia::render('ClassifiedAdCreate', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:2000',
            'category' => 'required|in:Immobilier,Auto,Emploi,Services,Ventes',
            'price' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:200',
            'contact_name' => 'required|string|max:100',
            'contact_email' => 'required|email|max:200',
            'contact_phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|max:5120',
        ]);

        $ad = ClassifiedAd::create([
            'title' => $validated['title'],
            'slug' => \Illuminate\Support\Str::slug($validated['title']) . '-' . time(),
            'description' => $validated['description'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'location' => $validated['location'],
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
            'expires_at' => now()->addDays(30),
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('classified-ads', 'public');
            $ad->image = $path;
            $ad->save();
        }

        return redirect()->route('classified-ads.show', $ad->slug)
            ->with('success', 'Votre annonce a été publiée avec succès.');
    }
}
