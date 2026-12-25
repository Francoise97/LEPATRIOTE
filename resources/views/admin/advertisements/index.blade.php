@extends('admin.layout')

@section('title', 'Publicités')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px;">
    <div><h1 style="margin:0 0 6px;color:#16201a;">Publicités</h1><p style="margin:0;color:#6b756f;">Gérez les visuels, liens, périodes et emplacements de diffusion.</p></div>
    <a href="{{ route('admin.advertisements.create') }}" style="padding:11px 16px;background:#16201a;color:#fff;text-decoration:none;border-radius:6px;font-weight:700;white-space:nowrap;">Ajouter une publicité</a>
</div>
@if(session('success'))<p role="status" style="padding:12px 16px;background:#eef2ea;color:#223129;">{{ session('success') }}</p>@endif
<div style="overflow:auto;background:#fff;border:1px solid #e9e7e1;border-radius:10px;">
    <table style="width:100%;border-collapse:collapse;min-width:700px;">
        <thead><tr style="background:#f6f8f6;text-align:left;"><th style="padding:13px;">Visuel</th><th style="padding:13px;">Publicité</th><th style="padding:13px;">Emplacement</th><th style="padding:13px;">Période</th><th style="padding:13px;">Actions</th></tr></thead>
        <tbody>
        @forelse($advertisements as $advertisement)
            <tr style="border-top:1px solid #e4e8e5;">
                <td style="padding:12px;">
                    @if($advertisement->media_type === 'video' && $advertisement->video_url)
                        <div style="width:100px;height:60px;background:#000;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;">
                            🎥 Vidéo
                        </div>
                    @elseif($advertisement->image_path)
                        <img src="{{ asset('storage/'.$advertisement->image_path) }}" alt="" style="width:100px;height:60px;object-fit:cover;">
                    @endif
                </td>
                <td style="padding:12px;">
                    <strong>{{ $advertisement->title }}</strong><br>
                    <span style="color:#6b756f;font-size:12px;">
                        {{ $advertisement->is_active ? '✓ Active' : '✗ Désactivée' }}
                        @if($advertisement->media_type === 'video') • 🎥 Vidéo @endif
                    </span>
                </td>
                <td style="padding:12px;">
                    @php
                        $placements = [
                            'home' => 'Accueil',
                            'sidebar' => 'Colonne latérale',
                            'footer' => 'Pied de page',
                            'top_banner' => 'Bandeau supérieur',
                            'in_article' => 'Dans l\'article',
                            'post_article' => 'Après l\'article'
                        ];
                    @endphp
                    {{ $placements[$advertisement->placement] ?? $advertisement->placement }}
                </td>
                <td style="padding:12px;color:#6b756f;">{{ $advertisement->starts_at?->format('d/m/Y') ?? 'Dès maintenant' }} – {{ $advertisement->ends_at?->format('d/m/Y') ?? 'Sans échéance' }}</td>
                <td style="padding:12px;white-space:nowrap;"><a href="{{ route('admin.advertisements.edit', $advertisement) }}" style="color:#c8202f;">Modifier</a><form method="POST" action="{{ route('admin.advertisements.destroy', $advertisement) }}" style="display:inline;margin-left:10px;" onsubmit="return confirm('Supprimer cette publicité ?')">@csrf @method('DELETE')<button type="submit" style="border:0;background:none;color:#c8202f;cursor:pointer;">Supprimer</button></form></td>
            </tr>
        @empty
            <tr><td colspan="5" style="padding:28px;text-align:center;color:#6b756f;">Aucune publicité enregistrée.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:18px;">{{ $advertisements->links() }}</div>
@endsection
