<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    public function index()
    {
        $this->ensureAdministrator();

        return view('admin.advertisements.index', [
            'advertisements' => Advertisement::latest()->paginate(15),
        ]);
    }

    public function create()
    {
        $this->ensureAdministrator();

        return view('admin.advertisements.form', ['advertisement' => new Advertisement]);
    }

    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $this->validateAdvertisement($request);
        
        // Gérer l'upload d'image si type image
        if ($request->hasFile('image') && $validated['media_type'] === 'image') {
            $validated['image_path'] = $validated['image']->store('advertisements', 'public');
        }
        unset($validated['image']);
        
        Advertisement::create($validated);

        return redirect()->route('admin.advertisements.index')->with('success', 'Publicité créée.');
    }

    public function edit(Advertisement $advertisement)
    {
        $this->ensureAdministrator();

        return view('admin.advertisements.form', compact('advertisement'));
    }

    public function update(Request $request, Advertisement $advertisement)
    {
        $this->ensureAdministrator();

        $validated = $this->validateAdvertisement($request, false);
        
        if ($request->hasFile('image') && $validated['media_type'] === 'image') {
            $oldImage = $advertisement->image_path;
            $validated['image_path'] = $validated['image']->store('advertisements', 'public');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }
        unset($validated['image']);
        
        $advertisement->update($validated);

        return redirect()->route('admin.advertisements.index')->with('success', 'Publicité mise à jour.');
    }

    public function destroy(Advertisement $advertisement)
    {
        $this->ensureAdministrator();
        Storage::disk('public')->delete($advertisement->image_path);
        $advertisement->delete();

        return redirect()->route('admin.advertisements.index')->with('success', 'Publicité supprimée.');
    }

    public function trackImpression(Advertisement $advertisement)
    {
        $advertisement->incrementImpressions();
        return response()->json(['success' => true]);
    }

    public function trackClick(Advertisement $advertisement)
    {
        $advertisement->incrementClicks();
        return response()->json(['success' => true, 'url' => $advertisement->target_url]);
    }

    private function validateAdvertisement(Request $request, bool $requireImage = true): array
    {
        $placements = implode(',', array_keys(Advertisement::PLACEMENTS));
        
        $rules = [
            'title' => ['required', 'string', 'max:160'],
            'target_url' => ['required', 'url', 'max:2048', 'regex:/^https?:\\/\\//i'],
            'placement' => ['required', 'in:' . $placements],
            'media_type' => ['required', 'in:image,video'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'rotation_interval' => ['nullable', 'integer', 'min:1000', 'max:60000'],
            'after_paragraph' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];

        $validated = $request->validate($rules);
        
        // Validation conditionnelle selon le type de média
        if ($validated['media_type'] === 'image') {
            if ($requireImage && !$request->hasFile('image')) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'image' => 'Une image est requise pour le type média "image".',
                ]);
            }
        } elseif ($validated['media_type'] === 'video') {
            if (empty($validated['video_url'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'video_url' => 'Une URL vidéo est requise pour le type média "vidéo".',
                ]);
            }
        }
        
        // Valeurs par défaut
        $validated['is_active'] = $request->boolean('is_active');
        $validated['rotation_interval'] = $validated['rotation_interval'] ?? 5000;
        
        // Nettoyer after_paragraph pour les emplacements qui n'en ont pas besoin
        if (($validated['placement'] ?? '') !== Advertisement::PLACEMENT_IN_ARTICLE) {
            $validated['after_paragraph'] = null;
        }

        return $validated;
    }

    private function ensureAdministrator(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}
