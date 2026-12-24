<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if (!\Illuminate\Support\Facades\Schema::hasTable('slides')) {
            return view('admin.slides.index', ['slides' => collect()])
                ->with('info', 'La table slides sera créée automatiquement après le prochain déploiement.');
        }

        try {
            $slides = Slide::orderBy('order')->orderBy('published_at', 'desc')->get();
            return view('admin.slides.index', compact('slides'));
        } catch (\Exception $e) {
            return view('admin.slides.index', ['slides' => collect()])
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function create()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:200',
                'description' => 'nullable|string|max:500',
                'image' => 'nullable|image|max:5120',
                'link' => 'nullable|url|max:500',
                'link_text' => 'nullable|string|max:100',
                'is_active' => 'boolean',
                'order' => 'nullable|integer|min:0',
                'published_at' => 'nullable|date',
                'expires_at' => 'nullable|date',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('slides', 'public');
            }

            Slide::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'image_path' => $imagePath,
                'link' => $validated['link'],
                'link_text' => $validated['link_text'] ?? 'En savoir plus',
                'is_active' => $validated['is_active'] ?? true,
                'order' => $validated['order'] ?? 0,
                'published_at' => $validated['published_at'] ? now()->createFromFormat('Y-m-d', $validated['published_at']) : now(),
                'expires_at' => $validated['expires_at'] ? now()->createFromFormat('Y-m-d', $validated['expires_at']) : null,
            ]);

            return redirect()->route('admin.slides.index')
                ->with('success', 'Slide créé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.slides.index')
                ->with('error', 'La table slides n\'existe pas encore. Veuillez redéployer pour créer la table.');
        }
    }

    public function edit(Slide $slide)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        try {
            return view('admin.slides.edit', compact('slide'));
        } catch (\Exception $e) {
            return redirect()->route('admin.slides.index')
                ->with('error', 'La table slides n\'existe pas encore. Veuillez redéployer.');
        }
    }

    public function update(Request $request, Slide $slide)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:200',
                'description' => 'nullable|string|max:500',
                'image' => 'nullable|image|max:5120',
                'link' => 'nullable|url|max:500',
                'link_text' => 'nullable|string|max:100',
                'is_active' => 'boolean',
                'order' => 'nullable|integer|min:0',
                'published_at' => 'nullable|date',
                'expires_at' => 'nullable|date',
            ]);

            $imagePath = $slide->image_path;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('slides', 'public');
                // Delete old image
                if ($slide->image_path) {
                    $oldImagePath = public_path('storage/' . $slide->image_path);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }

            $slide->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'image_path' => $imagePath,
                'link' => $validated['link'],
                'link_text' => $validated['link_text'] ?? 'En savoir plus',
                'is_active' => $validated['is_active'] ?? true,
                'order' => $validated['order'] ?? 0,
                'published_at' => $validated['published_at'] ? now()->createFromFormat('Y-m-d', $validated['published_at']) : $slide->published_at,
                'expires_at' => $validated['expires_at'] ? now()->createFromFormat('Y-m-d', $validated['expires_at']) : null,
            ]);

            return redirect()->route('admin.slides.index')
                ->with('success', 'Slide mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.slides.index')
                ->with('error', 'La table slides n\'existe pas encore. Veuillez redéployer.');
        }
    }

    public function destroy(Slide $slide)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        try {
            // Delete image
            if ($slide->image_path) {
                $imagePath = public_path('storage/' . $slide->image_path);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $slide->delete();

            return redirect()->route('admin.slides.index')
                ->with('success', 'Slide supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.slides.index')
                ->with('error', 'La table slides n\'existe pas encore. Veuillez redéployer.');
        }
    }
}
