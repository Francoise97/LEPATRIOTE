<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::create([
            'name' => 'Gratuit',
            'slug' => 'gratuit',
            'description' => 'Accès basique à tout le contenu',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'features' => [
                'Accès à tous les articles',
                'Lecture illimitée',
                '3 commentaires par mois',
            ],
            'is_active' => true,
            'max_articles' => 0,
            'max_ads' => 1,
        ]);

        SubscriptionPlan::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'description' => 'Pour les lecteurs passionnés',
            'price_monthly' => 5000,
            'price_yearly' => 50000,
            'features' => [
                'Tout le contenu gratuit',
                'Accès aux articles premium',
                'Commentaires illimités',
                'Support prioritaire',
                '10 annonces par mois',
                'Badge Premium',
            ],
            'is_active' => true,
            'max_articles' => 0,
            'max_ads' => 10,
        ]);

        SubscriptionPlan::create([
            'name' => 'Professionnel',
            'slug' => 'professionnel',
            'description' => 'Pour les journalistes et rédacteurs',
            'price_monthly' => 15000,
            'price_yearly' => 150000,
            'features' => [
                'Tout le contenu Premium',
                'Publication d\'articles illimitée',
                'Annonces illimitées',
                'Support dédié',
                'Analytiques détaillées',
                'Export PDF',
            ],
            'is_active' => true,
            'max_articles' => 999,
            'max_ads' => 999,
        ]);
    }
}
