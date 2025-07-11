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


        Schema::create('holidays_region', function (Blueprint $table) {
            $table->id();
            $table->uuid('holiday_id')->nullable()->comment('Foreign Key (references holidays).');
            $table->foreign('holiday_id')->references('id')->on('holidays')->cascadeOnDelete();
            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays_region');
    }
};
