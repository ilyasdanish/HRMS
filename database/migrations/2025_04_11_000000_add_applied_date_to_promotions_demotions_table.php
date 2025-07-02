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
        Schema::table('promotions', function (Blueprint $table) {
            //
            $table->dateTime('applied_at')->nullable()->default(null);
        });

        Schema::table('demotions', function (Blueprint $table) {
            //
            $table->dateTime('applied_at')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            //
        });

        Schema::table('demotions', function (Blueprint $table) {
            //
        });
    }
};
