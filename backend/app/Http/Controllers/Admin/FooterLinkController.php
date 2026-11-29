<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterLink;
use Illuminate\Http\Request;

class FooterLinkController extends Controller
{
    public function index()
    {
        $this->ensureAdministrator();

        return view('admin.footer-links.index', [
            'links' => FooterLink::ordered()->paginate(20),
        ]);
    }

    public function create()
    {
        $this->ensureAdministrator();

        return view('admin.footer-links.form', ['link' => new FooterLink]);
    }

    public function store(Request $request)
    {
        $this->ensureAdministrator();

        FooterLink::create($this->validated($request));

        return redirect()->route('admin.footer-links.index')->with('success', 'Lien ajouté au pied de page.');
    }

    public function edit(FooterLink $footerLink)
    {
        $this->ensureAdministrator();

        return view('admin.footer-links.form', ['link' => $footerLink]);
    }

    public function update(Request $request, FooterLink $footerLink)
    {
        $this->ensureAdministrator();

        $footerLink->update($this->validated($request));

        return redirect()->route('admin.footer-links.index')->with('success', 'Lien mis à jour.');
    }

    public function destroy(FooterLink $footerLink)
    {
        $this->ensureAdministrator();

        $footerLink->delete();

        return redirect()->route('admin.footer-links.index')->with('success', 'Lien supprimé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'url' => ['required', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'opens_new_tab' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['opens_new_tab'] = $request->boolean('opens_new_tab');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function ensureAdministrator(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}
