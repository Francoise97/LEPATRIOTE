@extends('admin.layout')

@section('title', 'Abonnements - Le Patriote')

@section('content')
<div style="max-width:1200px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Abonnements</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Gestion des abonnements utilisateurs. <a href="{{ route('admin.subscriptions.plans') }}" style="color:var(--green);font-weight:700;">Gérer les plans d'abonnement →</a>
    </p>

    @if(session('success'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#e8f4ec;color:#1d6b3a;border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width:100%;border-collapse:collapse;background:var(--paper);border-radius:12px;overflow:hidden;box-shadow:var(--shadow-sm);">
        <thead>
            <tr style="background:var(--alt);border-bottom:1px solid var(--line);">
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Date</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Utilisateur</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Plan</th>
                <th style="padding:14px 16px;text-align:right;font-weight:700;color:var(--ink);font-size:13px;">Prix</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Période</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Expiration</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Statut</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subscriptions as $subscription)
                <tr style="border-bottom:1px solid var(--line);">
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $subscription->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $subscription->user?->name ?? '-' }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $subscription->plan?->name ?? '-' }}
                    </td>
                    <td style="padding:14px 16px;text-align:right;color:var(--ink);font-weight:700;font-size:13px;">
                        {{ number_format($subscription->amount, 0, ',', ' ') }} FCFA
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $subscription->billing_period === 'monthly' ? 'Mensuel' : 'Annuel' }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $subscription->expires_at ? $subscription->expires_at->format('d/m/Y') : '-' }}
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        @if($subscription->status === 'active')
                            <span style="display:inline-block;padding:4px 10px;background:#e8f4ec;color:#1d6b3a;border-radius:999px;font-size:11px;font-weight:700;">Actif</span>
                        @elseif($subscription->status === 'pending')
                            <span style="display:inline-block;padding:4px 10px;background:#fff3cd;color:#856404;border-radius:999px;font-size:11px;font-weight:700;">En attente</span>
                        @elseif($subscription->status === 'cancelled')
                            <span style="display:inline-block;padding:4px 10px;background:#f8d7da;color:#721c24;border-radius:999px;font-size:11px;font-weight:700;">Annulé</span>
                        @else
                            <span style="display:inline-block;padding:4px 10px;background:#e2e3e5;color:#495057;border-radius:999px;font-size:11px;font-weight:700;">Expiré</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        <form method="POST" action="{{ route('admin.subscriptions.status', $subscription) }}" style="display:inline;">
                            @csrf
                            <select name="status" onchange="this.form.submit()" style="padding:6px 10px;border:1px solid var(--line);border-radius:6px;font-size:12px;">
                                <option value="pending" {{ $subscription->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="active" {{ $subscription->status === 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="cancelled" {{ $subscription->status === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                <option value="expired" {{ $subscription->status === 'expired' ? 'selected' : '' }}>Expiré</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:40px;text-align:center;color:var(--muted);">
                        Aucun abonnement pour le moment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($subscriptions->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;gap:8px;">
            {{ $subscriptions->links() }}
        </div>
    @endif
</div>
@endsection
