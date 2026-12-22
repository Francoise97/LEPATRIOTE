<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classified_ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->nullable(); // Immobilier, Auto, Emploi, Services, Ventes
            $table->decimal('price', 10, 2)->nullable();
            $table->string('location')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('expires_at')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'expires_at']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classified_ads');
    }
};
