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

        Schema::create('banks_region', function (Blueprint $table) {
            $table->id();
            $table->uuid('bank_id')->nullable()->comment('Foreign Key (references banks).');
            $table->foreign('bank_id')->references('id')->on('banks')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banks_region');
    }
};
