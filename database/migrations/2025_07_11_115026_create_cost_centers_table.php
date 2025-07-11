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
        if (!Schema::hasTable('cost_centers')) {
            Schema::create('cost_centers', function (Blueprint $table) {
                $table->id();
                $table->uuid()->unique(); // Unique identifier
                $table->string('name')->unique();
                $table->softDeletes(); // Add soft delete support
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('cost_centers_region')) {
            Schema::create('cost_centers_region', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cost_centers_id')->nullable()->comment('Foreign Key (references cost centers).');
                $table->foreign('cost_centers_id')->references('id')->on('cost_centers')->cascadeOnDelete();
                $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
                $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classifications_region');
        Schema::dropIfExists('classifications');
    }
};
