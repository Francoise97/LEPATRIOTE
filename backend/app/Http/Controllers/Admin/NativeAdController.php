<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NativeAd;
use Illuminate\Http\Request;

class NativeAdController extends Controller
{
    public function index()
    {
        $ads = NativeAd::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.native-ads.index', compact('ads'));
    }

    public function create()
    {
        return view('admin.native-ads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string|max:500',
            'link' => 'required|url|max:500',
            'sponsor_name' => 'required|string|max:100',
            'position' => 'required|in:homepage,article,sidebar,in_article',
            'media_type' => 'required|in:image,video',
            'image' => 'nullable|image|max:5120',
            'video_url' => 'nullable|url|max:500',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        // Validation conditionnelle
        if ($validated['media_type'] === 'image' && !$request->hasFile('image')) {
            return back()->withErrors(['image' => 'Une image est requise pour le type média "image".'])->withInput();
        }
        if ($validated['media_type'] === 'video' && empty($validated['video_url'])) {
            return back()->withErrors(['video_url' => 'Une URL vidéo est requise pour le type média "vidéo".'])->withInput();
        }

        $ad = NativeAd::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'link' => $validated['link'],
            'sponsor_name' => $validated['sponsor_name'],
            'position' => $validated['position'],
            'media_type' => $validated['media_type'],
            'video_url' => $validated['video_url'] ?? null,
            'starts_at' => $validated['starts_at'] ?? now(),
            'ends_at' => $validated['ends_at'] ?? now()->addMonth(),
            'is_active' => true, // Activer par défaut
        ]);

        if ($request->hasFile('image') && $validated['media_type'] === 'image') {
            $path = $request->file('image')->store('native-ads', 'public');
            $ad->image = $path;
            $ad->save();
        }

        return redirect()->route('admin.native-ads.index')
            ->with('success', 'Publicité native créée avec succès.');
    }

    public function edit(NativeAd $nativeAd)
    {
        return view('admin.native-ads.edit', compact('nativeAd'));
    }

    public function update(Request $request, NativeAd $nativeAd)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string|max:500',
            'link' => 'required|url|max:500',
            'sponsor_name' => 'required|string|max:100',
            'position' => 'required|in:homepage,article,sidebar,in_article',
            'media_type' => 'required|in:image,video',
            'image' => 'nullable|image|max:5120',
            'video_url' => 'nullable|url|max:500',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ]);

        $nativeAd->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'link' => $validated['link'],
            'sponsor_name' => $validated['sponsor_name'],
            'position' => $validated['position'],
            'media_type' => $validated['media_type'],
            'video_url' => $validated['video_url'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => $validated['is_active'] ?? false,
        ]);

        if ($request->hasFile('image') && $validated['media_type'] === 'image') {
            $path = $request->file('image')->store('native-ads', 'public');
            $nativeAd->image = $path;
            $nativeAd->save();
        }

        return redirect()->route('admin.native-ads.index')
            ->with('success', 'Publicité native mise à jour avec succès.');
    }

    public function destroy(NativeAd $nativeAd)
    {
        $nativeAd->delete();
        return redirect()->route('admin.native-ads.index')
            ->with('success', 'Publicité native supprimée.');
    }

    public function trackClick(NativeAd $nativeAd)
    {
        $nativeAd->incrementClicks();
        return redirect($nativeAd->link);
    }
}
