<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            // Ajouter le support vidéo pour les publicités (notamment top_banner)
            if (!Schema::hasColumn('advertisements', 'video_url')) {
                $table->string('video_url', 500)->nullable()->after('image_path')
                    ->comment('URL de la vidéo (YouTube, Vimeo, ou fichier uploadé)');
            }
            
            if (!Schema::hasColumn('advertisements', 'media_type')) {
                $table->enum('media_type', ['image', 'video'])->default('image')->after('video_url')
                    ->comment('Type de média : image ou vidéo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advertisements', function (Blueprint $table) {
            if (Schema::hasColumn('advertisements', 'video_url')) {
                $table->dropColumn('video_url');
            }
            if (Schema::hasColumn('advertisements', 'media_type')) {
                $table->dropColumn('media_type');
            }
        });
    }
};
