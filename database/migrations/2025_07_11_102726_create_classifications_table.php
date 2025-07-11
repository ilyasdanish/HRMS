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
        if (!Schema::hasTable('classifications')) {
            Schema::create('classifications', function (Blueprint $table) {
                $table->id();
                $table->uuid()->unique(); // Unique identifier
                $table->string('name')->unique();
                $table->text('description')->nullable()->comment('Short description for the holiday.');
                $table->softDeletes(); // Add soft delete support
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('classifications_region')) {
            Schema::create('classifications_region', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('classifications_id')->nullable()->comment('Foreign Key (references classifications).');
                $table->foreign('classifications_id')->references('id')->on('classifications')->cascadeOnDelete();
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
