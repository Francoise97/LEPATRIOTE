<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('newsletters', function (Blueprint $table) {
            $table->timestamp('confirmed_at')->nullable()->after('token');
        });

        DB::table('newsletters')->whereNull('confirmed_at')->update(['confirmed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('newsletters', function (Blueprint $table) {
            $table->dropColumn('confirmed_at');
        });
    }
};
