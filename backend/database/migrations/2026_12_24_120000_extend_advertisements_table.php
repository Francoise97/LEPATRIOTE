<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            // Ajout de nouveaux champs pour gérer la rotation et l'injection
            $table->unsignedInteger('rotation_interval')->default(5000)->after('sort_order')
                ->comment('Intervalle de rotation en millisecondes pour les bannières (défaut 5000ms)');
            
            $table->unsignedInteger('after_paragraph')->nullable()->after('rotation_interval')
                ->comment('Numéro du paragraphe après lequel insérer la pub (pour in_article)');
            
            $table->unsignedBigInteger('impressions_count')->default(0)->after('after_paragraph')
                ->comment('Nombre d\'affichages de la publicité');
            
            $table->unsignedBigInteger('clicks_count')->default(0)->after('impressions_count')
                ->comment('Nombre de clics sur la publicité');
        });
    }

    public function down(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            $table->dropColumn(['rotation_interval', 'after_paragraph', 'impressions_count', 'clicks_count']);
        });
    }
};
