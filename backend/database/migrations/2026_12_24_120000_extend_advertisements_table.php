<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            // Vérifier si les colonnes existent déjà avant de les ajouter
            if (!Schema::hasColumn('advertisements', 'rotation_interval')) {
                $table->unsignedInteger('rotation_interval')->default(5000)->after('sort_order')
                    ->comment('Intervalle de rotation en millisecondes pour les bannières (défaut 5000ms)');
            }
            
            if (!Schema::hasColumn('advertisements', 'after_paragraph')) {
                $table->unsignedInteger('after_paragraph')->nullable()->after('rotation_interval')
                    ->comment('Numéro du paragraphe après lequel insérer la pub (pour in_article)');
            }
            
            if (!Schema::hasColumn('advertisements', 'impressions_count')) {
                $table->unsignedBigInteger('impressions_count')->default(0)->after('after_paragraph')
                    ->comment('Nombre d\'affichages de la publicité');
            }
            
            if (!Schema::hasColumn('advertisements', 'clicks_count')) {
                $table->unsignedBigInteger('clicks_count')->default(0)->after('impressions_count')
                    ->comment('Nombre de clics sur la publicité');
            }
        });
    }

    public function down(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            $columns = ['rotation_interval', 'after_paragraph', 'impressions_count', 'clicks_count'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('advertisements', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
