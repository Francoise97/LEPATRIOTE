@extends('admin.layout')

@section('title', 'Plans d\'abonnement - Le Patriote')

@section('content')
<div style="max-width:1200px;">
    <h1 style="margin:0 0 8px;color:#16201a;">Plans d'abonnement</h1>
    <p style="margin:0 0 24px;color:#6b756f;">
        Créez et gérez les plans d'abonnement disponibles pour les utilisateurs. <a href="{{ route('admin.subscriptions.index') }}" style="color:var(--green);font-weight:700;">← Voir les abonnements</a>
    </p>

    @if(session('success'))
        <div style="padding:12px 16px;margin-bottom:16px;background:#e8f4ec;color:#1d6b3a;border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-bottom:32px;">
        <!-- Create new plan form -->
        <div style="padding:24px;background:var(--paper);border:2px dashed var(--line);border-radius:12px;">
            <h3 style="margin:0 0 16px;color:var(--ink);font-size:16px;">Créer un nouveau plan</h3>
            <form method="POST" action="{{ route('admin.subscriptions.plans.store') }}" style="display:grid;gap:14px;">
                @csrf
                <div>
                    <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Nom du plan</label>
                    <input type="text" name="name" required placeholder="Ex: Premium" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;">
                </div>
                <div>
                    <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Slug (identifiant unique)</label>
                    <input type="text" name="slug" required placeholder="Ex: premium" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;">
                </div>
                <div>
                    <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Description</label>
                    <textarea name="description" rows="2" placeholder="Description du plan..." style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;resize:vertical;"></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Prix mensuel (FCFA)</label>
                        <input type="number" name="price_monthly" min="0" placeholder="0" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Prix annuel (FCFA)</label>
                        <input type="number" name="price_yearly" min="0" placeholder="0" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Max articles</label>
                        <input type="number" name="max_articles" min="0" placeholder="Illimité" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;font-size:13px;">Max pubs</label>
                        <input type="number" name="max_ads" min="0" placeholder="Illimité" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:6px;">
                    </div>
                </div>
                <button type="submit" style="background:var(--green);color:#fff;border:0;padding:12px 20px;border-radius:6px;font-weight:700;cursor:pointer;">Créer le plan</button>
            </form>
        </div>
    </div>

    <!-- Existing plans -->
    @if($plans->isNotEmpty())
        <h2 style="margin:0 0 16px;color:var(--ink);font-size:18px;">Plans existants</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;">
            @foreach($plans as $plan)
                <div style="padding:24px;background:var(--paper);border:1px solid var(--line);border-radius:12px;">
                    <form method="POST" action="{{ route('admin.subscriptions.plans.update', $plan) }}" style="display:grid;gap:14px;">
                        @csrf
                        @method('PUT')
                        <div style="display:flex;justify-content:space-between;align-items:start;gap:12px;">
                            <div style="flex:1;">
                                <input type="text" name="name" value="{{ $plan->name }}" required style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;font-weight:700;">
                            </div>
                            <label style="display:flex;align-items:center;gap:6px;font-size:12px;">
                                <input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }}>
                                Actif
                            </label>
                        </div>
                        <div>
                            <input type="text" name="slug" value="{{ $plan->slug }}" required style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;font-size:12px;">
                        </div>
                        <div>
                            <textarea name="description" rows="2" style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;resize:vertical;font-size:13px;">{{ $plan->description }}</textarea>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div>
                                <label style="display:block;margin-bottom:4px;font-size:12px;color:var(--muted);">Mensuel</label>
                                <input type="number" name="price_monthly" value="{{ $plan->price_monthly }}" min="0" style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;">
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:4px;font-size:12px;color:var(--muted);">Annuel</label>
                                <input type="number" name="price_yearly" value="{{ $plan->price_yearly }}" min="0" style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;">
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div>
                                <label style="display:block;margin-bottom:4px;font-size:12px;color:var(--muted);">Max articles</label>
                                <input type="number" name="max_articles" value="{{ $plan->max_articles }}" min="0" style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;">
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:4px;font-size:12px;color:var(--muted);">Max pubs</label>
                                <input type="number" name="max_ads" value="{{ $plan->max_ads }}" min="0" style="width:100%;padding:8px;border:1px solid var(--line);border-radius:6px;">
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <button type="submit" style="flex:1;background:var(--green);color:#fff;border:0;padding:10px 16px;border-radius:6px;font-weight:700;cursor:pointer;font-size:13px;">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <div style="padding:40px;text-align:center;color:var(--muted);background:var(--alt);border-radius:12px;">
            Aucun plan d'abonnement créé. Créez le premier plan ci-dessus.
        </div>
    @endif
</div>
@endsection
