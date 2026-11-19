@extends('admin.layout')

@section('title', 'Publicités')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px;">
    <div><h1 style="margin:0 0 6px;color:#1a1a1e;">Publicités</h1><p style="margin:0;color:#6a6a70;">Gérez les visuels, liens, périodes et emplacements de diffusion.</p></div>
    <a href="{{ route('admin.advertisements.create') }}" style="padding:11px 16px;background:#1a1a1e;color:#fff;text-decoration:none;border-radius:6px;font-weight:700;white-space:nowrap;">Ajouter une publicité</a>
</div>
@if(session('success'))<p role="status" style="padding:12px 16px;background:#eef2ea;color:#2e2e34;">{{ session('success') }}</p>@endif
<div style="overflow:auto;background:#fff;border:1px solid #e9e7e1;border-radius:10px;">
    <table style="width:100%;border-collapse:collapse;min-width:700px;">
        <thead><tr style="background:#f6f4ef;text-align:left;"><th style="padding:13px;">Visuel</th><th style="padding:13px;">Publicité</th><th style="padding:13px;">Emplacement</th><th style="padding:13px;">Période</th><th style="padding:13px;">Actions</th></tr></thead>
        <tbody>
        @forelse($advertisements as $advertisement)
            <tr style="border-top:1px solid #eceae3;">
                <td style="padding:12px;"><img src="{{ asset('storage/'.$advertisement->image_path) }}" alt="" style="width:100px;height:60px;object-fit:cover;"></td>
                <td style="padding:12px;"><strong>{{ $advertisement->title }}</strong><br><span style="color:#6a6a70;font-size:12px;">{{ $advertisement->is_active ? 'Active' : 'Désactivée' }}</span></td>
                <td style="padding:12px;">{{ ['home' => 'Accueil', 'sidebar' => 'Colonne latérale', 'footer' => 'Pied de page'][$advertisement->placement] ?? $advertisement->placement }}</td>
                <td style="padding:12px;color:#6a6a70;">{{ $advertisement->starts_at?->format('d/m/Y') ?? 'Dès maintenant' }} – {{ $advertisement->ends_at?->format('d/m/Y') ?? 'Sans échéance' }}</td>
                <td style="padding:12px;white-space:nowrap;"><a href="{{ route('admin.advertisements.edit', $advertisement) }}" style="color:#e85d04;">Modifier</a><form method="POST" action="{{ route('admin.advertisements.destroy', $advertisement) }}" style="display:inline;margin-left:10px;" onsubmit="return confirm('Supprimer cette publicité ?')">@csrf @method('DELETE')<button type="submit" style="border:0;background:none;color:#e85d04;cursor:pointer;">Supprimer</button></form></td>
            </tr>
        @empty
            <tr><td colspan="5" style="padding:28px;text-align:center;color:#6a6a70;">Aucune publicité enregistrée.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:18px;">{{ $advertisements->links() }}</div>
@endsection
