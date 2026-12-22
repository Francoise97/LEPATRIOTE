@extends('admin.layout')

@section('content')
<div class="subscription-plans-page">
    <div class="page-header">
        <h1>Plans d'abonnement</h1>
        <button onclick="showCreateModal()" class="btn btn-primary">+ Nouveau plan</button>
    </div>

    <div class="plans-grid">
        @foreach($plans as $plan)
            <div class="plan-card">
                <div class="plan-header">
                    <h2>{{ $plan->name }}</h2>
                    <span class="plan-slug">{{ $plan->slug }}</span>
                </div>
                <p class="plan-description">{{ $plan->description }}</p>
                <div class="plan-prices">
                    <p>Mensuel : {{ $plan->price_monthly ? number_format($plan->price_monthly, 0, ',', ' ') . ' FCFA' : 'Gratuit' }}</p>
                    <p>Annuel : {{ $plan->price_yearly ? number_format($plan->price_yearly, 0, ',', ' ') . ' FCFA' : 'Gratuit' }}</p>
                </div>
                <ul class="plan-features">
                    @foreach($plan->features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="plan-status">
                    <label>
                        <input type="checkbox" {{ $plan->is_active ? 'checked' : '' }} onchange="toggleStatus({{ $plan->id }}, this.checked)">
                        Actif
                    </label>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal de création -->
<div id="createModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Nouveau plan d'abonnement</h2>
            <button onclick="hideCreateModal()" class="close">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.subscriptions.plans.store') }}">
            @csrf
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Slug *</label>
                <input type="text" name="slug" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Prix mensuel (FCFA)</label>
                <input type="number" name="price_monthly" step="0.01" value="0">
            </div>
            <div class="form-group">
                <label>Prix annuel (FCFA)</label>
                <input type="number" name="price_yearly" step="0.01" value="0">
            </div>
            <div class="form-group">
                <label>Max articles</label>
                <input type="number" name="max_articles" value="0">
            </div>
            <div class="form-group">
                <label>Max annonces</label>
                <input type="number" name="max_ads" value="0">
            </div>
            <div class="form-group">
                <label>Fonctionnalités (une par ligne)</label>
                <textarea name="features[]" rows="5"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Créer</button>
        </form>
    </div>
</div>

<style>
.subscription-plans-page { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h1 { margin: 0; }
.btn-primary { background: var(--green); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
.plan-card { background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.plan-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.plan-header h2 { margin: 0; font-size: 1.25rem; }
.plan-slug { font-size: 12px; color: var(--muted); background: var(--alt); padding: 4px 8px; border-radius: 4px; }
.plan-description { margin: 0 0 16px 0; color: var(--muted); }
.plan-prices { margin-bottom: 16px; }
.plan-prices p { margin: 4px 0; font-size: 14px; }
.plan-features { list-style: none; padding: 0; margin: 0 0 16px 0; }
.plan-features li { padding: 4px 0; font-size: 14px; }
.plan-features li:before { content: "✓"; color: var(--green); margin-right: 8px; }
.plan-status label { display: flex; align-items: center; gap: 8px; font-size: 14px; }

.modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: white; padding: 32px; border-radius: 12px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; }
.modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
.modal-header h2 { margin: 0; }
.close { background: none; border: none; font-size: 24px; cursor: pointer; }
.form-group { margin-bottom: 16px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
.form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid var(--line); border-radius: 6px; }
</style>

<script>
function showCreateModal() {
    document.getElementById('createModal').style.display = 'flex';
}

function hideCreateModal() {
    document.getElementById('createModal').style.display = 'none';
}

function toggleStatus(planId, isActive) {
    fetch(`/redaction-kossi-2026/subscriptions/plans/${planId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ is_active: isActive })
    });
}
</script>
@endsection
