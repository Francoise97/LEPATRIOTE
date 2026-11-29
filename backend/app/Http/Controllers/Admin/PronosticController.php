<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pronostic;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PronosticController extends Controller
{
    public function index()
    {
        return view('admin.pronostics.index', [
            'pronostics' => Pronostic::latest('match_at')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.pronostics.form', ['pronostic' => new Pronostic]);
    }

    public function store(Request $request)
    {
        Pronostic::create($this->validated($request));

        return redirect()->route('admin.pronostics.index')->with('success', 'Pronostic publié.');
    }

    public function edit(Pronostic $pronostic)
    {
        return view('admin.pronostics.form', ['pronostic' => $pronostic]);
    }

    public function update(Request $request, Pronostic $pronostic)
    {
        $pronostic->update($this->validated($request));

        return redirect()->route('admin.pronostics.index')->with('success', 'Pronostic mis à jour.');
    }

    public function destroy(Pronostic $pronostic)
    {
        $pronostic->delete();

        return redirect()->route('admin.pronostics.index')->with('success', 'Pronostic supprimé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'sport' => ['required', 'string', 'max:80'],
            'home_team' => ['required', 'string', 'max:120'],
            'away_team' => ['required', 'string', 'max:120'],
            'match_at' => ['required', 'date'],
            'home_pct' => ['required', 'integer', 'min:0', 'max:100'],
            'draw_pct' => ['required', 'integer', 'min:0', 'max:100'],
            'away_pct' => ['required', 'integer', 'min:0', 'max:100'],
            'home_form' => ['nullable', 'string', 'max:12'],
            'away_form' => ['nullable', 'string', 'max:12'],
            'analysis_url' => ['nullable', 'url', 'max:2048'],
            'result' => ['nullable', 'in:pending,won,lost'],
        ]);

        if ((int) $data['home_pct'] + (int) $data['draw_pct'] + (int) $data['away_pct'] !== 100) {
            throw ValidationException::withMessages([
                'home_pct' => 'Les trois probabilités doivent totaliser 100 %.',
            ]);
        }

        $data['home_form'] = $this->normalizeForm($data['home_form'] ?? null);
        $data['away_form'] = $this->normalizeForm($data['away_form'] ?? null);
        $data['is_correct'] = match ($data['result'] ?? 'pending') {
            'won' => true,
            'lost' => false,
            default => null,
        };
        unset($data['result']);

        return $data;
    }

    private function normalizeForm(?string $form): ?string
    {
        $form = strtoupper(preg_replace('/[^VvNnDd]/', '', (string) $form) ?? '');

        return $form === '' ? null : substr($form, 0, 12);
    }
}
