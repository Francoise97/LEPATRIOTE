@extends('admin.layout')

@section('title', 'Slides - Carrousel Publicitaire')

@section('content')
<div style="max-width:1200px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Slides - Carrousel Publicitaire</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Gérez les slides publicitaires qui s'affichent en haut du site.
    </p>

    @if(session('success'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#e8f4ec;color:#1d6b3a;border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#f8d7da;color:#721c24;border-radius:8px;">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#d1ecf1;color:#0c5460;border-radius:8px;">
            {{ session('info') }}
        </div>
    @endif

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div style="display:flex;gap:12px;">
            <a href="{{ route('admin.slides.create') ?>" style="background:var(--green);color:#fff;border:0;padding:12px 20px;border-radius:6px;font-weight:700;cursor:pointer;text-decoration:none;">+ Créer un slide</a>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;background:var(--paper);border-radius:12px;overflow:hidden;box-shadow:var(--shadow-sm);">
        <thead>
            <tr style="background:var(--alt);border-bottom:1px solid var(--line);">
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Image</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Titre</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Description</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Lien</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Statut</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Ordre</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($slides as $slide)
                <tr style="border-bottom:1px solid var(--line);">
                    <td style="padding:14px 16px;">
                        @if($slide->image_path)
                            <img src="{{ asset('storage/' . $slide->image_path) }}" alt="{{ $slide->title }}" style="width:120px;height:60px;object-fit:cover;border-radius:6px;">
                        @else
                            <span style="color:var(--muted);font-size:12px;">-</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $slide->title }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        {{ $slide->description ?? '-' }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        @if($slide->link)
                            <a href="{{ $slide->link }}" target="_blank" style="color:var(--green);">{{ $slide->link }}</a>
                        @else
                            -
                        @endif
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        @if($slide->is_active)
                            <span style="display:inline-block;padding:4px 10px;background:#e8f4ec;color:#1d6b3a;border-radius:999px;font-size:11px;font-weight:700;">Actif</span>
                        @else
                            <span style="display:inline-block;padding:4px 10px;background:#f8d7da;color:#721c24;border-radius:999px;font-size:11px;font-weight:700;">Inactif</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px;text-align:center;color:var(--text);font-size:13px;">
                        {{ $slide->order }}
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        <a href="{{ route('admin.slides.edit', $slide) }}" style="background:var(--ink);color:#fff;border:0;padding:8px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;text-decoration:none;margin-right:4px;">Modifier</a>
                        <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce slide ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#c8202f;color:#fff;border:0;padding:8px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:40px;text-align:center;color:var(--muted);">
                        Aucun slide pour le moment. Créez le premier slide pour commencer.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
