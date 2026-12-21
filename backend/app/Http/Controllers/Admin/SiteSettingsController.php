<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingsController extends Controller
{
    public function edit()
    {
        $this->ensureAdministrator();

        return view('admin.settings.edit', [
            'settings' => [
                'brand_slogan' => Setting::get('brand_slogan', 'L’information qui engage'),
                'brand_font' => Setting::get('brand_font', 'serif'),
                'primary_color' => Setting::get('primary_color', '#102b4e'),
                'accent_color' => Setting::get('accent_color', '#a51d35'),
                'logo' => Setting::get('logo'),
                'legal_publisher' => Setting::get('legal_publisher'),
                'legal_director' => Setting::get('legal_director'),
                'legal_address' => Setting::get('legal_address'),
                'legal_host' => Setting::get('legal_host'),
                'legal_email' => Setting::get('legal_email'),
                'contact_address' => Setting::get('contact_address'),
                'contact_phone' => Setting::get('contact_phone'),
                'contact_email' => Setting::get('contact_email'),
                'contact_hours' => Setting::get('contact_hours'),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'brand_slogan' => ['required', 'string', 'max:120'],
            'brand_font' => ['required', 'in:serif,sans'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'legal_publisher' => ['nullable', 'string', 'max:255'],
            'legal_director' => ['nullable', 'string', 'max:255'],
            'legal_address' => ['nullable', 'string', 'max:500'],
            'legal_host' => ['nullable', 'string', 'max:255'],
            'legal_email' => ['nullable', 'email', 'max:255'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_hours' => ['nullable', 'string', 'max:160'],
        ]);

        Setting::set('brand_slogan', $validated['brand_slogan']);
        Setting::set('brand_font', $validated['brand_font']);
        Setting::set('primary_color', $validated['primary_color']);
        Setting::set('accent_color', $validated['accent_color']);

        foreach (['legal_publisher', 'legal_director', 'legal_address', 'legal_host', 'legal_email'] as $key) {
            Setting::set($key, (string) ($validated[$key] ?? ''), 'string', 'legal');
        }

        foreach (['contact_address', 'contact_phone', 'contact_email', 'contact_hours'] as $key) {
            Setting::set($key, (string) ($validated[$key] ?? ''), 'string', 'contact');
        }

        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('logo');
            $logoPath = $request->file('logo')->store('branding', 'public');
            Setting::set('logo', $logoPath);

            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        return redirect()->route('admin.settings.edit')->with('success', 'L’apparence du site a été mise à jour.');
    }

    public function export()
    {
        $this->ensureAdministrator();

        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return response()->json($settings)
            ->header('Content-Disposition', 'attachment; filename="lepatriote-settings-' . now()->format('Y-m-d') . '.json"');
    }

    public function import(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:json', 'max:1024'],
        ]);

        $json = file_get_contents($validated['file']);
        $data = json_decode($json, true);

        if (! is_array($data)) {
            return back()->with('error', 'Le fichier JSON est invalide.');
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'string', 'imported');
        }

        return back()->with('success', 'Les paramètres ont été importés avec succès.');
    }

    private function ensureAdministrator(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}
