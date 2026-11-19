@extends('admin.layout')

@section('title', 'Sources fiables')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px;">
    <div><h1 style="margin:0 0 6px;color:#153e35;">Sources d’information</h1><p style="margin:0;color:#6f7772;">Les articles importés arrivent en brouillon pour validation éditoriale.</p></div>
    <a href="{{ route('admin.sources.create') }}" style="padding:11px 16px;background:#153e35;color:#fff;text-decoration:none;border-radius:6px;font-weight:700;white-space:nowrap;">Ajouter une source</a>
</div>
@if(session('success'))<p role="status" style="padding:12px 16px;background:#eef2ea;color:#24594b;">{{ session('success') }}</p>@endif
@if($errors->any())<p role="alert" style="padding:12px 16px;background:#f8ecea;color:#8f312d;">{{ $errors->first() }}</p>@endif
<div style="overflow:auto;background:#fff;border:1px solid #e8ece8;border-radius:10px;">
    <table style="width:100%;border-collapse:collapse;min-width:740px;">
        <thead><tr style="background:#f7f5ee;text-align:left;"><th style="padding:13px;">Source</th><th style="padding:13px;">Rubrique / pays</th><th style="padding:13px;">État</th><th style="padding:13px;">Dernier import</th><th style="padding:13px;">Actions</th></tr></thead>
        <tbody>
        @forelse($sources as $source)
            <tr style="border-top:1px solid #eceae2;">
                <td style="padding:13px;"><strong>{{ $source->name }}</strong><br><a href="{{ $source->website_url ?: $source->feed_url }}" target="_blank" rel="noopener noreferrer" style="color:#6f7772;font-size:12px;">Voir la source</a></td>
                <td style="padding:13px;color:#4c6157;">{{ $source->category?->name ?? 'Rubrique du flux' }} · {{ $source->country?->name ?? 'Pays non défini' }}</td>
                <td style="padding:13px;">{{ $source->is_trusted ? 'Vérifiée' : 'À vérifier' }} · {{ $source->is_active ? 'Active' : 'Désactivée' }}</td>
                <td style="padding:13px;color:#6f7772;">{{ $source->last_imported_at?->format('d/m/Y H:i') ?? 'Jamais' }}</td>
                <td style="padding:13px;white-space:nowrap;">
                    <form method="POST" action="{{ route('admin.sources.import', $source) }}" style="display:inline;">@csrf<button type="submit" @disabled(!$source->is_active || !$source->is_trusted) style="padding:7px 10px;border:0;border-radius:5px;background:#e9e7df;color:#153e35;cursor:pointer;">Importer</button></form>
                    <a href="{{ route('admin.sources.edit', $source) }}" style="margin-left:8px;color:#b83a36;">Modifier</a>
                    <form method="POST" action="{{ route('admin.sources.destroy', $source) }}" style="display:inline;margin-left:8px;" onsubmit="return confirm('Supprimer cette source ?')">@csrf @method('DELETE')<button type="submit" style="border:0;background:none;color:#b83a36;cursor:pointer;">Supprimer</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" style="padding:28px;text-align:center;color:#6f7772;">Aucune source enregistrée.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:18px;">{{ $sources->links() }}</div>
@endsection
