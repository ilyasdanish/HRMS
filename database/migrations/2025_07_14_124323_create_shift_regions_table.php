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

        Schema::table('shifts', function (Blueprint $table) {
            //
            $table->dropConstrainedForeignId('region_id'); // Drops the column if rolled back
        });

        Schema::create('shifts_region', function (Blueprint $table) {
            $table->id();
            $table->uuid('shift_id')->nullable()->comment('Foreign Key (references shifts).');
            $table->foreign('shift_id')->references('id')->on('shifts')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts_region');
    }
};
