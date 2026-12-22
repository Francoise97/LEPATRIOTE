@extends('public.layout')

@section('title', 'Abonnement')

@section('content')
<div class="subscriptions-page">
    <div class="page-header">
        <h1>Choisissez votre abonnement</h1>
        @if($currentSubscription)
            <div class="current-subscription">
                <p>Abonnement actuel : <strong>{{ $currentSubscription->plan->name }}</strong></p>
                <p>Expire le : {{ $currentSubscription->ends_at->translatedFormat('d F Y') }}</p>
                <form method="POST" action="{{ route('subscriptions.cancel') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Annuler l'abonnement</button>
                </form>
            </div>
        @endif
    </div>

    <div class="plans-grid">
        @foreach($plans as $plan)
            <div class="plan-card {{ $currentSubscription && $currentSubscription->plan_id === $plan->id ? 'current' : '' }}">
                <div class="plan-header">
                    <h2>{{ $plan->name }}</h2>
                    <p class="plan-description">{{ $plan->description }}</p>
                </div>
                <div class="plan-price">
                    @if($plan->price_monthly > 0)
                        <span class="price-monthly">{{ number_format($plan->price_monthly, 0, ',', ' ') }} FCFA</span>
                        <span class="period">/mois</span>
                    @else
                        <span class="price-monthly">Gratuit</span>
                    @endif
                    @if($plan->price_yearly > 0)
                        <span class="price-yearly">{{ number_format($plan->price_yearly, 0, ',', ' ') }} FCFA</span>
                        <span class="period">/an</span>
                    @endif
                </div>
                <ul class="plan-features">
                    @foreach($plan->features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="plan-action">
                    @if($currentSubscription && $currentSubscription->plan_id === $plan->id)
                        <button class="btn btn-secondary" disabled>Abonnement actif</button>
                    @else
                        <form method="POST" action="{{ route('subscriptions.subscribe') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <select name="billing_cycle">
                                <option value="monthly">Mensuel</option>
                                <option value="yearly">Annuel (2 mois offerts)</option>
                            </select>
                            <button type="submit" class="btn btn-primary">S'abonner</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
.subscriptions-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
.page-header { text-align: center; margin-bottom: 40px; }
.page-header h1 { margin: 0 0 20px 0; font-size: 2.5rem; color: var(--ink); }
.current-subscription { background: var(--green-soft); padding: 20px; border-radius: 12px; margin-bottom: 20px; display: inline-block; }
.current-subscription p { margin: 8px 0; color: var(--ink); }
.btn-danger { background: var(--red); color: white; padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
.plan-card { background: white; border-radius: 16px; padding: 32px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); text-align: center; border: 2px solid transparent; transition: all 0.2s ease; }
.plan-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
.plan-card.current { border-color: var(--green); }
.plan-header h2 { margin: 0 0 12px 0; font-size: 1.5rem; color: var(--ink); }
.plan-description { margin: 0 0 20px 0; color: var(--muted); }
.plan-price { margin-bottom: 24px; }
.price-monthly { display: block; font-size: 2rem; font-weight: 700; color: var(--green); }
.price-yearly { display: block; font-size: 1.25rem; color: var(--muted); }
.period { font-size: 0.875rem; color: var(--muted); }
.plan-features { list-style: none; padding: 0; margin: 0 0 32px 0; text-align: left; }
.plan-features li { padding: 8px 0; color: var(--text); border-bottom: 1px solid var(--line); }
.plan-features li:last-child { border-bottom: none; }
.plan-features li:before { content: "✓"; color: var(--green); margin-right: 8px; }
.plan-action select { width: 100%; padding: 10px; margin-bottom: 12px; border: 2px solid var(--line); border-radius: 8px; }
.btn-primary { background: var(--green); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; }
.btn-primary:hover { background: var(--green-dark); }
.btn-secondary { background: var(--muted); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; }
.btn-secondary:disabled { opacity: 0.5; cursor: not-allowed; }
</style>
@endsection
