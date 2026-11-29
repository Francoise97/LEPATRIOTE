<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pronostics', function (Blueprint $table) {
            $table->id();
            $table->string('sport', 80);
            $table->string('home_team', 120);
            $table->string('away_team', 120);
            $table->dateTime('match_at');
            $table->unsignedTinyInteger('home_pct');
            $table->unsignedTinyInteger('draw_pct');
            $table->unsignedTinyInteger('away_pct');
            $table->string('home_form', 12)->nullable();
            $table->string('away_form', 12)->nullable();
            $table->string('analysis_url', 2048)->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pronostics');
    }
};
