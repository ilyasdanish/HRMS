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

        Schema::create('leave_condition_region', function (Blueprint $table) {
            $table->id();
            $table->uuid('leave_condition_id')->nullable()->comment('Foreign Key (references leave_conditions).');
            $table->foreign('leave_condition_id')->references('id')->on('leave_conditions')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_condition_region');
    }
};
