@extends('admin.layout')

@section('content')
<div class="native-ads-page">
    <div class="page-header">
        <h1>Publicités natives</h1>
        <a href="{{ route('admin.native-ads.create') }}" class="btn btn-primary">+ Nouvelle publicité</a>
    </div>

    @if($ads->isEmpty())
        <div class="empty-state">
            <p>Aucune publicité native pour le moment.</p>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Sponsor</th>
                    <th>Position</th>
                    <th>Statut</th>
                    <th>Clics</th>
                    <th>Impressions</th>
                    <th>CTR</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ads as $ad)
                    <tr>
                        <td>{{ $ad->title }}</td>
                        <td>{{ $ad->sponsor_name }}</td>
                        <td>{{ $ad->position }}</td>
                        <td>
                            <span class="status-badge {{ $ad->is_active ? 'status-active' : 'status-inactive' }}">
                                {{ $ad->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $ad->clicks }}</td>
                        <td>{{ $ad->impressions }}</td>
                        <td>{{ $ad->impressions > 0 ? round(($ad->clicks / $ad->impressions) * 100, 2) : 0 }}%</td>
                        <td>
                            <a href="{{ route('admin.native-ads.edit', $ad) }}" class="btn btn-sm">Modifier</a>
                            <form method="POST" action="{{ route('admin.native-ads.destroy', $ad) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette publicité ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $ads->links() }}
        </div>
    @endif
</div>

<style>
.native-ads-page { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.page-header h1 { margin: 0; }
.btn-primary { background: var(--green); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; }
.btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 4px; }
.btn-danger { background: var(--red); color: white; border: none; }
.data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
.data-table th, .data-table td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--line); }
.data-table th { background: var(--alt); font-weight: 600; }
.status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.status-active { background: #d4edda; color: #155724; }
.status-inactive { background: #e2e3e5; color: #383d41; }
.pagination { margin-top: 20px; }
.empty-state { text-align: center; padding: 40px; color: var(--muted); }
</style>
@endsection
