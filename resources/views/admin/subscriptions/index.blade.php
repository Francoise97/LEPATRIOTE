@extends('admin.layout')

@section('content')
<div class="subscriptions-page">
    <div class="page-header">
        <h1>Abonnements</h1>
    </div>

    @if($subscriptions->isEmpty())
        <div class="empty-state">
            <p>Aucun abonnement pour le moment.</p>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Plan</th>
                    <th>Statut</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Cycle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subscriptions as $subscription)
                    <tr>
                        <td>{{ $subscription->user->name ?? 'N/A' }}</td>
                        <td>{{ $subscription->plan->name ?? 'N/A' }}</td>
                        <td>
                            <span class="status-badge status-{{ $subscription->status }}">
                                {{ $subscription->status }}
                            </span>
                        </td>
                        <td>{{ $subscription->starts_at?->translatedFormat('d/m/Y') ?? 'N/A' }}</td>
                        <td>{{ $subscription->ends_at?->translatedFormat('d/m/Y') ?? 'N/A' }}</td>
                        <td>{{ $subscription->billing_cycle }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.subscriptions.status', $subscription) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()">
                                    <option value="pending" {{ $subscription->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="active" {{ $subscription->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="cancelled" {{ $subscription->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="expired" {{ $subscription->status === 'expired' ? 'selected' : '' }}>Expired</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $subscriptions->links() }}
        </div>
    @endif
</div>

<style>
.subscriptions-page { padding: 20px; }
.page-header h1 { margin: 0 0 20px 0; }
.data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
.data-table th, .data-table td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--line); }
.data-table th { background: var(--alt); font-weight: 600; }
.status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.status-pending { background: #fff3cd; color: #856404; }
.status-active { background: #d4edda; color: #155724; }
.status-cancelled { background: #f8d7da; color: #721c24; }
.status-expired { background: #e2e3e5; color: #383d41; }
.data-table select { padding: 6px 12px; border: 1px solid var(--line); border-radius: 4px; }
.pagination { margin-top: 20px; }
.empty-state { text-align: center; padding: 40px; color: var(--muted); }
</style>
@endsection
