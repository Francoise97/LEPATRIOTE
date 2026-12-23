@extends('admin.layout')

@section('title', 'Dons - Le Patriote')

@section('content')
<div style="max-width:1200px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Dons</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Gestion des dons reçus sur le site.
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
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Donateur</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Email</th>
                <th style="padding:14px 16px;text-align:right;font-weight:700;color:var(--ink);font-size:13px;">Montant</th>
                <th style="padding:14px 16px;text-align:left;font-weight:700;color:var(--ink);font-size:13px;">Message</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Statut</th>
                <th style="padding:14px 16px;text-align:center;font-weight:700;color:var(--ink);font-size:13px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
                <tr style="border-bottom:1px solid var(--line);">
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $donation->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $donation->is_anonymous ? 'Anonyme' : ($donation->name ?? '-') }}
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;">
                        {{ $donation->is_anonymous ? '-' : ($donation->email ?? '-') }}
                    </td>
                    <td style="padding:14px 16px;text-align:right;color:var(--ink);font-weight:700;font-size:13px;">
                        {{ number_format($donation->amount, 0, ',', ' ') }} FCFA
                    </td>
                    <td style="padding:14px 16px;color:var(--text);font-size:13px;max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        {{ $donation->message ?? '-' }}
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        @if($donation->status === 'success')
                            <span style="display:inline-block;padding:4px 10px;background:#e8f4ec;color:#1d6b3a;border-radius:999px;font-size:11px;font-weight:700;">Payé</span>
                        @elseif($donation->status === 'pending')
                            <span style="display:inline-block;padding:4px 10px;background:#fff3cd;color:#856404;border-radius:999px;font-size:11px;font-weight:700;">En attente</span>
                        @else
                            <span style="display:inline-block;padding:4px 10px;background:#f8d7da;color:#721c24;border-radius:999px;font-size:11px;font-weight:700;">Échoué</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px;text-align:center;">
                        <form method="POST" action="{{ route('admin.donations.status', $donation) }}" style="display:inline;">
                            @csrf
                            <select name="status" onchange="this.form.submit()" style="padding:6px 10px;border:1px solid var(--line);border-radius:6px;font-size:12px;">
                                <option value="pending" {{ $donation->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="success" {{ $donation->status === 'success' ? 'selected' : '' }}>Payé</option>
                                <option value="failed" {{ $donation->status === 'failed' ? 'selected' : '' }}>Échoué</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:40px;text-align:center;color:var(--muted);">
                        Aucun don pour le moment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($donations->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;gap:8px;">
            {{ $donations->links() }}
        </div>
    @endif
</div>
@endsection
